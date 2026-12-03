<?php
/**
 * Autoria das obras: fonte única de autor para citações, referências e ficha.
 *
 * - Cada termo de Autoria pode ter o "Nome em citações bibliográficas" (SOBRENOME, Nome).
 * - Cada obra define a ordem dos seus autores (caixa "Ordem dos autores").
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Campo no termo de Autoria ---------- */

/**
 * Texto do campo "Nome em citações bibliográficas".
 */
function hbv_autoria_campo_texto() {
	return __( 'Nome em citações bibliográficas', 'hbv' );
}

/**
 * Campo ao adicionar um autor.
 */
function hbv_autoria_add_fields() {
	wp_nonce_field( 'hbv_autoria_meta', 'hbv_autoria_nonce' );
	?>
	<div class="form-field">
		<label for="hbv_nome_citacao"><?php echo esc_html( hbv_autoria_campo_texto() ); ?></label>
		<input type="text" name="hbv_nome_citacao" id="hbv_nome_citacao" />
		<p class="description"><?php esc_html_e( 'Como o nome aparece nas referências, no formato SOBRENOME, Nome. Ex.: Franco, Gerarda Alves.', 'hbv' ); ?></p>
	</div>
	<?php
}
add_action( 'hbv_autoria_add_form_fields', 'hbv_autoria_add_fields' );

/**
 * Campo ao editar um autor.
 *
 * @param WP_Term $term Termo.
 */
