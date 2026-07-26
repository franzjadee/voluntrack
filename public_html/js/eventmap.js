export function initEventMap(mapId, events) {
    const map = L.map(mapId, {
        center: [14.6417, 120.4818],
        zoom: 11,
        maxZoom: 16,
        minZoom: 10,
        maxBounds: L.latLngBounds([14.36, 120.20], [14.95, 120.70]),
        maxBoundsViscosity: 1.0
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    events.forEach(event => {
        const marker = L.marker([event.latitude, event.longitude]).addTo(map);
        marker.bindPopup(`
            <b>${event.title}</b><br>
            ${event.location}<br>
            Date: ${new Date(event.start_date).toLocaleDateString()}${event.end_date ? ' - ' + new Date(event.end_date).toLocaleDateString() : ''}<br>
            Status: ${event.computed_status}
        `);
    });
}
