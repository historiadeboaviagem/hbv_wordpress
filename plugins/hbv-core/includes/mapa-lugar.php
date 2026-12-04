<?php
/**
 * Localização no mapa de lugares e logradouros.
 *
 * A localização é uma geometria GeoJSON (campo hbv_geometria) e um tipo (campo
 * hbv_tipo_localizacao): ponto, trajeto ou área. Mapa com Leaflet 1.9.4 copiado para
 * assets/vendor/leaflet (sem CDN) e tiles do OpenStreetMap.
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tipos de conteúdo que têm localização no mapa.
 *
 * @return string[]
 */
function hbv_tipos_com_mapa() {
	return array( 'hbv_lugar', 'hbv_logradouro' );
}

/**
 * Carrega o Leaflet e o editor só na edição de lugar ou logradouro.
 *
 * @param string $hook Página atual do admin.
 */
function hbv_mapa_lugar_enqueue( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, hbv_tipos_com_mapa(), true ) ) {
		return;
	}

	$base = plugin_dir_url( HBV_CORE_DIR . 'hbv-core.php' ) . 'assets/vendor/leaflet/';
	wp_enqueue_style( 'hbv-leaflet', $base . 'leaflet.css', array(), hbv_core_asset_version( 'assets/vendor/leaflet/leaflet.css' ) );
	wp_enqueue_script( 'hbv-leaflet', $base . 'leaflet.js', array(), hbv_core_asset_version( 'assets/vendor/leaflet/leaflet.js' ), true );
	wp_enqueue_script(
		'hbv-mapa-lugar',
		plugin_dir_url( HBV_CORE_DIR . 'hbv-core.php' ) . 'assets/mapa-lugar.js',
		array( 'hbv-leaflet' ),
		hbv_core_asset_version( 'assets/mapa-lugar.js' ),
		true
	);
}
add_action( 'admin_enqueue_scripts', 'hbv_mapa_lugar_enqueue' );

/**
 * Valida uma geometria GeoJSON (Point, LineString, Polygon e os Multi) e devolve o array, ou null.
 *
 * @param string $texto JSON.
 * @return array|null
 */
function hbv_geometria_valida( $texto ) {
	$g = json_decode( (string) $texto, true );
	if ( ! is_array( $g ) || empty( $g['type'] ) || ! isset( $g['coordinates'] ) ) {
		return null;
	}
	// Profundidade do array de coordenadas de cada tipo (0 = posição [lng, lat]).
	$profundidade = array(
		'Point'           => 0,
		'LineString'      => 1,
		'Polygon'         => 2,
		'MultiLineString' => 2,
		'MultiPolygon'    => 3,
	);
	if ( ! isset( $profundidade[ $g['type'] ] ) ) {
		return null;
	}
	return hbv_coordenadas_validas( $g['coordinates'], $profundidade[ $g['type'] ] ) ? $g : null;
}

/**
 * Confere as coordenadas recursivamente.
 *
 * @param mixed $c     Coordenadas.
 * @param int   $nivel Níveis de aninhamento restantes.
 * @return bool
 */
function hbv_coordenadas_validas( $c, $nivel ) {
	if ( ! is_array( $c ) ) {
		return false;
	}
	if ( 0 === $nivel ) {
		return count( $c ) >= 2 && is_numeric( $c[0] ) && is_numeric( $c[1] ) && abs( (float) $c[0] ) <= 180 && abs( (float) $c[1] ) <= 90;
	}
	if ( ! $c ) {
		return false;
	}
	foreach ( $c as $parte ) {
		if ( ! hbv_coordenadas_validas( $parte, $nivel - 1 ) ) {
			return false;
		}
	}
	return true;
}

/**
 * Sanitiza o campo de geometria: devolve o GeoJSON normalizado, ou vazio.
 *
 * @param mixed $valor Valor enviado.
 * @return string
 */
function hbv_geometria_sanitizar( $valor ) {
	$g = hbv_geometria_valida( wp_unslash( (string) $valor ) );
	return $g ? wp_json_encode( $g ) : '';
}

/**
 * Ponto representativo da geometria (média das posições), para os links de navegação.
 *
 * @param array $g Geometria.
 * @return float[]|null [lat, lng]
 */
function hbv_geometria_representativa( $g ) {
	$soma  = array( 0.0, 0.0 );
	$total = 0;
	$pilha = array( $g['coordinates'] );
	while ( $pilha ) {
		$c = array_pop( $pilha );
		if ( is_array( $c ) && isset( $c[0], $c[1] ) && is_numeric( $c[0] ) && is_numeric( $c[1] ) ) {
			$soma[0] += (float) $c[1];
			$soma[1] += (float) $c[0];
			++$total;
		} elseif ( is_array( $c ) ) {
			foreach ( $c as $parte ) {
				$pilha[] = $parte;
			}
		}
	}
	return $total ? array( $soma[0] / $total, $soma[1] / $total ) : null;
}

/**
 * Editor do mapa, para a caixa de edição do lugar ou do logradouro.
 *
 * @param WP_Post $post Conteúdo.
 * @return string HTML.
 */
