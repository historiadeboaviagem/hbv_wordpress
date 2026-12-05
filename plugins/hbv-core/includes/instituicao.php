<?php
/**
 * Ficha de instituição: sites (vários endereços) e data de fundação.
 *
 * A fundação vem dos campos da própria ficha ou, quando a ficha aponta um fato de
 * fundação publicado, do fato. Assim cada data tem uma fonte só.
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Separa um campo de endereços: aceita lista ou texto com um endereço por linha.
 *
 * @param mixed $valor Valor enviado ou gravado.
 * @return string[]
 */
function hbv_urls_lista( $valor ) {
	$itens = is_array( $valor ) ? $valor : preg_split( '/[\r\n]+/', (string) $valor );
	return array_values( array_filter( array_map( 'trim', array_map( 'strval', $itens ) ), 'strlen' ) );
}

/**
 * Um endereço válido tem http ou https e um domínio com ponto, sem espaços.
 *
 * @param string $url Endereço.
 * @return string Endereço limpo, ou vazio se for inválido.
 */
function hbv_url_valida( $url ) {
	$url = trim( (string) $url );
	if ( ! preg_match( '#^https?://[^\s/?\#]+\.[^\s/?\#.]{2,}(?:[/?\#]\S*)?$#iu', $url ) ) {
		return '';
	}
	return esc_url_raw( $url, array( 'http', 'https' ) );
}

/**
 * Sanitiza o campo de endereços: só os válidos, sem repetição, um por linha.
 *
 * @param mixed $valor Valor enviado.
 * @return string
 */
function hbv_urls_sanitizar( $valor ) {
	$limpos = array_filter( array_map( 'hbv_url_valida', hbv_urls_lista( $valor ) ), 'strlen' );
	return implode( "\n", array_unique( $limpos ) );
}

/**
 * Campo de endereços na caixa de edição: um por linha, com botão para acrescentar.
 *
 * @param string $name  Nome do campo.
 * @param string $id    ID do primeiro campo.
 * @param string $valor Valor gravado.
 */
function hbv_urls_campo( $name, $id, $valor ) {
	$itens = hbv_urls_lista( $valor );
	if ( ! $itens ) {
		$itens = array( '' );
	}
	echo '<div class="hbv-urls">';
	foreach ( $itens as $i => $url ) {
		echo '<input class="widefat" style="margin-bottom:4px" type="url" id="' . esc_attr( $i ? $id . '_' . $i : $id ) . '" name="' . esc_attr( $name ) . '[]" value="' . esc_attr( $url ) . '" placeholder="https://" aria-label="' . esc_attr( 'Endereço ' . ( $i + 1 ) ) . '" />';
	}
	echo '<button type="button" class="button hbv-urls-mais">Adicionar endereço</button></div>';
	echo '<script>document.addEventListener("click",function(e){var b=e.target.closest&&e.target.closest(".hbv-urls-mais");if(!b)return;var c=b.parentNode.querySelectorAll("input"),n=c[c.length-1].cloneNode();n.value="";n.removeAttribute("id");n.setAttribute("aria-label","Endereço "+(c.length+1));b.parentNode.insertBefore(n,b);n.focus();});</script>';
}

/**
 * Preenche dia, mês e ano a partir da data completa de fundação.
 *
 * @param int $post_id ID da instituição.
 */
function hbv_fundacao_derivar( $post_id ) {
	if ( 'hbv_instituicao' !== get_post_type( $post_id ) ) {
		return;
	}
	if ( ! preg_match( '#^(\d{4})-(\d{2})-(\d{2})$#', (string) get_post_meta( $post_id, 'hbv_fundacao', true ), $m ) ) {
		return;
	}
	update_post_meta( $post_id, 'hbv_fundacao_dia', (int) $m[3] );
	update_post_meta( $post_id, 'hbv_fundacao_mes', (string) (int) $m[2] );
	update_post_meta( $post_id, 'hbv_fundacao_ano', (int) $m[1] );
}

/**
 * Mantém dia, mês e ano quando a data é gravada fora da tela de edição (WP-CLI, importação).
 *
 * @param int    $meta_id  ID do metadado.
 * @param int    $post_id  ID do conteúdo.
 * @param string $meta_key Chave.
 */
