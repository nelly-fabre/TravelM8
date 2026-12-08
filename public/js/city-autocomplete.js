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

    const cityField = document.getElementById("city-name");
    const forecastLat = document.getElementById("lat");
    const forecastLon = document.getElementById("lon");

    const list = document.createElement("ul");
    list.className = "autocomplete-list";
    input.parentNode.appendChild(list);

    let timer = null;

    const clearList = () => {
        list.innerHTML = "";
    };

    input.addEventListener("input", () => {
        clearTimeout(timer);

        // If the user changes the input, we clear the hidden fields to avoid sending
        if (forecastLat) forecastLat.value = "";
        if (forecastLon) forecastLon.value = "";
        if (cityField) cityField.value = "";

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
                    if (cityField) cityField.value = city.name;
                    if (forecastLat) forecastLat.value = city.latitude;
                    if (forecastLon) forecastLon.value = city.longitude;
                    clearList();
                });
                list.appendChild(li);
            });
        }, 100);
    });

    document.addEventListener("click", (event) => {
        if (!input.parentNode.contains(event.target)) {
            clearList();
        }
    });

    input.addEventListener("keydown", (event) => {
        if (event.key !== "Enter") return;

        const firstSuggestion = list.querySelector("li");
        if (!firstSuggestion) return;

        event.preventDefault();
        firstSuggestion.click();

        // Submit the search directly if this input is inside a form that
        // should react to the selection (weather page)
        if (input.form && input.form.dataset.autoSubmit !== undefined) {
            input.form.requestSubmit();
        }
    });
})();
