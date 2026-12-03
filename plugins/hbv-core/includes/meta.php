<?php
/**
 * Campos estruturados (ficha técnica) de cada tipo de conteúdo.
 *
 * Tipos de campo: text, textarea, number, url, select, post (relação com outro conteúdo).
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Nomes dos meses.
 *
 * @return string[] Chaves 1 a 12.
 */
function hbv_month_names() {
	return array(
		1  => 'Janeiro',
		2  => 'Fevereiro',
		3  => 'Março',
		4  => 'Abril',
		5  => 'Maio',
		6  => 'Junho',
		7  => 'Julho',
		8  => 'Agosto',
		9  => 'Setembro',
		10 => 'Outubro',
		11 => 'Novembro',
		12 => 'Dezembro',
	);
}

/**
 * Campo comum de fontes (todos os tipos).
 *
 * @return array
 */
function hbv_common_fields() {
	return array(
		'fontes' => array(
			'label' => 'Fontes e bibliografia',
			'type'  => 'textarea',
			'help'  => 'Uma fonte por linha, no formato: SOBRENOME, Nome. Título. Cidade: Editora, ano. Aparece no fim do conteúdo.',
		),
	);
}

/**
 * Campos por tipo de conteúdo.
 *
 * @param string $post_type Tipo de conteúdo.
 * @return array
 */
