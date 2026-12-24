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

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function initShipTracking() {
    const el = document.getElementById('ship-map');
    if (!el) return;

    const latestUrl = el.dataset.latestUrl || '/api/ships/positions/latest';
    const statusEl = document.getElementById('tracking-updated');
    const countEl = document.getElementById('tracking-count');
    const listEl = document.getElementById('ship-list');
    let selectedSlug = el.dataset.selected || null;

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

    const map = L.map(el, { layers: [osm], zoomControl: true });
    L.control.layers({ 'Peta Jalan': osm, 'Satelit': satellite }, { 'Peta Laut (OpenSeaMap)': seamap }, { position: 'topright' }).addTo(map);
    seamap.addTo(map);
    L.control.scale({ metric: true, imperial: false, position: 'bottomleft' }).addTo(map);

    const FullscreenControl = L.Control.extend({
        options: { position: 'topleft' },
        onAdd: function () {
            const container = L.DomUtil.create('div', 'leaflet-bar leaflet-control');
            const btn = L.DomUtil.create('a', '', container);
            btn.href = '#';
            btn.title = 'Layar penuh';
            btn.setAttribute('role', 'button');
            btn.setAttribute('aria-label', 'Layar penuh');
            btn.innerHTML = '<span style="font-size:16px;line-height:26px;display:block;">&#10530;</span>';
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

    const overlays = L.layerGroup().addTo(map);
    const markers = {};
    let lastPayload = null;

    function focusShip(slug, openPopup) {
        const entry = markers[slug];
        if (!entry) return;
        selectedSlug = slug;
        map.panTo(entry.latlng, { animate: true });
        if (openPopup) entry.marker.openPopup();

        document.querySelectorAll('[data-ship-focus]').forEach((btn) => {
            const active = btn.dataset.shipFocus === slug;
            btn.classList.toggle('ring-2', active);
            btn.classList.toggle('ring-sea-teal', active);
            btn.classList.toggle('bg-sea-soft/60', active);
        });
        Object.entries(markers).forEach(([key, item]) => {
            item.inner.classList.toggle('is-active', key === slug);
            item.inner.style.transform = `rotate(${item.heading}deg)`;
        });

        const url = new URL(window.location.href);
        url.searchParams.set('kapal', slug);
        window.history.replaceState({}, '', url);
    }

    function renderList(ships) {
        if (!listEl) return;
        listEl.replaceChildren();

        if (!ships.length) {
            const empty = document.createElement('p');
            empty.className = 'text-sm text-on-surface-variant';
            empty.textContent = 'Belum ada posisi kapal yang tercatat.';
            listEl.appendChild(empty);
            return;
        }

        ships.forEach((ship) => {
            const pos = ship.position;
            const button = document.createElement('button');
            button.type = 'button';
            button.dataset.shipFocus = ship.slug;
            button.className = 'w-full text-left rounded-2xl border border-outline-variant/60 p-4 hover:bg-surface-low transition-colors bg-surface-lowest';

            const head = document.createElement('div');
            head.className = 'flex items-start justify-between gap-3';

            const info = document.createElement('div');
            info.className = 'min-w-0';
            const name = document.createElement('p');
            name.className = 'font-semibold text-dark-teal leading-snug';
            name.textContent = ship.name;
            const code = document.createElement('p');
            code.className = 'text-xs text-outline font-mono tabular-nums mt-0.5';
            code.textContent = ship.code || '';
            info.append(name, code);

            const moving = pos.speed_knots > 0;
            const badge = document.createElement('span');
            badge.className = 'chip ' + (moving ? 'bg-success-container text-on-success-container' : 'bg-surface-container text-on-surface-variant');
            const dot = document.createElement('span');
            dot.className = 'w-1.5 h-1.5 rounded-full bg-current' + (moving ? ' animate-pulse' : '');
            dot.setAttribute('aria-hidden', 'true');
            badge.append(dot, document.createTextNode(moving ? 'Bergerak' : 'Sandar'));
            head.append(info, badge);

            const grid = document.createElement('div');
            grid.className = 'mt-3 grid grid-cols-2 gap-2 text-xs';
            const items = [
                ['Kecepatan', `${Number(pos.speed_knots).toFixed(1)} knot`],
                ['Arah', `${pos.heading}°`],
                ['Pembaruan', pos.recorded_at_label || pos.recorded_at || '-'],
            ];
            items.forEach(([label, value], index) => {
                const cell = document.createElement('div');
                if (index === 2) cell.className = 'col-span-2';
                const labelEl = document.createElement('p');
                labelEl.className = 'text-outline';
                labelEl.textContent = label;
                const valueEl = document.createElement('p');
                valueEl.className = 'font-medium text-dark-teal tabular-nums';
                valueEl.textContent = value;
                cell.append(labelEl, valueEl);
                grid.appendChild(cell);
            });

            button.append(head, grid);
            listEl.appendChild(button);
        });
    }

    function render(payload) {
        overlays.clearLayers();
        Object.keys(markers).forEach((key) => delete markers[key]);
        lastPayload = payload;

        const ships = Array.isArray(payload.ships) ? payload.ships : [];
        if (Array.isArray(payload.selected) === false && typeof payload.selected === 'string') {
            selectedSlug = payload.selected;
        }
        const bounds = [];

        ships.forEach((ship) => {
            const pos = ship.position;
            if (!pos) return;
            const latlng = [Number(pos.latitude), Number(pos.longitude)];
            bounds.push(latlng);

            if (Array.isArray(ship.planned_route) && ship.planned_route.length > 1) {
                L.polyline(ship.planned_route, {
                    color: '#64827F',
                    weight: 2,
                    opacity: 0.7,
                    dashArray: '8 8',
                }).addTo(overlays).bindTooltip('Rencana rute ' + ship.name, { sticky: true });
            }
            if (Array.isArray(ship.track) && ship.track.length > 1) {
                L.polyline(ship.track, { color: '#F97316', weight: 3, opacity: 0.9 }).addTo(overlays);
            }

            const heading = Number(pos.heading) || 0;
            const inner = document.createElement('div');
            inner.className = 'ship-marker-inner' + (ship.slug === selectedSlug ? ' is-active' : '');
            inner.style.transform = `rotate(${heading}deg)`;
            inner.textContent = '➤';
            const icon = L.divIcon({
                className: 'ship-marker-icon',
                html: inner.outerHTML,
                iconSize: [36, 36],
                iconAnchor: [18, 18],
                popupAnchor: [0, -18],
            });

            const marker = L.marker(latlng, { icon }).addTo(overlays);
            const popupHtml = `
                <div style="min-width:220px">
                    <div style="font-weight:700;color:#0B3B37;font-size:14px;margin-bottom:4px">${escapeHtml(ship.name)}</div>
                    <div style="font-size:12px;color:#3B5956;margin-bottom:8px">${escapeHtml(ship.code || '')}</div>
                    <table style="font-size:12px;width:100%;border-collapse:collapse">
                        <tr><td style="padding:2px 8px 2px 0;color:#64827F">Kecepatan</td><td style="padding:2px 0;color:#0B3B37;font-weight:600">${Number(pos.speed_knots).toFixed(1)} knot</td></tr>
                        <tr><td style="padding:2px 8px 2px 0;color:#64827F">Arah</td><td style="padding:2px 0;color:#0B3B37;font-weight:600">${heading}&deg;</td></tr>
                        <tr><td style="padding:2px 8px 2px 0;color:#64827F">Posisi</td><td style="padding:2px 0;color:#0B3B37;font-weight:600">${Number(pos.latitude).toFixed(4)}, ${Number(pos.longitude).toFixed(4)}</td></tr>
                        <tr><td style="padding:2px 8px 2px 0;color:#64827F">Waktu</td><td style="padding:2px 0;color:#0B3B37;font-weight:600">${escapeHtml(pos.recorded_at_label || pos.recorded_at || '-')}</td></tr>
                    </table>
                </div>`;
            marker.bindPopup(popupHtml);
            markers[ship.slug] = { marker, inner, latlng, heading, ship };
        });

        if (countEl) countEl.textContent = `${ships.length} kapal`;
        renderList(ships);

        if (bounds.length > 1) {
            map.fitBounds(bounds, { padding: [40, 40] });
        } else if (bounds.length === 1) {
            map.setView(bounds[0], 8);
        }

        const slugs = ships.map((ship) => ship.slug);
        if (!selectedSlug || !slugs.includes(selectedSlug)) {
            selectedSlug = typeof payload.selected === 'string' ? payload.selected : (slugs[0] || null);
        }
        if (selectedSlug && markers[selectedSlug]) {
            focusShip(selectedSlug, false);
        }
    }

    async function loadPositions() {
        try {
            const response = await fetch(latestUrl, {
                headers: { Accept: 'application/json' },
                cache: 'no-store',
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const payload = await response.json();
            render(payload);
            if (statusEl) statusEl.textContent = 'Pembaruan terakhir: ' + new Date().toLocaleTimeString('id-ID');
        } catch (error) {
            console.error('Gagal memuat posisi kapal', error);
            if (statusEl) statusEl.textContent = 'Gagal memuat posisi; mencoba lagi dalam 10 detik';
        }
    }

    if (listEl) {
        listEl.addEventListener('click', (event) => {
            const button = event.target.closest('[data-ship-focus]');
            if (button) focusShip(button.dataset.shipFocus, true);
        });
    }

    loadPositions();
    setInterval(loadPositions, 10000);

    window.__shipTrackingMap = { map, markers, focusShip, loadPositions, getPayload: () => lastPayload };
}

document.addEventListener('DOMContentLoaded', initShipTracking);
