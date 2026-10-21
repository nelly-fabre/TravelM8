(() => {
    const input = document.querySelector(".city-autocomplete");
    const countryField = document.querySelector(
        'input[name="step[locationCountry]"]',
    );
    const endpoint = input?.dataset.endpoint;

    if (!input || !countryField || !endpoint) return;

    const list = document.createElement("ul");
    list.className = "autocomplete-list";
    input.parentNode.appendChild(list);

    let timer = null;

    input.addEventListener("input", () => {
        clearTimeout(timer);
        const query = input.value.trim();

        if (query.length < 2) {
            list.innerHTML = "";
            return;
        }

        timer = setTimeout(async () => {
            const response = await fetch(
                `${endpoint}?q=${encodeURIComponent(query)}`,
            );
            const cities = await response.json();

            list.innerHTML = "";
            cities.forEach((city) => {
                const li = document.createElement("li");
                li.textContent = city.label;
                li.addEventListener("click", () => {
                    input.value = city.name;
                    countryField.value = city.country;
                    list.innerHTML = "";
                });
                list.appendChild(li);
            });
        }, 300);
    });
})();
