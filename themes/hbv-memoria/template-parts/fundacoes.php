<?php
/**
 * Instituições fundadas em um mês, agrupadas por dia.
 *
 * Argumentos: $args['mes'] = 1 a 12. Não imprime nada se não houver instituições.
 *
 * @package hbv
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mes = isset( $args['mes'] ) ? absint( $args['mes'] ) : 0;

$items = function_exists( 'hbv_month_names' ) ? hbv_get_fundacoes_por_mes( $mes ) : array();
if ( ! $items ) {
	return;
}

$mn       = hbv_month_names();
$mes_nome = mb_strtolower( $mn[ $mes ] );
$grupos   = array();
foreach ( $items as $item ) {
	$grupos[ $item['dia'] ][] = $item;
}

/* translators: %s: nome do mês, em minúsculas */
$titulo = sprintf( __( 'Instituições fundadas em %s', 'hbv' ), $mes_nome );
$id     = 'fundacoes';
?>
<section class="hbv-letra hbv-aniversarios" aria-labelledby="<?php echo esc_attr( $id ); ?>">
	<h2 id="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $titulo ); ?></h2>
	<dl class="hbv-aniv">
		<?php foreach ( $grupos as $dia => $instituicoes ) : ?>
			<div class="hbv-aniv__grupo">
				<dt class="hbv-aniv__dia">
					<?php
					if ( $dia ) {
						/* translators: 1: dia do mês, 2: nome do mês */
						echo esc_html( sprintf( __( '%1$d de %2$s', 'hbv' ), $dia, $mes_nome ) );
					} else {
						esc_html_e( 'Dia não informado', 'hbv' );
					}
					?>
				</dt>
				<dd class="hbv-aniv__itens">
					<ul class="hbv-aniv__nomes">
						<?php foreach ( $instituicoes as $p ) : ?>
							<li>
								<a href="<?php echo esc_url( $p['url'] ); ?>"><?php echo esc_html( $p['title'] ); ?></a>
								<?php if ( $p['ano'] ) : ?>
									<span class="hbv-aniv__ano">(<?php echo esc_html( $p['ano'] ); ?>)</span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</dd>
			</div>
		<?php endforeach; ?>
	</dl>
</section>
