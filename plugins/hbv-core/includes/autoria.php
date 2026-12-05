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
	<div class="form-field">
		<label for="hbv_autor_biografia"><?php esc_html_e( 'Biografia no acervo', 'hbv' ); ?></label>
		<input type="text" name="hbv_autor_biografia" id="hbv_autor_biografia" />
		<p class="description"><?php esc_html_e( 'Endereço ou ID da biografia do autor, se houver. A ficha das obras passa a ligar o nome a ela.', 'hbv' ); ?></p>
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
	$bio = hbv_autor_biografia( $term->term_id );
	wp_nonce_field( 'hbv_autoria_meta', 'hbv_autoria_nonce' );
	?>
	<tr class="form-field">
		<th scope="row"><label for="hbv_nome_citacao"><?php echo esc_html( hbv_autoria_campo_texto() ); ?></label></th>
		<td>
			<input type="text" name="hbv_nome_citacao" id="hbv_nome_citacao" class="regular-text" value="<?php echo esc_attr( $valor ); ?>" />
			<p class="description"><?php esc_html_e( 'Como o nome aparece nas referências, no formato SOBRENOME, Nome. Ex.: Franco, Gerarda Alves.', 'hbv' ); ?></p>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="hbv_autor_biografia"><?php esc_html_e( 'Biografia no acervo', 'hbv' ); ?></label></th>
		<td>
			<input type="text" name="hbv_autor_biografia" id="hbv_autor_biografia" class="regular-text" value="<?php echo esc_attr( $bio ? get_permalink( $bio ) : '' ); ?>" />
			<p class="description"><?php esc_html_e( 'Endereço ou ID da biografia do autor, se houver. A ficha das obras passa a ligar o nome a ela.', 'hbv' ); ?><?php echo $bio ? ' ' . esc_html( get_the_title( $bio ) ) . '.' : ''; ?></p>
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
	if ( ! isset( $_POST['hbv_autor_biografia'] ) ) {
		return;
	}
	$informado = trim( sanitize_text_field( wp_unslash( $_POST['hbv_autor_biografia'] ) ) );
	if ( '' === $informado ) {
		delete_term_meta( $term_id, 'hbv_pessoa' );
		return;
	}
	$bio = ctype_digit( $informado ) ? (int) $informado : url_to_postid( $informado );
	if ( $bio && 'hbv_pessoa' === get_post_type( $bio ) ) {
		update_term_meta( $term_id, 'hbv_pessoa', $bio );
	}
	// Valor que não é de uma biografia: a ligação anterior fica como está.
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
 * Autores da obra (termos), na ordem em que foram informados na caixa Autoria.
 *
 * @param int $obra_id ID da obra.
 * @return WP_Term[]
 */
function hbv_obra_autores_termos( $obra_id ) {
	$termos = wp_get_object_terms( $obra_id, 'hbv_autoria', array( 'orderby' => 'term_order' ) );
	return ( is_wp_error( $termos ) || ! $termos ) ? array() : $termos;
}

/**
 * Autores no formato de citação (SOBRENOME, Nome), na ordem da caixa Autoria.
 *
 * @param int $obra_id ID da obra.
 * @return string[]
 */
function hbv_obra_autores( $obra_id ) {
	$nomes = array();
	foreach ( hbv_obra_autores_termos( $obra_id ) as $termo ) {
		$nome = hbv_autor_nome_citacao( $termo->term_id );
		if ( '' !== $nome ) {
			$nomes[] = $nome;
		}
	}
	return $nomes;
}

/**
 * Nomes de exibição dos autores (ficha técnica), na ordem da caixa Autoria.
 *
 * @param int $obra_id ID da obra.
 * @return string[]
 */
function hbv_obra_autores_nomes( $obra_id ) {
	return wp_list_pluck( hbv_obra_autores_termos( $obra_id ), 'name' );
}

/**
 * Autores para a ficha da obra, com link quando o autor tem biografia publicada.
 *
 * @param int $obra_id ID da obra.
 * @return string[] HTML já escapado.
 */
function hbv_obra_autores_links( $obra_id ) {
	$itens = array();
	foreach ( hbv_obra_autores_termos( $obra_id ) as $termo ) {
		$bio = hbv_autor_biografia( $termo->term_id );
		if ( $bio && 'publish' === get_post_status( $bio ) ) {
			$itens[] = '<a href="' . esc_url( get_permalink( $bio ) ) . '">' . esc_html( $termo->name ) . '</a>';
		} else {
			$itens[] = esc_html( $termo->name );
		}
	}
	return $itens;
}

/**
 * Biografia ligada a um autor.
 *
 * @param int $term_id Termo de Autoria.
 * @return int ID da biografia ou 0.
 */
function hbv_autor_biografia( $term_id ) {
	$id = (int) get_term_meta( $term_id, 'hbv_pessoa', true );
	return ( $id > 0 && 'hbv_pessoa' === get_post_type( $id ) ) ? $id : 0;
}

/**
 * Grava a ordem dos autores conforme os nomes digitados na caixa Autoria.
 *
 * @param int     $post_id ID da obra.
 * @param WP_Post $post    Obra.
 */
function hbv_autoria_gravar_ordem( $post_id, $post ) {
	if ( 'hbv_obra' !== $post->post_type || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( empty( $_POST['tax_input']['hbv_autoria'] ) || ! is_string( $_POST['tax_input']['hbv_autoria'] ) ) {
		return;
	}
	$nomes = array_filter( array_map( 'trim', explode( ',', sanitize_text_field( wp_unslash( $_POST['tax_input']['hbv_autoria'] ) ) ) ) );
	global $wpdb;
	$ordem = 1;
	foreach ( $nomes as $nome ) {
		$termo = get_term_by( 'name', $nome, 'hbv_autoria' );
		if ( ! $termo ) {
			continue;
		}
		$wpdb->update(
			$wpdb->term_relationships,
			array( 'term_order' => $ordem ),
			array(
				'object_id'        => (int) $post_id,
				'term_taxonomy_id' => (int) $termo->term_taxonomy_id,
			)
		);
		++$ordem;
	}
}
add_action( 'save_post', 'hbv_autoria_gravar_ordem', 30, 2 );
