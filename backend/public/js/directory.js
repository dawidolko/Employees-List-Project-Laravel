/*
 * The directory without page loads: a change of a filter, a sort or a page asks
 * for the same address the plain link has and puts the new parts (data-live)
 * into the page. The ticked rows live in sessionStorage: either single people,
 * or everybody on the list except some.
 */
(() => {
    const form = document.getElementById("filters");
    const results = document.getElementById("results");
    const offline = document.getElementById("offline");
    const rangeError = document.getElementById("range-error");
    const sortBy = document.getElementById("sort-by");
    const base = form.action;
    let asked = null;
    let timer = 0;
    let last = location.href;

    const address = () => {
        const query = new URLSearchParams();
        for (const [name, value] of new FormData(form)) if (value.trim() !== "") query.set(name, value.trim());
        const text = query.toString();
        return text ? `${base}?${text}` : base;
    };

    const setOrder = (sort, dir) => {
        form.querySelectorAll('input[type="hidden"]').forEach((input) => input.remove());
        for (const [name, value, usual] of [["sort", sort, "name"], ["dir", dir, "asc"]]) {
            if (!value || value === usual) continue;
            const input = Object.assign(document.createElement("input"), { type: "hidden", name, value });
            form.append(input);
        }
        sortBy.value = sort === "hired" && dir === "desc" ? "hired-desc" : (sort || "name") + (dir === "desc" ? "-desc" : "");
    };

    /* The controls follow the address after a chip, a sort or the back button. */
    const follow = (url) => {
        const query = new URL(url).searchParams;
        for (const input of form.elements) {
            if (input.type === "radio") input.checked = input.value === (query.get(input.name) || "");
            else if (input.name && input.type !== "hidden" && input !== document.activeElement) input.value = query.get(input.name) || "";
        }
        setOrder(query.get("sort"), query.get("dir"));
    };

    const load = async (url, { push = true, top = false } = {}) => {
        asked?.abort();
        const mine = asked = new AbortController();
        last = url;
        const slow = setTimeout(() => results.setAttribute("aria-busy", "true"), 120);
        offline.hidden = true;
        try {
            const answer = await fetch(url, { signal: mine.signal, headers: { Accept: "text/html" } });
            if (!answer.ok) throw new Error(answer.status);
            const page = new DOMParser().parseFromString(await answer.text(), "text/html");
            for (const part of document.querySelectorAll("[data-live]")) {
                const fresh = page.querySelector(`[data-live="${part.dataset.live}"]`);
                if (fresh && fresh.innerHTML !== part.innerHTML) part.innerHTML = fresh.innerHTML;
                if (fresh && part.id === "list") Object.assign(part.dataset, fresh.dataset);
            }
            document.getElementById("wrong")?.remove();
            if (push && url !== location.href) history.pushState(null, "", url);
            else if (!push) history.replaceState(null, "", url);
            tick();
            if (top) {
                document.getElementById("list").scrollIntoView({ block: "start" });
                document.querySelector(".people tbody a")?.focus({ preventScroll: true });
            }
        } catch (error) {
            if (error.name !== "AbortError") offline.hidden = false;
        } finally {
            clearTimeout(slow);
            if (asked === mine) results.removeAttribute("aria-busy");
        }
    };

    const rangeIsFine = () => {
        const [from, to] = ["salary_min", "salary_max"].map((name) => form.elements[name]);
        const broken = [from, to].find((input) => !input.validity.valid && !input.validity.stepMismatch);
        const crossed = from.value && to.value && Number(from.value) > Number(to.value);
        rangeError.hidden = !broken && !crossed;
        rangeError.textContent = broken ? "Write a whole number, 0 or more." : crossed ? "“From” is higher than “To”, so nobody could match." : "";
        for (const input of [from, to]) input.toggleAttribute("aria-invalid", Boolean(broken || crossed));
        return rangeError.hidden;
    };

    form.addEventListener("submit", (event) => { event.preventDefault(); clearTimeout(timer); if (rangeIsFine()) load(address()); });
    addEventListener("input", (event) => {
        if (event.target.form !== form) return;
        const typed = event.target.type !== "radio";
        clearTimeout(timer);
        timer = setTimeout(() => { if (rangeIsFine()) load(address(), { push: !typed }); }, typed ? 220 : 0);
    });
    sortBy.addEventListener("change", () => {
        const [sort, dir] = sortBy.value.split("-");
        setOrder(sort, dir);
        load(address());
    });
    results.addEventListener("click", (event) => {
        const link = event.target.closest("a[data-go]");
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey) return;
        event.preventDefault();
        const place = link.closest("th")?.cellIndex;
        follow(link.href);
        load(link.href, { top: "top" in link.dataset }).then(() => {
            if (place !== undefined) document.querySelector(".people thead tr")?.cells[place]?.querySelector("a")?.focus();
            else if (!document.activeElement || document.activeElement === document.body) document.getElementById("content").focus({ preventScroll: true });
        });
    });
    document.getElementById("again").addEventListener("click", () => load(last));
    addEventListener("popstate", () => { follow(location.href); load(location.href, { push: false }); });

    /* The filters as a sheet on a phone. */
    const facets = document.getElementById("facets");
    const opener = document.getElementById("facets-open");
    const sheet = (yes) => {
        facets.classList.toggle("is-open", yes);
        opener.setAttribute("aria-expanded", yes);
        document.documentElement.style.overflow = yes ? "hidden" : "";
        for (const part of [document.querySelector(".bar"), document.querySelector(".band"), results, document.querySelector(".foot")]) part.inert = yes;
        (yes ? document.getElementById("facets-close") : opener).focus();
    };
    opener.addEventListener("click", () => sheet(true));
    document.getElementById("facets-close").addEventListener("click", () => sheet(false));
    document.getElementById("facets-done").addEventListener("click", () => sheet(false));
    addEventListener("keydown", (event) => { if (event.key === "Escape" && facets.classList.contains("is-open")) sheet(false); });
    matchMedia("(max-width: 960px)").addEventListener("change", () => { if (facets.classList.contains("is-open")) sheet(false); });

    /* The ticked rows. */
    const KEY = "employee-ticks";
    const bar = document.getElementById("picked");
    const all = document.getElementById("picked-all");
    const number = new Intl.NumberFormat("en");
    const filters = () => { const query = new URL(address()).searchParams; query.delete("sort"); query.delete("dir"); return query.toString(); };
    const stored = () => {
        try { return JSON.parse(sessionStorage.getItem(KEY)) || {}; } catch { return {}; }
    };
    let ticks = { all: null, ids: [], ...stored() };
    const keep = () => { try { sessionStorage.setItem(KEY, JSON.stringify(ticks)); } catch { /* Then they last for this page. */ } };
    const has = (id) => (ticks.all === null ? ticks.ids.includes(id) : !ticks.ids.includes(id));
    const set = (id, yes) => {
        const inList = ticks.all === null ? yes : !yes;
        ticks.ids = ticks.ids.filter((other) => other !== id);
        if (inList) ticks.ids.push(id);
    };

    const tick = () => {
        const list = document.getElementById("list");
        const boxes = [...list.querySelectorAll(".tick")];
        const total = Number(list.dataset.total);
        if (ticks.all !== null && ticks.all !== filters()) ticks = { all: null, ids: [] };
        boxes.forEach((box) => { box.checked = has(box.value); });
        const page = document.getElementById("tick-page");
        const onPage = boxes.filter((box) => box.checked).length;
        if (page) { page.checked = onPage > 0 && onPage === boxes.length; page.indeterminate = onPage > 0 && onPage < boxes.length; }

        const count = ticks.all === null ? ticks.ids.length : total - ticks.ids.length;
        bar.hidden = count < 1;
        if (count < 1) { ticks = { all: null, ids: [] }; keep(); return; }
        document.getElementById("picked-count").textContent = `${number.format(count)} ${count === 1 ? "person" : "people"} ticked`;
        all.hidden = ticks.all !== null || total <= count || total <= boxes.length;
        all.textContent = `Tick all ${number.format(total)} on this list`;

        const query = new URL(address()).searchParams;
        if (ticks.all === null) {
            for (const name of ["q", "status", "department", "gender", "salary_min", "salary_max"]) query.delete(name);
            query.set("selected_ids", ticks.ids.join(","));
        } else {
            query.set("all_selected", "1");
            if (ticks.ids.length) query.set("deselected_ids", ticks.ids.join(","));
        }
        const pdf = document.getElementById("picked-pdf");
        const note = document.getElementById("picked-note");
        const most = Number(list.dataset.pdfRows);
        document.getElementById("picked-csv").href = `${list.dataset.csv}?${query}`;
        if (count > most) { pdf.removeAttribute("href"); pdf.setAttribute("aria-disabled", "true"); } else { pdf.href = `${list.dataset.pdf}?${query}`; pdf.removeAttribute("aria-disabled"); }
        note.hidden = count <= most;
        note.textContent = `A PDF can hold up to ${number.format(most)} people. A CSV file has no limit.`;
        keep();
    };

    results.addEventListener("change", (event) => {
        if (event.target.id === "tick-page") results.querySelectorAll(".tick").forEach((box) => set(box.value, event.target.checked));
        else if (event.target.classList.contains("tick")) set(event.target.value, event.target.checked);
        else return;
        tick();
    });
    all.addEventListener("click", () => { ticks = { all: filters(), ids: [] }; tick(); document.getElementById("picked-csv").focus(); });
    document.getElementById("picked-none").addEventListener("click", () => { ticks = { all: null, ids: [] }; tick(); document.getElementById("content").focus({ preventScroll: true }); });
    tick();
})();
