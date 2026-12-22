import './bootstrap';
import Alpine from 'alpinejs';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: markerIcon2x,
    iconUrl: markerIcon,
    shadowUrl: markerShadow,
});

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('heroSlider', (slides) => ({
        slides: slides || [],
        current: 0,
        timer: null,
        init() {
            if (this.slides.length > 1) this.start();
        },
        start() {
            this.stop();
            this.timer = setInterval(() => this.next(), 5000);
        },
        stop() {
            if (this.timer) { clearInterval(this.timer); this.timer = null; }
        },
        go(index) {
            this.current = index;
            this.start();
        },
        next() {
            if (!this.slides.length) return;
            this.current = (this.current + 1) % this.slides.length;
        },
        prev() {
            if (!this.slides.length) return;
            this.current = (this.current - 1 + this.slides.length) % this.slides.length;
        },
    }));

    Alpine.data('mobileNav', () => ({
        open: false,
        toggle() { this.open = !this.open; },
        close() { this.open = false; },
    }));
});

Alpine.start();

function initShipTracking() {
    const el = document.getElementById('ship-map');
    if (!el) return;

    let payload = { ships: [], selected: null };
    try {
        payload = JSON.parse(el.dataset.ships || '{}');
    } catch (e) {
        console.error('Data peta tidak valid', e);
    }
    const ships = Array.isArray(payload.ships) ? payload.ships : [];
    const selectedSlug = payload.selected || (ships[0] ? ships[0].slug : null);

    const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> kontributor',
    });
    const satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: 'Citra &copy; Esri, Maxar, Earthstar Geographics',
    });
    const seamap = L.tileLayer('https://tiles.openseamap.org/seamark/{z}/{x}/{y}.png', {
        maxZoom: 18,
        opacity: 0.9,
        attribution: 'Peta laut &copy; <a href="https://www.openseamap.org">OpenSeaMap</a> kontributor',
    });

    const map = L.map(el, {
        layers: [osm],
        zoomControl: true,
    });

    const baseLayers = {
        'Peta Jalan': osm,
        'Satelit': satellite,
    };
    const overlays = {
        'Peta Laut (OpenSeaMap)': seamap,
    };
    L.control.layers(baseLayers, overlays, { position: 'topright' }).addTo(map);
    seamap.addTo(map);
    L.control.scale({ metric: true, imperial: false, position: 'bottomleft' }).addTo(map);

    // Fullscreen control
    const FullscreenControl = L.Control.extend({
        options: { position: 'topleft' },
        onAdd: function () {
            const container = L.DomUtil.create('div', 'leaflet-bar leaflet-control');
            const btn = L.DomUtil.create('a', '', container);
            btn.href = '#';
            btn.title = 'Layar penuh';
            btn.setAttribute('role', 'button');
            btn.setAttribute('aria-label', 'Layar penuh');
            btn.innerHTML = '<span style="font-size:16px;line-height:26px;display:block;">⛶</span>';
            L.DomEvent.disableClickPropagation(container);
            L.DomEvent.on(btn, 'click', (e) => {
                L.DomEvent.preventDefault(e);
                const wrap = document.getElementById('map-wrap');
                if (!document.fullscreenElement) {
                    (wrap.requestFullscreen || wrap.webkitRequestFullscreen || (() => {})).call(wrap);
                } else {
                    (document.exitFullscreen || document.webkitExitFullscreen || (() => {})).call(document);
                }
            });
            document.addEventListener('fullscreenchange', () => {
                setTimeout(() => map.invalidateSize(), 200);
            });
            return container;
        },
    });
    map.addControl(new FullscreenControl());

    const markers = {};
    const bounds = [];

    ships.forEach((ship) => {
        const pos = ship.position;
        if (!pos) return;
        const latlng = [pos.latitude, pos.longitude];
        bounds.push(latlng);

        if (Array.isArray(ship.planned_route) && ship.planned_route.length > 1) {
            L.polyline(ship.planned_route, {
                color: '#64827F',
                weight: 2,
                opacity: 0.7,
                dashArray: '8 8',
            }).addTo(map).bindTooltip('Rencana rute ' + ship.name, { sticky: true });
        }
        if (Array.isArray(ship.track) && ship.track.length > 1) {
            L.polyline(ship.track, {
                color: '#F97316',
                weight: 3,
                opacity: 0.9,
            }).addTo(map);
        }

        const rotation = typeof pos.heading === 'number' ? pos.heading : 0;
        const icon = L.divIcon({
            className: 'ship-marker-icon',
            html: `<div class="ship-marker-inner ${ship.slug === selectedSlug ? 'is-active' : ''}" style="transform: rotate(${rotation}deg)" title="${ship.name}">▲</div>`,
            iconSize: [36, 36],
            iconAnchor: [18, 18],
            popupAnchor: [0, -18],
        });

        const marker = L.marker(latlng, { icon }).addTo(map);
        const popupHtml = `
            <div style="min-width:220px">
                <div style="font-weight:700;color:#0B3B37;font-size:14px;margin-bottom:4px">${ship.name}</div>
                <div style="font-size:12px;color:#3B5956;margin-bottom:8px">${ship.code || ''}</div>
                <table style="font-size:12px;width:100%;border-collapse:collapse">
                    <tr><td style="padding:2px 8px 2px 0;color:#64827F">Kecepatan</td><td style="padding:2px 0;color:#0B3B37;font-weight:600">${pos.speed_knots} knot</td></tr>
                    <tr><td style="padding:2px 8px 2px 0;color:#64827F">Arah</td><td style="padding:2px 0;color:#0B3B37;font-weight:600">${pos.heading}&deg;</td></tr>
                    <tr><td style="padding:2px 8px 2px 0;color:#64827F">Posisi</td><td style="padding:2px 0;color:#0B3B37;font-weight:600">${pos.latitude.toFixed(4)}, ${pos.longitude.toFixed(4)}</td></tr>
                    <tr><td style="padding:2px 8px 2px 0;color:#64827F">Waktu</td><td style="padding:2px 0;color:#0B3B37;font-weight:600">${pos.recorded_at_label}</td></tr>
                </table>
            </div>`;
        marker.bindPopup(popupHtml);
        markers[ship.slug] = { marker, latlng, ship };
    });

    if (bounds.length > 1) {
        map.fitBounds(bounds, { padding: [40, 40] });
    } else if (bounds.length === 1) {
        map.setView(bounds[0], 8);
    } else {
        map.setView([-2.5, 118], 5);
    }

    function focusShip(slug, openPopup) {
        const entry = markers[slug];
        if (!entry) return;
        map.panTo(entry.latlng, { animate: true });
        if (openPopup) entry.marker.openPopup();
        document.querySelectorAll('[data-ship-focus]').forEach((btn) => {
            const active = btn.dataset.shipFocus === slug;
            btn.classList.toggle('ring-2', active);
            btn.classList.toggle('ring-sea-teal', active);
            btn.classList.toggle('bg-sea-soft/60', active);
        });
        const url = new URL(window.location.href);
        url.searchParams.set('kapal', slug);
        window.history.replaceState({}, '', url);
    }

    document.querySelectorAll('[data-ship-focus]').forEach((btn) => {
        btn.addEventListener('click', () => focusShip(btn.dataset.shipFocus, true));
    });

    if (selectedSlug && markers[selectedSlug]) {
        focusShip(selectedSlug, true);
    }

    // Expose for potential refresh simulation (data is static in this phase)
    window.__shipTrackingMap = { map, markers, focusShip };
}

document.addEventListener('DOMContentLoaded', initShipTracking);
