<?php
/**
 * Barra de navegação inferior (só no celular) e painel "Menu" com as seções.
 *
 * Os itens podem ser ajustados com o filtro hbv_tabbar_items. "Linha do tempo" e "Mapa"
 * só aparecem se a página existir (endereços linha-do-tempo e mapa).
 *
 * @package hbv
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$timeline = hbv_pagina_publicada( 'linha-do-tempo' );
$map_page = hbv_pagina_publicada( 'mapa' );

$items = array(
	'inicio' => array(
		'label'   => __( 'Início', 'hbv' ),
		'url'     => home_url( '/' ),
		'icon'    => 'home',
		'current' => is_front_page(),
	),
	'buscar' => array(
		'label'   => __( 'Buscar', 'hbv' ),
		'url'     => home_url( '/?s=' ),
		'icon'    => 'search',
		'current' => is_search(),
		'search'  => true,
	),
);
if ( $timeline ) {
	$items['tempo'] = array(
		'label'   => __( 'Linha do tempo', 'hbv' ),
		'url'     => get_permalink( $timeline ),
		'icon'    => 'clock',
		'current' => is_page( $timeline->ID ),
	);
}
if ( $map_page ) {
	$items['mapa'] = array(
		'label'   => __( 'Mapa', 'hbv' ),
		'url'     => get_permalink( $map_page ),
		'icon'    => 'pin',
		'current' => is_page( $map_page->ID ),
	);
}
$items = apply_filters( 'hbv_tabbar_items', $items );

/* Árvore completa do menu principal (até 4 níveis) para o painel mobile. */
$menu_by_parent = array();
$locations      = get_nav_menu_locations();
if ( ! empty( $locations['primary'] ) ) {
	$menu_items = wp_get_nav_menu_items( $locations['primary'] );
	if ( $menu_items ) {
		foreach ( $menu_items as $menu_item ) {
			$parent_id                      = (int) $menu_item->menu_item_parent;
			$menu_by_parent[ $parent_id ][] = $menu_item;
		}
	}
}
$sections = isset( $menu_by_parent[0] ) ? $menu_by_parent[0] : array();

/* Atalhos diretos aos principais índices do acervo. */
$quick_indexes = array();
foreach (
	array(
		'hbv_pessoa'     => array( __( 'Biografias', 'hbv' ), 'person' ),
		'hbv_logradouro' => array( __( 'Logradouros', 'hbv' ), 'signpost' ),
		'hbv_lugar'      => array( __( 'Lugares', 'hbv' ), 'pin' ),
		'hbv_fato'       => array( __( 'Datas e fatos', 'hbv' ), 'calendar' ),
	) as $pt => $info
) {
	$url = get_post_type_archive_link( $pt );
	if ( $url ) {
		$quick_indexes[] = array(
			'url'   => $url,
			'label' => $info[0],
			'icon'  => $info[1],
		);
	}
}

$render_sheet_children = null;
$render_sheet_children = static function ( $parent_id, $depth = 2 ) use ( &$menu_by_parent, &$render_sheet_children ) {
	if ( $depth > 4 || empty( $menu_by_parent[ $parent_id ] ) ) {
		return;
	}
	echo '<ul class="hbv-sheet__sub" id="hbv-sheet-sub-' . esc_attr( $parent_id ) . '" hidden>';
	foreach ( $menu_by_parent[ $parent_id ] as $child ) {
		$has_kids = $depth < 4 && ! empty( $menu_by_parent[ (int) $child->ID ] );
		echo '<li>';
		echo '<div class="hbv-sheet__item">';
		echo '<a href="' . esc_url( $child->url ) . '">' . esc_html( $child->title ) . '</a>';
		if ( $has_kids ) {
			/* translators: %s: nome da subseção */
			$aria = sprintf( __( 'Abrir subseções de %s', 'hbv' ), $child->title );
			echo '<button type="button" class="hbv-sheet__toggle" aria-expanded="false" aria-controls="hbv-sheet-sub-' . esc_attr( $child->ID ) . '" aria-label="' . esc_attr( $aria ) . '"></button>';
		}
		echo '</div>';
		if ( $has_kids ) {
			$render_sheet_children( (int) $child->ID, $depth + 1 );
		}
		echo '</li>';
	}
	echo '</ul>';
};

