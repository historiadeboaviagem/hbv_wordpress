<?php
/**
 * Citação de obras (livros, artigos, documentos) no texto: shortcode [hbv_obra],
 * índice de citações e referência ABNT.
 *
 * Uso no texto:  [hbv_obra id="123" pagina="34"]  -> (NASCIMENTO, 2002, p. 34)
 *                [hbv_obra id="123"]               -> (NASCIMENTO, 2002)
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sobrenome em maiúsculas, a partir do campo Autor (SOBRENOME, Nome).
 *
 * @param int $id ID da obra.
 * @return string
 */
function hbv_obra_sobrenome( $id ) {
	$autores = hbv_obra_autores( $id );
	if ( ! $autores ) {
		return '';
	}
	$partes = explode( ',', $autores[0], 2 );
	return mb_strtoupper( trim( $partes[0] ), 'UTF-8' );
}

/**
 * Autor como na referência: SOBRENOME em maiúsculas, seguido do nome.
 *
 * @param int $id ID da obra.
 * @return string
 */
function hbv_obra_autor_abnt( $id ) {
	$nomes = array();
	foreach ( hbv_obra_autores( $id ) as $nome ) {
		$partes  = explode( ',', $nome, 2 );
		$nomes[] = mb_strtoupper( trim( $partes[0] ), 'UTF-8' ) . ( isset( $partes[1] ) ? ', ' . trim( $partes[1] ) : '' );
	}
	// NBR 6023: até três autores, separados por ponto e vírgula; mais de três, o primeiro seguido de et al.
	if ( count( $nomes ) > 3 ) {
		return $nomes[0] . ' et al.';
	}
	return implode( '; ', $nomes );
}

/**
 * Referência ABNT de uma obra.
 *
 * Ex.: NASCIMENTO, Cícero Pinto do. Memórias de Minha Terra. 2. ed. Fortaleza: Encaixe, 2002.
 *
 * @param int $id ID da obra.
 * @return string
 */
function hbv_obra_abnt( $id ) {
	$tipo        = hbv_obra_campo( $id, 'tipo_referencia' );
	$autor       = hbv_obra_autor_abnt( $id );
	$titulo      = hbv_obra_ponto( get_the_title( $id ) );
	$ano         = hbv_obra_campo( $id, 'ano' );
	$local       = hbv_obra_campo( $id, 'local' );
	$editora     = hbv_obra_campo( $id, 'editora' );
	$instituicao = hbv_obra_campo( $id, 'instituicao' );
	$periodico   = hbv_obra_campo( $id, 'periodico' );
	$volume      = hbv_obra_campo( $id, 'volume' );
	$paginas     = hbv_obra_campo( $id, 'paginas' );
	$link        = hbv_obra_campo( $id, 'link' );

	$partes = array();
	switch ( $tipo ) {
		case 'artigo_periodico':
			$partes[] = hbv_obra_ponto( $autor );
			$partes[] = $titulo;
			$partes[] = hbv_obra_ponto( hbv_obra_juntar( array( $periodico, '' !== $volume ? 'v. ' . $volume : '', '' !== $paginas ? 'p. ' . $paginas : '', $ano ) ) );
			break;
		case 'reportagem_online':
			$partes[] = hbv_obra_ponto( $autor );
			$partes[] = $titulo;
			$partes[] = hbv_obra_ponto( hbv_obra_juntar( array( $periodico, $ano ) ) );
			break;
		case 'pagina_internet':
			$partes[] = hbv_obra_ponto( $autor );
			$partes[] = $titulo;
			$partes[] = hbv_obra_ponto( hbv_obra_juntar( array( $editora, $ano ) ) );
			break;
		case 'dissertacao_tese':
			$partes[] = hbv_obra_ponto( $autor );
			$partes[] = $titulo;
			$partes[] = hbv_obra_ponto( hbv_obra_juntar( array( 'Dissertação ou tese', $instituicao, $local, $ano ) ) );
			break;
		case 'documento_nao_publicado':
			$partes[] = hbv_obra_ponto( $autor );
			$partes[] = $titulo;
			$partes[] = hbv_obra_ponto( hbv_obra_juntar( array( $local, $ano ) ) );
			$partes[] = 'Documento não publicado.';
			break;
		case 'documento_arquivo':
			$partes[] = hbv_obra_ponto( '' !== $autor ? $autor : mb_strtoupper( $instituicao, 'UTF-8' ) );
			$partes[] = $titulo;
			$partes[] = hbv_obra_ponto( hbv_obra_juntar( array( $local, $ano ) ) );
			$partes[] = 'Documento de arquivo.';
			break;
		case 'filme_video':
			$partes[] = $titulo;
			$partes[] = hbv_obra_ponto( '' !== $autor ? 'Direção: ' . $autor : '' );
			$partes[] = hbv_obra_ponto( hbv_obra_juntar( array( $local, $editora, $ano ) ) );
			$partes[] = 'Filme.';
			break;
		case 'entrevista':
			$partes[] = hbv_obra_ponto( $autor );
			$partes[] = $titulo;
			$partes[] = 'Entrevista.';
			$partes[] = hbv_obra_ponto( hbv_obra_juntar( array( $local, $ano ) ) );
			break;
		default:
			$partes[] = hbv_obra_ponto( $autor );
			$partes[] = $titulo;
			$partes[] = hbv_obra_ponto( hbv_obra_campo( $id, 'edicao' ) );
			$partes[] = hbv_obra_ponto( hbv_obra_publicacao( $id ) );
	}
	if ( '' !== $link ) {
		$partes[] = 'Disponível em: ' . $link . '.';
		$partes[] = 'Acesso em: ' . hbv_obra_acesso_abnt( $id ) . '.';
	}
	return implode( ' ', array_filter( $partes, 'strlen' ) );
}