function hbv_autoria_edit_fields( $term ) {
	$valor = get_term_meta( $term->term_id, 'hbv_nome_citacao', true );
	wp_nonce_field( 'hbv_autoria_meta', 'hbv_autoria_nonce' );
	?>
	<tr class="form-field">
		<th scope="row"><label for="hbv_nome_citacao"><?php echo esc_html( hbv_autoria_campo_texto() ); ?></label></th>
		<td>
			<input type="text" name="hbv_nome_citacao" id="hbv_nome_citacao" class="regular-text" value="<?php echo esc_attr( $valor ); ?>" />
			<p class="description"><?php esc_html_e( 'Como o nome aparece nas referências, no formato SOBRENOME, Nome. Ex.: Franco, Gerarda Alves.', 'hbv' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'hbv_autoria_edit_form_fields', 'hbv_autoria_edit_fields' );

/**
 * Grava o nome em citações.
 *
 * @param int $term_id ID do termo.
 */
function hbv_autoria_salvar_campo( $term_id ) {
	if ( ! isset( $_POST['hbv_autoria_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hbv_autoria_nonce'] ) ), 'hbv_autoria_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	$valor = isset( $_POST['hbv_nome_citacao'] ) ? sanitize_text_field( wp_unslash( $_POST['hbv_nome_citacao'] ) ) : '';
	if ( '' !== $valor ) {
		update_term_meta( $term_id, 'hbv_nome_citacao', $valor );
	} else {
		delete_term_meta( $term_id, 'hbv_nome_citacao' );
	}
}
add_action( 'created_hbv_autoria', 'hbv_autoria_salvar_campo' );
add_action( 'edited_hbv_autoria', 'hbv_autoria_salvar_campo' );

/**
 * Nome do autor como aparece nas citações: o campo próprio ou, se vazio, o nome do termo.
 *
 * @param int $term_id ID do termo.
 * @return string
 */
function hbv_autor_nome_citacao( $term_id ) {
	$nome = trim( (string) get_term_meta( $term_id, 'hbv_nome_citacao', true ) );
	if ( '' !== $nome ) {
		return $nome;
	}
	$termo = get_term( $term_id, 'hbv_autoria' );
	return ( $termo && ! is_wp_error( $termo ) ) ? $termo->name : '';
}

/* ---------- Tabela de termos de Autoria ---------- */

/**
 * Colunas da lista de autores: nome em citações no lugar da descrição; sem slug.
 *
 * @param array $colunas Colunas.
 * @return array
 */
function hbv_autoria_colunas( $colunas ) {
	unset( $colunas['description'], $colunas['slug'] );
	$nova = array();
	foreach ( $colunas as $chave => $rotulo ) {
		$nova[ $chave ] = $rotulo;
		if ( 'name' === $chave ) {
			$nova['hbv_nome_citacao'] = __( 'Nome em citações bibliográficas', 'hbv' );
		}
	}
	return $nova;
}
add_filter( 'manage_edit-hbv_autoria_columns', 'hbv_autoria_colunas' );

/**
 * Valor da coluna "Nome em citações bibliográficas".
 *
 * @param string $conteudo Conteúdo padrão.
 * @param string $coluna   Coluna.
 * @param int    $term_id  Termo.
 * @return string
 */
function hbv_autoria_coluna_valor( $conteudo, $coluna, $term_id ) {
	if ( 'hbv_nome_citacao' === $coluna ) {
		return esc_html( (string) get_term_meta( $term_id, 'hbv_nome_citacao', true ) );
	}
	return $conteudo;
}
add_filter( 'manage_hbv_autoria_custom_column', 'hbv_autoria_coluna_valor', 10, 3 );

/* ---------- Ordem dos autores na obra ---------- */

/**
 * Autores da obra na ordem da citação, no formato SOBRENOME, Nome.
 * Autores sem número vão para o fim, na ordem de cadastro.
 *
 * @param int $obra_id ID da obra.
 * @return string[]
 */
function hbv_obra_autores( $obra_id ) {
	$termos = wp_get_object_terms( $obra_id, 'hbv_autoria' );
	if ( is_wp_error( $termos ) || ! $termos ) {
		return array();
	}
	$ordem = get_post_meta( $obra_id, 'hbv_ordem_autores', true );
	$ordem = is_array( $ordem ) ? $ordem : array();
	usort(
		$termos,
		function ( $a, $b ) use ( $ordem ) {
			$oa = isset( $ordem[ $a->term_id ] ) ? (int) $ordem[ $a->term_id ] : 999;
			$ob = isset( $ordem[ $b->term_id ] ) ? (int) $ordem[ $b->term_id ] : 999;
			return $oa === $ob ? $a->term_id - $b->term_id : $oa - $ob;
		}
	);
	$nomes = array();
	foreach ( $termos as $termo ) {
		$nome = hbv_autor_nome_citacao( $termo->term_id );
		if ( '' !== $nome ) {
			$nomes[] = $nome;
		}
	}
	return $nomes;
}

/**
 * Caixa "Ordem dos autores" na obra.
 */
function hbv_ordem_autores_caixa() {
	add_meta_box( 'hbv_ordem_autores', __( 'Ordem dos autores', 'hbv' ), 'hbv_ordem_autores_render', 'hbv_obra', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'hbv_ordem_autores_caixa' );

/**
 * Desenha os campos de ordem, um por autor.
 *
 * @param WP_Post $post Obra.
 */
function hbv_ordem_autores_render( $post ) {
	wp_nonce_field( 'hbv_ordem_autores', 'hbv_ordem_nonce' );
	$termos = wp_get_object_terms( $post->ID, 'hbv_autoria' );
	if ( is_wp_error( $termos ) || ! $termos ) {
		echo '<p class="description">' . esc_html__( 'Adicione os autores em Autoria, ao lado. Depois defina a ordem aqui.', 'hbv' ) . '</p>';
		return;
	}
	$ordem = get_post_meta( $post->ID, 'hbv_ordem_autores', true );
	$ordem = is_array( $ordem ) ? $ordem : array();
	echo '<p class="description">' . esc_html__( 'Número de cada autor na citação. Sem número, o autor vai para o fim.', 'hbv' ) . '</p>';
	foreach ( $termos as $termo ) {
		$valor = isset( $ordem[ $termo->term_id ] ) ? (int) $ordem[ $termo->term_id ] : '';
		echo '<p><label>' . esc_html( hbv_autor_nome_citacao( $termo->term_id ) ) . '<br>'
			. '<input type="number" min="1" max="20" style="width:100%" name="hbv_ordem_autores[' . (int) $termo->term_id . ']" value="' . esc_attr( $valor ) . '" /></label></p>';
	}
}

/**
 * Grava a ordem dos autores.
 *
 * @param int     $post_id ID.
 * @param WP_Post $post    Obra.
 */
function hbv_ordem_autores_salvar( $post_id, $post ) {
	if ( ! isset( $_POST['hbv_ordem_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hbv_ordem_nonce'] ) ), 'hbv_ordem_autores' ) ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( 'hbv_obra' !== $post->post_type ) {
		return;
	}
	$ordem = array();
	if ( ! empty( $_POST['hbv_ordem_autores'] ) && is_array( $_POST['hbv_ordem_autores'] ) ) {
		foreach ( wp_unslash( $_POST['hbv_ordem_autores'] ) as $term_id => $n ) {
			$n = absint( $n );
			if ( $n > 0 ) {
				$ordem[ absint( $term_id ) ] = $n;
			}
		}
	}
	if ( $ordem ) {
		update_post_meta( $post_id, 'hbv_ordem_autores', $ordem );
	} else {
		delete_post_meta( $post_id, 'hbv_ordem_autores' );
	}
}
add_action( 'save_post', 'hbv_ordem_autores_salvar', 25, 2 );
