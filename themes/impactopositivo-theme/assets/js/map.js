(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    const mapEl = document.getElementById('ip-territorio-map');
    const dataEl = document.getElementById('ip-map-points-data');
    if (!mapEl || !dataEl || typeof L === 'undefined') return;

    let points = [];
    try {
      points = JSON.parse(dataEl.textContent || '[]');
    } catch (e) {
      return;
    }

    if (!Array.isArray(points) || points.length === 0) return;

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const first = points[0];
    const map = L.map('ip-territorio-map').setView([first.lat, first.lng], 8);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors',
      maxZoom: 18,
    }).addTo(map);

    const markers = [];

    points.forEach((p, idx) => {
      if (typeof p.lat !== 'number' || typeof p.lng !== 'number') return;

      const marker = L.circleMarker([p.lat, p.lng], {
        radius: 10,
        fillColor: p.color || '#158C9B',
        color: '#043850',
        weight: 2.5,
        opacity: 1,
        fillOpacity: 0.92,
      }).addTo(map);

      // Popup construido con nodos DOM seguros (sin concatenación HTML insegura)
      const wrap = document.createElement('div');
      wrap.style.fontFamily = 'Plus Jakarta Sans, sans-serif';
      wrap.style.color = '#043850';
      wrap.style.maxWidth = '240px';

      const title = document.createElement('strong');
      title.style.display = 'block';
      title.style.fontSize = '14px';
      title.style.marginBottom = '4px';
      title.textContent = p.titulo || '';
      wrap.appendChild(title);

      if (p.linea) {
        const line = document.createElement('div');
        line.style.fontSize = '12px';
        line.style.color = '#0E6B77';
        line.style.fontWeight = '600';
        line.textContent = p.linea;
        wrap.appendChild(line);
      }

      if (p.ubicacion) {
        const loc = document.createElement('div');
        loc.style.fontSize = '12px';
        loc.style.margin = '4px 0';
        loc.textContent = p.ubicacion;
        wrap.appendChild(loc);
      }

      if (p.url) {
        const fallbackLabel = (typeof IP_CONFIG !== 'undefined' && IP_CONFIG.strings && IP_CONFIG.strings.mapProjectLink) || 'Ver ficha del proyecto';
        const link = document.createElement('a');
        link.href = p.url;
        link.textContent = p.linkLabel || fallbackLabel;
        link.style.display = 'inline-block';
        link.style.marginTop = '6px';
        link.style.fontSize = '12.5px';
        link.style.fontWeight = '600';
        link.style.color = '#043850';
        link.style.textDecoration = 'underline';
        wrap.appendChild(link);
      }

      marker.bindPopup(wrap);
      if (idx === 0) marker.openPopup();
      markers.push(marker);
    });

    const buttons = document.querySelectorAll('.ip-map-item[data-point-index]');
    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const idx = Number(btn.dataset.pointIndex);
        const p = points[idx];
        const m = markers[idx];
        if (!p || !m) return;

        buttons.forEach((b) => b.setAttribute('aria-pressed', 'false'));
        btn.setAttribute('aria-pressed', 'true');

        if (reduceMotion) {
          map.setView([p.lat, p.lng], 12, { animate: false });
        } else {
          map.flyTo([p.lat, p.lng], 12, { duration: 0.9 });
        }
        m.openPopup();
      });
    });
  });
})();
