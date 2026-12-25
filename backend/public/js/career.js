/*
 * The reading line of the pay chart: the pointer, a finger or the arrow keys
 * move it from one pay to the next, and a small panel says when it was, how much
 * and in which position. The values come from data-steps, in percent of the plot.
 */
(() => {
    const chart = document.getElementById("career");
    if (!chart) return;
    const steps = JSON.parse(chart.dataset.steps);
    const plot = document.getElementById("career-plot");
    const line = document.getElementById("career-read");
    const dot = document.getElementById("career-dot");
    const tip = document.getElementById("career-tip");
    const say = document.getElementById("career-say");
    let current = -1;

    const row = (tag, text) => Object.assign(document.createElement(tag), { textContent: text });
    const show = (index, aloud) => {
        const step = steps[index];
        const middle = (step.from + step.to) / 2;
        current = index;
        line.hidden = tip.hidden = false;
        line.style.left = `${middle}%`;
        dot.style.top = `${step.y}%`;
        tip.replaceChildren(row("b", step.pay), row("span", step.change), row("div", step.title), row("span", step.department), row("span", step.when));
        const room = plot.clientWidth;
        const left = (middle / 100) * room;
        tip.style.left = `${left > room / 2 ? Math.max(-40, left - tip.offsetWidth - 14) : left + 14}px`;
        tip.style.top = step.y < 50 && left <= room / 2 ? "auto" : "8px";
        tip.style.bottom = tip.style.top === "auto" ? "8px" : "auto";
        if (aloud) say.textContent = `${step.when}: ${step.pay}, ${step.change}, ${step.title}`;
    };
    const hide = () => { line.hidden = tip.hidden = true; };
    const near = (event) => {
        const box = plot.getBoundingClientRect();
        const at = (100 * (event.clientX - box.left)) / box.width;
        const index = steps.findIndex((step) => at < step.to);
        show(index < 0 ? steps.length - 1 : index);
    };

    plot.tabIndex = 0;
    plot.setAttribute("role", "group");
    plot.setAttribute("aria-label", "Pay chart. Use the left and right arrow keys to read every pay.");
    plot.addEventListener("pointermove", near);
    plot.addEventListener("pointerdown", near);
    plot.addEventListener("pointerleave", (event) => { if (event.pointerType === "mouse") hide(); });
    plot.addEventListener("focus", () => { if (plot.matches(":focus-visible")) show(current < 0 ? steps.length - 1 : current, true); });
    plot.addEventListener("blur", hide);
    plot.addEventListener("keydown", (event) => {
        const move = { ArrowLeft: -1, ArrowRight: 1, Home: -steps.length, End: steps.length }[event.key];
        if (event.key === "Escape") hide();
        if (!move) return;
        event.preventDefault();
        show(Math.min(steps.length - 1, Math.max(0, current + move)), true);
    });
})();
