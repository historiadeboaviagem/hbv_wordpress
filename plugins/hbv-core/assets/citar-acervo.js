/**
 * Botão "Citar do acervo" no editor de blocos: escolhe o tipo, busca pelo nome e
 * insere o shortcode no ponto do cursor. O texto selecionado vira o texto do link.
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
	var SelectControl = wp.components.SelectControl;
	var Button = wp.components.Button;
	var Spinner = wp.components.Spinner;

	var TIPOS = [
		{ value: 'hbv_pessoa', label: __('Biografia', 'hbv') },
		{ value: 'hbv_lugar', label: __('Lugar', 'hbv') },
		{ value: 'hbv_logradouro', label: __('Logradouro', 'hbv') },
		{ value: 'hbv_fato', label: __('Data e fato', 'hbv') },
		{ value: 'hbv_instituicao', label: __('Instituição', 'hbv') }
	];

	// Aspas e colchetes quebrariam o shortcode.
	function montarCodigo(tipo, id, texto) {
		var limpo = texto.replace(/["\[\]]/g, '').trim();
		return '[' + tipo + ' id="' + id + '"' + (limpo ? ' texto="' + limpo + '"' : '') + ']';
	}

	function Painel(props) {
		var estadoTipo = useState('hbv_pessoa');
		var tipo = estadoTipo[0], setTipo = estadoTipo[1];
		var estadoTexto = useState(props.selecionado);
		var texto = estadoTexto[0], setTexto = estadoTexto[1];
		var busca = useState(props.selecionado);
		var q = busca[0], setQ = busca[1];
		var lista = useState([]);
		var itens = lista[0], setItens = lista[1];
		var carregando = useState(false);
		var loading = carregando[0], setLoading = carregando[1];

		useEffect(function () {
			setItens([]);
			if (q.trim().length < 2) {
				return;
			}
			var cancelado = false;
			setLoading(true);
			var t = setTimeout(function () {
				wp.apiFetch({ path: '/hbv/v1/acervo?tipo=' + tipo + '&q=' + encodeURIComponent(q.trim()) })
					.then(function (r) { if (!cancelado) { setItens(r); } })
					.catch(function () { if (!cancelado) { setItens([]); } })
					.finally(function () { if (!cancelado) { setLoading(false); } });
			}, 300);
			return function () { cancelado = true; clearTimeout(t); };
		}, [tipo, q]);

		var children = [
			el(SelectControl, {
				key: 'tipo',
				label: __('Tipo', 'hbv'),
				value: tipo,
				options: TIPOS,
				onChange: setTipo,
				__nextHasNoMarginBottom: true
			}),
			el(TextControl, {
				key: 'busca',
				label: __('Buscar pelo nome', 'hbv'),
				value: q,
				onChange: setQ,
				__nextHasNoMarginBottom: true
			}),
			el(TextControl, {
				key: 'texto',
				label: __('Texto do link (opcional)', 'hbv'),
				help: __('Em branco, aparece o título do item.', 'hbv'),
				value: texto,
				onChange: setTexto,
				__nextHasNoMarginBottom: true
			})
		];

		if (loading) {
			children.push(el(Spinner, { key: 'sp' }));
		} else if (q.trim().length >= 2 && itens.length === 0) {
			children.push(el('p', { key: 'vazio' }, __('Nada cadastrado com esse nome.', 'hbv')));
		}

		itens.forEach(function (item) {
			children.push(el(Button, {
				key: item.id,
				variant: 'secondary',
				onClick: function () { props.onInserir(montarCodigo(tipo, item.id, texto)); },
				style: { display: 'block', width: '100%', textAlign: 'left', margin: '6px 0', whiteSpace: 'normal', height: 'auto', minHeight: '44px' }
			}, item.titulo + (item.status !== 'publish' ? ' · ' + __('rascunho', 'hbv') : '')));
		});

		return el(Fragment, null, children);
	}

	function BotaoCitarAcervo(props) {
		var aberto = useState(false);
		var open = aberto[0], setOpen = aberto[1];

		return el(Fragment, null,
			el(RichTextToolbarButton, {
				icon: 'admin-links',
				title: __('Citar do acervo', 'hbv'),
				onClick: function () { setOpen(true); }
			}),
			open && el(Modal, {
				title: __('Citar do acervo', 'hbv'),
				onRequestClose: function () { setOpen(false); }
			}, el(Painel, {
				selecionado: wp.richText.getTextContent(wp.richText.slice(props.value)),
				onInserir: function (codigo) {
					props.onChange(wp.richText.insert(props.value, codigo));
					setOpen(false);
				}
			}))
		);
	}

	wp.richText.registerFormatType('hbv/citar-acervo', {
		title: __('Citar do acervo', 'hbv'),
		tagName: 'span',
		className: 'hbv-citar-acervo',
		edit: BotaoCitarAcervo
	});
})(window.wp);
