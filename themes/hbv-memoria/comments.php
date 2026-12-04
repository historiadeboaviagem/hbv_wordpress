<?php
/**
 * Comentários.
 *
 * @package hbv
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="hbv-comments" aria-labelledby="comments-title">
	<?php
	if ( have_comments() ) :
		global $wp_query;
		$comments_by_type = separate_comments( $wp_query->comments );
		$real_comments    = isset( $comments_by_type['comment'] ) ? $comments_by_type['comment'] : array();
		$pings            = isset( $comments_by_type['pings'] ) ? $comments_by_type['pings'] : array();
		$real_count       = count( $real_comments );
		$pings_count      = count( $pings );
		?>
		<?php if ( $real_count > 0 ) : ?>
			<h2 id="comments-title">
				<?php
				printf(
					/* translators: %s: número de comentários */
					esc_html( _n( '%s comentário', '%s comentários', $real_count, 'hbv' ) ),
					esc_html( number_format_i18n( $real_count ) )
				);
				?>
			</h2>
			<ol>
				<?php
				wp_list_comments(
					array(
						'style'       => 'ol',
						'type'        => 'comment',
						'avatar_size' => 40,
					)
				);
				?>
			</ol>
			<?php the_comments_navigation(); ?>
		<?php endif; ?>

		<?php if ( $pings_count > 0 ) : ?>
			<details class="hbv-pings">
				<summary>
					<?php
					printf(
						/* translators: %s: número de referências internas */
						esc_html( _n( 'Citado em %s outro registro do acervo', 'Citado em %s outros registros do acervo', $pings_count, 'hbv' ) ),
						esc_html( number_format_i18n( $pings_count ) )
					);
					?>
				</summary>
				<ol>
					<?php
					wp_list_comments(
						array(
							'style'      => 'ol',
							'type'       => 'pings',
							'short_ping' => true,
						)
					);
					?>
				</ol>
			</details>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="hbv-alert"><?php esc_html_e( 'Os comentários estão encerrados.', 'hbv' ); ?></p>
	<?php endif; ?>

	<?php
	$contact_page = get_page_by_path( 'fale-conosco' );
	$form_args    = array(
		'title_reply'          => __( 'Contribua com informações', 'hbv' ),
		'title_reply_to'       => __( 'Responder a %s', 'hbv' ),
		'label_submit'         => __( 'Enviar comentário', 'hbv' ),
		'comment_notes_before' => '<p>' . esc_html__( 'Seu e-mail não será publicado. Se possível, cite a fonte da informação.', 'hbv' ) . '</p>',
		'class_submit'         => 'hbv-btn',
	);
	if ( $contact_page ) {
		$form_args['must_log_in'] = '<p class="hbv-alert">'
			. sprintf(
				/* translators: 1: link Fale conosco, 2: link de login */
				wp_kses_post( __( 'Tem uma informação, foto ou correção sobre este registro? Envie diretamente pelo canal <a href="%1$s">Fale conosco</a> (sem precisar de cadastro) ou <a href="%2$s">faça login</a> para comentar aqui.', 'hbv' ) ),
				esc_url( get_permalink( $contact_page ) ),
				esc_url( wp_login_url( apply_filters( 'the_permalink', get_permalink() ) ) )
			)
			. '</p>';
	}
	comment_form( $form_args );
	?>
</section>
