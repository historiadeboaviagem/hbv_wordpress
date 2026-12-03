<?php
/**
 * Citação de obras (livros, artigos, documentos) no texto: shortcode [hbv_obra],
 * índice de citações e referência ABNT.
 *
 * Uso no texto:  [hbv_obra id="123" pagina="34"]  -> (NASCIMENTO, 2002, p. 34)
 *                [hbv_obra id="123"]               -> (NASCIMENTO, 2002)
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sobrenome em maiúsculas, a partir do campo Autor (SOBRENOME, Nome).
 *
 * @param int $id ID da obra.
 * @return string
 */
function hbv_obra_sobrenome( $id ) {
	$autor = trim( (string) get_post_meta( $id, 'hbv_autor', true ) );
	if ( '' === $autor ) {
		return '';
	}
	$partes = explode( ',', $autor, 2 );
	return mb_strtoupper( trim( $partes[0] ), 'UTF-8' );
}

/**
 * Autor como na referência: SOBRENOME em maiúsculas, seguido do nome.
 *
 * @param int $id ID da obra.
 * @return string
 */
function hbv_obra_autor_abnt( $id ) {
	$autor = trim( (string) get_post_meta( $id, 'hbv_autor', true ) );
	if ( '' === $autor ) {
		return '';
	}
	$partes = explode( ',', $autor, 2 );
	$sobrenome = mb_strtoupper( trim( $partes[0] ), 'UTF-8' );
	return isset( $partes[1] ) ? $sobrenome . ', ' . trim( $partes[1] ) : $sobrenome;
}

/**
 * Referência ABNT de uma obra.
 *
 * Ex.: NASCIMENTO, Cícero Pinto do. Memórias de Minha Terra. 2. ed. Fortaleza: Encaixe, 2002.
 *
 * @param int $id ID da obra.
 * @return string
 */
function hbv_obra_abnt( $id ) {
	$partes = array();
	$autor  = hbv_obra_autor_abnt( $id );
	if ( '' !== $autor ) {
		$partes[] = rtrim( $autor, '.' ) . '.';
	}
	$partes[] = rtrim( get_the_title( $id ), '.' ) . '.';

	$edicao = trim( (string) get_post_meta( $id, 'hbv_edicao', true ) );
	if ( '' !== $edicao ) {
		$partes[] = rtrim( $edicao, '.' ) . '.';
	}

	$local   = trim( (string) get_post_meta( $id, 'hbv_local', true ) );
	$editora = trim( (string) get_post_meta( $id, 'hbv_editora', true ) );
	$ano     = trim( (string) get_post_meta( $id, 'hbv_ano', true ) );
	$pub     = '';
	if ( '' !== $local && '' !== $editora ) {
		$pub = $local . ': ' . $editora;
	} elseif ( '' !== $local || '' !== $editora ) {
		$pub = '' !== $local ? $local : $editora;
	}
	if ( '' !== $ano ) {
		$pub = '' !== $pub ? $pub . ', ' . $ano : $ano;
	}
	if ( '' !== $pub ) {
		$partes[] = rtrim( $pub, '.' ) . '.';
	}

	$link = trim( (string) get_post_meta( $id, 'hbv_link', true ) );
	if ( '' !== $link ) {
		$partes[] = 'Disponível em: ' . $link . '.';
	}
	return implode( ' ', $partes );
}

/**
 * Citação no texto: (SOBRENOME, ano, p. X).
 *
 * @param int    $id     ID da obra.
 * @param string $pagina Página ou intervalo, opcional.
 * @return string
 */
function hbv_obra_citacao( $id, $pagina = '' ) {
	$sobrenome = hbv_obra_sobrenome( $id );
	$ano       = trim( (string) get_post_meta( $id, 'hbv_ano', true ) );
	$partes    = array_filter( array( $sobrenome, $ano ), 'strlen' );
	if ( '' !== trim( $pagina ) ) {
		$partes[] = 'p. ' . trim( $pagina );
	}
	return '(' . implode( ', ', $partes ) . ')';
}

/**
 * Shortcode [hbv_obra id="" pagina=""].
 *
 * @param array $atts Atributos.
 * @return string HTML.
 */
function hbv_obra_shortcode( $atts ) {
	$a  = shortcode_atts(
		array(
			'id'     => 0,
			'pagina' => '',
		),
		$atts,
		'hbv_obra'
	);
	$id = absint( $a['id'] );
	if ( ! $id || 'hbv_obra' !== get_post_type( $id ) ) {
		return '';
	}
	$texto = hbv_obra_citacao( $id, $a['pagina'] );
	if ( 'publish' !== get_post_status( $id ) ) {
		return '<span class="hbv-obra-citacao hbv-obra-citacao--pendente">' . esc_html( $texto ) . '</span>';
	}
	return '<a class="hbv-obra-citacao" href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( $texto ) . '</a>';
}
add_shortcode( 'hbv_obra', 'hbv_obra_shortcode' );

/**
 * Guarda, no post, as obras que ele cita pelo shortcode.
 *
 * @param int     $post_id ID.
 * @param WP_Post $post    Post.
 */
function hbv_obra_indexar_citacoes( $post_id, $post ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	$ids = array();
	if ( preg_match_all( '/\[hbv_obra\b[^\]]*\bid=["\']?(\d+)/', (string) $post->post_content, $m ) ) {
		$ids = array_unique( array_map( 'intval', $m[1] ) );
	}
	delete_post_meta( $post_id, '_hbv_obra_citada' );
	foreach ( $ids as $obra_id ) {
		add_post_meta( $post_id, '_hbv_obra_citada', $obra_id, false );
	}
}
add_action( 'save_post', 'hbv_obra_indexar_citacoes', 31, 2 );

/**
 * Posts que citam a obra.
 *
 * @param int $obra_id ID da obra.
 * @return WP_Post[]
 */
function hbv_obra_citada_em( $obra_id ) {
	return get_posts(
		array(
			'post_type'      => 'any',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'meta_key'       => '_hbv_obra_citada',
			'meta_value'     => (int) $obra_id,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		)
	);
}

/**
 * Na página da obra: citação e lista "Citada em".
 *
 * @param string $conteudo Conteúdo.
 * @return string
 */
function hbv_obra_conteudo( $conteudo ) {
	if ( ! is_singular( 'hbv_obra' ) || ! in_the_loop() || ! is_main_query() ) {
		return $conteudo;
	}
	$id    = get_the_ID();
	$topo  = '';
	$lista = '';
	$citadoras = hbv_obra_citada_em( $id );
	if ( $citadoras ) {
		$lista = '<h2>Citada em</h2><ul class="hbv-obra-citada-em">';
		foreach ( $citadoras as $p ) {
			$lista .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
		}
		$lista .= '</ul>';
	}
	return $topo . $conteudo . $lista;
}
add_filter( 'the_content', 'hbv_obra_conteudo', 26 );
