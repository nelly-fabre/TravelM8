(() => {
    const input = document.querySelector(".city-autocomplete");
    if (!input) return;

    const endpoint = input.dataset.endpoint;
    if (!endpoint) return;

    const countryField = document.querySelector(
        'input[name="step[locationCountry]"]',
    );
    const latField = document.querySelector(
        'input[name="step[locationLatitude]"]',
    );
    const lngField = document.querySelector(
        'input[name="step[locationLongitude]"]',
    );

    const list = document.createElement("ul");
    list.className = "autocomplete-list";
    input.parentNode.appendChild(list);

    let timer = null;

    const clearList = () => {
        list.innerHTML = "";
    };

    input.addEventListener("input", () => {
        clearTimeout(timer);
        const query = input.value.trim();

        if (query.length < 2) {
            clearList();
            return;
        }

        timer = setTimeout(async () => {
            const response = await fetch(
                `${endpoint}?q=${encodeURIComponent(query)}`,
            );
            if (!response.ok) return;

            const cities = await response.json();
            clearList();

            cities.forEach((city) => {
                const li = document.createElement("li");
                li.textContent = city.label;
                li.addEventListener("click", () => {
                    input.value = city.name;
                    if (countryField) countryField.value = city.country;
                    if (latField) latField.value = city.latitude;
                    if (lngField) lngField.value = city.longitude;
                    clearList();
                });
                list.appendChild(li);
            });
        }, 300);
    });

    document.addEventListener("click", (event) => {
        if (!input.parentNode.contains(event.target)) {
            clearList();
        }
    });
})();
