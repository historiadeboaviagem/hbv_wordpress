/**
 * Mapa de leitura da página pública do lugar: mostra o ponto, sem edição.
 *
 * @package hbv-core
 */
(function () {
	if (typeof L === 'undefined') {
		return;
	}

	var nodes = document.querySelectorAll('.hbv-mapa-publico__mapa[data-lat][data-lng]');
	Array.prototype.forEach.call(nodes, function (el) {
		var lat = Number(String(el.getAttribute('data-lat')).replace(',', '.'));
		var lng = Number(String(el.getAttribute('data-lng')).replace(',', '.'));
		if (isNaN(lat) || isNaN(lng)) {
			return;
		}

		var mapa = L.map(el, { scrollWheelZoom: false }).setView([lat, lng], 16);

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
		L.marker([lat, lng], { icon: icone, keyboard: false }).addTo(mapa);
	});
})();