/* Links de apoio, como no rodapé. */
$extra = array();
foreach ( array( 'fale-conosco' => __( 'Fale conosco', 'hbv' ), 'direitos-autorais' => __( 'Direitos autorais', 'hbv' ) ) as $slug => $label ) {
	$page = hbv_pagina_publicada( $slug );
	if ( $page ) {
		$extra[ get_permalink( $page ) ] = $label;
	}
}
if ( get_privacy_policy_url() ) {
	$extra[ get_privacy_policy_url() ] = __( 'Privacidade', 'hbv' );
}
?>

<nav class="hbv-tabbar" aria-label="<?php esc_attr_e( 'Navegação no celular', 'hbv' ); ?>">
	<ul>
		<?php foreach ( $items as $item ) : ?>
			<li>
				<a href="<?php echo esc_url( $item['url'] ); ?>"<?php echo ! empty( $item['current'] ) ? ' aria-current="page"' : ''; ?><?php echo ! empty( $item['search'] ) ? ' data-hbv-focus-search' : ''; ?>>
					<?php echo hbv_icon( $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG de lista fixa, escapado em hbv_icon(). ?>
					<span><?php echo esc_html( $item['label'] ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
		<li class="hbv-tabbar__menu">
			<button type="button" aria-expanded="false" aria-controls="hbv-sheet">
				<?php echo hbv_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG de lista fixa, escapado em hbv_icon(). ?>
				<span><?php esc_html_e( 'Menu', 'hbv' ); ?></span>
			</button>
		</li>
	</ul>
</nav>

<?php /* O painel vem depois da barra para o Tab a partir de "Menu" entrar nele. */ ?>
<div class="hbv-sheet-backdrop" id="hbv-sheet-backdrop" hidden></div>
<div class="hbv-sheet" id="hbv-sheet" role="dialog" aria-modal="true" aria-labelledby="hbv-sheet-title" hidden>
	<div class="hbv-sheet__head">
		<span class="hbv-sheet__title" id="hbv-sheet-title"><?php esc_html_e( 'Navegação', 'hbv' ); ?></span>
		<button type="button" class="hbv-sheet__close" data-hbv-sheet-close><?php esc_html_e( 'Fechar', 'hbv' ); ?></button>
	</div>
	<?php /* Atalhos só sem menu principal: com ele, repetiriam itens de "Seções". */ ?>
	<?php if ( $quick_indexes && ! $sections ) : ?>
		<h2><?php esc_html_e( 'Índices do acervo', 'hbv' ); ?></h2>
		<ul class="hbv-sheet__quick">
			<?php foreach ( $quick_indexes as $qi ) : ?>
				<li>
					<a href="<?php echo esc_url( $qi['url'] ); ?>">
						<?php echo hbv_icon( $qi['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG de lista fixa, escapado em hbv_icon(). ?>
						<span><?php echo esc_html( $qi['label'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php if ( $sections ) : ?>
		<h2><?php esc_html_e( 'Seções', 'hbv' ); ?></h2>
		<ul class="hbv-sheet__list">
			<?php foreach ( $sections as $section ) : ?>
				<?php
				$slug     = ( 'page' === $section->object ) ? get_post_field( 'post_name', (int) $section->object_id ) : '';
				$has_kids = ! empty( $menu_by_parent[ (int) $section->ID ] );
				?>
				<li>
					<div class="hbv-sheet__item">
						<a href="<?php echo esc_url( $section->url ); ?>">
							<?php echo hbv_section_icon( $slug ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG de lista fixa, escapado em hbv_icon(). ?>
							<span><?php echo esc_html( $section->title ); ?></span>
						</a>
						<?php if ( $has_kids ) : ?>
							<?php
							/* translators: %s: nome da seção */
							$aria = sprintf( __( 'Abrir subseções de %s', 'hbv' ), $section->title );
							?>
							<button type="button" class="hbv-sheet__toggle" aria-expanded="false" aria-controls="hbv-sheet-sub-<?php echo esc_attr( $section->ID ); ?>" aria-label="<?php echo esc_attr( $aria ); ?>"></button>
						<?php endif; ?>
					</div>
					<?php
					if ( $has_kids ) {
						$render_sheet_children( (int) $section->ID, 2 );
					}
					?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<div class="hbv-sheet__row">
		<span id="hbv-sheet-tema"><?php esc_html_e( 'Aparência', 'hbv' ); ?></span>
		<?php hbv_theme_toggle( 'hbv-sheet-tema' ); ?>
	</div>

	<?php if ( $extra ) : ?>
		<ul class="hbv-sheet__list hbv-sheet__list--extra">
			<?php foreach ( $extra as $url => $label ) : ?>
				<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
