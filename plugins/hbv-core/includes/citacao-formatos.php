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
	$tipo        = hbv_obra_campo( $id, 'tipo_referencia' );
	$ano         = hbv_obra_campo( $id, 'ano' );
	$titulo      = rtrim( get_the_title( $id ), '.' );
	$editora     = hbv_obra_campo( $id, 'editora' );
	$edicao      = hbv_obra_campo( $id, 'edicao' );
	$instituicao = hbv_obra_campo( $id, 'instituicao' );
	$periodico   = hbv_obra_campo( $id, 'periodico' );
	$volume      = hbv_obra_campo( $id, 'volume' );
	$paginas     = hbv_obra_campo( $id, 'paginas' );
	$link        = hbv_obra_campo( $id, 'link' );
	$autor       = hbv_obra_autor_apa( $id );

	switch ( $tipo ) {
		case 'artigo_periodico':
			$partes = array( $titulo, hbv_obra_juntar( array( $periodico, $volume, $paginas ) ) );
			break;
		case 'reportagem_online':
			$partes = array( $titulo, $periodico );
			break;
		case 'pagina_internet':
			$partes = array( $titulo, $editora );
			break;
		case 'dissertacao_tese':
			$partes = array( $titulo . ' [Dissertação ou tese' . ( '' !== $instituicao ? ', ' . $instituicao : '' ) . ']' );
			break;
		case 'documento_nao_publicado':
			$partes = array( $titulo . ' [Manuscrito não publicado]' );
			break;
		case 'documento_arquivo':
			$autor  = $instituicao;
			$partes = array( $titulo . ' [Documento de arquivo]' );
			break;
		case 'filme_video':
			$autor  = '' !== $autor ? $autor . ' (Dir.)' : '';
			$partes = array( $titulo . ' [Filme]', $editora );
			break;
		case 'entrevista':
			$partes = array( $titulo . ' [Entrevista]' );
			break;
		default:
			$partes = array( $titulo . ( '' !== $edicao ? ' (' . rtrim( $edicao, '.' ) . ')' : '' ), $editora );
	}
	$ano_texto = '' !== $ano ? $ano : 's.d.';
	$texto     = ( '' !== $autor ? $autor . ' ' : '' ) . '(' . $ano_texto . '). ' . implode( ' ', array_filter( array_map( 'hbv_apa_ponto', $partes ), 'strlen' ) );
	if ( '' !== $link ) {
		$texto .= ' ' . $link;
	}
	return $texto;
}

/**
 * Autores de uma obra no APA: "A, B, & C".
 *
 * @param int $id ID da obra.
 * @return string
 */
function hbv_obra_autor_apa( $id ) {
	$nomes = array();
	foreach ( hbv_obra_autores( $id ) as $nome ) {
		$nomes[] = hbv_apa_autor( $nome );
	}
	$n = count( $nomes );
	if ( $n <= 1 ) {
		return $n ? $nomes[0] : '';
	}
	$ultimo = array_pop( $nomes );
	return implode( ', ', $nomes ) . ', & ' . $ultimo;
}

/**
 * Termina o trecho com ponto. Vazio se o trecho for vazio.
 *
 * @param string $trecho Trecho.
 * @return string
 */
function hbv_apa_ponto( $trecho ) {
	$trecho = rtrim( trim( (string) $trecho ), '.' );
	return '' === $trecho ? '' : $trecho . '.';
}

/**
 * Referência APA de uma página do acervo.
 *
 * @param int $id ID do post.
 * @return string
 */
function hbv_post_apa( $id ) {
	$autor = hbv_autor_da_pagina( $id );
	if ( ! $autor ) {
		return HBV_SITE_NOME . '. (' . get_the_date( 'Y', $id ) . '). ' . rtrim( get_the_title( $id ), '.' ) . '. ' . get_permalink( $id );
	}
	$entrada = hbv_apa_autor( $autor['sobrenome'] . ( '' !== $autor['prenomes'] ? ', ' . $autor['prenomes'] : '' ) );
	return $entrada . ' (' . get_the_date( 'Y', $id ) . '). ' . rtrim( get_the_title( $id ), '.' ) . '. ' . HBV_SITE_NOME . '. ' . get_permalink( $id );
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
 * @return string HTML.
 */
function hbv_citar_html( $id ) {
	$formatos = array(
		'ABNT NBR 6023' => hbv_post_abnt( $id ),
		'APA 7'         => hbv_post_apa( $id ),
	);
	return '<div class="hbv-citar"><button type="button" class="hbv-btn hbv-btn--ghost" onclick="this.nextElementSibling.showModal()">Citar</button>'
		. '<dialog class="hbv-citar-dialog" aria-label="Como citar"><h2>Como citar esta página</h2>'
		. hbv_formatos_blocos( $formatos )
		. '<p class="description">Em breve: MLA, BibTeX, EndNote e RIS.</p>'
		. '<p><button type="button" onclick="this.closest(\'dialog\').close()">Fechar</button></p>'
		. '</dialog></div>';
}

/**
 * Blocos de formato, cada um com botão de copiar.
 *
 * @param array $formatos Rótulo => texto.
 * @return string HTML.
 */
function hbv_formatos_blocos( $formatos ) {
	$html = '';
	foreach ( $formatos as $rotulo => $texto ) {
		$html .= '<div class="hbv-citar-formato"><strong>' . esc_html( $rotulo ) . '</strong>'
			. '<p class="hbv-citar-texto">' . esc_html( $texto ) . '</p>'
			. '<button type="button" onclick="navigator.clipboard.writeText(this.previousElementSibling.textContent);this.textContent=\'Copiado\'">Copiar</button></div>';
	}
	return $html;
}

/**
 * Seção "Como citar" de obras e normas: a própria obra ou norma, não a página.
 *
 * @param int $id ID do post.
 * @return string HTML, vazio para outros tipos.
 */
function hbv_como_citar_html( $id ) {
	$tipo = get_post_type( $id );
	if ( 'hbv_obra' === $tipo ) {
		$titulo   = 'Como citar esta obra';
		$formatos = array(
			'ABNT NBR 6023' => hbv_obra_abnt( $id ),
			'APA 7'         => hbv_obra_apa( $id ),
		);
	} elseif ( hbv_norma_slug() === $tipo ) {
		$titulo   = 'Como citar esta norma';
		$formatos = array(
			'ABNT NBR 6023' => hbv_norma_abnt( $id ),
			'APA 7'         => hbv_norma_apa( $id ),
		);
	} else {
		return '';
	}
	return '<section class="hbv-como-citar"><h2>' . esc_html( $titulo ) . '</h2>' . hbv_formatos_blocos( $formatos ) . '</section>';
}
