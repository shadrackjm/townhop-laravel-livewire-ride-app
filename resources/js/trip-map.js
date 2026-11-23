import L from 'leaflet';

const carIcon = L.divIcon({
    className: '',
    iconSize: [36, 36],
    iconAnchor: [18, 18],
    html: `<div style="width:36px;height:36px;border-radius:50%;background:#141E2A;border:3px solid #34C89A;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(0,0,0,.35)">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="#34C89A"><path d="M5 11l1.5-4.5A2 2 0 0 1 8.4 5h7.2a2 2 0 0 1 1.9 1.5L19 11v6a1 1 0 0 1-1 1h-1a1 1 0 0 1-1-1v-1H8v1a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-6Zm2.2-1h9.6l-1.1-3.2a.5.5 0 0 0-.5-.3H8.8a.5.5 0 0 0-.5.3L7.2 10ZM7.5 14a1.25 1.25 0 1 0 0-2.5 1.25 1.25 0 0 0 0 2.5Zm9 0a1.25 1.25 0 1 0 0-2.5 1.25 1.25 0 0 0 0 2.5Z"/></svg>
    </div>`,
});

// The map on a trip's page: the pickup, the drop-off, the line between them, and the driver's car
document.addEventListener('alpine:init', () => {
    window.Alpine.data('tripMap', ({ tileUrl, attribution, tripId, from, to, car }) => {
        let map;
        let carMarker;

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

                if (car) this.moveCar(car.lat, car.lng);

                // positions come many times a minute: listen with Echo right here in the browser,
                // instead of asking Livewire to render the whole page again each time
                window.Echo.private(`trips.${tripId}`).listen('DriverMoved', (e) => this.moveCar(e.lat, e.lng));
            },

            moveCar(lat, lng) {
                if (!carMarker) {
                    carMarker = L.marker([lat, lng], { icon: carIcon, zIndexOffset: 1000 }).addTo(map);
                    return;
                }

                // glide from the old position to the new one in 0.9 seconds
                const start = carMarker.getLatLng();
                const began = performance.now();
                const step = (now) => {
                    const t = Math.min(1, (now - began) / 900);
                    carMarker.setLatLng([start.lat + (lat - start.lat) * t, start.lng + (lng - start.lng) * t]);
                    if (t < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            },

            // wire:navigate keeps the page alive: stop listening when we leave it
            destroy() {
                window.Echo.leave(`trips.${tripId}`);
            },
        };
    });
});
