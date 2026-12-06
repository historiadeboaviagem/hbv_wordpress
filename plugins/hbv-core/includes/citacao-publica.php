<?php
/**
 * Citação das páginas do acervo: botão "Citar" (ABNT) e lista de referências
 * das normas citadas, mostrada quando o revisor marca a opção.
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Nome da entidade autora das páginas do site, para a referência ABNT.
 */
define( 'HBV_SITE_AUTOR', 'HISTÓRIA DE BOA VIAGEM' );
define( 'HBV_SITE_NOME', 'História de Boa Viagem' );

/**
 * Data de acesso no padrão ABNT: 02 dez. 2026.
 *
 * @return string
 */
function hbv_abnt_data_acesso() {
	$meses = array( 'jan.', 'fev.', 'mar.', 'abr.', 'maio', 'jun.', 'jul.', 'ago.', 'set.', 'out.', 'nov.', 'dez.' );
	$t     = current_time( 'timestamp' );
	return date_i18n( 'd', $t ) . ' ' . $meses[ (int) date_i18n( 'n', $t ) - 1 ] . ' ' . date_i18n( 'Y', $t );
}

/**
 * Data ISO (AAAA-MM-DD) no padrão ABNT: 02 dez. 2026. Vazio se a data não for válida.
 *
 * @param string $iso Data ISO.
 * @return string
 */
function hbv_abnt_data_iso( $iso ) {
	if ( ! preg_match( '#^(\d{4})-(\d{2})-(\d{2})$#', (string) $iso, $m ) ) {
		return '';
	}
	$meses = array( 'jan.', 'fev.', 'mar.', 'abr.', 'maio', 'jun.', 'jul.', 'ago.', 'set.', 'out.', 'nov.', 'dez.' );
	return $m[3] . ' ' . $meses[ (int) $m[2] - 1 ] . ' ' . $m[1];
}

/**
 * Jurisdição da norma na referência ABNT.
 *
 * @param string $esfera Esfera.
 * @return string
 */
function hbv_abnt_jurisdicao( $esfera ) {
	$mapa = array(
		'municipal' => 'BOA VIAGEM (CE)',
		'estadual'  => 'CEARÁ',
		'federal'   => 'BRASIL',
	);
	return isset( $mapa[ $esfera ] ) ? $mapa[ $esfera ] : '';
}

/**
 * Referência ABNT de uma norma.
 *
 * @param int $id ID da norma.
 * @return string
 */
function hbv_norma_abnt( $id ) {
	$esfera = (string) get_post_meta( $id, 'hbv_esfera', true );
	$citacao = hbv_norma_formatar( $id, 'extenso' );
	$ementa  = rtrim( trim( (string) get_post_meta( $id, 'hbv_ementa', true ) ), '.' );
	$url     = (string) get_post_meta( $id, 'hbv_url_oficial', true );

	$texto = hbv_abnt_jurisdicao( $esfera ) . '. ' . $citacao . '.';
	if ( '' !== $ementa ) {
		$texto .= ' ' . $ementa . '.';
	}
	if ( '' !== $url ) {
		$texto .= ' Disponível em: ' . $url . '. Acesso em: ' . hbv_abnt_data_acesso() . '.';
	}
	return $texto;
}

/**
 * Autor de uma página do site: a pessoa que a assina (autor do post), pelo nome de exibição,
 * que é o que a página mostra. O último nome é o sobrenome; sufixos de parentesco ficam junto
 * dele ("Silva Júnior").
 *
 * @param int $id ID do post.
 * @return array sobrenome (em maiúsculas) e prenomes; vazio se não houver autor com nome.
 */
