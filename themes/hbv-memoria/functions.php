<?php
/**
 * História de Boa Viagem — Memória: funções do tema.
 *
 * @package hbv
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HBV_VERSION', '1.6.2' );
define( 'HBV_DIR', get_template_directory() );
define( 'HBV_URI', get_template_directory_uri() );

// Tipos, taxonomias e campos ficam no plugin HBV Core (ver inc/compat.php).
require_once HBV_DIR . '/inc/compat.php';
require_once HBV_DIR . '/inc/icons.php';
require_once HBV_DIR . '/inc/template-tags.php';
require_once HBV_DIR . '/inc/patterns.php';
require_once HBV_DIR . '/inc/starter.php';

/**
 * Suportes do tema, menus e tamanhos de imagem.
 */
function hbv_setup() {
	load_theme_textdomain( 'hbv', HBV_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
	add_theme_support(
		'custom-header',
		array(
			'width'       => 1600,
			'height'      => 560,
			'flex-width'  => true,
			'flex-height' => true,
			'header-text' => false,
		)
	);
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/tokens.css', 'assets/css/editor.css' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Menu principal', 'hbv' ),
			'footer'  => __( 'Menu do rodapé', 'hbv' ),
		)
	);

	add_image_size( 'hbv-card', 640, 400, true );
	add_image_size( 'hbv-hero', 1600, 560, true );
}
add_action( 'after_setup_theme', 'hbv_setup' );

/**
 * Largura de conteúdo para embeds.
 */
function hbv_content_width() {
	$GLOBALS['content_width'] = 720;
}
add_action( 'after_setup_theme', 'hbv_content_width', 0 );

/**
 * Áreas de widgets.
 */
function hbv_widgets_init() {
	$base = array(
		'before_widget' => '<section id="%1$s" class="hbv-widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="hbv-widget__title">',
		'after_title'   => '</h2>',
	);

	register_sidebar(
		array_merge(
			$base,
			array(
				'name'        => __( 'Barra lateral', 'hbv' ),
				'id'          => 'sidebar-main',
				'description' => __( 'Aparece ao lado de artigos, páginas e arquivos.', 'hbv' ),
			)
		)
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array_merge(
				$base,
				array(
					/* translators: %d: número da coluna */
					'name' => sprintf( __( 'Rodapé, coluna %d', 'hbv' ), $i ),
					'id'   => 'footer-' . $i,
				)
			)
		);
	}
}
add_action( 'widgets_init', 'hbv_widgets_init' );

/**
 * Versão de um arquivo estático do tema, usada no "?ver=" da URL.
 *
 * Inclui a data de modificação do arquivo: a hospedagem manda o navegador guardar
 * CSS e JavaScript por dias, e sem isto um arquivo alterado continua com a URL antiga.
 *
 * @param string $arquivo Caminho completo do arquivo.
 * @return string
 */
function hbv_asset_version( $arquivo ) {
	return is_readable( $arquivo ) ? HBV_VERSION . '.' . filemtime( $arquivo ) : HBV_VERSION;
}

/**
 * Estilos e scripts. Evitar fontes e scripts de terceiros (LGPD e desempenho).
 */
