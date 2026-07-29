import L from 'leaflet';

export function createDestinationMarker(map, latitude, longitude, city, icon
) {
    /*
     * Marqueur de destination
     */
    const marker = L.marker(
        [latitude, longitude],
        {
            icon: icon
        }
    );
    marker
        .addTo(map)
        .bindPopup(`<strong>${city}</strong>`)
        .openPopup();
    /*
     * Recentrage sur la destination lors d'un clic
     */
    marker.on('click', () => {

        map.flyTo([latitude, longitude],15,
            {
            duration: 1.5
            }
        );
    });
    return marker;
}