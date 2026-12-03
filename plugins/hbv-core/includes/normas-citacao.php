<?php
/**
 * Citação de normas no texto: shortcode [hbv_norma], índice de citações e
 * exibição "Citada em" nas páginas de norma.
 *
 * Uso no texto:  [hbv_norma id="98352"]                     -> Lei nº 414/1984
 *                [hbv_norma id="98352" formato="extenso"]   -> Lei nº 414, de 12 de dezembro de 1984
 *                [hbv_norma id="98352" formato="completo"]  -> Lei municipal nº 414, de 12 de dezembro de 1984, <complemento>
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Modelos de citação. Cada um usa os campos do cadastro da norma.
 * Marcadores: {tipo}, {esfera}, {numero}, {ano}, {data}, {complemento}.
 *
 * @return array formato => modelo
 */
function hbv_norma_formatos() {
	$formatos = array(
		'curto'    => '{tipo} nº {numero}/{ano}',
		'extenso'  => '{tipo} nº {numero}, de {data}',
		'completo' => '{tipo}{esfera} nº {numero}, de {data}{complemento}',
	);
	return apply_filters( 'hbv_norma_formatos', $formatos );
}

/**
 * Data por extenso, em português: 12 de dezembro de 1984.
 *
 * @param string $iso Data no formato AAAA-MM-DD.
 * @return string
 */
function hbv_norma_data_extenso( $iso ) {
	$partes = explode( '-', (string) $iso );
	if ( 3 !== count( $partes ) || ! checkdate( (int) $partes[1], (int) $partes[2], (int) $partes[0] ) ) {
		return '';
	}
	$meses = array( 'janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro' );
	return sprintf( '%02d de %s de %d', (int) $partes[2], $meses[ (int) $partes[1] - 1 ], (int) $partes[0] );
}

/**
 * Número com separador de milhar, como na citação formal: 1.723.
 *
 * @param string $numero Número.
 * @return string
 */
function hbv_norma_numero_formatado( $numero ) {
	$numero = (string) $numero;
	if ( ctype_digit( $numero ) && strlen( $numero ) >= 4 ) {
		return number_format( (int) $numero, 0, ',', '.' );
	}
	return $numero;
}

/**
 * Texto da citação de uma norma, no formato pedido.
 *
 * @param int    $id      ID da norma.
 * @param string $formato Chave em hbv_norma_formatos().
 * @return string Vazio se a norma não existir.
 */
function hbv_norma_formatar( $id, $formato = 'curto' ) {
	if ( hbv_norma_slug() !== get_post_type( $id ) ) {
		return '';
	}
	$formatos = hbv_norma_formatos();
	$modelo   = isset( $formatos[ $formato ] ) ? $formatos[ $formato ] : $formatos['curto'];

	// Sem data cadastrada, as formas que a exigem caem para a curta.
	if ( '' === hbv_norma_data_extenso( get_post_meta( $id, 'hbv_data', true ) ) && 'curto' !== $formato ) {
		return hbv_norma_formatar( $id, 'curto' );
	}

	$campos   = hbv_norma_campos();
	$tipo_key = get_post_meta( $id, 'hbv_tipo', true );
	$tipo     = isset( $campos['tipo']['options'][ $tipo_key ] ) ? $campos['tipo']['options'][ $tipo_key ] : 'Norma';
	$esfera   = (string) get_post_meta( $id, 'hbv_esfera', true );
	$numero   = (string) get_post_meta( $id, 'hbv_numero', true );
	$ano      = (string) get_post_meta( $id, 'hbv_ano', true );
	$data     = hbv_norma_data_extenso( get_post_meta( $id, 'hbv_data', true ) );
	$compl    = trim( (string) get_post_meta( $id, 'hbv_complemento', true ) );

	$adjetivo = array(
		'municipal' => ' municipal',
		'estadual'  => ' estadual',
		'federal'   => ' federal',
	);

	$texto = strtr(
		$modelo,
		array(
			'{tipo}'        => $tipo,
			'{esfera}'      => isset( $adjetivo[ $esfera ] ) ? $adjetivo[ $esfera ] : '',
			'{numero}'      => hbv_norma_numero_formatado( $numero ),
			'{ano}'         => $ano,
			'{data}'        => $data,
			'{complemento}' => '' !== $compl ? ', ' . $compl : '',
		)
	);
	return $texto;
}