function hbv_fields_for( $post_type ) {
	$defs = array(
		'hbv_pessoa'      => array(
			'apelido'         => array(
				'label' => 'Apelido ou nome popular',
				'type'  => 'text',
			),
			'nascimento'      => array(
				'label' => 'Nascimento',
				'type'  => 'text',
				'help'  => 'Texto livre: 12/03/1890, c. 1850, século XIX.',
			),
			'nascimento_dia'      => array(
				'label' => 'Nascimento: dia',
				'type'  => 'number',
				'min'   => 1,
				'max'   => 31,
				'help'  => 'Servem para "Nasceram neste mês" e "Hoje na história". O campo de texto continua sendo o que aparece na ficha.',
			),
			'nascimento_mes'      => array(
				'label'   => 'Nascimento: mês',
				'type'    => 'select',
				'options' => hbv_month_names(),
				'help'    => 'Servem para "Nasceram neste mês" e "Hoje na história". O campo de texto continua sendo o que aparece na ficha.',
			),
			'nascimento_ano'      => array(
				'label' => 'Nascimento: ano',
				'type'  => 'number',
				'min'   => 1500,
				'max'   => 2200,
				'help'  => 'Servem para "Nasceram neste mês" e "Hoje na história". O campo de texto continua sendo o que aparece na ficha.',
			),
			'local_nascimento' => array(
				'label' => 'Local de nascimento',
				'type'  => 'text',
			),
			'falecimento'     => array(
				'label' => 'Falecimento',
				'type'  => 'text',
			),
			'falecimento_dia'      => array(
				'label' => 'Falecimento: dia',
				'type'  => 'number',
				'min'   => 1,
				'max'   => 31,
				'help'  => 'Servem para "Morreram neste mês" e "Hoje na história". O campo de texto continua sendo o que aparece na ficha.',
			),
			'falecimento_mes'      => array(
				'label'   => 'Falecimento: mês',
				'type'    => 'select',
				'options' => hbv_month_names(),
				'help'    => 'Servem para "Morreram neste mês" e "Hoje na história". O campo de texto continua sendo o que aparece na ficha.',
			),
			'falecimento_ano'      => array(
				'label' => 'Falecimento: ano',
				'type'  => 'number',
				'min'   => 1500,
				'max'   => 2200,
				'help'  => 'Servem para "Morreram neste mês" e "Hoje na história". O campo de texto continua sendo o que aparece na ficha.',
			),
			'ocupacao'        => array(
				'label' => 'Ocupação ou função',
				'type'  => 'text',
				'help'  => 'Aparece no índice alfabético. Ex.: professora, agropecuarista, bispo.',
			),
			'mandato'         => array(
				'label' => 'Mandato ou período de atuação',
				'type'  => 'text',
				'help'  => 'Ex.: Prefeito, 1948 a 1951.',
			),
		),
		'hbv_lugar'       => array(
			'origem_nome' => array(
				'label' => 'Origem do nome',
				'type'  => 'textarea',
			),
			'localizacao' => array(
				'label' => 'Localização',
				'type'  => 'text',
			),
			'fundacao'    => array(
				'label' => 'Criação ou fundação',
				'type'  => 'text',
			),
			'lei'         => array(
				'label' => 'Lei ou decreto',
				'type'  => 'text',
			),
			'latitude'    => array(
				'label' => 'Latitude',
				'type'  => 'text',
				'help'  => 'Ex.: -5.1234',
			),
			'longitude'   => array(
				'label' => 'Longitude',
				'type'  => 'text',
				'help'  => 'Ex.: -39.7345',
			),
		),
		'hbv_logradouro'  => array(
			'tipo'              => array(
				'label'   => 'Tipo',
				'type'    => 'select',
				'options' => array(
					'avenida'  => 'Avenida',
					'rua'      => 'Rua',
					'travessa' => 'Travessa',
					'beco'     => 'Beco',
					'estrada'  => 'Estrada',
				),
			),
			'homenageado_id'    => array(
				'label'     => 'Homenageado (biografia)',
				'type'      => 'post',
				'post_type' => 'hbv_pessoa',
			),
			'homenageado_texto' => array(
				'label' => 'Homenageado (texto)',
				'type'  => 'text',
				'editavel' => false,
				'help'  => 'Use quando a pessoa ainda não tem biografia.',
			),
			'bairro_id'         => array(
				'label'     => 'Bairro',
				'type'      => 'post',
				'post_type' => 'hbv_lugar',
			),
			'lei'               => array(
				'label' => 'Lei de denominação',
				'type'  => 'text',
			),
			'nome_anterior'     => array(
				'label' => 'Nome anterior',
				'type'  => 'text',
			),
		),
		'hbv_fato'        => array(
			'dia'   => array(
				'label' => 'Dia (1 a 31)',
				'type'  => 'number',
				'min'   => 1,
				'max'   => 31,
			),
			'mes'   => array(
				'label'   => 'Mês',
				'type'    => 'select',
				'options' => hbv_month_names(),
			),
			'ano'   => array(
				'label' => 'Ano',
				'type'  => 'number',
				'min'   => 1500,
				'max'   => 2200,
			),
			'local' => array(
				'label' => 'Local',
				'type'  => 'text',
			),
		),
		'hbv_obra'        => array(
			'tipo_obra' => array(
				'label'   => 'Tipo de obra',
				'type'    => 'select',
				'options' => array(
					'livro'               => 'Livro',
					'artigo_periodico'    => 'Artigo de periódico',
					'reportagem_online'   => 'Reportagem ou notícia online',
					'pagina_internet'     => 'Página na internet',
					'dissertacao_tese'    => 'Dissertação ou tese',
					'documento_nao_publicado' => 'Documento não publicado',
					'documento_arquivo'   => 'Documento de arquivo (paróquia, cartório etc.)',
					'filme_video'         => 'Filme ou vídeo',
					'entrevista'          => 'Entrevista',
				),
				'help'    => 'Define quais campos a referência usa. Em branco equivale a livro.',
			),
			'periodico' => array(
				'label' => 'Periódico (revista ou jornal)',
				'type'  => 'text',
			),
			'volume'    => array(
				'label' => 'Volume',
				'type'  => 'text',
			),
			'instituicao' => array(
				'label' => 'Instituição (dissertação, tese ou arquivo)',
				'type'  => 'text',
			),
			'autor'   => array(
				'label' => 'Autor ou autora',
				'type'  => 'text',
			),
			'ano'     => array(
				'label' => 'Ano',
				'type'  => 'text',
			),
			'editora' => array(
				'label' => 'Editora ou veículo',
				'type'  => 'text',
			),
			'local'   => array(
				'label' => 'Cidade',
				'type'  => 'text',
			),
			'link'    => array(
				'label' => 'Link para a obra',
				'type'  => 'url',
			),
			'edicao'  => array(
				'label' => 'Edição',
				'type'  => 'text',
			),
			'isbn'    => array(
				'label' => 'ISBN',
				'type'  => 'text',
			),
			'capa'    => array(
				'label' => 'Capa',
				'type'  => 'imagem',
				'help'  => 'Imagem da capa do livro ou documento. Aparece no topo da página da obra.',
			),
			'paginas' => array(
				'label' => 'Páginas',
				'type'  => 'text',
			),
			'tiragem' => array(
				'label' => 'Tiragem',
				'type'  => 'text',
			),
			'estudio' => array(
				'label' => 'Estúdio',
				'type'  => 'text',
			),
			'musicas' => array(
				'label'  => 'Músicas',
				'type'   => 'textarea',
				'help'   => 'Uma faixa por linha.',
			),
		),
		'hbv_instituicao' => array(
			'rede'      => array(
				'label'   => 'Rede',
				'type'    => 'select',
				'options' => array(
					'publica' => 'Pública',
					'privada' => 'Privada',
					'mista'   => 'Mista',
				),
			),
			'endereco'  => array(
				'label' => 'Endereço',
				'type'  => 'text',
			),
			'lugar_id'  => array(
				'label'     => 'Bairro ou localidade',
				'type'      => 'post',
				'post_type' => 'hbv_lugar',
			),
			'telefone'  => array(
				'label' => 'Telefone',
				'type'  => 'text',
			),
			'horario'   => array(
				'label' => 'Horário de funcionamento',
				'type'  => 'text',
			),
			'site'      => array(
				'label' => 'Site ou rede social',
				'type'  => 'url',
			),
			'fundacao'  => array(
				'label' => 'Fundação ou inauguração',
				'type'  => 'text',
			),
		),
		'hbv_norma'        => hbv_norma_campos(),
		'post'            => array(),
		'page'            => array(),
	);

	if ( ! isset( $defs[ $post_type ] ) ) {
		return array();
	}

	return array_merge( $defs[ $post_type ], hbv_common_fields() );
}

