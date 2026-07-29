import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import { createDestinationIcon } from './icons.js';
import { createDestinationMarker } from './destination-marker.js';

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
    }).setView([0, 0], 2);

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
    L.control.layers(
        {
            '🗺 Standard': standardLayer,
            '🛰 Satellite': satelliteLayer,
            '🏔 Relief': reliefLayer
        },
        null,
        {
            position: 'topright'
        }
    ).addTo(map);

    /*
     * Contrôle du zoom
     */
    L.control.zoom({
        position: 'topright'
    }).addTo(map);

    createDestinationMarker(
        map,
        latitude,
        longitude,
        mapElement.dataset.city,
        createDestinationIcon()
    );
}