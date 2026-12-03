<?php
/**
 * Formatos de citação do modal "Citar": ABNT NBR 6023 e APA 7.
 * Os demais formatos (MLA, BibTeX, EndNote, RIS etc.) ficam para versão futura.
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Iniciais no padrão APA a partir de "NASCIMENTO, Cícero Pinto do" -> "Nascimento, C. P.".
 *
 * @param string $autor Autor como guardado (SOBRENOME, Nome).
 * @return string
 */
function hbv_apa_autor( $autor ) {
	$autor = trim( (string) $autor );
	if ( '' === $autor ) {
		return '';
	}
	$partes    = explode( ',', $autor, 2 );
	$sobrenome = mb_convert_case( trim( $partes[0] ), MB_CASE_TITLE, 'UTF-8' );
	if ( empty( $partes[1] ) ) {
		return $sobrenome;
	}
	$iniciais = array();
	foreach ( preg_split( '/\s+/u', trim( $partes[1] ) ) as $nome ) {
		if ( '' === $nome || in_array( mb_strtolower( $nome, 'UTF-8' ), array( 'do', 'da', 'de', 'dos', 'das', 'e' ), true ) ) {
			continue;
		}
		$iniciais[] = mb_strtoupper( mb_substr( $nome, 0, 1, 'UTF-8' ), 'UTF-8' ) . '.';
	}
	return $iniciais ? $sobrenome . ', ' . implode( ' ', $iniciais ) : $sobrenome;
}

/**
 * Referência APA de uma obra.
 *
 * @param int $id ID da obra.
 * @return string
 */
function hbv_obra_apa( $id ) {
	$autor   = hbv_apa_autor( get_post_meta( $id, 'hbv_autor', true ) );
	$ano     = trim( (string) get_post_meta( $id, 'hbv_ano', true ) );
	$titulo  = rtrim( get_the_title( $id ), '.' );
	$edicao  = trim( (string) get_post_meta( $id, 'hbv_edicao', true ) );
	$editora = trim( (string) get_post_meta( $id, 'hbv_editora', true ) );
	$link    = trim( (string) get_post_meta( $id, 'hbv_link', true ) );

	$texto = ( '' !== $autor ? $autor . ' ' : '' ) . '(' . ( '' !== $ano ? $ano : 's.d.' ) . ').';
	$texto .= ' ' . $titulo;
	if ( '' !== $edicao ) {
		$texto .= ' (' . rtrim( $edicao, '.' ) . ')';
	}
	$texto .= '.';
	if ( '' !== $editora ) {
		$texto .= ' ' . rtrim( $editora, '.' ) . '.';
	}
	if ( '' !== $link ) {
		$texto .= ' ' . $link;
	}
	return $texto;
}

/**
 * Referência APA de uma página do acervo.
 *
 * @param int $id ID do post.
 * @return string
 */
function hbv_post_apa( $id ) {
	return HBV_SITE_NOME . '. (' . get_the_date( 'Y', $id ) . '). ' . rtrim( get_the_title( $id ), '.' ) . '. ' . get_permalink( $id );
}

/**
 * Referência APA de uma norma. Aproximação: o APA não fixa formato para legislação.
 *
 * @param int $id ID da norma.
 * @return string
 */
function hbv_norma_apa( $id ) {
	$ano   = trim( (string) get_post_meta( $id, 'hbv_ano', true ) );
	$texto = hbv_abnt_jurisdicao( get_post_meta( $id, 'hbv_esfera', true ) );
	$texto = mb_convert_case( $texto, MB_CASE_TITLE, 'UTF-8' );
	$texto .= ' (' . ( '' !== $ano ? $ano : 's.d.' ) . '). ' . hbv_norma_formatar( $id, 'extenso' ) . '.';
	$url    = trim( (string) get_post_meta( $id, 'hbv_url_oficial', true ) );
	if ( '' !== $url ) {
		$texto .= ' ' . $url;
	}
	return $texto;
}

/**
 * Blocos do modal Citar: cada formato com botão de copiar.
 *
 * @param int  $id    ID do post.
 * @param bool $norma Se é norma.
 * @return string HTML.
 */
function hbv_citar_html( $id, $norma ) {
	$tipo = get_post_type( $id );
	if ( $norma ) {
		$abnt = hbv_norma_abnt( $id );
		$apa  = hbv_norma_apa( $id );
	} elseif ( 'hbv_obra' === $tipo ) {
		$abnt = hbv_obra_abnt( $id );
		$apa  = hbv_obra_apa( $id );
	} else {
		$abnt = hbv_post_abnt( $id );
		$apa  = hbv_post_apa( $id );
	}

	$formatos = array(
		'ABNT NBR 6023' => $abnt,
		'APA 7'         => $apa,
	);

	$html = '<div class="hbv-citar"><button type="button" class="hbv-btn hbv-btn--ghost" onclick="this.nextElementSibling.showModal()">Citar</button>'
		. '<dialog class="hbv-citar-dialog" aria-label="Como citar"><h3>Como citar</h3>';
	foreach ( $formatos as $rotulo => $texto ) {
		$html .= '<div class="hbv-citar-formato"><strong>' . esc_html( $rotulo ) . '</strong>'
			. '<p class="hbv-citar-texto">' . esc_html( $texto ) . '</p>'
			. '<button type="button" onclick="navigator.clipboard.writeText(this.previousElementSibling.textContent);this.textContent=\'Copiado\'">Copiar</button></div>';
	}
	$html .= '<p class="description">Em breve: MLA, BibTeX, EndNote e RIS.</p>'
		. '<p><button type="button" onclick="this.closest(\'dialog\').close()">Fechar</button></p>'
		. '</dialog></div>';
	return $html;
}
