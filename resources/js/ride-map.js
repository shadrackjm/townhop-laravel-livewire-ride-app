import L from 'leaflet';

// The map on the rider's page. An Alpine component, because Leaflet is JavaScript that runs in the browser.
// The Leaflet map is kept in a plain variable, not in Alpine's data: Alpine would wrap it in a Proxy and slow it down.
document.addEventListener('alpine:init', () => {
    window.Alpine.data('rideMap', ({ tileUrl, attribution, places }) => {
        let map;

        return {
            init() {
                map = L.map(this.$refs.map).setView([41.8827, -87.6233], 13);

                // the tiles: the map pictures, from the URL in config/services.php, always with the attribution
                L.tileLayer(tileUrl, { attribution, maxZoom: 19 }).addTo(map);

                for (const place of places) {
                    L.circleMarker([place.lat, place.lng], {
                        radius: 6, color: '#141E2A', weight: 2, fillColor: '#34C89A', fillOpacity: 1,
                    }).bindTooltip(place.name).addTo(map);
                }
            },
        };
    });
});
