document.querySelectorAll(".copy-btn").forEach((btn) => {
    btn.addEventListener("click", async () => {
        const code = btn
            .closest("div")
            .parentElement.querySelector("code").innerText;
        await navigator.clipboard.writeText(code);
        btn.textContent = "Tersalin!";
        setTimeout(() => (btn.textContent = "Salin"), 1500);
    });
});

function fitPreviews() {
    document.querySelectorAll("[data-frame-w]").forEach((box) => {
        const frame = box.querySelector("iframe");
        const fw = Number(box.dataset.frameW);
        const fh = Number(box.dataset.frameH);
        const scale = Math.min(box.clientWidth / fw, box.clientHeight / fh);

        frame.style.width = `${fw}px`;
        frame.style.height = `${fh}px`;
        frame.style.transform = `scale(${scale})`;
        frame.style.left = `${(box.clientWidth - fw * scale) / 2}px`;
        frame.style.top = `${(box.clientHeight - fh * scale) / 2}px`;
    });
}

document.addEventListener("DOMContentLoaded", fitPreviews);
window.addEventListener("resize", fitPreviews);
