<template>
    <div id="container">
        <div id="mapContainer"></div>
        <br/>
        <div class="form-group row">
            <div class="col-md-6">
                <input class="form-control"
                    placeholder="Latitude"
                    name="lat"
                    v-model="coords.lat"
                    id="lat"/>
            </div>
            <div class="col-md-6">
                <input class="form-control"
                    placeholder="Longitude"
                    v-model="coords.lng"
                    name="lng"
                    id="lng"/>
            </div>
        </div>
    </div>
</template>

<script>
import "leaflet/dist/leaflet.css";
import L from "leaflet";

export default {
    name: 'Map',
    data: function() {
        return {
            mapView: '',
            coords: {
                lat: this.$parent.data.latitude ? this.$parent.data.latitude : (this.initView ? this.initView.lat : 11.5760445), //Wat Phnom,
                lng: this.$parent.data.longitude ? this.$parent.data.longitude : (this.initView ? this.initView.lng : 104.9208572), //Wat Phnom
            }
        }
    },
    props: {
        popupTitle: '',
        initView: Object
    },
    mounted() {
        this.initMap();
    },
    methods: {
        initMap() {
            this.mapView = L.map("mapContainer");

            this.setupLeafletMap(this.mapView);

            this.$emit('input', this.coords)
        },

        setupLeafletMap: function (mapView) {
           this.setMapView(mapView)
           let mapLink = '<a href="http://openstreetmap.org">OpenStreetMap</a>';
            L.tileLayer(
                'http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; ' + mapLink + ' Contributors',
                maxZoom: 18,
            }).addTo(mapView);
        },

        setMapView(map) {
            map.setView([this.coords.lat, this.coords.lng], 13)

            this.setMarker(map)
        },

        setMarker(map) {
            var _this = this
            var mapIcon = L.icon({
                iconUrl: '/img/marker-icon.png',
                iconSize: [30, 65],
            });
            let title = this.popupTitle ? this.popupTitle : 'Popup title'
            var marker = L.marker([this.coords.lat, this.coords.lng],
                {
                    icon: mapIcon,
                    draggable: 'true'
                }
            );
            map.removeLayer(marker)

            marker.addTo(map)
                .bindPopup('<strong>'+ title +'</strong>')
                .openPopup();

            marker.on('dragend', function(e) {
                let coords = e.target
                _this.coords.lat = coords.getLatLng().lat
                _this.coords.lng = coords.getLatLng().lng

                _this.$emit('input', _this.coords)
            })
        },
    },
    watch: {
        'coords.lat': function() {
            this.setMapView(this.mapView)
        },
        'coords.lng': function() {
            this.setMapView(this.mapView)
        },
    }
}

</script>
<style scoped>
#mapContainer {
    width: 80vw;
    height: 600px;
}
</style>