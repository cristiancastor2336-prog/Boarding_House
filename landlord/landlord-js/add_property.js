let propertyMap;
let propertyMarker;
let selectedLat = 11.0525;
let selectedLng = 122.4750;

function initPropertyMap() {
    propertyMap = L.map('propertyMap').setView([selectedLat, selectedLng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(propertyMap);

    const customIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    });

    propertyMarker = L.marker([selectedLat, selectedLng], {
        draggable: true,
        icon: customIcon
    }).addTo(propertyMap);

    propertyMarker.on('dragend', function (e) {
        const position = propertyMarker.getLatLng();
        updateCoordinates(position.lat, position.lng);
    });

    propertyMap.on('click', function (e) {
        propertyMarker.setLatLng(e.latlng);
        updateCoordinates(e.latlng.lat, e.latlng.lng);
    });

    const bounds = L.latLngBounds(
        L.latLng(10.9, 122.3),
        L.latLng(11.2, 122.65)
    );

    propertyMap.setMaxBounds(bounds);
    propertyMap.setMinZoom(12);
    propertyMap.setMaxZoom(18);

    propertyMap.on('drag', function () {
        propertyMap.panInsideBounds(bounds, {
            animate: false
        });
    });
}

function updateCoordinates(lat, lng) {
    selectedLat = lat;
    selectedLng = lng;
    document.getElementById('latitudeDisplay').textContent = lat.toFixed(6);
    document.getElementById('longitudeDisplay').textContent = lng.toFixed(6);

    // Update hidden form fields
    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;
}

document.addEventListener('DOMContentLoaded', function () {
    initPropertyMap();
});