/**
 * Valor de um campo da obra, sem espaços.
 *
 * @param int    $id    ID da obra.
 * @param string $chave Chave sem o prefixo hbv_.
 * @return string
 */
function hbv_obra_campo( $id, $chave ) {
	return trim( (string) get_post_meta( $id, 'hbv_' . $chave, true ) );
}

/**
 * Termina o texto com ponto, sem duplicar. Vazio se o texto for vazio.
 *
 * @param string $texto Texto.
 * @return string
 */
function hbv_obra_ponto( $texto ) {
	$texto = rtrim( trim( (string) $texto ), '.' );
	return '' === $texto ? '' : $texto . '.';
}

/**
 * Junta os trechos não vazios com vírgula.
 *
 * @param array $trechos Trechos.
 * @return string
 */
function hbv_obra_juntar( $trechos ) {
	return implode( ', ', array_filter( array_map( 'trim', $trechos ), 'strlen' ) );
}

/**
 * Local e editora como Cidade: Editora, ano.
 *
 * @param int $id ID da obra.
 * @return string
 */
function hbv_obra_publicacao( $id ) {
	$local   = hbv_obra_campo( $id, 'local' );
	$editora = hbv_obra_campo( $id, 'editora' );
	$ano     = hbv_obra_campo( $id, 'ano' );
	$pub     = '';
	if ( '' !== $local && '' !== $editora ) {
		$pub = $local . ': ' . $editora;
	} elseif ( '' !== $local || '' !== $editora ) {
		$pub = '' !== $local ? $local : $editora;
	}
	if ( '' !== $ano ) {
		$pub = '' !== $pub ? $pub . ', ' . $ano : $ano;
	}
	return $pub;
}

/**
 * Data de acesso no padrão ABNT: a informada na ficha ou a de hoje.
 *
 * @param int $id ID da obra.
 * @return string
 */
function hbv_obra_acesso_abnt( $id ) {
	$data = hbv_abnt_data_iso( hbv_obra_campo( $id, 'data_acesso' ) );
	return '' !== $data ? $data : hbv_abnt_data_acesso();
}

/**
 * Citação no texto: (SOBRENOME, ano, p. X).
 *
 * @param int    $id     ID da obra.
 * @param string $pagina Página ou intervalo, opcional.
 * @return string
 */
function hbv_obra_citacao( $id, $pagina = '' ) {
	$sobrenomes = array();
	foreach ( hbv_obra_autores( $id ) as $nome ) {
		$partes       = explode( ',', $nome, 2 );
		$sobrenomes[] = mb_strtoupper( trim( $partes[0] ), 'UTF-8' );
	}
	// NBR 10520: dois autores, separados por ponto e vírgula; mais de dois, o primeiro seguido de et al.
	$autor  = count( $sobrenomes ) > 2 ? $sobrenomes[0] . ' et al.' : implode( '; ', $sobrenomes );
	$ano    = trim( (string) get_post_meta( $id, 'hbv_ano', true ) );
	$partes = array_filter( array( $autor, $ano ), 'strlen' );
	if ( '' !== trim( $pagina ) ) {
		$partes[] = 'p. ' . trim( $pagina );
	}
	return '(' . implode( ', ', $partes ) . ')';
}

/**
 * Shortcode [hbv_obra id="" pagina=""].
 *
 * @param array $atts Atributos.
 * @return string HTML.
 */
function hbv_obra_shortcode( $atts ) {
	$a  = shortcode_atts(
		array(
			'id'     => 0,
			'pagina' => '',
		),
		$atts,
		'hbv_obra'
	);
	$id = absint( $a['id'] );
	if ( ! $id || 'hbv_obra' !== get_post_type( $id ) ) {
		return '';
	}
	$texto = hbv_obra_citacao( $id, $a['pagina'] );
	if ( 'publish' !== get_post_status( $id ) ) {
		return '<span class="hbv-obra-citacao hbv-obra-citacao--pendente">' . esc_html( $texto ) . '</span>';
	}
	return '<a class="hbv-obra-citacao" href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( $texto ) . '</a>';
}
add_shortcode( 'hbv_obra', 'hbv_obra_shortcode' );

