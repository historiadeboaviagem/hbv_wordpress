<?php
/**
 * Campos de token (componente oficial do WordPress, FormTokenField) para:
 * - relações com um registro (tipo 'post'): busca com uma escolha;
 * - vários valores de texto (tipo 'lista'): tokens digitados ou escolhidos entre os já usados.
 *
 * Os valores de 'lista' são gravados como texto separado por "; ", então a exibição
 * antiga (texto simples) continua valendo.
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tipos de conteúdo que têm algum campo de token.
 *
 * @return string[]
 */
function hbv_campos_token_tipos() {
	$tipos = array();
	foreach ( array( 'hbv_pessoa', 'hbv_lugar', 'hbv_logradouro', 'hbv_fato', 'hbv_obra', 'hbv_instituicao', 'hbv_norma' ) as $pt ) {
		foreach ( hbv_fields_for( $pt ) as $f ) {
			if ( in_array( $f['type'], array( 'post', 'lista' ), true ) ) {
				$tipos[] = $pt;
				break;
			}
		}
	}
	return $tipos;
}

/**
 * Carrega o componente de tokens só nas telas de edição dos tipos que o usam.
 */
function hbv_campos_token_enqueue() {
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, hbv_campos_token_tipos(), true ) ) {
		return;
	}
	wp_enqueue_style( 'wp-components' );
	wp_enqueue_script(
		'hbv-campos-token',
		plugin_dir_url( HBV_CORE_DIR . 'hbv-core.php' ) . 'assets/campos-token.js',
		array( 'wp-element', 'wp-components' ),
		hbv_core_asset_version( 'assets/campos-token.js' ),
		true
	);
	wp_localize_script(
		'hbv-campos-token',
		'hbvCamposToken',
		array(
			'rest'  => esc_url_raw( rest_url( 'hbv/v1/' ) ),
			'nonce' => wp_create_nonce( 'wp_rest' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'hbv_campos_token_enqueue' );

/**
 * Rotas para o componente: busca de registros e valores já usados.
 */
function hbv_campos_token_rotas() {
	register_rest_route(
		'hbv/v1',
		'/buscar',
		array(
			'methods'             => 'GET',
			'permission_callback' => static function () {
				return current_user_can( 'edit_posts' );
			},
			'args'                => array(
				'tipo' => array( 'sanitize_callback' => 'sanitize_key' ),
				'q'    => array( 'sanitize_callback' => 'sanitize_text_field' ),
			),
			'callback'            => static function ( WP_REST_Request $req ) {
				$tipo = $req->get_param( 'tipo' );
				if ( ! in_array( $tipo, hbv_campos_token_tipos(), true ) && ! in_array( $tipo, array( 'hbv_pessoa', 'hbv_lugar', 'hbv_norma', 'hbv_fato' ), true ) ) {
					return new WP_Error( 'hbv_tipo', 'Tipo inválido.', array( 'status' => 400 ) );
				}
				$itens = get_posts(
					array(
						'post_type'        => $tipo,
						'post_status'      => array( 'publish', 'private', 'draft' ),
						's'                => (string) $req->get_param( 'q' ),
						'posts_per_page'   => 20,
						'orderby'          => 'title',
						'order'            => 'ASC',
						'no_found_rows'    => true,
						'suppress_filters' => true,
					)
				);
				return array_map(
					static function ( $p ) {
						return array(
							'id'     => (int) $p->ID,
							'titulo' => get_the_title( $p ),
						);
					},
					$itens
				);
			},
		)
	);

	register_rest_route(
		'hbv/v1',
		'/valores',
		array(
			'methods'             => 'GET',
			'permission_callback' => static function () {
				return current_user_can( 'edit_posts' );
			},
			'args'                => array(
				'tipo'  => array( 'sanitize_callback' => 'sanitize_key' ),
				'campo' => array( 'sanitize_callback' => 'sanitize_key' ),
			),
			'callback'            => static function ( WP_REST_Request $req ) {
				global $wpdb;
				$tipo  = $req->get_param( 'tipo' );
				$campo = 'hbv_' . $req->get_param( 'campo' );
				$lista = $wpdb->get_col(
					$wpdb->prepare(
						"SELECT DISTINCT m.meta_value FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE p.post_type = %s AND m.meta_key = %s AND m.meta_value <> ''",
						$tipo,
						$campo
					)
				);
				$valores = array();
				foreach ( $lista as $linha ) {
					foreach ( explode( ';', $linha ) as $v ) {
						$v = trim( $v );
						if ( '' !== $v ) {
							$valores[ $v ] = true;
						}
					}
				}
				$valores = array_keys( $valores );
				sort( $valores, SORT_NATURAL | SORT_FLAG_CASE );
				return array_slice( $valores, 0, 500 );
			},
		)
	);
}
add_action( 'rest_api_init', 'hbv_campos_token_rotas' );

/**
 * Sanitiza uma lista de valores (campo 'lista'): separa por ";", remove vazios e repetidos.
 *
 * @param mixed $valor Valor enviado.
 * @return string
 */
function hbv_lista_sanitizar( $valor ) {
	$itens = array();
	foreach ( explode( ';', (string) $valor ) as $v ) {
		$v = trim( sanitize_text_field( $v ) );
		if ( '' !== $v && ! in_array( $v, $itens, true ) ) {
			$itens[] = $v;
		}
	}
	return implode( '; ', $itens );
}

/**
 * Texto para exibir uma lista: "Professor; Vereador" vira "Professor, Vereador".
 *
 * @param string $valor Valor gravado.
 * @return string
 */
function hbv_lista_texto( $valor ) {
	return str_replace( '; ', ', ', (string) $valor );
}

/**
 * Markup do campo de token (relação ou lista), para a caixa de edição.
 *
 * @param string  $key     Chave do campo.
 * @param array   $f       Definição do campo.
 * @param int     $post_id ID do registro.
 * @param mixed   $value   Valor atual.
 * @return string HTML.
 */
function hbv_campo_token_html( $key, $f, $post_id, $value ) {
	$id   = 'hbv_field_' . $key;
	$name = 'hbv_' . $key;

	if ( 'post' === $f['type'] ) {
		$atual = (int) $value;
		$dados = array(
			'modo'  => 'unico',
			'tipo'  => $f['post_type'],
			'campo' => $id,
			'valor' => $atual ? array( 'id' => $atual, 'titulo' => get_the_title( $atual ) ) : null,
		);
		$hidden = '<input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $atual ) . '" />';
	} else {
		$dados = array(
			'modo'  => 'varios',
			'tipo'  => get_post_type( $post_id ),
			'campo' => $key,
			'valor' => array_values( array_filter( array_map( 'trim', explode( ';', (string) $value ) ) ) ),
		);
		$hidden = '<input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '" />';
	}

	return '<div class="hbv-token-campo" data-campo="' . esc_attr( wp_json_encode( $dados ) ) . '" data-alvo="' . esc_attr( $id ) . '"></div>' . $hidden;
}
