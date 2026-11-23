import L from 'leaflet';

// The map on a trip's page: the pickup, the drop-off and the line between them
document.addEventListener('alpine:init', () => {
    window.Alpine.data('tripMap', ({ tileUrl, attribution, from, to }) => {
        let map;

        return {
            init() {
                map = L.map(this.$refs.map);
                L.tileLayer(tileUrl, { attribution, maxZoom: 19 }).addTo(map);

                const route = L.featureGroup([
                    L.circleMarker([from.lat, from.lng], { radius: 11, color: '#141E2A', weight: 3, fillColor: '#34C89A', fillOpacity: 1 })
                        .bindTooltip(`Pickup: ${from.name}`, { permanent: true, direction: 'top', offset: [0, -10] }),
                    L.circleMarker([to.lat, to.lng], { radius: 11, color: '#34C89A', weight: 3, fillColor: '#141E2A', fillOpacity: 1 })
                        .bindTooltip(`Drop-off: ${to.name}`, { permanent: true, direction: 'top', offset: [0, -10] }),
                    L.polyline([[from.lat, from.lng], [to.lat, to.lng]], { color: '#141E2A', weight: 4, dashArray: '8 8' }),
                ]).addTo(map);

                map.fitBounds(route.getBounds(), { padding: [90, 90], maxZoom: 15 });
            },
        };
    });
});