/**
 * Shortcode [hbv_norma id="" formato=""].
 *
 * @param array $atts Atributos.
 * @return string HTML.
 */
function hbv_norma_shortcode( $atts ) {
	$a  = shortcode_atts(
		array(
			'id'      => 0,
			'formato' => 'curto',
		),
		$atts,
		'hbv_norma'
	);
	$id = absint( $a['id'] );
	if ( ! $id || hbv_norma_slug() !== get_post_type( $id ) ) {
		return '';
	}
	$texto = hbv_norma_formatar( $id, sanitize_key( $a['formato'] ) );
	if ( 'publish' !== get_post_status( $id ) ) {
		// Rascunho: mostra o texto, mas sem link público.
		return '<span class="hbv-norma-citacao hbv-norma-citacao--pendente">' . esc_html( $texto ) . '</span>';
	}
	return '<a class="hbv-norma-citacao" href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( $texto ) . '</a>';
}
add_shortcode( 'hbv_norma', 'hbv_norma_shortcode' );

/**
 * Guarda, no post, a lista de normas que ele cita pelo shortcode.
 *
 * @param int     $post_id ID.
 * @param WP_Post $post    Post.
 */
function hbv_norma_indexar_citacoes( $post_id, $post ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	$ids = array();
	if ( preg_match_all( '/\[hbv_norma\b[^\]]*\bid=["\']?(\d+)/', (string) $post->post_content, $m ) ) {
		$ids = array_unique( array_map( 'intval', $m[1] ) );
	}
	delete_post_meta( $post_id, '_hbv_norma_citada' );
	foreach ( $ids as $norma_id ) {
		add_post_meta( $post_id, '_hbv_norma_citada', $norma_id, false );
	}
}
add_action( 'save_post', 'hbv_norma_indexar_citacoes', 30, 2 );

/**
 * Posts (de qualquer tipo) que citam a norma.
 *
 * @param int $norma_id ID da norma.
 * @return WP_Post[]
 */
function hbv_norma_citada_em( $norma_id ) {
	return get_posts(
		array(
			'post_type'      => 'any',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'meta_key'       => '_hbv_norma_citada',
			'meta_value'     => (int) $norma_id,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		)
	);
}

/**
 * Na página da norma: cabeçalho com a citação, ementa, links oficiais e a lista "Citada em".
 *
 * @param string $conteudo Conteúdo.
 * @return string
 */
function hbv_norma_conteudo( $conteudo ) {
	if ( ! is_singular( hbv_norma_slug() ) || ! in_the_loop() || ! is_main_query() ) {
		return $conteudo;
	}
	$id = get_the_ID();

	$topo = '<p class="hbv-norma-citacao-completa">' . esc_html( hbv_norma_formatar( $id, 'completo' ) ) . '</p>';

	$ementa = (string) get_post_meta( $id, 'hbv_ementa', true );
	if ( '' !== $ementa ) {
		$topo .= '<p class="hbv-norma-ementa">' . esc_html( $ementa ) . '</p>';
	}

	$links = array();
	$url_oficial = (string) get_post_meta( $id, 'hbv_url_oficial', true );
	$url_pdf     = (string) get_post_meta( $id, 'hbv_url_pdf', true );
	if ( '' !== $url_pdf ) {
		$links[] = '<a href="' . esc_url( $url_pdf ) . '" target="_blank" rel="noopener">Ler o PDF oficial</a>';
	}
	if ( '' !== $url_oficial ) {
		$links[] = '<a href="' . esc_url( $url_oficial ) . '" target="_blank" rel="noopener">Página oficial</a>';
	}
	if ( $links ) {
		$topo .= '<p class="hbv-norma-links">' . implode( ' · ', $links ) . '</p>';
	}

	$citadoras = hbv_norma_citada_em( $id );
	$lista     = '';
	if ( $citadoras ) {
		$lista = '<h2>Citada em</h2><ul class="hbv-norma-citada-em">';
		foreach ( $citadoras as $p ) {
			$lista .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
		}
		$lista .= '</ul>';
	}

	return $topo . $conteudo . $lista;
}
add_filter( 'the_content', 'hbv_norma_conteudo', 20 );