function hbv_autor_da_pagina( $id ) {
	$user = get_userdata( (int) get_post_field( 'post_author', $id ) );
	if ( ! $user ) {
		return array();
	}
	$nome = trim( (string) $user->display_name );
	if ( '' === $nome || false !== strpos( $nome, '@' ) ) {
		return array();
	}
	$partes = preg_split( '/\s+/u', $nome );
	if ( count( $partes ) < 2 ) {
		return array(
			'sobrenome' => mb_strtoupper( $nome, 'UTF-8' ),
			'prenomes'  => '',
		);
	}
	$sobrenome = array_pop( $partes );
	if ( count( $partes ) > 1 && in_array( mb_strtolower( $sobrenome, 'UTF-8' ), array( 'júnior', 'junior', 'filho', 'neto', 'sobrinho', 'segundo' ), true ) ) {
		$sobrenome = array_pop( $partes ) . ' ' . $sobrenome;
	}
	return array(
		'sobrenome' => mb_strtoupper( $sobrenome, 'UTF-8' ),
		'prenomes'  => implode( ' ', $partes ),
	);
}

/**
 * Citação no texto de uma página do próprio site como fonte: (SOBRENOME, ano).
 * O ano é o da publicação da página. Sem autor com nome, usa o nome do site.
 *
 * @param int $id ID do post citado.
 * @return string
 */
function hbv_pagina_citacao_fonte( $id ) {
	$autor = hbv_autor_da_pagina( $id );
	return '(' . ( $autor ? $autor['sobrenome'] : HBV_SITE_AUTOR ) . ', ' . get_the_date( 'Y', $id ) . ')';
}

/**
 * Referência ABNT de uma página do acervo.
 * Ex.: SILVA JÚNIOR, Eliel Rafael da. Título. História de Boa Viagem, 2000. Disponível em: ...
 *
 * @param int $id ID do post.
 * @return string
 */
function hbv_post_abnt( $id ) {
	$titulo = rtrim( get_the_title( $id ), '.' );
	$ano    = get_the_date( 'Y', $id );
	$autor  = hbv_autor_da_pagina( $id );
	$entrada = $autor ? $autor['sobrenome'] . ( '' !== $autor['prenomes'] ? ', ' . $autor['prenomes'] : '' ) : HBV_SITE_AUTOR;
	return $entrada . '. ' . $titulo . '. ' . HBV_SITE_NOME . ', ' . $ano . '. Disponível em: ' . get_permalink( $id ) . '. Acesso em: ' . hbv_abnt_data_acesso() . '.';
}

/**
 * Lista ABNT das normas citadas no post, em ordem (jurisdição, ano, número).
 *
 * @param int $id ID do post.
 * @return string HTML, vazio se não houver normas.
 */
function hbv_referencias_html( $id ) {
	$linhas = array();

	// Normas: chave = jurisdição | ano | número.
	foreach ( array_unique( array_map( 'intval', (array) get_post_meta( $id, '_hbv_norma_citada', false ) ) ) as $norma_id ) {
		if ( 'publish' !== get_post_status( $norma_id ) ) {
			continue;
		}
		$chave = mb_strtoupper( hbv_abnt_jurisdicao( get_post_meta( $norma_id, 'hbv_esfera', true ) ), 'UTF-8' ) . '|' . str_pad( (string) get_post_meta( $norma_id, 'hbv_ano', true ), 4, '0', STR_PAD_LEFT ) . '|' . str_pad( (string) get_post_meta( $norma_id, 'hbv_numero', true ), 8, '0', STR_PAD_LEFT );
		$linhas[ $chave ] = hbv_norma_abnt( $norma_id );
	}

	// Obras: chave = sobrenome do autor | ano | título.
	foreach ( array_unique( array_map( 'intval', (array) get_post_meta( $id, '_hbv_obra_citada', false ) ) ) as $obra_id ) {
		if ( 'publish' !== get_post_status( $obra_id ) ) {
			continue;
		}
		$chave = hbv_obra_sobrenome( $obra_id ) . '|' . str_pad( (string) get_post_meta( $obra_id, 'hbv_ano', true ), 4, '0', STR_PAD_LEFT ) . '|' . mb_strtoupper( get_the_title( $obra_id ), 'UTF-8' );
		$linhas[ $chave ] = hbv_obra_abnt( $obra_id );
	}

	// Páginas do próprio site citadas como fonte: chave = sobrenome | ano | título.
	foreach ( array_unique( array_map( 'intval', (array) get_post_meta( $id, '_hbv_fonte_citada', false ) ) ) as $pagina_id ) {
		if ( 'publish' !== get_post_status( $pagina_id ) ) {
			continue;
		}
		$autor            = hbv_autor_da_pagina( $pagina_id );
		$chave            = ( $autor ? $autor['sobrenome'] : HBV_SITE_AUTOR ) . '|' . get_the_date( 'Y', $pagina_id ) . '|' . mb_strtoupper( get_the_title( $pagina_id ), 'UTF-8' );
		$linhas[ $chave ] = hbv_post_abnt( $pagina_id );
	}

	if ( ! $linhas ) {
		return '';
	}
	ksort( $linhas );
	$html = '<section class="hbv-referencias"><h2>Referências</h2><ul>';
	foreach ( $linhas as $texto ) {
		$html .= '<li>' . esc_html( $texto ) . '</li>';
	}
	return $html . '</ul></section>';
}

