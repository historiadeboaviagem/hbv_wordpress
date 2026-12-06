/**
 * Botões de citar itens do acervo no editor de blocos: um para cada tipo (biografia, lugar,
 * logradouro, data e fato, instituição), no mesmo padrão de "Citar obra" e "Citar norma".
 * Busca pelo nome e insere o shortcode no ponto do cursor. O formato "Link com o nome" usa o
 * texto selecionado como texto do link; o formato "Fonte" insere (SOBRENOME, ano) e leva a
 * página para a seção Referências.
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
		{ value: 'hbv_pessoa', curto: 'pessoa', titulo: __('Citar biografia', 'hbv'), icone: 'admin-users' },
		{ value: 'hbv_lugar', curto: 'lugar', titulo: __('Citar lugar', 'hbv'), icone: 'location' },
		{ value: 'hbv_logradouro', curto: 'logradouro', titulo: __('Citar logradouro', 'hbv'), icone: 'location-alt' },
		{ value: 'hbv_fato', curto: 'fato', titulo: __('Citar data e fato', 'hbv'), icone: 'calendar-alt' },
		{ value: 'hbv_instituicao', curto: 'instituicao', titulo: __('Citar instituição', 'hbv'), icone: 'building' }
	];

	var FORMATOS = [
		{ value: 'nome', label: __('Link com o nome', 'hbv') },
		{ value: 'fonte', label: __('Fonte: (SOBRENOME, ano)', 'hbv') }
	];

	// Aspas e colchetes quebrariam o shortcode.
	function montarCodigo(tipo, id, texto, formato) {
		if (formato === 'fonte') {
			return '[' + tipo + ' id="' + id + '" formato="fonte"]';
		}
		var limpo = texto.replace(/["\[\]]/g, '').trim();
		return '[' + tipo + ' id="' + id + '"' + (limpo ? ' texto="' + limpo + '"' : '') + ']';
	}

	function Painel(props) {
		var tipo = props.tipo;
		var estadoFormato = useState('nome');
		var formato = estadoFormato[0], setFormato = estadoFormato[1];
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
			el(TextControl, {
				key: 'busca',
				label: __('Buscar pelo nome', 'hbv'),
				value: q,
				onChange: setQ,
				__nextHasNoMarginBottom: true
			}),
			el(SelectControl, {
				key: 'formato',
				label: __('Formato', 'hbv'),
				value: formato,
				options: FORMATOS,
				onChange: setFormato,
				__nextHasNoMarginBottom: true
			})
		];

		if (formato === 'nome') {
			children.push(el(TextControl, {
				key: 'texto',
				label: __('Texto do link (opcional)', 'hbv'),
				help: __('Em branco, aparece o título do item.', 'hbv'),
				value: texto,
				onChange: setTexto,
				__nextHasNoMarginBottom: true
			}));
		} else {
			children.push(el('p', { key: 'ajuda-fonte', className: 'description' },
				__('Aparece (SOBRENOME, ano), de quem assina a página citada, com link. A página entra em Referências.', 'hbv')));
		}

		if (loading) {
			children.push(el(Spinner, { key: 'sp' }));
		} else if (q.trim().length >= 2 && itens.length === 0) {
			children.push(el('p', { key: 'vazio' }, __('Nada cadastrado com esse nome.', 'hbv')));
		}

		itens.forEach(function (item) {
			children.push(el(Button, {
				key: item.id,
				variant: 'secondary',
				onClick: function () { props.onInserir(montarCodigo(tipo, item.id, texto, formato)); },
				style: { display: 'block', width: '100%', textAlign: 'left', margin: '6px 0', whiteSpace: 'normal', height: 'auto', minHeight: '44px' }
			}, item.titulo + (item.status !== 'publish' ? ' · ' + __('rascunho', 'hbv') : '')));
		});

		return el(Fragment, null, children);
	}

	function criarBotao(def) {
		return function (props) {
			var aberto = useState(false);
			var open = aberto[0], setOpen = aberto[1];

			return el(Fragment, null,
				el(RichTextToolbarButton, {
					icon: def.icone,
					title: def.titulo,
					onClick: function () { setOpen(true); }
				}),
				open && el(Modal, {
					title: def.titulo,
					onRequestClose: function () { setOpen(false); }
				}, el(Painel, {
					tipo: def.value,
					selecionado: wp.richText.getTextContent(wp.richText.slice(props.value)),
					onInserir: function (codigo) {
						props.onChange(wp.richText.insert(props.value, codigo));
						setOpen(false);
					}
				}))
			);
		};
	}

	TIPOS.forEach(function (def) {
		wp.richText.registerFormatType('hbv/citar-' + def.curto, {
			title: def.titulo,
			tagName: 'span',
			className: 'hbv-citar-' + def.curto,
			edit: criarBotao(def)
		});
	});
})(window.wp);
