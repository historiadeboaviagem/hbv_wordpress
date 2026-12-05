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
 * Campos por tipo de conteúdo.
 *
 * @param string $post_type Tipo de conteúdo.
 * @return array
 */
function hbv_fields_for( $post_type ) {
	$defs = array(
		'hbv_pessoa'      => array(
			'apelido'         => array(
				'help' => 'Como a pessoa é conhecida popularmente, quando for diferente do nome completo.',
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
				'help' => 'Cidade ou localidade onde a pessoa nasceu.',
				'label' => 'Local de nascimento',
				'type'  => 'text',
			),
			'falecimento'     => array(
				'help' => 'Data ou período do falecimento, em texto livre. Ex.: 03/05/1950, c. 1960.',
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
				'type'  => 'lista',
				'help'  => 'Aparece no índice alfabético. Ex.: professora, agropecuarista, bispo.',
			),
			'mandato'         => array(
				'label' => 'Mandato ou período de atuação',
				'type'  => 'text',
				'help'  => 'Ex.: Prefeito, 1948 a 1951.',
			),
		),
		'hbv_lugar'       => array(
			'lei' => array(
				'label' => 'Lei ou decreto',
				'type'  => 'post',
				'post_type' => 'hbv_norma',
				'help'  => 'Escolha uma norma cadastrada. Para cadastrar uma lei que não está na lista, crie-a em Normas Jurídicas ou use Buscar e importar.',
			),
			'lei_texto' => array(
				'help'      => 'Texto da lei como estava antes de ser cadastrada como norma. Só para consulta.',
				'label'     => 'Lei ou decreto (texto original)',
				'type'      => 'text',
				'editavel'  => false,
			),
			'tipo_localizacao' => array(
				'label'   => 'Tipo de localização',
				'type'    => 'select',
				'options' => array(
					'ponto'   => 'Ponto',
					'trajeto' => 'Trajeto',
					'area'    => 'Área',
				),
				'help'    => 'Ponto: um lugar sem extensão. Trajeto: um caminho, como uma rua ou um rio. Área: uma região, como um bairro, distrito ou localidade.',
			),
			'geometria' => array(
				'label' => 'Localização no mapa',
				'type'  => 'geojson',
				'help'  => 'Desenhe no mapa conforme o tipo escolhido. Para um endereço, use a busca.',
			),
		),
		'hbv_logradouro'  => array(
			'tipo'              => array(
				'help' => 'Tipo de via, que compõe o nome. Ex.: Rua, Avenida, Travessa.',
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
				'help' => 'Biografia da pessoa que dá nome à via, se houver.',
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
				'help' => 'Lugar onde fica a via. Normalmente é um lugar do tipo Bairro.',
				'label'     => 'Lugar',
				'type'      => 'post',
				'post_type' => 'hbv_lugar',
			),
			'lei'               => array(
				'help'      => 'Escolha a lei que deu o nome à via. Se ela não estiver na lista, cadastre-a em Normas Jurídicas.',
				'label'     => 'Lei de denominação',
				'type'      => 'post',
				'post_type' => 'hbv_norma',
			),
			'lei_texto'         => array(
				'help'     => 'Texto que estava no campo antes de a lei ser escolhida como norma. Só para consulta.',
				'label'    => 'Lei de denominação (texto original)',
				'type'     => 'text',
				'editavel' => false,
			),
			'nome_anterior'     => array(
				'help' => 'Nome que a via tinha antes da mudança, se houve.',
				'label' => 'Nome anterior',
				'type'  => 'text',
			),
			'tipo_localizacao' => array(
				'label'   => 'Tipo de localização',
				'type'    => 'select',
				'options' => array(
					'ponto'   => 'Ponto',
					'trajeto' => 'Trajeto',
					'area'    => 'Área',
				),
				'help'    => 'Ponto: um lugar sem extensão. Trajeto: um caminho, como uma rua ou um rio. Área: uma região, como um bairro, distrito ou localidade.',
			),
			'geometria' => array(
				'label' => 'Localização no mapa',
				'type'  => 'geojson',
				'help'  => 'Desenhe no mapa conforme o tipo escolhido. Para um endereço, use a busca.',
			),
		),
		'hbv_fato'        => array(
			'dia'   => array(
				'help' => 'Dia do fato, de 1 a 31. Deixe em branco se não se sabe.',
				'label' => 'Dia (1 a 31)',
				'type'  => 'number',
				'min'   => 1,
				'max'   => 31,
			),
			'mes'   => array(
				'help' => 'Mês do fato, de 1 a 12. Deixe em branco se não se sabe.',
				'label'   => 'Mês',
				'type'    => 'select',
				'options' => hbv_month_names(),
			),
			'ano'   => array(
				'help' => 'Ano do fato, entre 1500 e 2200.',
				'label' => 'Ano',
				'type'  => 'number',
				'min'   => 1500,
				'max'   => 2200,
			),
		),
		'hbv_obra'        => array(
			'tipo_referencia' => array(
				'label'   => 'Tipo de referência',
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
				'help' => 'Nome da revista ou do jornal onde o artigo ou a reportagem foi publicado.',
				'label' => 'Periódico (revista ou jornal)',
				'type'  => 'text',
			),
			'volume'    => array(
				'help' => 'Número do volume da publicação, se houver. Ex.: 12.',
				'label' => 'Volume',
				'type'  => 'text',
			),
			'instituicao' => array(
				'help' => 'Instituição onde a dissertação, a tese ou o documento de arquivo foi produzido ou está guardado.',
				'label' => 'Instituição (dissertação, tese ou arquivo)',
				'type'  => 'text',
			),
			'ano'     => array(
				'help' => 'Ano de publicação da obra. Ex.: 2007.',
				'label' => 'Ano',
				'type'  => 'text',
			),
			'editora' => array(
				'help' => 'Editora ou veículo de publicação, como site, jornal ou emissora.',
				'label' => 'Editora ou veículo',
				'type'  => 'text',
			),
			'local'   => array(
				'help' => 'Cidade de publicação. Aparece na referência e na citação.',
				'label' => 'Cidade',
				'type'  => 'text',
			),
			'link'    => array(
				'help' => 'Endereço na internet onde a obra pode ser lida ou assistida.',
				'label' => 'Link para a obra',
				'type'  => 'url',
			),
			'data_acesso' => array(
				'label' => 'Data de acesso',
				'type'  => 'data_br',
				'help'  => 'Para obras online. Em branco, a citação usa a data de hoje.',
			),
			'edicao'  => array(
				'help' => 'Número ou descrição da edição, quando não for a primeira. Ex.: 2ª ed.',
				'label' => 'Edição',
				'type'  => 'text',
			),
			'isbn'    => array(
				'help' => 'Número ISBN do livro, se houver.',
				'label' => 'ISBN',
				'type'  => 'text',
			),
			'paginas' => array(
				'help' => 'Páginas usadas, quando a obra é parte de outra, como um capítulo ou artigo. Ex.: 45-67.',
				'label' => 'Páginas',
				'type'  => 'text',
			),
			'tiragem' => array(
				'help' => 'Número de exemplares da tiragem, se a obra informar.',
				'label' => 'Tiragem',
				'type'  => 'text',
			),
			'estudio' => array(
				'help' => 'Estúdio ou gravadora, para filmes, vídeos e músicas.',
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
				'help' => 'Se a instituição é pública, privada ou mista.',
				'label'   => 'Rede',
				'type'    => 'select',
				'options' => array(
					'publica' => 'Pública',
					'privada' => 'Privada',
					'mista'   => 'Mista',
				),
			),
			'endereco'  => array(
				'help' => 'Rua, número e referência para encontrar a instituição.',
				'label' => 'Endereço',
				'type'  => 'text',
			),
			'telefone'  => array(
				'help' => 'Telefone para contato, com DDD. Ex.: (88) 3000-0000.',
				'label' => 'Telefone',
				'type'  => 'text',
			),
			'site'      => array(
				'help'  => 'Sites e redes sociais oficiais, um endereço por campo, começando por http:// ou https://. Endereços inválidos não são gravados.',
				'label' => 'Sites e redes sociais',
				'type'  => 'urls',
			),
			'fundacao'  => array(
				'help'  => 'Data completa de fundação ou inauguração (dd/mm/aaaa). Preenche dia, mês e ano. Se não souber o dia ou o mês, deixe em branco e preencha só o que souber.',
				'label' => 'Fundação ou inauguração',
				'type'  => 'data_br',
			),
			'fundacao_dia' => array(
				'help'  => 'Dia da fundação, se souber.',
				'label' => 'Fundação: dia',
				'type'  => 'number',
				'min'   => 1,
				'max'   => 31,
			),
			'fundacao_mes' => array(
				'help'    => 'Com o mês, a instituição aparece em "Datas e fatos" daquele mês.',
				'label'   => 'Fundação: mês',
				'type'    => 'select',
				'options' => hbv_month_names(),
			),
			'fundacao_ano' => array(
				'help'  => 'Ano da fundação, se souber.',
				'label' => 'Fundação: ano',
				'type'  => 'number',
				'min'   => 1500,
				'max'   => 2200,
			),
			'fato_fundacao' => array(
				'help'      => 'Se já existe um fato sobre a fundação, escolha-o: a data passa a vir dele e a instituição não se repete em "Datas e fatos" do mês.',
				'label'     => 'Fato de fundação',
				'type'      => 'post',
				'post_type' => 'hbv_fato',
			),
		),
		'hbv_norma'        => hbv_norma_campos(),
		'post'            => array(),
		'page'            => array(),
	);

	if ( ! isset( $defs[ $post_type ] ) ) {
		return array();
	}

	// Nenhuma ficha tem campo de fontes: as fontes são citações no texto (Citar obra).
	return $defs[ $post_type ];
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
		case 'url':
			return esc_url_raw( (string) $value );
		case 'urls':
			return hbv_urls_sanitizar( $value );
		case 'data_br':
			return hbv_data_normalizar( $value );
		case 'geojson':
			return hbv_geometria_sanitizar( $value );
		case 'lista':
			return hbv_lista_sanitizar( $value );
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
		if ( 'geojson' === $f['type'] ) {
			continue; // Vai para o mapa, abaixo.
		}
		$name  = 'hbv_' . $key;
		$id    = 'hbv_field_' . $key;
		$value = get_post_meta( $post->ID, $name, true );
		$full  = in_array( $f['type'], array( 'textarea' ), true ) ? ' full' : '';

		echo '<div class="' . esc_attr( trim( $full ) ) . '">';
		$icone = '';
		if ( ! empty( $f['help'] ) ) {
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
			case 'lista':
				echo hbv_campo_token_html( $key, $f, $post->ID, $value ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup montado com escape em hbv_campo_token_html().
				$legado = 'post' === $f['type'] ? hbv_relacao_texto_legado( $value ) : '';
				if ( '' !== $legado ) {
					echo '<p class="description">Texto gravado antes: <strong>' . esc_html( $legado ) . '</strong>. Ele continua na ficha até você escolher um registro.</p>';
				}
				break;
			case 'data_br':
				echo '<input class="widefat hbv-mascara-data" type="text" inputmode="numeric" autocomplete="off" placeholder="dd/mm/aaaa" pattern="\d{2}/\d{2}/\d{4}" title="Use o formato dd/mm/aaaa" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( hbv_data_para_br( $value ) ) . '" />';
				hbv_mascara_data_script();
				break;
			case 'urls':
				hbv_urls_campo( $name, $id, (string) $value );
				$recusados = get_transient( 'hbv_urls_recusadas_' . $post->ID );
				if ( $recusados ) {
					echo '<p class="description" role="alert"><strong>Endereço inválido, não gravado:</strong> ' . esc_html( implode( ', ', (array) $recusados ) ) . '</p>';
					delete_transient( 'hbv_urls_recusadas_' . $post->ID );
				}
				break;
			case 'url':
				echo '<input class="widefat" type="url" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" />';
				break;
			default:
				echo '<input class="widefat" type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" />';
		}

				echo '</div>';

	}

	if ( $split ) {
		echo '</div>';
	}
	if ( in_array( $post->post_type, hbv_tipos_com_mapa(), true ) ) {
		echo hbv_mapa_editor_markup( $post ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML montado com escape em hbv_mapa_editor_markup().
	}
	echo '</div>';
}

/**
 * Texto antigo guardado em um campo de relação (a migração gravou, por exemplo,
 * o nome da lei no lugar do ID da norma).
 *
 * @param mixed $valor Valor gravado.
 * @return string O texto, ou vazio se o valor for um ID ou não houver valor.
 */
function hbv_relacao_texto_legado( $valor ) {
	$valor = is_string( $valor ) ? trim( $valor ) : '';
	return ( '' === $valor || ctype_digit( $valor ) ) ? '' : $valor;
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

	$fields = hbv_fields_for( $post->post_type );
	foreach ( $fields as $key => $field ) {
		$name = 'hbv_' . $key;
		if ( ! isset( $_POST[ $name ] ) ) {
			continue;
		}
		$value = hbv_sanitize_field( wp_unslash( $_POST[ $name ] ), $field );
		if ( 'urls' === $field['type'] ) {
			$recusados = array();
			foreach ( hbv_urls_lista( wp_unslash( $_POST[ $name ] ) ) as $url ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- validado por hbv_url_valida().
				if ( '' === hbv_url_valida( $url ) ) {
					$recusados[] = sanitize_text_field( $url );
				}
			}
			if ( $recusados ) {
				set_transient( 'hbv_urls_recusadas_' . $post_id, $recusados, 10 * MINUTE_IN_SECONDS );
			}
		}
		if ( 'post' === $field['type'] ) {
			$legado = hbv_relacao_texto_legado( get_post_meta( $post_id, $name, true ) );
			if ( '' !== $legado ) {
				if ( ! $value ) {
					continue; // Nada escolhido: o texto antigo não pode ser apagado.
				}
				// Registro escolhido: o texto antigo vai para o campo de consulta, se houver.
				if ( isset( $fields[ $key . '_texto' ] ) && '' === (string) get_post_meta( $post_id, $name . '_texto', true ) ) {
					update_post_meta( $post_id, $name . '_texto', wp_slash( $legado ) );
				}
			}
		}
		if ( '' === $value || 0 === $value ) {
			delete_post_meta( $post_id, $name );
		} else {
			update_post_meta( $post_id, $name, wp_slash( $value ) );
		}
	}
	// A data completa vale sobre o que estiver nos campos de dia, mês e ano.
	hbv_fundacao_derivar( $post_id );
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

