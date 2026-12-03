/**
 * Botão "Citar local" no editor de blocos: busca o lugar pelo nome e insere
 * o shortcode [hbv_lugar] no ponto do cursor.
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

	function montarCodigo(id) {
		return '[hbv_lugar id="' + id + '"]';
	}

	function Painel(props) {
		var busca = useState('');
		var q = busca[0], setQ = busca[1];
		var lista = useState([]);
		var itens = lista[0], setItens = lista[1];
		var carregando = useState(false);
		var loading = carregando[0], setLoading = carregando[1];

		useEffect(function () {
			if (q.trim().length < 2) {
				setItens([]);
				return;
			}
			var cancelado = false;
			setLoading(true);
			var t = setTimeout(function () {
				wp.apiFetch({ path: '/hbv/v1/lugares?q=' + encodeURIComponent(q.trim()) })
					.then(function (r) { if (!cancelado) { setItens(r); } })
					.catch(function () { if (!cancelado) { setItens([]); } })
					.finally(function () { if (!cancelado) { setLoading(false); } });
			}, 300);
			return function () { cancelado = true; clearTimeout(t); };
		}, [q]);

		var children = [
			el(TextControl, {
				key: 'busca',
				label: __('Buscar pelo nome do lugar', 'hbv'),
				value: q,
				onChange: setQ,
				__nextHasNoMarginBottom: true
			})
		];

		if (loading) {
			children.push(el(Spinner, { key: 'sp' }));
		} else if (q.trim().length >= 2 && itens.length === 0) {
			children.push(el('p', { key: 'vazio' }, __('Nenhum lugar cadastrado com esse nome.', 'hbv')));
		}

		itens.forEach(function (l) {
			children.push(el(Button, {
				key: l.id,
				variant: 'secondary',
				onClick: function () { props.onInserir(montarCodigo(l.id)); },
				style: { display: 'block', width: '100%', textAlign: 'left', margin: '6px 0', whiteSpace: 'normal' }
			}, l.titulo + (l.status !== 'publish' ? ' · ' + __('rascunho', 'hbv') : '')));
		});

		return el(Fragment, null, children);
	}

	function BotaoCitarLocal(props) {
		var aberto = useState(false);
		var open = aberto[0], setOpen = aberto[1];

		return el(Fragment, null,
			el(RichTextToolbarButton, {
				icon: 'location',
				title: __('Citar local', 'hbv'),
				onClick: function () { setOpen(true); }
			}),
			open && el(Modal, {
				title: __('Citar local', 'hbv'),
				onRequestClose: function () { setOpen(false); }
			}, el(Painel, {
				onInserir: function (codigo) {
					props.onChange(wp.richText.insert(props.value, codigo));
					setOpen(false);
				}
			}))
		);
	}

	wp.richText.registerFormatType('hbv/citar-local', {
		title: __('Citar local', 'hbv'),
		tagName: 'span',
		className: 'hbv-citar-local',
		edit: BotaoCitarLocal
	});
})(window.wp);
