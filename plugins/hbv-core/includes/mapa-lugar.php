<?php
/**
 * Mapa para escolher latitude e longitude na ficha de lugar (hbv_lugar).
 *
 * Usa o Leaflet 1.9.4 copiado para assets/vendor/leaflet (sem CDN) e os tiles do OpenStreetMap.
 * Os campos de latitude e longitude continuam sendo os valores gravados; o mapa só os preenche.
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Carrega o Leaflet e o script do mapa só na edição de um lugar.
 *
 * @param string $hook Página atual do admin.
 */
function hbv_mapa_lugar_enqueue( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || 'hbv_lugar' !== $screen->post_type ) {
		return;
	}

	$base = plugin_dir_url( HBV_CORE_DIR . 'hbv-core.php' ) . 'assets/vendor/leaflet/';
	wp_enqueue_style( 'hbv-leaflet', $base . 'leaflet.css', array(), '1.9.4' );
	wp_enqueue_script( 'hbv-leaflet', $base . 'leaflet.js', array(), '1.9.4', true );
	wp_enqueue_script(
		'hbv-mapa-lugar',
		plugin_dir_url( HBV_CORE_DIR . 'hbv-core.php' ) . 'assets/mapa-lugar.js',
		array( 'hbv-leaflet' ),
		'2',
		true
	);
}
add_action( 'admin_enqueue_scripts', 'hbv_mapa_lugar_enqueue' );

/**
 * HTML do mapa, logo abaixo dos campos de latitude e longitude.
 *
 * @return string
 */
function hbv_mapa_lugar_markup() {
	return '<div class="hbv-mapa-lugar">'
		. '<label>Escolher no mapa</label>'
		. '<div id="hbv_mapa_lugar" style="height:420px;border:1px solid #ddd;border-radius:4px"></div>'
		. '<p class="description">Clique no mapa para preencher latitude e longitude. Também é possível arrastar o marcador ou digitar os valores acima.</p>'
		. '</div>';
}

/**
 * Carrega o Leaflet e o mapa de leitura nas páginas públicas de lugar com coordenadas.
 */
function hbv_mapa_publico_enqueue() {
	if ( ! is_singular( 'hbv_lugar' ) ) {
		return;
	}
	$lat = (string) get_post_meta( get_the_ID(), 'hbv_latitude', true );
	$lng = (string) get_post_meta( get_the_ID(), 'hbv_longitude', true );
	if ( ! hbv_mapa_coordenadas_validas( $lat, $lng ) ) {
		return;
	}

	$base = plugin_dir_url( HBV_CORE_DIR . 'hbv-core.php' ) . 'assets/vendor/leaflet/';
	wp_enqueue_style( 'hbv-leaflet', $base . 'leaflet.css', array(), '1.9.4' );
	wp_enqueue_script( 'hbv-leaflet', $base . 'leaflet.js', array(), '1.9.4', true );
	wp_enqueue_script(
		'hbv-mapa-publico',
		plugin_dir_url( HBV_CORE_DIR . 'hbv-core.php' ) . 'assets/mapa-publico.js',
		array( 'hbv-leaflet' ),
		'2',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'hbv_mapa_publico_enqueue' );

/**
 * Confere se latitude e longitude são números dentro do intervalo.
 *
 * @param string $lat Latitude.
 * @param string $lng Longitude.
 * @return bool
 */
function hbv_mapa_coordenadas_validas( $lat, $lng ) {
	$lat = str_replace( ',', '.', trim( (string) $lat ) );
	$lng = str_replace( ',', '.', trim( (string) $lng ) );
	return is_numeric( $lat ) && is_numeric( $lng )
		&& (float) $lat >= -90 && (float) $lat <= 90
		&& (float) $lng >= -180 && (float) $lng <= 180;
}

/**
 * Mapa de leitura para a página pública do lugar. Vazio se não houver coordenadas válidas.
 *
 * @param int $post_id ID do lugar.
 * @return string HTML.
 */
function hbv_mapa_publico_markup( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$lat     = str_replace( ',', '.', trim( (string) get_post_meta( $post_id, 'hbv_latitude', true ) ) );
	$lng     = str_replace( ',', '.', trim( (string) get_post_meta( $post_id, 'hbv_longitude', true ) ) );
	if ( ! hbv_mapa_coordenadas_validas( $lat, $lng ) ) {
		return '';
	}
	return '<div class="hbv-mapa-publico">'
		. '<div class="hbv-mapa-publico__mapa" role="img" aria-label="' . esc_attr( sprintf( /* translators: %s: nome do lugar */ __( 'Mapa de %s', 'hbv' ), get_the_title( $post_id ) ) ) . '" data-lat="' . esc_attr( $lat ) . '" data-lng="' . esc_attr( $lng ) . '"></div>'
		. '<p class="hbv-mapa-publico__legenda">' . esc_html__( 'Localização aproximada no mapa.', 'hbv' ) . '</p>'
		. '<p class="hbv-mapa-publico__navegar">'
		. '<a class="hbv-btn hbv-btn--ghost" href="' . esc_url( 'https://www.google.com/maps/search/?api=1&query=' . $lat . ',' . $lng ) . '" target="_blank" rel="noopener">' . esc_html__( 'Abrir no Google Maps', 'hbv' ) . '</a> '
		. '<a class="hbv-btn hbv-btn--ghost" href="' . esc_url( 'https://www.waze.com/ul?ll=' . $lat . ',' . $lng . '&navigate=yes' ) . '" target="_blank" rel="noopener">' . esc_html__( 'Abrir no Waze', 'hbv' ) . '</a>'
		. '</p>'
		. '</div>';
}
