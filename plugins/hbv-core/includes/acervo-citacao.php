<?php
/**
 * Citação de itens do acervo no texto: biografias, lugares, logradouros, datas e fatos e
 * instituições. Shortcodes, índice de citações, "Citados neste texto" no post que cita e
 * "Citado em" na página citada. Obras e normas têm citação própria, que gera as referências.
 *
 * Uso no texto:  [hbv_pessoa id="123"]                     -> link com o título da biografia
 *                [hbv_logradouro id="45" texto="Rua tal"]  -> link com o texto informado
 *                [hbv_pessoa id="123" formato="fonte"]     -> (SOBRENOME, ano), de quem assina a página
 *
 * Vale o mesmo para [hbv_lugar], [hbv_fato] e [hbv_instituicao]. O formato "fonte" segue o
 * padrão de obras e normas: a página citada entra na seção Referências.
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Número máximo de itens nas listas "Citado em" e "Citados neste texto".
 */
define( 'HBV_CITACOES_LIMITE', 200 );

/**
 * Tipos que podem ser citados. A chave é o tipo de conteúdo e também o nome do shortcode.
 *
 * @return array tipo => título do grupo em "Citados neste texto".
 */
function hbv_acervo_citaveis() {
	return array(
		'hbv_pessoa'      => 'Biografias',
		'hbv_lugar'       => 'Lugares',
		'hbv_logradouro'  => 'Logradouros',
		'hbv_fato'        => 'Datas e fatos',
		'hbv_instituicao' => 'Instituições',
	);
}

/**
 * Meta, no post que cita, com os IDs citados de um tipo.
 *
 * @param string $tipo Tipo citado.
 * @return string
 */
function hbv_acervo_meta_citado( $tipo ) {
	return '_' . $tipo . '_citado';
}

/**
 * Shortcode de citação. O nome do shortcode é o tipo do item.
 *
 * @param array  $atts     Atributos: id e texto (opcional).
 * @param string $conteudo Não usado.
 * @param string $tag      Nome do shortcode.
 * @return string HTML.
 */
function hbv_acervo_shortcode( $atts, $conteudo, $tag ) {
	$a     = shortcode_atts(
		array(
			'id'      => 0,
			'texto'   => '',
			'formato' => 'nome',
		),
		$atts,
		$tag
	);
	$id    = absint( $a['id'] );
	$texto = trim( (string) $a['texto'] );
	if ( ! $id || get_post_type( $id ) !== $tag ) {
		return esc_html( $texto ); // A frase não fica com buraco se o ID estiver errado.
	}
	if ( 'fonte' === sanitize_key( $a['formato'] ) ) {
		$texto = hbv_pagina_citacao_fonte( $id ); // O formato fonte ignora o atributo texto.
	}
	if ( '' === $texto ) {
		$texto = get_the_title( $id );
	}
	$classe = 'hbv-' . substr( $tag, 4 ) . '-citacao';
	if ( 'publish' !== get_post_status( $id ) ) {
		return '<span class="' . esc_attr( $classe . ' ' . $classe . '--pendente' ) . '">' . esc_html( $texto ) . '</span>';
	}
	return '<a class="' . esc_attr( $classe ) . '" href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( $texto ) . '</a>';
}

/**
 * Registra os shortcodes.
 */
function hbv_acervo_registrar_shortcodes() {
	foreach ( array_keys( hbv_acervo_citaveis() ) as $tipo ) {
		add_shortcode( $tipo, 'hbv_acervo_shortcode' );
	}
}
hbv_acervo_registrar_shortcodes();

/**
 * Os resumos automáticos apagam shortcodes; os do acervo ficam, porque são palavras da frase.
 *
 * @param array $remover Shortcodes que serão apagados.
 * @return array
 */
function hbv_acervo_manter_no_resumo( $remover ) {
	return array_diff( $remover, array_keys( hbv_acervo_citaveis() ) );
}
add_filter( 'strip_shortcodes_tagnames', 'hbv_acervo_manter_no_resumo' );

/**
 * Guarda, no post, os itens do acervo que ele cita.
 *
 * @param int     $post_id ID.
 * @param WP_Post $post    Post.
 */
function hbv_acervo_indexar_citacoes( $post_id, $post ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	$tipos   = array_keys( hbv_acervo_citaveis() );
	$citados = array_fill_keys( $tipos, array() );
	$fontes  = array(); // Páginas citadas com formato="fonte": entram nas Referências.
	if ( preg_match_all( '/\[(' . implode( '|', $tipos ) . ')\b([^\]]*)\]/', (string) $post->post_content, $m, PREG_SET_ORDER ) ) {
		foreach ( $m as $achado ) {
			$atts = shortcode_parse_atts( $achado[2] );
			$id   = is_array( $atts ) && isset( $atts['id'] ) ? (int) $atts['id'] : 0;
			if ( ! $id || $id === (int) $post_id ) {
				continue;
			}
			$citados[ $achado[1] ][ $id ] = $id;
			if ( isset( $atts['formato'] ) && 'fonte' === sanitize_key( $atts['formato'] ) ) {
				$fontes[ $id ] = $id;
			}
		}
	}
	delete_post_meta( $post_id, '_hbv_fonte_citada' );
	foreach ( $fontes as $fonte_id ) {
		add_post_meta( $post_id, '_hbv_fonte_citada', $fonte_id, false );
	}
	foreach ( $citados as $tipo => $ids ) {
		$meta = hbv_acervo_meta_citado( $tipo );
		delete_post_meta( $post_id, $meta );
		foreach ( $ids as $id ) {
			add_post_meta( $post_id, $meta, $id, false );
		}
	}
}
add_action( 'save_post', 'hbv_acervo_indexar_citacoes', 32, 2 );

