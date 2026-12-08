(() => {
    const buttons = document.querySelectorAll(".share-btn");
    if (buttons.length === 0) return;

    buttons.forEach((button) => {
        const { url, title } = button.dataset;

        button.addEventListener("click", async () => {
            if (navigator.share) {
                try {
                    await navigator.share({ title, url });
                } catch (error) {}
                return;
            }

            try {
                await navigator.clipboard.writeText(url);
                button.title = "Lien copié!";
            } catch (error) {
                window.prompt("Copier ce lien :", url);
            }
        });
    });
})();
