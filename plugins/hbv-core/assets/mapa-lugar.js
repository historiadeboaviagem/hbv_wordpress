/**
 * Editor de localização no mapa (lugar e logradouro).
 * O tipo (ponto, trajeto ou área) vem do campo "Tipo de localização".
 * A geometria é gravada como GeoJSON no campo oculto hbv_geometria.
 *
 * @package hbv-core
 */
(function () {
	var el = document.getElementById('hbv_mapa_lugar');
	var campo = document.getElementById('hbv_field_geometria');
	if (!el || !campo || typeof L === 'undefined') {
		return;
	}
	var seletorTipo = document.getElementById('hbv_field_tipo_localizacao');
	var status = document.getElementById('hbv_mapa_status');

	var CENTRO = [-5.1234, -39.7345]; // Boa Viagem (CE)
	var mapa = L.map(el).setView(CENTRO, 10);
	L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
		maxZoom: 19,
		attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
	}).addTo(mapa);

	// featureGroup (e não layerGroup): só ele tem getBounds(); sem isso o script para antes dos cliques.
	var camada = L.featureGroup().addTo(mapa);
	var pontos = []; // [lat, lng] em edição
	var naoEditavel = false; // geometrias multi são só exibidas

	function tipo() {
		return (seletorTipo && seletorTipo.value) || 'ponto';
	}

	function arredondar(n) {
		return Math.round(n * 1e6) / 1e6;
	}

	function lerCampo() {
		var g = null;
		try { g = JSON.parse(campo.value || 'null'); } catch (e) { g = null; }
		if (!g || !g.type) {
			return;
		}
		if (g.type === 'Point') {
			pontos = [[g.coordinates[1], g.coordinates[0]]];
		} else if (g.type === 'LineString') {
			pontos = g.coordinates.map(function (c) { return [c[1], c[0]]; });
		} else if (g.type === 'Polygon') {
			var anel = g.coordinates[0].slice(0, -1);
			pontos = anel.map(function (c) { return [c[1], c[0]]; });
		} else {
			naoEditavel = true; // MultiLineString/MultiPolygon: só visualizar
		}
	}

	function desenhar() {
		camada.clearLayers();
		var t = tipo();
		if (t === 'trajeto' && pontos.length >= 2) {
			L.polyline(pontos, { color: '#b5462b', weight: 4 }).addTo(camada);
		}
		if (t === 'area' && pontos.length >= 3) {
			L.polygon(pontos, { color: '#b5462b', weight: 3, fillOpacity: 0.15 }).addTo(camada);
		}
		pontos.forEach(function (p) {
			if (t === 'ponto') {
				L.circleMarker(p, { radius: 9, color: '#fff', weight: 3, fillColor: '#b5462b', fillOpacity: 1 }).addTo(camada);
			} else {
				L.circleMarker(p, { radius: 4, color: '#b5462b', weight: 2, fillColor: '#fff', fillOpacity: 1 }).addTo(camada);
			}
		});
		var msg = pontos.length ? pontos.length + ' ' + (pontos.length === 1 ? 'ponto' : 'pontos') : 'Nenhuma localização';
		if (naoEditavel) {
			msg = 'Geometria com várias partes: para editar, use Limpar';
		}
		if (status) { status.textContent = msg; }
	}

	function salvar() {
		var t = tipo();
		var coords = pontos.map(function (p) { return [arredondar(p[1]), arredondar(p[0])]; });
		var g = null;
		if (t === 'ponto' && coords.length) {
			g = { type: 'Point', coordinates: coords[0] };
		} else if (t === 'trajeto' && coords.length >= 2) {
			g = { type: 'LineString', coordinates: coords };
		} else if (t === 'area' && coords.length >= 3) {
			g = { type: 'Polygon', coordinates: [coords.concat([coords[0]])] };
		}
		campo.value = g ? JSON.stringify(g) : '';
		naoEditavel = false;
		desenhar();
	}

	lerCampo();
	desenhar();
	if (pontos.length) {
		mapa.fitBounds(camada.getBounds(), { maxZoom: 16, padding: [30, 30] });
	}

	mapa.on('click', function (e) {
		if (naoEditavel) { return; }
		var p = [e.latlng.lat, e.latlng.lng];
		if (tipo() === 'ponto') {
			pontos = [p];
		} else {
			pontos.push(p);
		}
		salvar();
	});

	document.getElementById('hbv_mapa_desfazer').addEventListener('click', function () {
		if (naoEditavel) { return; }
		pontos.pop();
		salvar();
	});

	document.getElementById('hbv_mapa_limpar').addEventListener('click', function () {
		pontos = [];
		naoEditavel = false;
		salvar();
	});

	if (seletorTipo) {
		seletorTipo.addEventListener('change', function () {
			if (tipo() === 'ponto' && pontos.length > 1) {
				pontos = [pontos[0]];
			}
			salvar();
		});
	}

	// Busca de endereço ou lugar (OpenStreetMap / Nominatim).
	function buscar() {
		var q = document.getElementById('hbv_mapa_busca').value.trim();
		if (q.length < 3) { return; }
		fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(q))
			.then(function (r) { return r.json(); })
			.then(function (lista) {
				if (!lista.length) {
					if (status) { status.textContent = 'Nada encontrado para essa busca.'; }
					return;
				}
				mapa.setView([Number(lista[0].lat), Number(lista[0].lon)], 16);
			})
			.catch(function () {
				if (status) { status.textContent = 'Não foi possível buscar agora.'; }
			});
	}
	document.getElementById('hbv_mapa_buscar').addEventListener('click', buscar);
	document.getElementById('hbv_mapa_busca').addEventListener('keydown', function (e) {
		if (e.key === 'Enter') { e.preventDefault(); buscar(); }
	});

	// O mapa pode estar escondido ao abrir a caixa; redesenha quando aparece.
	setTimeout(function () { mapa.invalidateSize(); }, 300);
})();
