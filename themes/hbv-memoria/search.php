<?php
/**
 * Resultados de busca em todo o acervo.
 *
 * @package hbv
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="conteudo" class="hbv-main" tabindex="-1">
	<div class="hbv-container">
		<?php hbv_breadcrumbs(); ?>
		<div class="hbv-layout hbv-layout--sidebar">
			<div class="hbv-content">
				<header class="hbv-page-head hbv-page-head--wide">
					<h1>
						<?php
						/* translators: %s: termo buscado */
						printf( esc_html__( 'Resultados para “%s”', 'hbv' ), esc_html( get_search_query() ) );
						?>
					</h1>
					<?php global $wp_query; ?>
					<p class="hbv-page-head__desc">
						<?php
						/* translators: %s: número de resultados */
						printf( esc_html( _n( '%s item encontrado no acervo.', '%s itens encontrados no acervo.', (int) $wp_query->found_posts, 'hbv' ) ), esc_html( number_format_i18n( (int) $wp_query->found_posts ) ) );
						?>
					</p>
				</header>

				<?php
				$active_type = isset( $_GET['hbv_tipo'] ) ? sanitize_key( wp_unslash( $_GET['hbv_tipo'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- filtro público de busca.
				$norma_slug  = function_exists( 'hbv_norma_slug' ) ? hbv_norma_slug() : 'hbv_norma';
				$search_tabs = array(
					''                => __( 'Todos', 'hbv' ),
					'hbv_pessoa'      => __( 'Biografias', 'hbv' ),
					'hbv_lugar'       => __( 'Lugares', 'hbv' ),
					'hbv_logradouro'  => __( 'Logradouros', 'hbv' ),
					'hbv_fato'        => __( 'Datas e fatos', 'hbv' ),
					'hbv_obra'        => __( 'Obras', 'hbv' ),
					$norma_slug       => __( 'Normas', 'hbv' ),
					'hbv_instituicao' => __( 'Instituições', 'hbv' ),
					'post'            => __( 'Artigos', 'hbv' ),
					'page'            => __( 'Páginas', 'hbv' ),
				);
				$type_counts     = hbv_search_type_counts( get_search_query( false ), array_keys( $search_tabs ) );
				$total_all_types = array_sum( $type_counts );
				$base_search_url = add_query_arg( 's', get_search_query( false ), home_url( '/' ) );
				?>
				<nav aria-label="<?php esc_attr_e( 'Filtrar resultados por tipo', 'hbv' ); ?>">
					<ul class="hbv-tabs">
						<?php foreach ( $search_tabs as $slug => $label ) : ?>
							<?php
							if ( '' !== $slug && ! post_type_exists( $slug ) ) {
								continue;
							}
							$tab_count = '' === $slug ? $total_all_types : ( isset( $type_counts[ $slug ] ) ? $type_counts[ $slug ] : 0 );
							if ( '' !== $slug && 0 === $tab_count && $active_type !== $slug ) {
								continue;
							}
							$tab_url = '' === $slug ? $base_search_url : add_query_arg( 'hbv_tipo', $slug, $base_search_url );
							?>
							<li>
								<a href="<?php echo esc_url( $tab_url ); ?>"<?php echo $active_type === $slug ? ' aria-current="true"' : ''; ?>>
									<?php echo esc_html( $label ); ?>
									<?php if ( $tab_count > 0 ) : ?>
										<span class="hbv-tabs__count">(<?php echo esc_html( number_format_i18n( $tab_count ) ); ?>)</span>
									<?php endif; ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>

				<?php if ( have_posts() ) : ?>
					<ul class="hbv-grid hbv-grid--search">
						<?php
						while ( have_posts() ) :
							the_post();
							echo '<li>';
							get_template_part(
								'template-parts/card',
								null,
								array(
									'variant' => 'hbv_pessoa' === get_post_type() ? 'pessoa' : 'default',
									'heading' => 'h2',
								)
							);
							echo '</li>';
						endwhile;
						?>
					</ul>
					<?php hbv_pagination(); ?>
				<?php else : ?>
					<div class="hbv-empty">
						<p><?php esc_html_e( 'Nada encontrado. Tente outra palavra, um sobrenome ou o nome de um bairro.', 'hbv' ); ?></p>
						<?php if ( '' !== $active_type ) : ?>
							<p><a class="hbv-btn hbv-btn--ghost" href="<?php echo esc_url( $base_search_url ); ?>"><?php esc_html_e( 'Ver resultados em todos os tipos', 'hbv' ); ?></a></p>
						<?php endif; ?>
						<?php get_search_form(); ?>
					</div>
				<?php endif; ?>
			</div>
			<?php get_sidebar(); ?>
		</div>
	</div>
</main>
<?php
get_footer();
