// Map location
const map = L.map('map').setView([37.9838, 23.7275], 14);

// Map tiles
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Library marker
L.marker([37.9838, 23.7275])
    .addTo(map)
    .bindPopup('Example Library Location');