/**
 * Acrescenta o botão Citar e, se marcado, as referências ao conteúdo do acervo.
 *
 * @param string $conteudo Conteúdo.
 * @return string
 */
function hbv_citacao_conteudo( $conteudo ) {
	// Não acrescenta nada quando o texto é montado para um resumo (cartões de "Veja também", listas).
	if ( doing_filter( 'get_the_excerpt' ) || ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
		return $conteudo;
	}
	$id    = get_the_ID();
	$tipo  = get_post_type( $id );
	$norma = hbv_norma_slug() === $tipo;
	if ( ! $norma && ! in_array( $tipo, hbv_cpts(), true ) ) {
		return $conteudo;
	}
	$extra = '';
	if ( ! $norma && ! get_post_meta( $id, 'hbv_ocultar_referencias', true ) ) {
		$extra = hbv_referencias_html( $id );
	}
	return $conteudo . hbv_citar_html( $id ) . hbv_como_citar_html( $id ) . $extra;
}
add_filter( 'the_content', 'hbv_citacao_conteudo', 25 );

/**
 * Caixa do revisor: marcar para ocultar a lista de referências.
 */
function hbv_referencias_caixa() {
	add_meta_box( 'hbv_referencias_caixa', 'Referências', 'hbv_referencias_render_caixa', hbv_cpts(), 'side', 'default' );
}
add_action( 'add_meta_boxes', 'hbv_referencias_caixa' );

/**
 * Desenha a opção de referências.
 *
 * @param WP_Post $post Post.
 */
function hbv_referencias_render_caixa( $post ) {
	wp_nonce_field( 'hbv_referencias', 'hbv_ref_nonce' );
	$marcado = get_post_meta( $post->ID, 'hbv_ocultar_referencias', true ) ? ' checked' : '';
	echo '<label><input type="checkbox" name="hbv_ocultar_referencias" value="1"' . $marcado . '> Ocultar a lista de referências no fim da página</label>';
	echo '<p class="description">A lista aparece por padrão quando há normas ou obras citadas. Marque para ocultá-la neste post.</p>';
}

/**
 * Grava a marcação de referências.
 *
 * @param int     $post_id ID.
 * @param WP_Post $post    Post.
 */
function hbv_referencias_salvar( $post_id, $post ) {
	if ( ! isset( $_POST['hbv_ref_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hbv_ref_nonce'] ) ), 'hbv_referencias' ) ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( ! in_array( $post->post_type, hbv_cpts(), true ) ) {
		return;
	}
	if ( ! empty( $_POST['hbv_ocultar_referencias'] ) ) {
		update_post_meta( $post_id, 'hbv_ocultar_referencias', 1 );
	} else {
		delete_post_meta( $post_id, 'hbv_ocultar_referencias' );
	}
}
add_action( 'save_post', 'hbv_referencias_salvar', 26, 2 );
