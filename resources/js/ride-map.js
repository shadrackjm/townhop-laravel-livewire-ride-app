import L from 'leaflet';

// The map on the rider's page. An Alpine component, because Leaflet is JavaScript that runs in the browser.
// The Leaflet map is kept in a plain variable, not in Alpine's data: Alpine would wrap it in a Proxy and slow it down.
document.addEventListener('alpine:init', () => {
    window.Alpine.data('rideMap', ({ tileUrl, attribution, places }) => {
        let map;
        let route;
        const place = (id) => places.find((p) => p.id === Number(id));

        return {
            init() {
                map = L.map(this.$refs.map).setView([41.8827, -87.6233], 13);

                // the tiles: the map pictures, from the URL in config/services.php, always with the attribution
                L.tileLayer(tileUrl, { attribution, maxZoom: 19 }).addTo(map);

                for (const p of places) {
                    L.circleMarker([p.lat, p.lng], {
                        radius: 6, color: '#141E2A', weight: 2, fillColor: '#34C89A', fillOpacity: 1,
                    }).bindTooltip(p.name).addTo(map);
                }

                // redraw the route whenever the booking form's pickup or drop-off changes
                this.$wire.$watch('form.pickup_place_id', () => this.drawRoute());
                this.$wire.$watch('form.dropoff_place_id', () => this.drawRoute());
            },

            drawRoute() {
                route?.remove();
                const from = place(this.$wire.form.pickup_place_id);
                const to = place(this.$wire.form.dropoff_place_id);
                const layers = [];

                if (from) {
                    layers.push(L.circleMarker([from.lat, from.lng], { radius: 11, color: '#141E2A', weight: 3, fillColor: '#34C89A', fillOpacity: 1 })
                        .bindTooltip(`Pickup: ${from.name}`, { permanent: true, direction: 'top', offset: [0, -10] }));
                }
                if (to) {
                    layers.push(L.circleMarker([to.lat, to.lng], { radius: 11, color: '#34C89A', weight: 3, fillColor: '#141E2A', fillOpacity: 1 })
                        .bindTooltip(`Drop-off: ${to.name}`, { permanent: true, direction: 'top', offset: [0, -10] }));
                }
                if (from && to) {
                    layers.push(L.polyline([[from.lat, from.lng], [to.lat, to.lng]], { color: '#141E2A', weight: 4, dashArray: '8 8' }));
                }

                route = L.featureGroup(layers).addTo(map);
                if (layers.length) map.fitBounds(route.getBounds(), { padding: [90, 90], maxZoom: 15 });
            },
        };
    });
});
