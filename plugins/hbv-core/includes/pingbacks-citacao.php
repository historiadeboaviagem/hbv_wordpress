<?php
/**
 * Pingbacks já substituídos por citação. Quando Y cita X com um shortcode, a página de X
 * mostra Y em "Citado em"; o pingback antigo de Y em X repete a informação e deixa de ser
 * exibido. Nada é apagado do banco.
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Meta que indexa quem cita um conteúdo.
 *
 * @param int $id ID do conteúdo citado.
 * @return string Vazio se o tipo não pode ser citado.
 */
function hbv_meta_de_quem_cita( $id ) {
	$tipo = get_post_type( $id );
	if ( 'hbv_obra' === $tipo ) {
		return '_hbv_obra_citada';
	}
	if ( hbv_norma_slug() === $tipo ) {
		return '_hbv_norma_citada';
	}
	return array_key_exists( $tipo, hbv_acervo_citaveis() ) ? hbv_acervo_meta_citado( $tipo ) : '';
}

/**
 * Caminho de um endereço, para comparação: decodificado, em minúsculas, sem barras nas pontas.
 *
 * @param string $url Endereço ou caminho.
 * @return string
 */
function hbv_caminho_comparavel( $url ) {
	return strtolower( trim( rawurldecode( (string) wp_parse_url( $url, PHP_URL_PATH ) ), '/' ) );
}

/**
 * O endereço é deste acervo? Aceita o domínio atual e os de historiadeboaviagem.com.br.
 *
 * @param string $url Endereço.
 * @return bool
 */
function hbv_url_do_acervo( $url ) {
	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	if ( '' === $host ) {
		return false;
	}
	return strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) === $host
		|| (bool) preg_match( '/(^|\.)historiadeboaviagem\.com\.br$/', $host );
}

/**
 * Caminhos, atuais e antigos, dos conteúdos publicados que citam o conteúdo.
 *
 * @param int $id ID do conteúdo citado.
 * @return array caminho => true
 */
function hbv_caminhos_de_quem_cita( $id ) {
	$meta = hbv_meta_de_quem_cita( $id );
	if ( '' === $meta ) {
		return array();
	}
	$citadoras = get_posts(
		array(
			'post_type'      => 'any',
			'post_status'    => 'publish',
			'posts_per_page' => HBV_CITACOES_LIMITE,
			'meta_key'       => $meta,
			'meta_value'     => (int) $id,
			'no_found_rows'  => true,
		)
	);
	$caminhos  = array();
	foreach ( $citadoras as $p ) {
		$enderecos = array_merge( array( get_permalink( $p ) ), (array) get_post_meta( $p->ID, '_hbv_caminho_antigo', false ) );
		foreach ( $enderecos as $endereco ) {
			$caminho = hbv_caminho_comparavel( (string) $endereco );
			if ( '' !== $caminho ) {
				$caminhos[ $caminho ] = true;
			}
		}
	}
	return $caminhos;
}

/**
 * Retira da exibição os pingbacks cujo remetente já cita este conteúdo.
 *
 * @param WP_Comment[] $comentarios Comentários da página.
 * @param int          $post_id     ID do conteúdo.
 * @return WP_Comment[]
 */
function hbv_ocultar_pingbacks_citados( $comentarios, $post_id ) {
	$caminhos = null;
	foreach ( $comentarios as $i => $c ) {
		if ( ! in_array( $c->comment_type, array( 'pingback', 'trackback' ), true ) || ! hbv_url_do_acervo( $c->comment_author_url ) ) {
			continue;
		}
		if ( null === $caminhos ) {
			$caminhos = hbv_caminhos_de_quem_cita( $post_id ); // Só consulta se houver pingback.
			if ( ! $caminhos ) {
				break;
			}
		}
		if ( isset( $caminhos[ hbv_caminho_comparavel( $c->comment_author_url ) ] ) ) {
			unset( $comentarios[ $i ] );
		}
	}
	return array_values( $comentarios );
}
add_filter( 'comments_array', 'hbv_ocultar_pingbacks_citados', 10, 2 );
