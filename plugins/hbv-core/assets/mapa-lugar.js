/**
 * Mapa da ficha de lugar: clique ou arraste para preencher latitude e longitude.
 *
 * @package hbv-core
 */
(function () {
	var el = document.getElementById('hbv_mapa_lugar');
	if (!el || typeof L === 'undefined') {
		return;
	}

	var campoLat = document.getElementById('hbv_field_latitude');
	var campoLng = document.getElementById('hbv_field_longitude');
	if (!campoLat || !campoLng) {
		return;
	}

	// Centro de Boa Viagem (Ceará) como ponto inicial quando o lugar ainda não tem coordenadas.
	var CENTRO_INICIAL = [-5.1234, -39.7345];
	var ZOOM_INICIAL = 10;
	var ZOOM_LUGAR = 14;

	function validarLat(texto) {
		var n = Number(String(texto).replace(',', '.'));
		return String(texto).trim() !== '' && !isNaN(n) && n >= -90 && n <= 90 ? n : null;
	}

	function validarLng(texto) {
		var n = Number(String(texto).replace(',', '.'));
		return String(texto).trim() !== '' && !isNaN(n) && n >= -180 && n <= 180 ? n : null;
	}

	var latAtual = validarLat(campoLat.value);
	var lngAtual = validarLng(campoLng.value);
	var temPonto = latAtual !== null && lngAtual !== null;

	var mapa = L.map(el).setView(
		temPonto ? [latAtual, lngAtual] : CENTRO_INICIAL,
		temPonto ? ZOOM_LUGAR : ZOOM_INICIAL
	);

	L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
		maxZoom: 19,
		attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
	}).addTo(mapa);

	// Marcador em SVG embutido, para não depender de imagens externas.
	var icone = L.divIcon({
		className: '',
		html: '<svg width="26" height="26" viewBox="0 0 26 26"><circle cx="13" cy="13" r="10" fill="#c0392b" stroke="#fff" stroke-width="3"/></svg>',
		iconSize: [26, 26],
		iconAnchor: [13, 13]
	});

	var marcador = null;

	function preencherCampos(lat, lng) {
		campoLat.value = lat.toFixed(6);
		campoLng.value = lng.toFixed(6);
	}

	function colocarMarcador(lat, lng) {
		if (!marcador) {
			marcador = L.marker([lat, lng], { icon: icone, draggable: true }).addTo(mapa);
			marcador.on('dragend', function () {
				var p = marcador.getLatLng();
				preencherCampos(p.lat, p.lng);
			});
		} else {
			marcador.setLatLng([lat, lng]);
		}
	}

	if (temPonto) {
		colocarMarcador(latAtual, lngAtual);
	}

	mapa.on('click', function (e) {
		colocarMarcador(e.latlng.lat, e.latlng.lng);
		preencherCampos(e.latlng.lat, e.latlng.lng);
	});

	// Digitar nos campos move o marcador quando os dois valores são válidos.
	function aoDigitar() {
		var lat = validarLat(campoLat.value);
		var lng = validarLng(campoLng.value);
		if (lat !== null && lng !== null) {
			colocarMarcador(lat, lng);
		}
	}
	campoLat.addEventListener('input', aoDigitar);
	campoLng.addEventListener('input', aoDigitar);

	// O mapa pode estar escondido ao abrir a caixa; redesenha quando aparece.
	setTimeout(function () { mapa.invalidateSize(); }, 300);
})();