/**
 * Guarda, no post, as obras que ele cita pelo shortcode.
 *
 * @param int     $post_id ID.
 * @param WP_Post $post    Post.
 */
function hbv_obra_indexar_citacoes( $post_id, $post ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	$ids = array();
	if ( preg_match_all( '/\[hbv_obra\b[^\]]*\bid=["\']?(\d+)/', (string) $post->post_content, $m ) ) {
		$ids = array_unique( array_map( 'intval', $m[1] ) );
	}
	delete_post_meta( $post_id, '_hbv_obra_citada' );
	foreach ( $ids as $obra_id ) {
		add_post_meta( $post_id, '_hbv_obra_citada', $obra_id, false );
	}
}
add_action( 'save_post', 'hbv_obra_indexar_citacoes', 31, 2 );

/**
 * Posts que citam a obra.
 *
 * @param int $obra_id ID da obra.
 * @return WP_Post[]
 */
function hbv_obra_citada_em( $obra_id ) {
	return get_posts(
		array(
			'post_type'      => 'any',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'meta_key'       => '_hbv_obra_citada',
			'meta_value'     => (int) $obra_id,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		)
	);
}

/**
 * Na página da obra: citação e lista "Citada em".
 *
 * @param string $conteudo Conteúdo.
 * @return string
 */
function hbv_obra_conteudo( $conteudo ) {
	if ( doing_filter( 'get_the_excerpt' ) || ! is_singular( 'hbv_obra' ) || ! in_the_loop() || ! is_main_query() ) {
		return $conteudo;
	}
	$id    = get_the_ID();
	$topo  = '';
	$lista = '';
	$citadoras = hbv_obra_citada_em( $id );
	if ( $citadoras ) {
		$lista = '<h2>Citada em</h2><ul class="hbv-obra-citada-em">';
		foreach ( $citadoras as $p ) {
			$lista .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
		}
		$lista .= '</ul>';
	}
	return $topo . $conteudo . $lista;
}
add_filter( 'the_content', 'hbv_obra_conteudo', 26 );

/**
 * API para o modal "Citar obra" no editor: busca obras por autor ou título.
 */
function hbv_obra_registrar_api() {
	register_rest_route(
		'hbv/v1',
		'/obras',
		array(
			'methods'             => 'GET',
			'callback'            => 'hbv_obra_api_buscar',
			'permission_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
			'args'                => array(
				'q' => array(
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'hbv_obra_registrar_api' );

/**
 * Busca obras por título ou autor.
 *
 * @param WP_REST_Request $req Requisição.
 * @return array
 */
function hbv_obra_api_buscar( $req ) {
	$q = trim( (string) $req->get_param( 'q' ) );
	if ( '' === $q ) {
		return array();
	}
	$ids = get_posts(
		array(
			'post_type'      => 'hbv_obra',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'posts_per_page' => 20,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			's'              => $q,
		)
	);
	$termos    = get_terms(
			array(
				'taxonomy'   => 'hbv_autoria',
				'name__like' => $q,
				'hide_empty' => false,
				'fields'     => 'ids',
			)
		);
		$por_autor = ( $termos && ! is_wp_error( $termos ) ) ? get_posts(
			array(
				'post_type'      => 'hbv_obra',
				'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
				'posts_per_page' => 20,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'tax_query'      => array( array( 'taxonomy' => 'hbv_autoria', 'field' => 'term_id', 'terms' => $termos ) ),
			)
		) : array();
	$ids = array_values( array_unique( array_merge( $ids, $por_autor ) ) );

	$itens = array();
	foreach ( $ids as $id ) {
		$itens[] = array(
			'id'       => (int) $id,
			'titulo'   => get_the_title( $id ),
			'autor'    => implode( '; ', hbv_obra_autores( $id ) ),
			'ano'      => (string) get_post_meta( $id, 'hbv_ano', true ),
			'status'   => get_post_status( $id ),
			'citacao'  => hbv_obra_citacao( $id, '' ),
		);
	}
	return $itens;
}

/**
 * Carrega o botão "Citar obra" no editor de blocos.
 */
function hbv_obra_carregar_editor() {
	$url = plugin_dir_url( HBV_CORE_DIR . 'hbv-core.php' ) . 'assets/citar-obra.js';
	wp_enqueue_script(
		'hbv-citar-obra',
		$url,
		array( 'wp-rich-text', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-api-fetch', 'wp-i18n' ),
		hbv_core_asset_version( 'assets/citar-obra.js' ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'hbv_obra_carregar_editor' );

