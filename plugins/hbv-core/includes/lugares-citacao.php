<?php
/**
 * Citação de lugares no texto: shortcode [hbv_lugar], índice de citações e
 * "Citado em" na página do lugar. Mesmo mecanismo das obras e das normas.
 *
 * Uso no texto:  [hbv_lugar id="123"]  -> link para o lugar com o nome dele
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shortcode [hbv_lugar id="".
 *
 * @param array $atts Atributos.
 * @return string HTML.
 */
function hbv_lugar_shortcode( $atts ) {
	$a  = shortcode_atts( array( 'id' => 0 ), $atts, 'hbv_lugar' );
	$id = absint( $a['id'] );
	if ( ! $id || 'hbv_lugar' !== get_post_type( $id ) ) {
		return '';
	}
	$titulo = get_the_title( $id );
	if ( 'publish' !== get_post_status( $id ) ) {
		return '<span class="hbv-lugar-citacao hbv-lugar-citacao--pendente">' . esc_html( $titulo ) . '</span>';
	}
	return '<a class="hbv-lugar-citacao" href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( $titulo ) . '</a>';
}
add_shortcode( 'hbv_lugar', 'hbv_lugar_shortcode' );

/**
 * Guarda, no post, os lugares que ele cita pelo shortcode.
 *
 * @param int     $post_id ID.
 * @param WP_Post $post    Post.
 */
function hbv_lugar_indexar_citacoes( $post_id, $post ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	$ids = array();
	if ( preg_match_all( '/\[hbv_lugar\b[^\]]*\bid=["\']?(\d+)/', (string) $post->post_content, $m ) ) {
		$ids = array_unique( array_map( 'intval', $m[1] ) );
	}
	delete_post_meta( $post_id, '_hbv_lugar_citado' );
	foreach ( $ids as $lugar_id ) {
		add_post_meta( $post_id, '_hbv_lugar_citado', $lugar_id, false );
	}
}
add_action( 'save_post', 'hbv_lugar_indexar_citacoes', 32, 2 );

/**
 * Conteúdos que citam o lugar.
 *
 * @param int $lugar_id ID do lugar.
 * @return WP_Post[]
 */
function hbv_lugar_citado_em( $lugar_id ) {
	return get_posts(
		array(
			'post_type'      => 'any',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'meta_key'       => '_hbv_lugar_citado',
			'meta_value'     => (int) $lugar_id,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		)
	);
}

/**
 * Na página do lugar: lista "Citado em".
 *
 * @param string $conteudo Conteúdo.
 * @return string
 */
function hbv_lugar_conteudo( $conteudo ) {
	if ( ! is_singular( 'hbv_lugar' ) || ! in_the_loop() || ! is_main_query() ) {
		return $conteudo;
	}
	$citadoras = hbv_lugar_citado_em( get_the_ID() );
	if ( ! $citadoras ) {
		return $conteudo;
	}
	$lista = '<h2>Citado em</h2><ul class="hbv-lugar-citado-em">';
	foreach ( $citadoras as $p ) {
		$lista .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
	}
	return $conteudo . $lista . '</ul>';
}
add_filter( 'the_content', 'hbv_lugar_conteudo', 27 );

/**
 * API para o botão "Citar local" no editor: busca lugares pelo nome.
 */
function hbv_lugar_registrar_api() {
	register_rest_route(
		'hbv/v1',
		'/lugares',
		array(
			'methods'             => 'GET',
			'callback'            => 'hbv_lugar_api_buscar',
			'permission_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
			'args'                => array(
				'q' => array(
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'hbv_lugar_registrar_api' );

/**
 * Busca lugares pelo nome.
 *
 * @param WP_REST_Request $req Requisição.
 * @return array
 */
function hbv_lugar_api_buscar( $req ) {
	$q = trim( (string) $req->get_param( 'q' ) );
	if ( '' === $q ) {
		return array();
	}
	$ids = get_posts(
		array(
			'post_type'      => 'hbv_lugar',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'posts_per_page' => 20,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			's'              => $q,
		)
	);
	$itens = array();
	foreach ( $ids as $id ) {
		$itens[] = array(
			'id'     => (int) $id,
			'titulo' => get_the_title( $id ),
			'status' => get_post_status( $id ),
		);
	}
	return $itens;
}

/**
 * Carrega o botão "Citar local" no editor de blocos.
 */
function hbv_lugar_carregar_editor() {
	$url = plugin_dir_url( HBV_CORE_DIR . 'hbv-core.php' ) . 'assets/citar-local.js';
	wp_enqueue_script(
		'hbv-citar-local',
		$url,
		array( 'wp-rich-text', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-api-fetch', 'wp-i18n' ),
		hbv_core_asset_version( 'assets/citar-local.js' ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'hbv_lugar_carregar_editor' );
