const map = L.map('leaflet_map'); // setView([ lat, lng ], zoomLevel)
let theMarker = null;
const lat = $('#latitude');
const lng = $('#longitude');
theMarker = L.marker([lat.val(), lng.val()]).addTo(map).bindPopup("<b>You are here</b>");
map.panTo(new L.LatLng(lat.val(), lng.val()));
function setLatLng() {
    if (lat.val() && lng.val()) {
        if (theMarker) {
            map.removeLayer(theMarker);
            theMarker = null;
        }
        theMarker = L.marker([lat.val(), lng.val()]).addTo(map).bindPopup("<b>You are here</b>");
        map.panTo(new L.LatLng(lat.val(), lng.val()));
    }
}

map.setView([11.569170912253048, 104.9077606201172], 12); //Website for tileLayer https://leaflet-extras.github.io/leaflet-providers/preview/
L.tileLayer('https://{s}.tile.openstreetmap.fr/hot/{z}/{x}/{y}.png', {
    maxZoom: 16,
    minZoom: 2,
    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>, Tiles courtesy of <a href="http://hot.openstreetmap.org/" target="_blank">Humanitarian OpenStreetMap Team</a>'
}).addTo(map);
var southWest = L.latLng(85, -180);
var northEast = L.latLng(-85, 180);
var bounds = L.latLngBounds(southWest, northEast);
map.setMaxBounds(bounds);

map.on('click', function (e) {
    lat.val(e.latlng.lat);
    lng.val(e.latlng.lng);
    setLatLng();
});