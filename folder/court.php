<?php
declare(strict_types=1);

$maxCourts = 50;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Twin Cities Basketball Courts</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        body { margin: 0; font: 16px system-ui, sans-serif; background: #f5f5f2; }
        header { padding: 18px; color: white; background: #182b1e; }
        h1 { margin: 0 0 5px; }
        .notice { margin: 14px 16px; padding: 12px; background: #fff5dd; border-left: 4px solid #d88a14; }
        .controls { display: flex; flex-wrap: wrap; gap: 12px; padding: 0 16px 14px; }
        .controls input[type="search"] { flex: 1 1 240px; padding: 10px; }
        #status { padding: 0 16px 12px; }
        main { display: grid; grid-template-columns: minmax(280px, .9fr) minmax(0, 1.3fr); gap: 14px; padding: 0 16px 16px; }
        #list { display: flex; flex-direction: column; gap: 9px; max-height: 72vh; overflow: auto; }
        .court, .empty { padding: 12px; border: 1px solid #d5d5d0; border-radius: 9px; background: white; }
        .court h2 { margin: 0 0 4px; font-size: 1.05rem; }
        .tag { display: inline-block; margin: 6px 5px 0 0; padding: 2px 7px; border-radius: 5px; background: #e9eee8; font-size: .83rem; }
        .warn { background: #fff0cf; }
        #map { min-height: 480px; border: 1px solid #d5d5d0; border-radius: 9px; }
        footer { padding: 0 16px 20px; color: #555; }
        @media (max-width: 760px) {
            main { grid-template-columns: 1fr; }
            #list { max-height: 45vh; }
            #map { min-height: 55vh; }
        }
    </style>
</head>
<body>
<header>
    <h1>Twin Cities Basketball Courts</h1>
    <div>Indoor and outdoor courts in Minneapolis and Saint Paul</div>
</header>

<p class="notice">
    <strong>Verify before visiting:</strong> Listings come from OpenStreetMap.
    This does not confirm availability, free entry, or public access.
</p>

<div class="controls">
    <input id="search" type="search" placeholder="Search court or city">
    <label><input id="outdoor" type="checkbox" checked> Outdoor</label>
    <label><input id="indoor" type="checkbox" checked> Indoor</label>
</div>

<div id="status">Loading court candidates...</div>
<main>
    <section id="list"></section>
    <div id="map"></div>
</main>
<footer>Map data © OpenStreetMap contributors.</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(() => {
    const maxCourts = <?= json_encode($maxCourts) ?>;
    const query =
        '[out:json][timeout:35];' +
        'area["name"="Minneapolis"]["boundary"="administrative"]["admin_level"="8"]->.mpls;' +
        'area["name"="Saint Paul"]["boundary"="administrative"]["admin_level"="8"]->.stp;' +
        '(nwr["sport"~"basketball",i](area.mpls);nwr["sport"~"basketball",i](area.stp););' +
        'out center tags;';

    const status = document.getElementById('status');
    const list = document.getElementById('list');
    const map = L.map('map').setView([44.963, -93.2], 11);
    const markers = L.featureGroup().addTo(map);
    let courts = [];

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;',
            '"': '&quot;', "'": '&#039;'
        })[char]);
    }

    function getPosition(item) {
        if (typeof item.lat === 'number' && typeof item.lon === 'number') {
            return [item.lat, item.lon];
        }
        if (item.center) return [item.center.lat, item.center.lon];
        return null;
    }

    function getType(tags) {
        const indoor = (tags.indoor || '').toLowerCase();
        const leisure = (tags.leisure || '').toLowerCase();
        const building = (tags.building || '').toLowerCase();

        if (indoor === 'yes' ||
            ['sports_centre', 'sports_hall'].includes(leisure) ||
            ['sports_hall', 'sports_centre'].includes(building)) {
            return 'Indoor';
        }

        if (indoor === 'no' || leisure === 'pitch') return 'Outdoor';
        return null;
    }

    function getAccess(tags) {
        const access = (tags.access || '').toLowerCase();
        const fee = (tags.fee || '').toLowerCase();

        if (['private', 'no', 'customers', 'members'].includes(access) ||
            fee === 'yes') return null;

        if (fee === 'no' && ['public', 'yes', 'permissive'].includes(access)) {
            return { text: 'Public and no fee tagged', uncertain: false };
        }
        if (fee === 'no') {
            return { text: 'No fee tagged; public access not confirmed', uncertain: true };
        }
        if (['public', 'yes', 'permissive'].includes(access)) {
            return { text: 'Public access tagged; fee not confirmed', uncertain: true };
        }
        return { text: 'Access and fee not confirmed', uncertain: true };
    }

    function normalize(item) {
        const tags = item.tags || {};
        const position = getPosition(item);
        const type = getType(tags);
        const access = getAccess(tags);

        if (!position || !type || !access) return null;

        return {
            id: `${item.type}/${item.id}`,
            name: tags.name || `${type} basketball court`,
            city: tags['addr:city'] || tags['is_in:city'] || 'Minneapolis / Saint Paul',
            type,
            access,
            lat: position[0],
            lon: position[1]
        };
    }

    function visibleCourts() {
        const term = document.getElementById('search').value.trim().toLowerCase();

        return courts.filter(court => {
            const enabled = court.type === 'Outdoor'
                ? document.getElementById('outdoor').checked
                : document.getElementById('indoor').checked;

            return enabled &&
                `${court.name} ${court.city} ${court.type}`.toLowerCase().includes(term);
        });
    }

    function render() {
        const visible = visibleCourts();
        status.textContent = `${visible.length} of ${courts.length} court candidates shown.`;

        list.innerHTML = visible.length
            ? visible.map(court => `
                <article class="court">
                    <h2>${escapeHtml(court.name)}</h2>
                    <div>${escapeHtml(court.city)} · ${escapeHtml(court.type)}</div>
                    <span class="tag">${escapeHtml(court.type)}</span>
                    <span class="tag ${court.access.uncertain ? 'warn' : ''}">
                        ${escapeHtml(court.access.text)}
                    </span>
                    <div>
                        <a href="https://www.openstreetmap.org/${court.id}"
                           target="_blank" rel="noopener">View map record</a>
                    </div>
                </article>
            `).join('')
            : '<div class="empty">No courts match these filters.</div>';

        markers.clearLayers();

        visible.forEach(court => {
            const marker = L.circleMarker([court.lat, court.lon], {
                radius: 8,
                color: court.type === 'Indoor' ? '#6342a6' : '#167344',
                fillOpacity: 0.9
            });

            marker.bindPopup(
                `<strong>${escapeHtml(court.name)}</strong><br>` +
                `${escapeHtml(court.city)}<br>${escapeHtml(court.type)}<br>` +
                `${escapeHtml(court.access.text)}`
            );

            markers.addLayer(marker);
        });

        if (visible.length) {
            map.fitBounds(markers.getBounds().pad(0.08), { maxZoom: 14 });
        }
    }

    async function loadCourts() {
        try {
            const endpoint =
                'https://overpass-api.de/api/interpreter?data=' +
                encodeURIComponent(query);

            const response = await fetch(endpoint);
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const data = await response.json();
            const unique = new Map();

            (data.elements || []).forEach(item => {
                const court = normalize(item);
                if (court) unique.set(court.id, court);
            });

            courts = [...unique.values()]
                .sort((a, b) =>
                    Number(a.access.uncertain) - Number(b.access.uncertain)
                )
                .slice(0, maxCourts);

            if (!courts.length) {
                status.textContent = 'No matching court records were returned.';
                list.innerHTML = '<div class="empty">Map data may be incomplete.</div>';
                return;
            }

            render();
        } catch (error) {
            console.error(error);
            status.textContent = 'Could not load court data.';
            list.innerHTML =
                '<div class="empty">The OpenStreetMap service may be busy.</div>';
        }
    }

    document.getElementById('search').addEventListener('input', render);
    document.getElementById('outdoor').addEventListener('change', render);
    document.getElementById('indoor').addEventListener('change', render);

    loadCourts();
})();
</script>
</body>
</html>
