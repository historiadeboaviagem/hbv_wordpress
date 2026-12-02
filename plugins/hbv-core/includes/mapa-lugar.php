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
		'1',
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
	return '<div class="full hbv-mapa-lugar">'
		. '<label>Escolher no mapa</label>'
		. '<div id="hbv_mapa_lugar" style="height:360px;border:1px solid #ddd;border-radius:4px"></div>'
		. '<p class="description">Clique no mapa para preencher latitude e longitude. Também é possível arrastar o marcador ou digitar os valores acima.</p>'
		. '</div>';
}