/**
 * Tipos que recebem metacampos.
 *
 * @return string[]
 */
function hbv_meta_post_types() {
	return array_merge( array( 'post', 'page' ), hbv_cpts(), array( 'hbv_norma' ) );
}

/**
 * Sanitiza um valor conforme o tipo de campo.
 *
 * @param mixed $value Valor.
 * @param array $field Definição do campo.
 * @return mixed
 */
function hbv_sanitize_field( $value, $field ) {
	switch ( $field['type'] ) {
		case 'textarea':
			return sanitize_textarea_field( (string) $value );
		case 'number':
			$n = absint( $value );
			if ( isset( $field['min'], $field['max'] ) && ( $n < $field['min'] || $n > $field['max'] ) ) {
				return 0;
			}
			return $n;
		case 'post':
			return absint( $value );
		case 'imagem':
			return absint( $value );
		case 'url':
			return esc_url_raw( (string) $value );
		case 'data_br':
			return hbv_data_normalizar( $value );
		case 'select':
			$value = (string) $value;
			return array_key_exists( $value, $field['options'] ) ? $value : '';
		default:
			return sanitize_text_field( (string) $value );
	}
}

/**
 * Registra os metacampos (visíveis na API REST e no editor de blocos).
 */
function hbv_register_meta() {
	foreach ( hbv_meta_post_types() as $post_type ) {
		foreach ( hbv_fields_for( $post_type ) as $key => $field ) {
			$is_int = in_array( $field['type'], array( 'number', 'post' ), true );
			register_post_meta(
				$post_type,
				'hbv_' . $key,
				array(
					'single'            => true,
					'type'              => $is_int ? 'integer' : 'string',
					'show_in_rest'      => true,
					'sanitize_callback' => static function ( $value ) use ( $field ) {
						return hbv_sanitize_field( $value, $field );
					},
					'auth_callback'     => static function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
	}
}
add_action( 'init', 'hbv_register_meta' );

/**
 * Caixa de edição "Ficha" no editor.
 */
function hbv_add_meta_boxes() {
	foreach ( hbv_meta_post_types() as $post_type ) {
		$fields = hbv_fields_for( $post_type );
		if ( ! $fields ) {
			continue;
		}
		$only_sources = ( 1 === count( $fields ) && isset( $fields['fontes'] ) );
		add_meta_box(
			'hbv_ficha',
			$only_sources ? __( 'Fontes e bibliografia', 'hbv' ) : __( 'Ficha técnica', 'hbv' ),
			'hbv_render_meta_box',
			$post_type,
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'hbv_add_meta_boxes' );

/**
 * Desenha a caixa de campos.
 *
 * @param WP_Post $post Conteúdo.
 */
function hbv_render_meta_box( $post ) {
	wp_nonce_field( 'hbv_save_meta', 'hbv_meta_nonce' );
	echo '<style>.hbv-ajuda{position:relative;display:inline-block;width:16px;height:16px;line-height:16px;text-align:center;border-radius:50%;background:#dcdcde;color:#1d2327;font-size:11px;font-weight:700;cursor:help;margin-left:4px;vertical-align:middle}.hbv-ajuda:hover::after,.hbv-ajuda:focus::after{content:attr(data-dica);position:absolute;left:0;top:22px;width:260px;padding:8px;background:#1d2327;color:#fff;font-size:12px;font-weight:400;line-height:1.4;border-radius:4px;z-index:50}.hbv-mb{display:grid;grid-template-columns:repeat(auto-fit,minmax(14rem,1fr));gap:12px 16px}.hbv-mb .full{grid-column:1/-1}.hbv-mb label{font-weight:600;display:block;margin-bottom:4px}.hbv-mb .description{margin:4px 0 0}</style>';
	$split = 'hbv_lugar' === $post->post_type;
	if ( $split ) {
		echo '<style>.hbv-mb--split{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr);gap:16px 24px;align-items:start}.hbv-mb--split .hbv-mb-campos{display:grid;grid-template-columns:repeat(auto-fit,minmax(14rem,1fr));gap:12px 16px}.hbv-mb--split .hbv-mb-campos .full{grid-column:1/-1}.hbv-mb--split .hbv-mapa-lugar{position:sticky;top:48px}@media (max-width:960px){.hbv-mb--split{grid-template-columns:1fr}}</style>';
		echo '<div class="hbv-mb hbv-mb--split"><div class="hbv-mb-campos">';
	} else {
		echo '<div class="hbv-mb">';
	}

	foreach ( hbv_fields_for( $post->post_type ) as $key => $f ) {
		if ( isset( $f['editavel'] ) && false === $f['editavel'] ) {
			continue; // Campo só para exibição na ficha pública; não entra no formulário.
		}
		$name  = 'hbv_' . $key;
		$id    = 'hbv_field_' . $key;
		$value = get_post_meta( $post->ID, $name, true );
		$full  = in_array( $f['type'], array( 'textarea' ), true ) ? ' full' : '';

		echo '<div class="' . esc_attr( trim( $full ) ) . '">';
		$icone = '';
		if ( ! empty( $f['help'] ) && ! empty( $f['icone'] ) ) {
			$icone = ' <span class="hbv-ajuda" tabindex="0" role="note" aria-label="' . esc_attr( $f['help'] ) . '" data-dica="' . esc_attr( $f['help'] ) . '">?</span>';
		}
		echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $f['label'] ) . $icone . '</label>';

		switch ( $f['type'] ) {
			case 'textarea':
				echo '<textarea class="widefat" rows="4" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">' . esc_textarea( $value ) . '</textarea>';
				break;
			case 'select':
				echo '<select class="widefat" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"><option value="">—</option>';
				foreach ( $f['options'] as $ov => $ol ) {
					echo '<option value="' . esc_attr( $ov ) . '"' . selected( (string) $value, (string) $ov, false ) . '>' . esc_html( $ol ) . '</option>';
				}
				echo '</select>';
				break;
			case 'number':
				echo '<input class="widefat" type="number" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"';
				if ( isset( $f['min'], $f['max'] ) ) {
					echo ' min="' . (int) $f['min'] . '" max="' . (int) $f['max'] . '"';
				}
				echo ' />';
				break;
			case 'post':
				// wp_dropdown_pages() só lista tipos hierárquicos; para os tipos do acervo, monta a lista direta.
				$itens = get_posts(
					array(
						'post_type'        => $f['post_type'],
						'post_status'      => array( 'publish', 'private', 'draft' ),
						'numberposts'      => -1,
						'orderby'          => 'title',
						'order'            => 'ASC',
						'no_found_rows'    => true,
						'suppress_filters' => true,
					)
				);
				echo '<select class="widefat" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"><option value="0">—</option>';
				foreach ( $itens as $item ) {
					echo '<option value="' . (int) $item->ID . '"' . selected( (int) $value, (int) $item->ID, false ) . '>' . esc_html( $item->post_title ) . '</option>';
				}
				echo '</select>';
				break;
			case 'imagem':
				$url_previa = (int) $value ? wp_get_attachment_image_url( (int) $value, 'thumbnail' ) : '';
				echo '<div class="hbv-campo-imagem"><input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (int) $value ? (int) $value : '' ) . '" />'
					. '<div class="hbv-campo-imagem-previa">' . ( $url_previa ? '<img src="' . esc_url( $url_previa ) . '" alt="" style="max-width:120px;height:auto" />' : '' ) . '</div>'
					. '<p><button type="button" class="button hbv-escolher-imagem" data-alvo="' . esc_attr( $id ) . '">Escolher imagem</button> <button type="button" class="button hbv-remover-imagem" data-alvo="' . esc_attr( $id ) . '">Remover</button></p></div>';
				hbv_imagem_script();
				break;
			case 'data_br':
				echo '<input class="widefat hbv-mascara-data" type="text" inputmode="numeric" autocomplete="off" placeholder="dd/mm/aaaa" pattern="\d{2}/\d{2}/\d{4}" title="Use o formato dd/mm/aaaa" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( hbv_data_para_br( $value ) ) . '" />';
				hbv_mascara_data_script();
				break;
			case 'url':
				echo '<input class="widefat" type="url" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" />';
				break;
			default:
				echo '<input class="widefat" type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" />';
		}

		if ( ! empty( $f['help'] ) && empty( $f['icone'] ) ) {
			echo '<p class="description">' . esc_html( $f['help'] ) . '</p>';
		}
		echo '</div>';

	}

	if ( $split ) {
		echo '</div>';
		echo hbv_mapa_lugar_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML fixo, sem dados do usuário.
	}
	echo '</div>';
}

/**
 * Salva os campos.
 *
 * @param int     $post_id ID.
 * @param WP_Post $post    Conteúdo.
 */
function hbv_save_meta( $post_id, $post ) {
	if ( ! isset( $_POST['hbv_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hbv_meta_nonce'] ) ), 'hbv_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( hbv_fields_for( $post->post_type ) as $key => $field ) {
		$name = 'hbv_' . $key;
		if ( ! isset( $_POST[ $name ] ) ) {
			continue;
		}
		$value = hbv_sanitize_field( wp_unslash( $_POST[ $name ] ), $field );
		if ( '' === $value || 0 === $value ) {
			delete_post_meta( $post_id, $name );
		} else {
			update_post_meta( $post_id, $name, $value );
		}
	}
}
add_action( 'save_post', 'hbv_save_meta', 10, 2 );

/**
 * Data ISO (AAAA-MM-DD) para dd/mm/aaaa, como aparece no campo.
 *
 * @param string $iso Data ISO.
 * @return string
 */
function hbv_data_para_br( $iso ) {
	if ( preg_match( '#^(\d{4})-(\d{2})-(\d{2})$#', (string) $iso, $m ) ) {
		return $m[3] . '/' . $m[2] . '/' . $m[1];
	}
	return '';
}

/**
 * Aceita dd/mm/aaaa ou AAAA-MM-DD e devolve AAAA-MM-DD; vazio se a data não existir.
 *
 * @param string $valor Valor digitado.
 * @return string
 */
function hbv_data_normalizar( $valor ) {
	$valor = trim( (string) $valor );
	if ( preg_match( '#^(\d{2})/(\d{2})/(\d{4})$#', $valor, $m ) ) {
		return checkdate( (int) $m[2], (int) $m[1], (int) $m[3] ) ? $m[3] . '-' . $m[2] . '-' . $m[1] : '';
	}
	if ( preg_match( '#^(\d{4})-(\d{2})-(\d{2})$#', $valor, $m ) ) {
		return checkdate( (int) $m[2], (int) $m[3], (int) $m[1] ) ? $valor : '';
	}
	return '';
}

/**
 * Máscara dd/mm/aaaa para campos de data. Imprime o script uma vez por tela.
 */
function hbv_mascara_data_script() {
	static $impresso = false;
	if ( $impresso ) {
		return;
	}
	$impresso = true;
	echo '<script>document.addEventListener("input",function(e){if(!e.target.classList||!e.target.classList.contains("hbv-mascara-data"))return;var d=e.target.value.replace(/\D/g,"").slice(0,8),o=d;if(d.length>4){o=d.slice(0,2)+"/"+d.slice(2,4)+"/"+d.slice(4);}else if(d.length>2){o=d.slice(0,2)+"/"+d.slice(2);}e.target.value=o;});</script>';
}

/**
 * Seletor de imagem da biblioteca de mídia para o campo de capa. Imprime o script uma vez por tela.
 */
function hbv_imagem_script() {
	static $impresso = false;
	if ( $impresso ) {
		return;
	}
	$impresso = true;
	echo '<script>document.addEventListener("click",function(e){var b=e.target.closest&&e.target.closest(".hbv-escolher-imagem");if(b){e.preventDefault();var id=b.getAttribute("data-alvo");var frame=wp.media({title:"Capa",multiple:false,library:{type:"image"},button:{text:"Usar como capa"}});frame.on("select",function(){var a=frame.state().get("selection").first().toJSON();var campo=document.getElementById(id);campo.value=a.id;var u=a.sizes&&a.sizes.thumbnail?a.sizes.thumbnail.url:a.url;campo.parentNode.querySelector(".hbv-campo-imagem-previa").innerHTML="<img src=\""+u+"\" alt=\"\" style=\"max-width:120px;height:auto\" />";});frame.open();return;}var r=e.target.closest&&e.target.closest(".hbv-remover-imagem");if(r){e.preventDefault();var campo2=document.getElementById(r.getAttribute("data-alvo"));campo2.value="";campo2.parentNode.querySelector(".hbv-campo-imagem-previa").innerHTML="";}});</script>';
}

/**
 * Carrega a biblioteca de mídia na edição de obras, para o seletor de capa.
 *
 * @param string $hook Página atual.
 */
function hbv_capa_carregar_midia( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && 'hbv_obra' === $screen->post_type ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'hbv_capa_carregar_midia' );
