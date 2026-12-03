<?php
/**
 * Filtros nas listagens do admin: taxonomias (temas, papéis, tipos, autoria)
 * e campos de seleção (tipo de referência, esfera, tipo de norma).
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Filtros de cada listagem. "tax" usa o nome da taxonomia; "meta" usa a chave do campo
 * (sem o prefixo hbv_) e as opções vêm da própria ficha.
 *
 * @return array
 */
function hbv_filtros_listagem_config() {
	$tema = 'Todos os temas';

	return array(
		'hbv_pessoa'      => array(
			'tax' => array(
				'hbv_papel' => 'Todos os papéis na história',
				'hbv_tema'  => $tema,
			),
		),
		'hbv_lugar'       => array(
			'tax' => array(
				'hbv_tipo_lugar' => 'Todos os tipos de lugar',
				'hbv_tema'       => $tema,
			),
		),
		'hbv_logradouro'  => array(
			'tax' => array(
				'hbv_tema' => $tema,
			),
		),
		'hbv_fato'        => array(
			'tax' => array(
				'hbv_tema' => $tema,
			),
		),
		'hbv_obra'        => array(
			'tax'  => array(
				'hbv_tema'      => $tema,
				'hbv_tipo_obra' => 'Todos os tipos de obra',
				'hbv_autoria'   => 'Todas as autorias',
			),
			'meta' => array(
				'tipo_referencia' => array(
					'todos'  => 'Todos os tipos de referência',
					'opcoes' => hbv_fields_for( 'hbv_obra' )['tipo_referencia']['options'],
				),
			),
		),
		'hbv_instituicao' => array(
			'tax' => array(
				'hbv_tipo_instituicao' => 'Todos os tipos de instituição',
				'hbv_tema'             => $tema,
			),
		),
		'hbv_norma'       => array(
			'meta' => array(
				'esfera' => array(
					'todos'  => 'Todas as esferas',
					'opcoes' => hbv_norma_campos()['esfera']['options'],
				),
				'tipo'   => array(
					'todos'  => 'Todos os tipos de norma',
					'opcoes' => hbv_norma_campos()['tipo']['options'],
				),
			),
		),
	);
}

/**
 * Desenha os filtros acima da tabela da listagem.
 *
 * @param string $post_type Tipo de conteúdo da listagem.
 */
function hbv_filtros_listagem_render( $post_type ) {
	$cfg = hbv_filtros_listagem_config();
	if ( ! isset( $cfg[ $post_type ] ) ) {
		return;
	}

	foreach ( isset( $cfg[ $post_type ]['tax'] ) ? $cfg[ $post_type ]['tax'] : array() as $tax => $todos ) {
		$atual = isset( $_GET[ $tax ] ) ? sanitize_title( wp_unslash( $_GET[ $tax ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		wp_dropdown_categories(
			array(
				'taxonomy'        => $tax,
				'name'            => $tax,
				'value_field'     => 'slug',
				'selected'        => $atual,
				'show_option_all' => $todos,
				'hide_empty'      => false,
				'hierarchical'    => true,
				'orderby'         => 'name',
				'show_count'      => false,
			)
		);
	}

	foreach ( isset( $cfg[ $post_type ]['meta'] ) ? $cfg[ $post_type ]['meta'] : array() as $chave => $def ) {
		$param = 'hbv_f_' . $chave;
		$atual = isset( $_GET[ $param ] ) ? sanitize_text_field( wp_unslash( $_GET[ $param ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<select name="' . esc_attr( $param ) . '" id="' . esc_attr( $param ) . '">';
		echo '<option value="">' . esc_html( $def['todos'] ) . '</option>';
		foreach ( $def['opcoes'] as $valor => $rotulo ) {
			echo '<option value="' . esc_attr( $valor ) . '"' . selected( $atual, $valor, false ) . '>' . esc_html( $rotulo ) . '</option>';
		}
		echo '</select>';
	}
}
add_action( 'restrict_manage_posts', 'hbv_filtros_listagem_render' );

/**
 * Aplica os filtros de campo (meta) na consulta da listagem.
 *
 * @param WP_Query $query Consulta.
 */
function hbv_filtros_listagem_query( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	$cfg = hbv_filtros_listagem_config();
	$pt  = $query->get( 'post_type' );
	if ( ! $pt || ! isset( $cfg[ $pt ]['meta'] ) ) {
		return;
	}

	$meta_query = (array) $query->get( 'meta_query' );
	foreach ( array_keys( $cfg[ $pt ]['meta'] ) as $chave ) {
		$param = 'hbv_f_' . $chave;
		if ( isset( $_GET[ $param ] ) && '' !== $_GET[ $param ] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$meta_query[] = array(
				'key'   => 'hbv_' . $chave,
				'value' => sanitize_text_field( wp_unslash( $_GET[ $param ] ) ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			);
		}
	}
	if ( count( $meta_query ) ) {
		$query->set( 'meta_query', $meta_query );
	}
}
add_action( 'pre_get_posts', 'hbv_filtros_listagem_query' );
