/*
 * The employee list: a click on a row opens the employee, the ticked rows are remembered while the visitor pages
 * through the list, and an export sends the filters with the ticked rows. "Select all" ticked means everybody except
 * the rows that were unticked; without it only the ticked rows are exported.
 */
document.addEventListener("DOMContentLoaded", () => {
    const PREFIX = "employee_checkbox_";
    const form = document.getElementById("filterForm");
    const toast = document.getElementById("exportToast");
    const bar = document.getElementById("exportProgress");
    const selectAll = document.getElementById("select-all");
    const boxes = [...document.querySelectorAll(".employee-checkbox")];

    const remember = (box) => localStorage.setItem(PREFIX + box.value, box.checked);
    const remembered = (state) => Object.keys(localStorage)
        .filter((key) => key.startsWith(PREFIX) && localStorage.getItem(key) === state)
        .map((key) => key.slice(PREFIX.length));

    function show(title, message, progress = null) {
        document.getElementById("exportTitle").textContent = title;
        document.getElementById("exportMessage").textContent = message;
        bar.parentElement.hidden = progress === null;
        bar.style.width = `${progress ?? 0}%`;
        toast.hidden = false;
    }

    document.getElementById("exportClose").addEventListener("click", () => { toast.hidden = true; });

    document.querySelectorAll(".employee-row").forEach((row) => row.addEventListener("click", (event) => {
        if (!event.target.closest("input, a, .employee-tick")) row.querySelector("a").click();
    }));

    boxes.forEach((box) => {
        box.checked = localStorage.getItem(PREFIX + box.value) !== "false";
        box.addEventListener("change", () => {
            remember(box);
            selectAll.checked = boxes.every((other) => other.checked);
        });
    });
    selectAll.addEventListener("change", () => boxes.forEach((box) => {
        box.checked = selectAll.checked;
        remember(box);
    }));

    function selection() {
        const params = new URLSearchParams(new FormData(form));
        if (selectAll.checked) {
            params.set("all_selected", "1");
            remembered("false").forEach((id) => params.append("deselected_ids[]", id));
            return params;
        }
        const ids = remembered("true");
        ids.forEach((id) => params.append("selected_ids[]", id));
        return ids.length ? params : null;
    }

    document.querySelectorAll(".export-btn").forEach((button) => button.addEventListener("click", async (event) => {
        event.preventDefault();
        const type = button.dataset.exportType;
        const params = selection();
        if (!params) return show("Nothing to export", "Tick at least one employee first.");

        show(`${type} export`, "Checking the list.", 30);
        if (button.dataset.check) {
            try {
                const answer = await fetch(`${button.dataset.check}?${params}`, { headers: { Accept: "application/json" } });
                const data = await answer.json();
                if (!answer.ok) return show("The export did not start", data.message);
            } catch {
                return show("The export did not start", "The server did not answer. Try again in a moment.");
            }
        }
        show(`${type} export`, "The file is on its way. A long list takes a few seconds.", 100);
        window.location.href = `${button.dataset.url}?${params}`;
    }));
});
