<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sunquick Lanka | Logistics Control Panel</title>
    <link rel="stylesheet" href="style.css?v=2">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body>

    <div class="header-container">
        <h1>Sunquick Lanka Route Optimization System</h1>
        <p class="subtitle">Enterprise Field Job Scheduling Dashboard</p>
    </div>
    
    <div class="control-panel">
        <button id="optimizeBtn">Optimize System Routing</button>
        <span id="loading" class="spinner" style="display:none;">🤖 Processing spatial engine...</span>
        <div id="metricsArea" class="metrics-summary" style="display: none;">
            <div id="distBadge" class="metric-badge"></div>
            <div id="timeBadge" class="metric-badge"></div>
        </div>
    </div>

    <div class="container">
        <div id="routeOutput" class="route-box">
            <p class="placeholder-text">Awaiting route optimization payload initialization requests.</p>
        </div>
        <div id="map"></div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script>
        let mapInstance = null;
        let polylineLayer = null;

        document.getElementById('optimizeBtn').addEventListener('click', async () => {
            const button = document.getElementById('optimizeBtn');
            const loading = document.getElementById('loading');
            const routeOutput = document.getElementById('routeOutput');
            const metricsArea = document.getElementById('metricsArea');
            
            button.disabled = true;
            loading.style.display = 'inline-block';
            metricsArea.style.display = 'none';

            try {
                const response = await fetch('optimizer.php?nocache=' + Date.now());
                const rawText = await response.text();
                
                let data;
                try {
                    data = JSON.parse(rawText.trim());
                } catch(e) {
                    routeOutput.innerHTML = `<p class="error-text">❌ Data format mismatch. Check backend optimizer.php file structure.</p>`;
                    loading.style.display = 'none';
                    button.disabled = false;
                    return;
                }

                loading.style.display = 'none';
                button.disabled = false;

                if (data.status === 'error' || !data.route || data.route.length === 0) {
                    routeOutput.innerHTML = `<p class="error-text">❌ Engine Warning: ${data.message || 'No routing paths computed.'}</p>`;
                    return;
                }

                document.getElementById('distBadge').innerText = `📐 Distance: ${data.total_distance}`;
                document.getElementById('timeBadge').innerText = `⏱ ETA: ${data.total_duration}`;
                metricsArea.style.display = 'flex';

                let html = `<h2>Recommended Sequence</h2>`;
                html += `<div class="route-step" style="border-left-color: var(--success)">
                            <strong>🏠 Start Base:</strong> ${data.start_point.name}
                         </div>`;
                
                data.route.forEach((loc, index) => {
                    html += `<div class="route-step">
                                <strong>Stop #${index + 1}:</strong> ${loc.name || 'Job Task'} 
                                <span class="step-meta">📍 Lat/Lng: ${loc.latitude}, ${loc.longitude}</span>
                                <span class="step-meta" style="color: var(--accent)">🚗 + ${loc.leg_distance} KM (~${loc.leg_time} mins away)</span>
                             </div>`;
                });
                routeOutput.innerHTML = html;

                renderMapRoute(data.start_point, data.route);

            } catch (error) {
                loading.style.display = 'none';
                button.disabled = false;
                routeOutput.innerHTML = `<p class="error-text">❌ Unable to access backend optimization core routing API.</p>`;
            }
        });

        function renderMapRoute(start, route) {
            if (mapInstance !== null) { mapInstance.remove(); }

            mapInstance = L.map('map').setView([start.lat, start.lng], 11);
            
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(mapInstance);

            L.circleMarker([start.lat, start.lng], {
                color: '#dc3545', radius: 10, fillColor: '#dc3545', fillOpacity: 0.9
            }).addTo(mapInstance).bindPopup(`<b>${start.name}</b><br>Starting Distribution Base`).openPopup();

            let points = [[start.lat, start.lng]];

            route.forEach((loc, i) => {
                points.push([loc.latitude, loc.longitude]);
                L.marker([loc.latitude, loc.longitude])
                    .addTo(mapInstance)
                    .bindPopup(`<b>Stop #${i + 1}</b>: ${loc.name}`);
            });

            polylineLayer = L.polyline(points, {
                color: '#007bff', weight: 5, opacity: 0.85, lineJoin: 'round'
            }).addTo(mapInstance);

            mapInstance.fitBounds(polylineLayer.getBounds(), { padding: [50, 50] });
        }
    </script>
</body>
</html>