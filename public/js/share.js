(() => {
    const button = document.getElementById("share-trip");
    if (!button) return;

    const { url, title } = button.dataset;

    button.addEventListener("click", async () => {
        if (navigator.share) {
            try {
                await navigator.share({ title, url });
            } catch (error) {
                // L'utilisateur a annulé : rien à faire
            }
            return;
        }

        try {
            await navigator.clipboard.writeText(url);
            button.title = "Lien copié !";
        } catch (error) {
            window.prompt("Copiez ce lien :", url);
        }
    });
})();
