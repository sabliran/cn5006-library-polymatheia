/**
 * Leaflet map initialisation.
 * Reads the library position from the data-* attributes of #library-map
 * (filled by PHP from config.php) and drops a marker with a popup.
 * Requires Leaflet (loaded from the unpkg CDN in footer.php).
 */
(function () {
    'use strict';

    /**
     * Builds the map inside the given element.
     * @param {HTMLElement} el Element with data-lat, data-lng, data-title, data-address.
     */
    function initLibraryMap(el) {
        var lat = parseFloat(el.dataset.lat);
        var lng = parseFloat(el.dataset.lng);

        var map = L.map(el, { scrollWheelZoom: false }).setView([lat, lng], 17);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        var popup = document.createElement('div');
        var title = document.createElement('strong');
        title.textContent = el.dataset.title;
        popup.appendChild(title);
        popup.appendChild(document.createElement('br'));
        popup.appendChild(document.createTextNode(el.dataset.address));

        L.marker([lat, lng]).addTo(map).bindPopup(popup).openPopup();

        // Enable wheel zoom only after the user clicks the map,
        // so scrolling the page on mobile/desktop is not hijacked.
        map.on('click', function () { map.scrollWheelZoom.enable(); });
    }

    var el = document.getElementById('library-map');
    if (el && window.L) {
        initLibraryMap(el);
    } else if (el) {
        el.textContent = 'Ο χάρτης δεν φόρτωσε. Ελέγξτε τη σύνδεσή σας στο internet.';
    }
})();
