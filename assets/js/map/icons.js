import L from 'leaflet';
import exploreoMarker from '../../images/exploreo-marker.svg';

/*
* Icône Exploreo
*/
export function createDestinationIcon() {

    return L.icon({
        iconUrl: exploreoMarker,
        iconSize: [16, 22],
        iconAnchor: [8, 22],
        popupAnchor: [0, -20]
    });

}