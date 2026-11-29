<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Twin Cities Basketball Courts</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        :root { color-scheme: light; font: 16px system-ui, sans-serif; color: #202820; background: #f5f6f2; }
        * { box-sizing: border-box; }
        body { margin: 0; }
        header { padding: 20px max(18px, calc((100% - 1440px) / 2)); color: #fff; background: #182b1e; }
        h1 { margin: 0 0 5px; }
        header p { margin: 0; color: #e2e9e2; }
        .notice { margin: 16px auto; max-width: 1440px; padding: 12px 14px; background: #fff5dd; border-left: 4px solid #d88a14; }
        .controls { display: flex; flex-wrap: wrap; gap: 12px; max-width: 1440px; margin: auto; padding: 0 14px 14px; align-items: center; }
        .controls input[type="search"] { flex: 1 1 260px; min-width: 0; padding: 10px; }
        #status { max-width: 1440px; margin: auto; padding: 0 14px 12px; }
        main { display: grid; grid-template-columns: minmax(320px, .9fr) minmax(0, 1.3fr); gap: 14px; max-width: 1440px; margin: auto; padding: 0 14px 18px; }
        #list { display: flex; flex-direction: column; gap: 9px; max-height: 72vh; overflow: auto; }
        .court, .empty { padding: 13px; border: 1px solid #d5d9d2; border-radius: 9px; background: #fff; }
        .court h2 { margin: 0 0 4px; font-size: 1.08rem; }
        .meta { margin: 5px 0; color: #424a42; }
        .tag { display: inline-block; margin: 5px 5px 0 0; padding: 3px 8px; border-radius: 5px; background: #e9eee8; font-size: .84rem; }
        .warn { background: #fff0cf; }
        .details { margin: 9px 0; padding-left: 20px; }
        .details li { margin: 4px 0; overflow-wrap: anywhere; }
        a { color: #145c37; }
        #map { min-height: 480px; border: 1px solid #d5d9d2; border-radius: 9px; }
        footer { max-width: 1440px; margin: auto; padding: 0 14px 22px; color: #555; }
        @media (max-width: 760px) {
            .notice { margin: 14px; }
            main { grid-template-columns: 1fr; }
            #list { max-height: 48vh; }
            #map { min-height: 55vh; }
        }
    </style>
</head>
<body>
<header>
    <h1>Twin Cities Basketball Courts</h1>
    <p>Basketball court records in Minneapolis and Saint Paul</p>
</header>

<p class="notice">
    <strong>Check before visiting:</strong> Court details below are collected from OpenStreetMap and may be incomplete or out of date.
    Use the linked official city park directory to independently verify the location, hours, amenities, access, and availability.
    A city directory link is a verification aid, not confirmation that a specific court has been checked.
</p>

<div class="controls">
    <input id="search" type="search" placeholder="Search court, address, or city" aria-label="Search courts">
    <label><input id="outdoor" type="checkbox" checked> Outdoor</label>
    <label><input id="indoor" type="checkbox" checked> Indoor</label>
    <label><input id="unknown" type="checkbox" checked> Type not tagged</label>
</div>

<div id="status" role="status" aria-live="polite">Loading court records from OpenStreetMap…</div>
<main>
    <section id="list" aria-label="Basketball court listings"></section>
    <div id="map" aria-label="Map of basketball courts"></div>
</main>
<footer>
    Court details and coordinates © OpenStreetMap contributors. Map tiles © OpenStreetMap contributors.
    Hours and amenities are shown only when tagged in the map data. Always confirm details with the relevant city.
</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(() => {
    const query =
        '[out:json][timeout:35];' +
        'area["name"="Minneapolis"]["boundary"="administrative"]["admin_level"="8"]->.mpls;' +
        'area["name"="Saint Paul"]["boundary"="administrative"]["admin_level"="8"]->.stp;' +
        '(nwr["sport"~"basketball",i](area.mpls);nwr["sport"~"basketball",i](area.stp););' +
        'out center tags;';
    const citySources = {
        Minneapolis: {
            label: 'Minneapolis Parks park search',
            url: 'https://www.minneapolisparks.org/parks__destinations/parks__lakes/'
        },
        'Saint Paul': {
            label: 'Saint Paul Find a Park or Amenity',
            url: 'https://www.stpaul.gov/departments/parks-and-recreation/parks/find-park-or-amenity'
        }
    };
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
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[char]);
    }

    function positionOf(item) {
        if (typeof item.lat === 'number' && typeof item.lon === 'number') return [item.lat, item.lon];
        if (item.center && typeof item.center.lat === 'number' && typeof item.center.lon === 'number') {
            return [item.center.lat, item.center.lon];
        }
        return null;
    }

    function courtType(tags) {
        const indoor = (tags.indoor || '').toLowerCase();
        const leisure = (tags.leisure || '').toLowerCase();
        const building = (tags.building || '').toLowerCase();
        if (indoor === 'yes' || ['sports_centre', 'sports_hall'].includes(leisure) ||
            ['sports_hall', 'sports_centre'].includes(building)) return 'Indoor';
        if (indoor === 'no' || leisure === 'pitch') return 'Outdoor';
        return 'Type not tagged';
    }

    function addressFrom(tags, city) {
        if (tags['addr:full']) return tags['addr:full'];
        const street = [tags['addr:housenumber'], tags['addr:street']].filter(Boolean).join(' ');
        const locality = tags['addr:city'] || tags['is_in:city'] || city;
        return [street, tags['addr:unit'], locality, tags['addr:postcode']]
            .filter(Boolean).join(', ') || 'Street address not tagged';
    }

    function normalize(item) {
        const tags = item.tags || {};
        const position = positionOf(item);
        if (!position || !['node', 'way', 'relation'].includes(item.type)) return null;
        const city = tags['addr:city'] || tags['is_in:city'] || 'Minneapolis / Saint Paul';
        const address = addressFrom(tags, city);
        const amenityKeys = [
            ['lit', 'Lighting'], ['surface', 'Surface'], ['covered', 'Covered'],
            ['wheelchair', 'Wheelchair access'], ['toilets', 'Toilets'],
            ['drinking_water', 'Drinking water'], ['changing_rooms', 'Changing rooms'],
            ['bench', 'Benches'], ['fee', 'Fee'], ['access', 'Access']
        ];
        const amenities = amenityKeys
            .filter(([key]) => tags[key])
            .map(([key, label]) => `${label}: ${tags[key]}`);
        const source = citySources[city] || null;
        return {
            id: `${item.type}/${item.id}`,
            name: tags.name || tags['addr:place'] || 'Unnamed basketball court',
            city,
            address,
            type: courtType(tags),
            hours: tags.opening_hours || 'Hours not tagged',
            amenities,
            lat: position[0],
            lon: position[1],
            osmUrl: `https://www.openstreetmap.org/${item.type}/${item.id}`,
            cityUrl: source ? source.url : null,
            cityLabel: source ? source.label : 'City park directory'
        };
    }

    function visibleCourts() {
        const term = document.getElementById('search').value.trim().toLowerCase();
        return courts.filter(court => {
            const typeEnabled = court.type === 'Outdoor'
                ? document.getElementById('outdoor').checked
                : court.type === 'Indoor'
                    ? document.getElementById('indoor').checked
                    : document.getElementById('unknown').checked;
            return typeEnabled &&
                `${court.name} ${court.address} ${court.city} ${court.type}`.toLowerCase().includes(term);
        });
    }

    function render() {
        const visible = visibleCourts();
        status.textContent = `${visible.length} of ${courts.length} court records shown. Verify details with the city before visiting.`;
        list.innerHTML = visible.length ? visible.map(court => `
            <article class="court">
                <h2>${escapeHtml(court.name)}</h2>
                <div class="meta">${escapeHtml(court.address)}</div>
                <div class="meta">${escapeHtml(court.city)} · ${escapeHtml(court.type)}</div>
                <span class="tag">${escapeHtml(court.type)}</span>
                <span class="tag warn">City verification recommended</span>
                <ul class="details">
                    <li><strong>Coordinates:</strong> ${court.lat.toFixed(5)}, ${court.lon.toFixed(5)}</li>
                    <li><strong>Hours:</strong> ${escapeHtml(court.hours)}</li>
                    <li><strong>Amenities / tagged details:</strong> ${court.amenities.length ? escapeHtml(court.amenities.join('; ')) : 'No amenities tagged'}</li>
                </ul>
                <a href="${escapeHtml(court.osmUrl)}" target="_blank" rel="noopener noreferrer">View OpenStreetMap record</a>
                ${court.cityUrl ? ` · <a href="${escapeHtml(court.cityUrl)}" target="_blank" rel="noopener noreferrer">${escapeHtml(court.cityLabel)} (verify listing)</a>` : ''}
            </article>
        `).join('') : '<div class="empty">No court records match these filters, or no records were returned.</div>';

        markers.clearLayers();
        visible.forEach(court => {
            const marker = L.circleMarker([court.lat, court.lon], {
                radius: 8,
                color: court.type === 'Indoor' ? '#6342a6' : '#167344',
                fillOpacity: 0.9
            });
            marker.bindPopup(
                `<strong>${escapeHtml(court.name)}</strong><br>${escapeHtml(court.address)}<br>` +
                `${escapeHtml(court.city)} · ${escapeHtml(court.type)}<br>Hours: ${escapeHtml(court.hours)}`
            );
            markers.addLayer(marker);
        });
        if (visible.length) map.fitBounds(markers.getBounds().pad(0.08), { maxZoom: 14 });
    }

    async function loadCourts() {
        try {
            const endpoint = 'https://overpass-api.de/api/interpreter?data=' + encodeURIComponent(query);
            const response = await fetch(endpoint);
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const data = await response.json();
            const unique = new Map();
            (data.elements || []).forEach(item => {
                const court = normalize(item);
                if (court) unique.set(court.id, court);
            });
            courts = [...unique.values()].sort((a, b) => a.city.localeCompare(b.city) || a.name.localeCompare(b.name));
            if (!courts.length) {
                status.textContent = 'No basketball court records were returned. OpenStreetMap data may be incomplete.';
                list.innerHTML = '<div class="empty">Try again later or check the city park directories.</div>';
                return;
            }
            render();
        } catch (error) {
            console.error(error);
            status.textContent = 'Could not load OpenStreetMap court records.';
            list.innerHTML = '<div class="empty">The map data service may be busy. Please try again later.</div>';
        }
    }

    ['search', 'outdoor', 'indoor', 'unknown'].forEach(id => {
        document.getElementById(id).addEventListener(id === 'search' ? 'input' : 'change', render);
    });
    loadCourts();
})();
</script>
</body>
</html>
