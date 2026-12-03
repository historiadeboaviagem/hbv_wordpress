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
 * Referência ABNT de uma página do acervo.
 *
 * @param int $id ID do post.
 * @return string
 */
function hbv_post_abnt( $id ) {
	$titulo = rtrim( get_the_title( $id ), '.' );
	$ano    = get_the_date( 'Y', $id );
	return HBV_SITE_AUTOR . '. ' . $titulo . '. ' . HBV_SITE_NOME . ', ' . $ano . '. Disponível em: ' . get_permalink( $id ) . '. Acesso em: ' . hbv_abnt_data_acesso() . '.';
}

/**
 * Botão "Citar" com a referência pronta e botão de copiar.
 *
 * @param int  $id     ID do post.
 * @param bool $norma  Se a página é de norma.
 * @return string HTML.
 */
function hbv_citar_html( $id, $norma ) {
	$tipo  = get_post_type( $id );
	if ( $norma ) {
		$texto = hbv_norma_abnt( $id );
	} elseif ( 'hbv_obra' === $tipo ) {
		$texto = hbv_obra_abnt( $id );
	} else {
		$texto = hbv_post_abnt( $id );
	}
	return '<div class="hbv-citar">'
		. '<button type="button" class="hbv-btn hbv-btn--ghost" onclick="this.nextElementSibling.showModal()">Citar</button>'
		. '<dialog class="hbv-citar-dialog" aria-label="Como citar">'
		. '<h3>Como citar</h3>'
		. '<p class="hbv-citar-texto">' . esc_html( $texto ) . '</p>'
		. '<p><button type="button" onclick="navigator.clipboard.writeText(this.closest(\'dialog\').querySelector(\'.hbv-citar-texto\').textContent);this.textContent=\'Copiado\'">Copiar</button> '
		. '<button type="button" onclick="this.closest(\'dialog\').close()">Fechar</button></p>'
		. '</dialog></div>';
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
	if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
		return $conteudo;
	}
	$id    = get_the_ID();
	$tipo  = get_post_type( $id );
	$norma = hbv_norma_slug() === $tipo;
	if ( ! $norma && ! in_array( $tipo, hbv_cpts(), true ) ) {
		return $conteudo;
	}
	$extra = '';
	if ( ! $norma && get_post_meta( $id, 'hbv_mostrar_referencias', true ) ) {
		$extra = hbv_referencias_html( $id );
	}
	return $conteudo . hbv_citar_html( $id, $norma ) . $extra;
}
add_filter( 'the_content', 'hbv_citacao_conteudo', 25 );

/**
 * Caixa do revisor: marcar para mostrar a lista de referências.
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
	$marcado = get_post_meta( $post->ID, 'hbv_mostrar_referencias', true ) ? ' checked' : '';
	echo '<label><input type="checkbox" name="hbv_mostrar_referencias" value="1"' . $marcado . '> Mostrar a lista de referências no fim da página</label>';
	echo '<p class="description">Marque depois de revisar as normas citadas. A lista sai das normas cadastradas no texto.</p>';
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
	if ( ! empty( $_POST['hbv_mostrar_referencias'] ) ) {
		update_post_meta( $post_id, 'hbv_mostrar_referencias', 1 );
	} else {
		delete_post_meta( $post_id, 'hbv_mostrar_referencias' );
	}
}
add_action( 'save_post', 'hbv_referencias_salvar', 26, 2 );
