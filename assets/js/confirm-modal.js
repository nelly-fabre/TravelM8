(() => {
    const modal = document.getElementById("confirm-modal");
    if (!modal) return;

    const message = modal.querySelector(".confirm-modal__message");
    const confirmBtn = modal.querySelector("[data-confirm]");
    const cancelBtn = modal.querySelector("[data-cancel]");
    let targetForm = null;

    document.querySelectorAll("[data-confirm-message]").forEach((button) => {
        button.addEventListener("click", (event) => {
            event.preventDefault();
            targetForm = button.closest("form");
            message.textContent = button.dataset.confirmMessage;
            modal.classList.add("is-open");
        });
    });

    cancelBtn.addEventListener("click", () => {
        modal.classList.remove("is-open");
        targetForm = null;
    });

    confirmBtn.addEventListener("click", () => {
        if (targetForm) targetForm.submit();
    });

    modal.addEventListener("click", (event) => {
        if (event.target === modal) modal.classList.remove("is-open");
    });
})();
