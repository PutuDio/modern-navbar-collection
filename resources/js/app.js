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
