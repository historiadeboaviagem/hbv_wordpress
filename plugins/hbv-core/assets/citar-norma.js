/**
 * Botão "Citar norma" no editor de blocos: abre uma janela para buscar a norma,
 * escolher o formato e inserir o shortcode [hbv_norma] no ponto do cursor.
 *
 * Sem JSX e sem etapa de build: usa os objetos wp.* carregados pelo WordPress.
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
	var RadioControl = wp.components.RadioControl;
	var Button = wp.components.Button;
	var Spinner = wp.components.Spinner;

	var FORMATOS = [
		{ value: 'curto', label: __('Curta: Lei nº 414/1984', 'hbv') },
		{ value: 'extenso', label: __('Extensa: Lei nº 414, de 12 de dezembro de 1984', 'hbv') },
		{ value: 'completo', label: __('Completa: Lei municipal nº 414, de 12 de dezembro de 1984, …', 'hbv') }
	];

	function montarCodigo(id, formato) {
		return '[hbv_norma id="' + id + '"' + (formato === 'curto' ? '' : ' formato="' + formato + '"') + ']';
	}

	function Painel(props) {
		var busca = useState('');
		var q = busca[0], setQ = busca[1];
		var lista = useState([]);
		var itens = lista[0], setItens = lista[1];
		var carregando = useState(false);
		var loading = carregando[0], setLoading = carregando[1];
		var escolhida = useState(null);
		var norma = escolhida[0], setNorma = escolhida[1];
		var formatoState = useState('curto');
		var formato = formatoState[0], setFormato = formatoState[1];

		useEffect(function () {
			if (q.trim().length < 2) {
				setItens([]);
				return;
			}
			var cancelado = false;
			setLoading(true);
			var t = setTimeout(function () {
				wp.apiFetch({ path: '/hbv/v1/normas?q=' + encodeURIComponent(q.trim()) })
					.then(function (r) { if (!cancelado) { setItens(r); } })
					.catch(function () { if (!cancelado) { setItens([]); } })
					.finally(function () { if (!cancelado) { setLoading(false); } });
			}, 300);
			return function () { cancelado = true; clearTimeout(t); };
		}, [q]);

		var children = [
			el(TextControl, {
				key: 'busca',
				label: __('Buscar por número, ano ou palavra da ementa', 'hbv'),
				value: q,
				onChange: setQ,
				__nextHasNoMarginBottom: true
			})
		];

		if (loading) {
			children.push(el(Spinner, { key: 'sp' }));
		} else if (q.trim().length >= 2 && itens.length === 0) {
			children.push(el('p', { key: 'vazio' }, __('Nenhuma norma cadastrada com esses dados. Cadastre a norma antes de citar.', 'hbv')));
		}

		itens.forEach(function (n) {
			var ativa = norma && norma.id === n.id;
			children.push(el(Button, {
				key: n.id,
				variant: ativa ? 'primary' : 'secondary',
				onClick: function () { setNorma(n); setFormato('curto'); },
				style: { display: 'block', width: '100%', textAlign: 'left', margin: '6px 0', whiteSpace: 'normal' }
			}, n.titulo + (n.status !== 'publish' ? ' (' + __('rascunho', 'hbv') + ')' : '') + ' · ' + n.ementa.slice(0, 90)));
		});

		if (norma) {
			children.push(el(RadioControl, {
				key: 'formato',
				label: __('Formato da citação', 'hbv'),
				selected: formato,
				options: FORMATOS,
				onChange: setFormato
			}));
			children.push(el('p', { key: 'previa' }, el('em', null, norma.formatos[formato])));
			if (norma.status !== 'publish') {
				children.push(el('p', { key: 'aviso', className: 'description' }, __('Esta norma está em rascunho: o texto aparece sem link até ser publicada.', 'hbv')));
			}
			children.push(el(Button, {
				key: 'inserir',
				variant: 'primary',
				onClick: function () { props.onInserir(montarCodigo(norma.id, formato)); }
			}, __('Inserir citação', 'hbv')));
		}

		return el(Fragment, null, children);
	}

	function BotaoCitar(props) {
		var aberto = useState(false);
		var open = aberto[0], setOpen = aberto[1];

		return el(Fragment, null,
			el(RichTextToolbarButton, {
				icon: 'book-alt',
				title: __('Citar norma', 'hbv'),
				onClick: function () { setOpen(true); }
			}),
			open && el(Modal, {
				title: __('Citar norma jurídica', 'hbv'),
				onRequestClose: function () { setOpen(false); }
			}, el(Painel, {
				onInserir: function (codigo) {
					props.onChange(wp.richText.insert(props.value, codigo));
					setOpen(false);
				}
			}))
		);
	}

	wp.richText.registerFormatType('hbv/citar-norma', {
		title: __('Citar norma', 'hbv'),
		tagName: 'span',
		className: 'hbv-citar-norma',
		edit: BotaoCitar
	});
})(window.wp);