function hbv_enqueue() {
	wp_enqueue_style( 'hbv-tokens', HBV_URI . '/assets/css/tokens.css', array(), hbv_asset_version( HBV_DIR . '/assets/css/tokens.css' ) );
	wp_enqueue_style( 'hbv-style', get_stylesheet_uri(), array( 'hbv-tokens' ), hbv_asset_version( get_stylesheet_directory() . '/style.css' ) );
	wp_enqueue_script(
		'hbv-main',
		HBV_URI . '/assets/js/main.js',
		array(),
		hbv_asset_version( HBV_DIR . '/assets/js/main.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'hbv_enqueue' );

/**
 * Aplica o tema escolhido pelo visitante antes da primeira pintura (evita piscar de claro para escuro)
 * e marca o <html> com a classe hbv-js, usada pelo CSS do celular.
 * Script próprio, curto e sem dependências. A escolha é guardada só no navegador (localStorage).
 */
function hbv_theme_init_script() {
	$js = "document.documentElement.classList.add('hbv-js');(function(){try{var t=localStorage.getItem('hbv-theme');if(t==='light'||t==='dark'){document.documentElement.setAttribute('data-theme',t);}}catch(e){}}());";
	wp_print_inline_script_tag( $js, array( 'id' => 'hbv-theme-init' ) );
}
add_action( 'wp_head', 'hbv_theme_init_script', 1 );

/**
 * Remove o script de emoji (menos requisições).
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/**
 * Resumos curtos.
 */
add_filter(
	'excerpt_length',
	static function () {
		return 28;
	}
);
add_filter(
	'excerpt_more',
	static function () {
		return '…';
	}
);

/**
 * Títulos de arquivo sem o prefixo "Categoria:", "Tag:" etc.
 */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Query var para filtrar "Datas e fatos" por mês (?hbv_mes=1..12).
 */
add_filter(
	'query_vars',
	static function ( $vars ) {
		$vars[] = 'hbv_mes';
		return $vars;
	}
);

/**
 * Ajustes das consultas de arquivo.
 *
 * @param WP_Query $q Consulta principal.
 */
function hbv_pre_get_posts( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}

	// Índices completos: tudo em uma página, em ordem alfabética.
	if ( $q->is_post_type_archive( array( 'hbv_pessoa', 'hbv_logradouro' ) ) ) {
		$q->set( 'posts_per_page', -1 );
		$q->set( 'orderby', 'title' );
		$q->set( 'order', 'ASC' );
		$q->set( 'no_found_rows', true );
	}

	// Calendário de fatos: ordena por mês e dia.
	if ( $q->is_post_type_archive( 'hbv_fato' ) ) {
		$mes  = absint( $q->get( 'hbv_mes' ) );
		$meta = array(
			'relation'        => 'AND',
			'hbv_mes_clause'  => array(
				'key'     => 'hbv_mes',
				'type'    => 'NUMERIC',
				'compare' => 'EXISTS',
			),
			// Fatos sem dia (só mês) também entram: EXISTS OR NOT EXISTS. Sem dia, o valor
			// é NULL e vem primeiro no mês (ordem crescente).
			'hbv_dia_group'   => array(
				'relation'           => 'OR',
				'hbv_dia_clause'     => array(
					'key'     => 'hbv_dia',
					'type'    => 'NUMERIC',
					'compare' => 'EXISTS',
				),
				'hbv_sem_dia_clause' => array(
					'key'     => 'hbv_dia',
					'compare' => 'NOT EXISTS',
				),
			),
		);
		if ( $mes >= 1 && $mes <= 12 ) {
			$meta['hbv_mes_clause'] = array(
				'key'     => 'hbv_mes',
				'value'   => $mes,
				'type'    => 'NUMERIC',
				'compare' => '=',
			);
		}
		$q->set( 'meta_query', $meta );
		$q->set(
			'orderby',
			array(
				'hbv_mes_clause' => 'ASC',
				'hbv_dia_clause' => 'ASC',
				'title'          => 'ASC',
			)
		);
		$q->set( 'posts_per_page', -1 );
		$q->set( 'no_found_rows', true );
	}

	// Lugares e demais arquivos: ordem alfabética.
	if ( $q->is_post_type_archive( array( 'hbv_lugar', 'hbv_instituicao', 'hbv_obra' ) ) || $q->is_tax( array( 'hbv_tipo_lugar', 'hbv_tipo_instituicao', 'hbv_tipo_obra', 'hbv_papel' ) ) ) {
		$q->set( 'orderby', 'title' );
		$q->set( 'order', 'ASC' );
	}

	// Períodos em ordem cronológica.
	if ( $q->is_tax( 'hbv_periodo' ) ) {
		$q->set( 'orderby', 'date' );
		$q->set( 'order', 'ASC' );
	}

	// A busca procura em todos os tipos de conteúdo (com paginação adequada e filtro opcional por tipo).
	if ( $q->is_search() ) {
		$allowed = array_merge( array( 'post', 'page' ), hbv_cpts() );
		$tipo    = isset( $_GET['hbv_tipo'] ) ? sanitize_key( wp_unslash( $_GET['hbv_tipo'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- filtro público de busca.
		if ( $tipo && in_array( $tipo, $allowed, true ) ) {
			$q->set( 'post_type', array( $tipo ) );
		} else {
			$q->set( 'post_type', $allowed );
		}
		$q->set( 'posts_per_page', 12 );
	}
}
add_action( 'pre_get_posts', 'hbv_pre_get_posts' );

/**
 * Taxonomias aplicam-se também aos tipos de conteúdo (arquivos de termo mostram todos).
 *
 * @param WP_Query $q Consulta.
 */
function hbv_tax_all_types( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_tax( array( 'hbv_tema', 'hbv_periodo' ) ) ) {
		$q->set( 'post_type', array_merge( array( 'post', 'page' ), hbv_cpts() ) );
	}
}
add_action( 'pre_get_posts', 'hbv_tax_all_types' );

/**
 * Templates genéricos para os tipos de conteúdo do tema.
 * single-hbv.php e archive-hbv.php entram antes do fallback single.php / archive.php.
 */
add_filter(
	'single_template_hierarchy',
	static function ( $templates ) {
		if ( is_singular( hbv_cpts() ) ) {
			array_splice( $templates, -1, 0, 'single-hbv.php' );
		}
		return $templates;
	}
);
add_filter(
	'archive_template_hierarchy',
	static function ( $templates ) {
		if ( is_post_type_archive( hbv_cpts() ) ) {
			array_splice( $templates, -1, 0, 'archive-hbv.php' );
		}
		return $templates;
	}
);

/**
 * Legenda da imagem do início do corpo que o tema removeu por ser a imagem destacada.
 * Sem argumento, devolve a legenda guardada; com texto, guarda.
 *
 * @param string|null $set Legenda a guardar.
 * @return string
 */
function hbv_lead_image_caption( $set = null ) {
	static $caption = '';
	if ( null !== $set ) {
		$caption = (string) $set;
	}
	return $caption;
}

/**
 * Legenda da imagem destacada: a do anexo ou, se vazia, a que o texto trazia para a mesma imagem.
 * Chamar depois de montar o conteúdo (hbv_content_with_lead_caption).
 *
 * @return string
 */
function hbv_featured_caption() {
	$caption = (string) get_the_post_thumbnail_caption();
	return '' !== $caption ? $caption : hbv_lead_image_caption();
}

/**
 * Monta o conteúdo do post antes da imagem destacada, para que a legenda da imagem removida
 * do corpo já esteja disponível quando o template desenhar a figura.
 *
 * @return string HTML do conteúdo.
 */
function hbv_content_with_lead_caption() {
	hbv_lead_image_caption( '' );
	ob_start();
	the_content();
	return (string) ob_get_clean();
}

/**
 * Remove imagem duplicada no início do corpo quando o template já exibe a imagem destacada.
 *
 * @param string $content Conteúdo HTML do post.
 * @return string
 */
function hbv_strip_duplicate_lead_image( $content ) {
	if ( is_admin() || ! is_singular() || ! in_the_loop() || ! is_main_query() || ! has_post_thumbnail() ) {
		return $content;
	}
	$thumb_id  = (int) get_post_thumbnail_id();
	$thumb_src = wp_get_attachment_url( $thumb_id );
	if ( ! $thumb_id || ! $thumb_src ) {
		return $content;
	}
	$stem = pathinfo( wp_parse_url( $thumb_src, PHP_URL_PATH ), PATHINFO_FILENAME );
	$stem = preg_replace( '/-\d+x\d+$/', '', (string) $stem );
	if ( '' === $stem ) {
		return $content;
	}

	// Procura a primeira tag de imagem (ou link/figura envolvendo-a) nos primeiros 2500 caracteres.
	$head = substr( $content, 0, 2500 );
	$tail = substr( $content, 2500 );

	$pattern = '/(?:<figure\b[^>]*>.*?<\/figure>|<p\b[^>]*>\s*(?:<a\b[^>]*>\s*)?<img\b[^>]*>(?:\s*<\/a>)?\s*<\/p>|(?:<a\b[^>]*>\s*)?<img\b[^>]*>(?:\s*<\/a>)?)/is';
	$removed = false;
	$head    = preg_replace_callback(
		$pattern,
		static function ( $m ) use ( $thumb_id, $stem, &$removed ) {
			if ( $removed ) {
				return $m[0];
			}
			$block = $m[0];
			if ( false !== stripos( $block, 'wp-image-' . $thumb_id ) || false !== stripos( $block, $stem ) ) {
				$removed = true;
				if ( preg_match( '/<figcaption\b[^>]*>(.*?)<\/figcaption>/is', $block, $cap ) ) {
					hbv_lead_image_caption( trim( wp_strip_all_tags( $cap[1] ) ) );
				}
				return '';
			}
			return $block;
		},
		$head,
		1
	);

	return $removed ? ( $head . $tail ) : $content;
}
add_filter( 'the_content', 'hbv_strip_duplicate_lead_image', 12 );

/**
 * Fallback acessível de texto alternativo (alt) para imagens destacadas sem alt cadastrado.
 *
 * @param array   $attr       Atributos HTML da imagem.
 * @param WP_Post $attachment Anexo.
 * @return array
 */
function hbv_fallback_attachment_alt( $attr, $attachment ) {
	if ( ! is_admin() && isset( $attr['alt'] ) && '' === trim( (string) $attr['alt'] ) && empty( $attr['aria-hidden'] ) ) {
		$caption = wp_get_attachment_caption( $attachment->ID );
		$title   = $caption ? $caption : get_the_title( $attachment->ID );
		if ( ! $title ) {
			$title = get_the_title();
		}
		if ( $title ) {
			$attr['alt'] = wp_strip_all_tags( $title );
		}
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'hbv_fallback_attachment_alt', 10, 2 );

/**
 * Preenche alt vazio em imagens editoriais do corpo usando legenda, título do anexo ou do registro.
 *
 * @param string $content Conteúdo HTML do post.
 * @return string
 */
function hbv_fallback_content_img_alt( $content ) {
	if ( is_admin() || false === stripos( $content, '<img' ) ) {
		return $content;
	}
	$post_title = wp_strip_all_tags( get_the_title() );
	return preg_replace_callback(
		'/<img\b[^>]*>/i',
		static function ( $m ) use ( $post_title ) {
			$tag = $m[0];
			if ( preg_match( '/\balt\s*=\s*"([^"]+)"/i', $tag ) || preg_match( "/\balt\s*=\s*'([^']+)'/i", $tag ) ) {
				return $tag;
			}
			$alt = '';
			if ( preg_match( '/\bwp-image-(\d+)\b/', $tag, $id_match ) ) {
				$att_id  = (int) $id_match[1];
				$caption = wp_get_attachment_caption( $att_id );
				$alt     = $caption ? $caption : get_the_title( $att_id );
			}
			if ( '' === trim( (string) $alt ) && $post_title ) {
				/* translators: %s: título do artigo ou registro */
				$alt = sprintf( __( 'Imagem ilustrativa de %s', 'hbv' ), $post_title );
			}
			if ( '' === trim( (string) $alt ) ) {
				return $tag;
			}
			$safe = esc_attr( wp_strip_all_tags( $alt ) );
			if ( preg_match( '/\balt\s*=\s*(?:""|\'\')/i', $tag ) ) {
				return preg_replace( '/\balt\s*=\s*(?:""|\'\')/i', 'alt="' . $safe . '"', $tag, 1 );
			}
			return preg_replace( '/<img\b/i', '<img alt="' . $safe . '"', $tag, 1 );
		},
		$content
	);
}
add_filter( 'the_content', 'hbv_fallback_content_img_alt', 20 );

/**
 * Remove o prefixo editorial repetitivo "AS INFORMAÇÕES BÁSICAS:" dos resumos de cards.
 *
 * @param string $excerpt Resumo do post.
 * @return string
 */
function hbv_clean_excerpt_prefix( $excerpt ) {
	if ( is_admin() || '' === trim( (string) $excerpt ) ) {
		return $excerpt;
	}
	return (string) preg_replace( '/^\s*AS\s+INFORMA[ÇC][ÕO]ES\s+B[ÁA]SICAS\s*:?\s*/iu', '', $excerpt );
}
add_filter( 'get_the_excerpt', 'hbv_clean_excerpt_prefix', 20 );

/**
 * Evita que subitens placeholder apontando para a raiz marquem uma seção (ex.: "A Saúde")
 * como ativa na página inicial.
 *
 * @param string[] $classes Classes CSS do item de menu.
 * @param WP_Post  $item    Item de menu.
 * @return string[]
 */
function hbv_guard_front_page_menu_classes( $classes, $item ) {
	if ( ! is_front_page() ) {
		return $classes;
	}
	$is_sub_home = (int) $item->menu_item_parent > 0
		&& untrailingslashit( (string) $item->url ) === untrailingslashit( home_url( '/' ) );
	if ( $is_sub_home ) {
		return array_diff( $classes, array( 'current-menu-item', 'current_page_item' ) );
	}
	if ( 0 === (int) $item->menu_item_parent && in_array( 'current-menu-ancestor', $classes, true ) ) {
		$home = untrailingslashit( home_url( '/' ) );
		if ( untrailingslashit( (string) $item->url ) !== $home ) {
			return array_diff( $classes, array( 'current-menu-ancestor', 'current-page-ancestor', 'current-menu-parent' ) );
		}
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'hbv_guard_front_page_menu_classes', 20, 2 );

/**
 * Remove aria-current="page" de subitens placeholder apontando para a raiz na home.
 *
 * @param array   $atts Atributos do link.
 * @param WP_Post $item Item de menu.
 * @return array
 */
function hbv_guard_front_page_menu_aria( $atts, $item ) {
	if ( is_front_page() && (int) $item->menu_item_parent > 0 && untrailingslashit( (string) $item->url ) === untrailingslashit( home_url( '/' ) ) ) {
		unset( $atts['aria-current'] );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'hbv_guard_front_page_menu_aria', 20, 2 );

/**
 * Conta quantos resultados existem por tipo de conteúdo para o termo buscado.
 *
 * @param string   $term  Termo de busca.
 * @param string[] $types Slugs de post_type a contabilizar.
 * @return array<string,int> Mapa post_type => total encontrado.
 */
function hbv_search_type_counts( $term, $types ) {
	$counts = array();
	$term   = trim( (string) $term );
	if ( '' === $term ) {
		return $counts;
	}
	foreach ( $types as $pt ) {
		if ( '' === $pt || ! post_type_exists( $pt ) ) {
			continue;
		}
		$q = new WP_Query(
			array(
				's'                      => $term,
				'post_type'              => array( $pt ),
				'post_status'            => 'publish',
				'posts_per_page'         => 1,
				'fields'                 => 'ids',
				'ignore_sticky_posts'    => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);
		$counts[ $pt ] = (int) $q->found_posts;
	}
	return $counts;
}

/**
 * Classes de corpo úteis.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function hbv_body_classes( $classes ) {
	if ( is_singular( hbv_cpts() ) ) {
		$classes[] = 'hbv-cpt-' . get_post_type();
	}
	// Reserva espaço no fim da página para a barra inferior do celular.
	$classes[] = 'hbv-has-tabbar';
	return $classes;
}
add_filter( 'body_class', 'hbv_body_classes' );

/**
 * Ao ativar o tema: cria os termos padrão (se o HBV Core estiver ativo) e
 * atualiza os links permanentes.
 */
function hbv_after_switch_theme() {
	if ( function_exists( 'hbv_seed_terms' ) ) {
		hbv_seed_terms();
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'hbv_after_switch_theme' );
