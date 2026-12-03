/**
 * Campos de token da caixa de edição (componente oficial FormTokenField do WordPress).
 *
 * - modo "unico": relação com um registro. Busca no servidor; guarda o ID no campo oculto.
 * - modo "varios": lista de textos. Aceita valores digitados e sugere os já usados; guarda "; ".
 *
 * Sem JSX e sem build: usa wp.element.createElement.
 *
 * @package hbv-core
 */
(function () {
	if (!window.wp || !wp.element || !wp.components || !wp.components.FormTokenField) {
		return;
	}
	var el = wp.element.createElement;
	var useState = wp.element.useState;
	var useEffect = wp.element.useEffect;
	var FormTokenField = wp.components.FormTokenField;
	var cfg = window.hbvCamposToken || { rest: '', nonce: '' };

	function pedir(caminho, parametros) {
		var qs = new URLSearchParams(parametros).toString();
		return fetch(cfg.rest + caminho + '?' + qs, {
			credentials: 'same-origin',
			headers: { 'X-WP-Nonce': cfg.nonce }
		}).then(function (r) {
			if (!r.ok) { throw new Error('HTTP ' + r.status); }
			return r.json();
		});
	}

	function rotuloDoCampo(alvo) {
		var l = document.querySelector('label[for="' + alvo + '"]');
		return l ? l.textContent.replace(/\?$/, '').trim() : '';
	}

	function Campo(props) {
		var dados = props.dados;
		var alvo = props.alvo;
		var unico = dados.modo === 'unico';

		var inicial = unico
			? (dados.valor ? [dados.valor.titulo] : [])
			: (dados.valor || []);
		var estado = useState(inicial);
		var tokens = estado[0];
		var setTokens = estado[1];

		var sug = useState([]);
		var sugestoes = sug[0];
		var setSugestoes = sug[1];

		// Mapa rótulo -> ID (só para relações). Começa com o valor atual.
		var mapa = {};
		if (unico && dados.valor) { mapa[dados.valor.titulo] = dados.valor.id; }
		var mapaRef = useState(mapa);
		var rotulos = mapaRef[0];
		var setRotulos = mapaRef[1];

		var todos = useState([]);
		var valoresUsados = todos[0];
		var setValoresUsados = todos[1];

		useEffect(function () {
			if (!unico && dados.tipo) {
				pedir('valores', { tipo: dados.tipo, campo: dados.campo })
					.then(function (lista) { setValoresUsados(lista || []); })
					.catch(function () { setValoresUsados([]); });
			}
		}, []);

		function gravar(lista) {
			var campo = document.getElementById(alvo);
			if (!campo) { return; }
			if (unico) {
				var escolhido = lista[0];
				campo.value = escolhido && rotulos[escolhido] ? String(rotulos[escolhido]) : '0';
			} else {
				campo.value = lista.join('; ');
			}
		}

		function aoMudar(novos) {
			if (unico) {
				novos = novos.slice(-1);
			} else {
				var limpos = [];
				novos.forEach(function (t) {
					var s = String(t).replace(/;/g, ',').trim();
					if (s && limpos.indexOf(s) === -1) { limpos.push(s); }
				});
				novos = limpos;
			}
			setTokens(novos);
			gravar(novos);
		}

		function aoDigitar(texto) {
			var q = (texto || '').trim();
			if (unico) {
				if (q.length < 2) { setSugestoes([]); return; }
				pedir('buscar', { tipo: dados.tipo, q: q }).then(function (itens) {
					var contagem = {};
					itens.forEach(function (i) { contagem[i.titulo] = (contagem[i.titulo] || 0) + 1; });
					var novo = {};
					var lista = itens.map(function (i) {
						var rot = contagem[i.titulo] > 1 ? i.titulo + ' (#' + i.id + ')' : i.titulo;
						novo[rot] = i.id;
						return rot;
					});
					setRotulos(Object.assign({}, rotulos, novo));
					setSugestoes(lista);
				}).catch(function () { setSugestoes([]); });
			} else {
				var minusc = q.toLowerCase();
				setSugestoes(valoresUsados.filter(function (v) {
					return v.toLowerCase().indexOf(minusc) !== -1 && tokens.indexOf(v) === -1;
				}).slice(0, 20));
			}
		}

		var props2 = {
			label: rotuloDoCampo(alvo) || 'Valor',
			value: tokens,
			suggestions: sugestoes,
			onChange: aoMudar,
			onInputChange: aoDigitar,
			__experimentalShowHowTo: false,
			placeholder: unico ? 'Digite para buscar…' : 'Digite e tecle Enter',
		};
		if (unico) {
			props2.maxLength = 1;
			props2.__experimentalValidateInput = function (t) { return !!rotulos[t] || sugestoes.indexOf(t) !== -1; };
		}
		return el(FormTokenField, props2);
	}

	function montar(nó) {
		var dados;
		try { dados = JSON.parse(nó.getAttribute('data-campo')); } catch (e) { return; }
		var elemento = el(Campo, { dados: dados, alvo: nó.getAttribute('data-alvo') });
		if (wp.element.createRoot) {
			wp.element.createRoot(nó).render(elemento);
		} else {
			wp.element.render(elemento, nó);
		}
	}

	function iniciar() {
		document.querySelectorAll('.hbv-token-campo').forEach(montar);
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', iniciar);
	} else {
		iniciar();
	}
})();
