function initMap(reports) {
    const map = L.map('map').setView([-1.286389, 36.817223], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    reports.forEach(report => {
        const lat = parseFloat(report.latitude || -1.286389);
        const lon = parseFloat(report.longitude || 36.817223);
        const marker = L.circleMarker([lat, lon], {
            radius: 8,
            color: getColor(report.severity),
            fillColor: getColor(report.severity),
            fillOpacity: 0.8
        }).addTo(map);

        marker.bindPopup(`
            <strong>${report.title}</strong><br>
            ${report.incident_type}<br>
            ${report.neighborhood}<br>
            <small>${report.created_at}</small>
        `);
    });
}

function getColor(severity) {
    switch (severity) {
        case 'high': return '#dc2626';
        case 'medium': return '#f59e0b';
        default: return '#10b981';
    }
}

function pollNotifications() {
    const panel = document.getElementById('notificationPanel');
    if (!panel) return;

    const sample = [
        { title: 'Suspicious vehicle', area: 'Westlands', time: '2 mins ago' },
        { title: 'Street robbery', area: 'Kilimani', time: '7 mins ago' },
        { title: 'Community patrol active', area: 'Riverside', time: '12 mins ago' }
    ];

    panel.innerHTML = sample.map(item => `
        <div class="notify-item">
            <strong>${item.title}</strong>
            <div>${item.area} · ${item.time}</div>
        </div>
    `).join('');
}
