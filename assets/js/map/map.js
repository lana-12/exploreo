import L from 'leaflet';
import 'leaflet/dist/leaflet.css';


export function initMap() {

    const mapElement = document.querySelector('#destination-map');

    if (!mapElement) {
        return;
    }


    const latitude = mapElement.dataset.latitude;
    const longitude = mapElement.dataset.longitude;


    const map = L.map('destination-map').setView(
        [latitude, longitude],
        13
    );


    L.tileLayer(
        'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution: '&copy; OpenStreetMap contributors'
        }
    ).addTo(map);


    L.marker([latitude, longitude])
        .addTo(map);
}