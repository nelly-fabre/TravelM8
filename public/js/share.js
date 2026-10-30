(() => {
    const buttons = document.querySelectorAll(".share-btn");
    if (buttons.length === 0) return;

    buttons.forEach((button) => {
        const { url, title } = button.dataset;

        button.addEventListener("click", async () => {
            if (navigator.share) {
                try {
                    await navigator.share({ title, url });
                } catch (error) {
                    // User cancelled the share sheet: nothing to do
                }
                return;
            }

            try {
                await navigator.clipboard.writeText(url);
                button.title = "Link copied!";
            } catch (error) {
                window.prompt("Copy this link:", url);
            }
        });
    });
})();
