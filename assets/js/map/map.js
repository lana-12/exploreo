import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import exploreoMarker from '../../images/exploreo-marker.svg';

export function initMap() {
    const mapElement = document.querySelector('#destination-map');
    if (!mapElement) {
        return;
    }
    const latitude = parseFloat(mapElement.dataset.latitude);
    const longitude = parseFloat(mapElement.dataset.longitude);

    if (Number.isNaN(latitude) || Number.isNaN(longitude)) {
        return;
    }
    /*
     * Création de la carte
     */
    const map = L.map('destination-map', {
        zoomControl: false,
        minZoom: 5,
        maxZoom: 18
    })
        .setView([0, 0], 2);

    /*
     * Animation vers la destination
     */
    map.flyTo(
        [latitude, longitude],
        13,
        {
            duration: 2
        }
    );

    /*
     * Fonds de carte
     */
    const standardLayer = L.tileLayer(
        'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution: '&copy; OpenStreetMap contributors'
        }
    );
    const satelliteLayer = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            attribution: 'Tiles &copy; Esri'
        }
    );
    const reliefLayer = L.tileLayer(
        'https://tile.opentopomap.org/{z}/{x}/{y}.png',
        {
            attribution:
                'Map data &copy; OpenStreetMap contributors, SRTM | Map style &copy; OpenTopoMap'
        }
    );

    /*
     * Carte par défaut
     */
    standardLayer.addTo(map);

    /*
     * Sélecteur de fonds
     */
    const baseMaps = {
        "🗺 Standard": standardLayer,
        "🛰 Satellite": satelliteLayer,
        "🏔 Relief": reliefLayer
    };
    L.control.layers(
        baseMaps,
        null,
        {
            position: 'topright'
        }
    )
        .addTo(map);

    /*
     * Contrôle du zoom
     */
    L.control.zoom({
        position: 'topright'
    })
        .addTo(map);

    /*
     * Icône Exploreo
     */
    const exploreoIcon = L.icon({
        iconUrl: exploreoMarker,
        iconSize: [16, 22],
        iconAnchor: [8, 22],
        popupAnchor: [0, -20]    
    });

    /*
     * Marqueur destination
     */
    L.marker(
        [latitude, longitude],
        {
            icon: exploreoIcon
        }
    )
        .addTo(map)
        .bindPopup(
            `<strong>${mapElement.dataset.city}</strong>`
        )
        .openPopup();
    marker.on('click', () => {
        map.flyTo(
            [latitude, longitude],
            15,
            {
                duration: 1.5
            }
        );
    });
}