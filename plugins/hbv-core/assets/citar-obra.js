/**
 * Botão "Citar obra" no editor de blocos: busca a obra, informa a página
 * (opcional) e insere o shortcode [hbv_obra] no ponto do cursor.
 *
 * Sem JSX e sem etapa de build.
 *
 * @package hbv-core
 */
(function (wp) {
	if (!wp || !wp.richText || !wp.blockEditor || !wp.components) {
		return;
	}

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var useState = wp.element.useState;
	var useEffect = wp.element.useEffect;
	var __ = wp.i18n.__;
	var RichTextToolbarButton = wp.blockEditor.RichTextToolbarButton;
	var Modal = wp.components.Modal;
	var TextControl = wp.components.TextControl;
	var Button = wp.components.Button;
	var Spinner = wp.components.Spinner;

	function montarCodigo(id, pagina) {
		return '[hbv_obra id="' + id + '"' + (pagina ? ' pagina="' + pagina + '"' : '') + ']';
	}

	function Painel(props) {
		var busca = useState('');
		var q = busca[0], setQ = busca[1];
		var lista = useState([]);
		var itens = lista[0], setItens = lista[1];
		var carregando = useState(false);
		var loading = carregando[0], setLoading = carregando[1];
		var escolhida = useState(null);
		var obra = escolhida[0], setObra = escolhida[1];
		var pag = useState('');
		var pagina = pag[0], setPagina = pag[1];

		useEffect(function () {
			if (q.trim().length < 2) {
				setItens([]);
				return;
			}
			var cancelado = false;
			setLoading(true);
			var t = setTimeout(function () {
				wp.apiFetch({ path: '/hbv/v1/obras?q=' + encodeURIComponent(q.trim()) })
					.then(function (r) { if (!cancelado) { setItens(r); } })
					.catch(function () { if (!cancelado) { setItens([]); } })
					.finally(function () { if (!cancelado) { setLoading(false); } });
			}, 300);
			return function () { cancelado = true; clearTimeout(t); };
		}, [q]);

		var children = [
			el(TextControl, {
				key: 'busca',
				label: __('Buscar por autor ou título', 'hbv'),
				value: q,
				onChange: setQ,
				__nextHasNoMarginBottom: true
			})
		];

		if (loading) {
			children.push(el(Spinner, { key: 'sp' }));
		} else if (q.trim().length >= 2 && itens.length === 0) {
			children.push(el('p', { key: 'vazio' }, __('Nenhuma obra cadastrada com esses dados. Cadastre a obra antes de citar.', 'hbv')));
		}

		itens.forEach(function (o) {
			var ativa = obra && obra.id === o.id;
			children.push(el(Button, {
				key: o.id,
				variant: ativa ? 'primary' : 'secondary',
				onClick: function () { setObra(o); },
				style: { display: 'block', width: '100%', textAlign: 'left', margin: '6px 0', whiteSpace: 'normal' }
			}, o.titulo + (o.ano ? ' (' + o.ano + ')' : '') + (o.status !== 'publish' ? ' · ' + __('rascunho', 'hbv') : '')));
		});

		if (obra) {
			children.push(el(TextControl, {
				key: 'pagina',
				label: __('Página ou intervalo (opcional)', 'hbv'),
				help: __('Ex.: 34 ou 33-34. Deixe em branco para citar a obra toda.', 'hbv'),
				value: pagina,
				onChange: setPagina,
				__nextHasNoMarginBottom: true
			}));
			children.push(el('p', { key: 'previa' }, el('em', null, obra.citacao.replace(/\)$/, pagina ? ', p. ' + pagina + ')' : ')'))));
			children.push(el(Button, {
				key: 'inserir',
				variant: 'primary',
				onClick: function () { props.onInserir(montarCodigo(obra.id, pagina.trim())); }
			}, __('Inserir citação', 'hbv')));
		}

		return el(Fragment, null, children);
	}

	function BotaoCitarObra(props) {
		var aberto = useState(false);
		var open = aberto[0], setOpen = aberto[1];

		return el(Fragment, null,
			el(RichTextToolbarButton, {
				icon: 'book',
				title: __('Citar obra', 'hbv'),
				onClick: function () { setOpen(true); }
			}),
			open && el(Modal, {
				title: __('Citar obra', 'hbv'),
				onRequestClose: function () { setOpen(false); }
			}, el(Painel, {
				onInserir: function (codigo) {
					props.onChange(wp.richText.insert(props.value, codigo));
					setOpen(false);
				}
			}))
		);
	}

	wp.richText.registerFormatType('hbv/citar-obra', {
		title: __('Citar obra', 'hbv'),
		tagName: 'span',
		className: 'hbv-citar-obra',
		edit: BotaoCitarObra
	});
})(window.wp);
