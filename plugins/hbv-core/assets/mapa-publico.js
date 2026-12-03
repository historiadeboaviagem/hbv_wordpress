/**
 * Mapa de leitura da página pública: mostra ponto, trajeto ou área, sem edição.
 *
 * @package hbv-core
 */
(function () {
	if (typeof L === 'undefined') {
		return;
	}

	var nodes = document.querySelectorAll('.hbv-mapa-publico__mapa[data-geojson]');
	Array.prototype.forEach.call(nodes, function (el) {
		var geo;
		try { geo = JSON.parse(el.getAttribute('data-geojson')); } catch (e) { return; }
		if (!geo) {
			return;
		}

		var mapa = L.map(el, { scrollWheelZoom: false });
		L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
			maxZoom: 19,
			attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
		}).addTo(mapa);

		// Marcador em SVG embutido, para não depender de imagens externas.
		var icone = L.divIcon({
			className: '',
			html: '<svg width="26" height="26" viewBox="0 0 26 26"><circle cx="13" cy="13" r="10" fill="#b5462b" stroke="#fff" stroke-width="3"/></svg>',
			iconSize: [26, 26],
			iconAnchor: [13, 13]
		});

		var camada = L.geoJSON(geo, {
			pointToLayer: function (f, ll) { return L.marker(ll, { icon: icone, keyboard: false }); },
			style: { color: '#b5462b', weight: 4, fillOpacity: 0.15 }
		}).addTo(mapa);

		var limites = camada.getBounds();
		if (limites.isValid()) {
			mapa.fitBounds(limites, { maxZoom: 16, padding: [20, 20] });
		}
	});
})();
