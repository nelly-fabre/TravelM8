(() => {
    const list = document.getElementById("checklist-list");
    const addForm = document.querySelector(".checklist-add");
    if (!list || !addForm) return;

    // Cocher / décocher (délégation : fonctionne aussi pour les nouveaux éléments)
    list.addEventListener("submit", async (event) => {
        const form = event.target.closest(".checklist-item__toggle");
        if (!form) return;

        event.preventDefault();

        const response = await fetch(form.action, {
            method: "POST",
            headers: { "X-Requested-With": "XMLHttpRequest" },
            body: new FormData(form),
        });
        if (!response.ok) return;

        const { done } = await response.json();
        const item = form.closest(".checklist-item");
        item.classList.toggle("checklist-item--done", done);
        form.querySelector(".checklist-item__check").textContent = done
            ? "✓"
            : "";
    });

    // Ajouter un élément
    addForm.addEventListener("submit", async (event) => {
        event.preventDefault();

        const response = await fetch(addForm.action, {
            method: "POST",
            headers: { "X-Requested-With": "XMLHttpRequest" },
            body: new FormData(addForm),
        });
        if (!response.ok) return;

        const item = await response.json();

        const li = document.createElement("li");
        li.className = "checklist-item";
        li.innerHTML = `
            <form method="post" action="${item.toggleUrl}" class="checklist-item__toggle">
                <input type="hidden" name="_token" value="${item.toggleToken}">
                <button type="submit" class="checklist-item__check" aria-label="Cocher"></button>
            </form>
            <span class="checklist-item__label"></span>
            <form method="post" action="${item.deleteUrl}" class="checklist-item__delete-form">
                <input type="hidden" name="_token" value="${item.deleteToken}">
                <button type="submit" class="checklist-item__delete" aria-label="Supprimer">✕</button>
            </form>`;
        li.querySelector(".checklist-item__label").textContent = item.label;

        list.appendChild(li);
        addForm.reset();
    });

    // Supprimer un élément
    list.addEventListener("submit", async (event) => {
        const form = event.target.closest(".checklist-item__delete-form");
        if (!form) return;

        event.preventDefault();

        const response = await fetch(form.action, {
            method: "POST",
            headers: { "X-Requested-With": "XMLHttpRequest" },
            body: new FormData(form),
        });
        if (!response.ok) return;

        form.closest(".checklist-item").remove();
    });
    s;
})();