/**
 * Conteúdos publicados que citam um item do acervo.
 *
 * @param int $id ID do item citado.
 * @return WP_Post[]
 */
function hbv_acervo_citado_em( $id ) {
	$tipo = get_post_type( $id );
	if ( ! array_key_exists( $tipo, hbv_acervo_citaveis() ) ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'      => 'any',
			'post_status'    => 'publish',
			'posts_per_page' => HBV_CITACOES_LIMITE,
			'meta_key'       => hbv_acervo_meta_citado( $tipo ),
			'meta_value'     => (int) $id,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		)
	);
}

/**
 * Itens publicados do acervo que o post cita, agrupados por tipo.
 *
 * @param int $post_id ID do post que cita.
 * @return array tipo => WP_Post[]
 */
function hbv_acervo_citados( $post_id ) {
	$grupos = array();
	foreach ( array_keys( hbv_acervo_citaveis() ) as $tipo ) {
		$ids = array_filter( array_map( 'intval', (array) get_post_meta( $post_id, hbv_acervo_meta_citado( $tipo ), false ) ) );
		if ( ! $ids ) {
			continue;
		}
		$posts = get_posts(
			array(
				'post_type'      => $tipo,
				'post_status'    => 'publish',
				'post__in'       => array_slice( $ids, 0, HBV_CITACOES_LIMITE ),
				'posts_per_page' => HBV_CITACOES_LIMITE,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		);
		if ( $posts ) {
			$grupos[ $tipo ] = $posts;
		}
	}
	return $grupos;
}

/**
 * Lista de links para posts.
 *
 * @param WP_Post[] $posts  Posts.
 * @param string    $classe Classe da lista.
 * @return string
 */
function hbv_acervo_lista_html( $posts, $classe ) {
	$html = '<ul class="' . esc_attr( $classe ) . '">';
	foreach ( $posts as $p ) {
		$html .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
	}
	return $html . '</ul>';
}

/**
 * Abaixo do texto: seção "Citados neste texto".
 *
 * @param string $conteudo Conteúdo.
 * @return string
 */
function hbv_acervo_citados_conteudo( $conteudo ) {
	if ( doing_filter( 'get_the_excerpt' ) || ! is_singular() || ! in_the_loop() || ! is_main_query() || post_password_required() ) {
		return $conteudo;
	}
	$grupos = hbv_acervo_citados( get_the_ID() );
	if ( ! $grupos ) {
		return $conteudo;
	}
	$titulos = hbv_acervo_citaveis();
	$html    = '<section class="hbv-citados" aria-labelledby="hbv-citados-titulo"><h2 id="hbv-citados-titulo">Citados neste texto</h2>';
	foreach ( $grupos as $tipo => $posts ) {
		$html .= '<h3>' . esc_html( $titulos[ $tipo ] ) . '</h3>' . hbv_acervo_lista_html( $posts, 'hbv-citados__lista' );
	}
	return $conteudo . $html . '</section>';
}
add_filter( 'the_content', 'hbv_acervo_citados_conteudo', 24 );

/**
 * Na página do item citado: lista "Citado em".
 *
 * @param string $conteudo Conteúdo.
 * @return string
 */
function hbv_acervo_citado_em_conteudo( $conteudo ) {
	if ( doing_filter( 'get_the_excerpt' ) || ! is_singular( array_keys( hbv_acervo_citaveis() ) ) || ! in_the_loop() || ! is_main_query() || post_password_required() ) {
		return $conteudo;
	}
	$citadoras = hbv_acervo_citado_em( get_the_ID() );
	if ( ! $citadoras ) {
		return $conteudo;
	}
	return $conteudo . '<section class="hbv-citados" aria-labelledby="hbv-citado-em-titulo"><h2 id="hbv-citado-em-titulo">Citado em</h2>' . hbv_acervo_lista_html( $citadoras, 'hbv-citados__lista' ) . '</section>';
}
add_filter( 'the_content', 'hbv_acervo_citado_em_conteudo', 27 );

/**
 * API para o botão "Citar do acervo" no editor: busca itens pelo título.
 */
function hbv_acervo_registrar_api() {
	register_rest_route(
		'hbv/v1',
		'/acervo',
		array(
			'methods'             => 'GET',
			'callback'            => 'hbv_acervo_api_buscar',
			'permission_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
			'args'                => array(
				'tipo' => array(
					'type'     => 'string',
					'required' => true,
					'enum'     => array_keys( hbv_acervo_citaveis() ),
				),
				'q'    => array(
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'hbv_acervo_registrar_api' );

/**
 * Busca itens de um tipo pelo título.
 *
 * @param WP_REST_Request $req Requisição.
 * @return array
 */
function hbv_acervo_api_buscar( $req ) {
	$q = trim( (string) $req->get_param( 'q' ) );
	if ( '' === $q ) {
		return array();
	}
	$ids   = get_posts(
		array(
			'post_type'      => (string) $req->get_param( 'tipo' ),
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'posts_per_page' => 20,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			's'              => $q,
			'search_columns' => array( 'post_title' ),
		)
	);
	$itens = array();
	foreach ( $ids as $id ) {
		$itens[] = array(
			'id'     => (int) $id,
			'titulo' => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ),
			'status' => get_post_status( $id ),
		);
	}
	return $itens;
}

/**
 * Carrega o botão "Citar do acervo" no editor de blocos.
 */
function hbv_acervo_carregar_editor() {
	wp_enqueue_script(
		'hbv-citar-acervo',
		plugin_dir_url( HBV_CORE_DIR . 'hbv-core.php' ) . 'assets/citar-acervo.js',
		array( 'wp-rich-text', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-api-fetch', 'wp-i18n' ),
		hbv_core_asset_version( 'assets/citar-acervo.js' ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'hbv_acervo_carregar_editor' );