function hbv_mapa_editor_markup( $post ) {
	$geo = (string) get_post_meta( $post->ID, 'hbv_geometria', true );
	return '<div class="hbv-mapa-lugar full">'
		. '<label for="hbv_mapa_busca">' . esc_html__( 'Localização no mapa', 'hbv' ) . '</label>'
		. '<div class="hbv-mapa-busca"><input type="search" id="hbv_mapa_busca" placeholder="' . esc_attr__( 'Buscar endereço ou lugar', 'hbv' ) . '" /> '
		. '<button type="button" class="button" id="hbv_mapa_buscar">' . esc_html__( 'Buscar', 'hbv' ) . '</button></div>'
		. '<div id="hbv_mapa_lugar" style="height:420px;border:1px solid #ddd;border-radius:4px;margin-top:6px"></div>'
		. '<div class="hbv-mapa-acoes" style="margin-top:6px">'
		. '<button type="button" class="button" id="hbv_mapa_desfazer">' . esc_html__( 'Desfazer último ponto', 'hbv' ) . '</button> '
		. '<button type="button" class="button" id="hbv_mapa_limpar">' . esc_html__( 'Limpar', 'hbv' ) . '</button> '
		. '<span id="hbv_mapa_status" class="description"></span></div>'
		. '<input type="hidden" id="hbv_field_geometria" name="hbv_geometria" value="' . esc_attr( $geo ) . '" />'
		. '<p class="description">' . esc_html__( 'Ponto: clique no mapa. Trajeto: clique em cada curva do caminho. Área: clique em cada vértice do contorno; a área se fecha sozinha. O tipo escolhido no campo ao lado define o modo.', 'hbv' ) . '</p>'
		. '</div>';
}

/**
 * Carrega o Leaflet e o mapa de leitura nas páginas públicas com localização válida.
 */
function hbv_mapa_publico_enqueue() {
	if ( ! is_singular( hbv_tipos_com_mapa() ) ) {
		return;
	}
	if ( ! hbv_geometria_valida( get_post_meta( get_the_ID(), 'hbv_geometria', true ) ) ) {
		return;
	}

	$base = plugin_dir_url( HBV_CORE_DIR . 'hbv-core.php' ) . 'assets/vendor/leaflet/';
	wp_enqueue_style( 'hbv-leaflet', $base . 'leaflet.css', array(), hbv_core_asset_version( 'assets/vendor/leaflet/leaflet.css' ) );
	wp_enqueue_script( 'hbv-leaflet', $base . 'leaflet.js', array(), hbv_core_asset_version( 'assets/vendor/leaflet/leaflet.js' ), true );
	wp_enqueue_script(
		'hbv-mapa-publico',
		plugin_dir_url( HBV_CORE_DIR . 'hbv-core.php' ) . 'assets/mapa-publico.js',
		array( 'hbv-leaflet' ),
		hbv_core_asset_version( 'assets/mapa-publico.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'hbv_mapa_publico_enqueue' );

/**
 * Mapa de leitura para a página pública. Vazio se não houver geometria válida.
 *
 * @param int $post_id ID do conteúdo.
 * @return string HTML.
 */
function hbv_mapa_publico_markup( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$g       = hbv_geometria_valida( get_post_meta( $post_id, 'hbv_geometria', true ) );
	if ( ! $g ) {
		return '';
	}
	$ponto = hbv_geometria_representativa( $g );
	$tipo  = (string) get_post_meta( $post_id, 'hbv_tipo_localizacao', true );
	$legendas = array(
		'ponto'   => __( 'Localização aproximada no mapa.', 'hbv' ),
		'trajeto' => __( 'Trajeto aproximado no mapa.', 'hbv' ),
		'area'    => __( 'Área aproximada no mapa.', 'hbv' ),
	);
	$legenda = isset( $legendas[ $tipo ] ) ? $legendas[ $tipo ] : $legendas['ponto'];

	$navegar = '';
	if ( $ponto ) {
		$lat     = round( $ponto[0], 6 );
		$lng     = round( $ponto[1], 6 );
		$navegar = '<p class="hbv-mapa-publico__navegar">'
			. '<a class="hbv-btn hbv-btn--ghost" href="' . esc_url( 'https://www.google.com/maps/search/?api=1&query=' . $lat . ',' . $lng ) . '" target="_blank" rel="noopener">' . esc_html__( 'Abrir no Google Maps', 'hbv' ) . '</a> '
			. '<a class="hbv-btn hbv-btn--ghost" href="' . esc_url( 'https://www.waze.com/ul?ll=' . $lat . ',' . $lng . '&navigate=yes' ) . '" target="_blank" rel="noopener">' . esc_html__( 'Abrir no Waze', 'hbv' ) . '</a>'
			. '</p>';
	}

	return '<div class="hbv-mapa-publico">'
		. '<div class="hbv-mapa-publico__mapa" role="img" aria-label="' . esc_attr( sprintf( /* translators: %s: nome do lugar */ __( 'Mapa de %s', 'hbv' ), get_the_title( $post_id ) ) ) . '" data-geojson="' . esc_attr( wp_json_encode( $g ) ) . '"></div>'
		. '<p class="hbv-mapa-publico__legenda">' . esc_html( $legenda ) . '</p>'
		. $navegar
		. '</div>';
}