function hbv_fundacao_ao_gravar( $meta_id, $post_id, $meta_key ) {
	if ( 'hbv_fundacao' === $meta_key ) {
		hbv_fundacao_derivar( $post_id );
	}
}
add_action( 'added_post_meta', 'hbv_fundacao_ao_gravar', 10, 3 );
add_action( 'updated_post_meta', 'hbv_fundacao_ao_gravar', 10, 3 );

/**
 * ID do fato de fundação, se a ficha aponta um fato publicado.
 *
 * @param int $post_id ID da instituição.
 * @return int ID ou 0.
 */
function hbv_fundacao_fato( $post_id ) {
	$fato = (int) get_post_meta( $post_id, 'hbv_fato_fundacao', true );
	return ( $fato > 0 && 'hbv_fato' === get_post_type( $fato ) && 'publish' === get_post_status( $fato ) ) ? $fato : 0;
}

/**
 * Data de fundação. O que o fato de fundação informa vale sobre a ficha.
 *
 * @param int $post_id ID da instituição.
 * @return array Chaves dia, mes, ano (0 quando não se sabe) e fato (ID ou 0).
 */
function hbv_fundacao_info( $post_id ) {
	$data = array();
	foreach ( array( 'dia', 'mes', 'ano' ) as $parte ) {
		$data[ $parte ] = (int) get_post_meta( $post_id, 'hbv_fundacao_' . $parte, true );
	}
	$fato = hbv_fundacao_fato( $post_id );
	if ( $fato ) {
		$do_fato = array();
		foreach ( array( 'dia', 'mes', 'ano' ) as $parte ) {
			$do_fato[ $parte ] = (int) get_post_meta( $fato, 'hbv_' . $parte, true );
		}
		// Dia e mês andam juntos: não misturar o dia da ficha com o mês do fato.
		if ( $do_fato['mes'] ) {
			$data['mes'] = $do_fato['mes'];
			$data['dia'] = $do_fato['dia'];
		}
		if ( $do_fato['ano'] ) {
			$data['ano'] = $do_fato['ano'];
		}
	}
	$data['fato'] = $fato;
	return $data;
}

/**
 * Fundação por extenso, com o que se souber: "23 de dezembro de 2004", "dezembro de 2004", "2004".
 *
 * @param int $post_id ID da instituição.
 * @return string Vazio se não houver data.
 */
function hbv_fundacao_texto( $post_id ) {
	$d     = hbv_fundacao_info( $post_id );
	$meses = hbv_month_names();
	if ( ! isset( $meses[ $d['mes'] ] ) ) {
		return $d['ano'] ? (string) $d['ano'] : '';
	}
	$texto = mb_strtolower( $meses[ $d['mes'] ], 'UTF-8' );
	if ( $d['dia'] ) {
		$texto = ( 1 === $d['dia'] ? '1º' : (string) $d['dia'] ) . ' de ' . $texto;
	}
	return $d['ano'] ? $texto . ' de ' . $d['ano'] : $texto;
}

/**
 * Na tela de edição, a data completa preenche dia, mês e ano enquanto é digitada.
 */
function hbv_fundacao_script() {
	$tela = get_current_screen();
	if ( ! $tela || 'hbv_instituicao' !== $tela->post_type ) {
		return;
	}
	echo '<script>document.addEventListener("input",function(e){if(!e.target||e.target.id!=="hbv_field_fundacao")return;var m=e.target.value.match(/^(\d{2})\/(\d{2})\/(\d{4})$/),p=["dia","mes","ano"].map(function(k){return document.getElementById("hbv_field_fundacao_"+k);});if(p.some(function(c){return !c;}))return;if(m){var d=new Date(+m[3],m[2]-1,+m[1]);if(d.getDate()===+m[1]&&d.getMonth()===m[2]-1){p[0].value=+m[1];p[1].value=String(+m[2]);p[2].value=m[3];e.target.dataset.hbvCompleta="1";}}else if(e.target.dataset.hbvCompleta){p.forEach(function(c){c.value="";});delete e.target.dataset.hbvCompleta;}});document.addEventListener("DOMContentLoaded",function(){var c=document.getElementById("hbv_field_fundacao");if(c&&c.value)c.dataset.hbvCompleta="1";});</script>';
}
add_action( 'admin_footer-post.php', 'hbv_fundacao_script' );
add_action( 'admin_footer-post-new.php', 'hbv_fundacao_script' );
