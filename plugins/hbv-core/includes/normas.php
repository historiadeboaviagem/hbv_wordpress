<?php
/**
 * Normas jurídicas (hbv_norma): leis, decretos, emendas etc. citadas no acervo.
 *
 * O tipo fica separado de hbv_cpts(), para que as listagens, linhas do tempo e
 * buscas do tema não passem a mostrar normas por engano. Os campos marcados como
 * fonte podem ser atualizados pela sincronização; quando fonte = manual, não.
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Slug do tipo de conteúdo das normas.
 *
 * @return string
 */
function hbv_norma_slug() {
	return 'hbv_norma';
}

/**
 * Registra o tipo de conteúdo das normas.
 */
function hbv_register_norma_post_type() {
	register_post_type(
		hbv_norma_slug(),
		array(
			'labels'          => array(
				'name'               => 'Normas jurídicas',
				'singular_name'      => 'Norma jurídica',
				'menu_name'          => 'Normas jurídicas',
				'all_items'          => 'Normas jurídicas',
				'add_new'            => 'Adicionar',
				'add_new_item'       => 'Adicionar: norma jurídica',
				'edit_item'          => 'Editar: norma jurídica',
				'new_item'           => 'Nova: norma jurídica',
				'view_item'          => 'Ver: norma jurídica',
				'search_items'       => 'Buscar normas jurídicas',
				'not_found'         => 'Nada encontrado',
				'not_found_in_trash' => 'Nada na lixeira',
			),
			'description'     => 'Leis, decretos, emendas e outras normas citadas no acervo, de qualquer esfera.',
			'public'          => true,
			'has_archive'     => false,
			'rewrite'         => array(
				'slug'       => 'normas',
				'with_front' => false,
			),
			'show_in_rest'    => true,
			'menu_icon'       => 'dashicons-media-text',
			'menu_position'   => 6,
			'supports'        => array( 'title', 'revisions', 'author' ),
			'capability_type' => 'post',
		)
	);
}
add_action( 'init', 'hbv_register_norma_post_type' );

/**
 * Campos da ficha de uma norma.
 *
 * Os campos de fonte são preenchidos pela importação. A regra de virar manual
 * ao editar será implementada junto com a importação.
 *
 * @return array
 */
function hbv_norma_campos() {
	$campos = array(
		'esfera'              => array(
			'help'  => 'Esfera de governo que aprovou a norma: municipal, estadual ou federal.',
			'label'   => 'Esfera',
			'type'    => 'select',
			'options' => array(
				'municipal' => 'Municipal',
				'estadual'  => 'Estadual',
				'federal'   => 'Federal',
			),
		),
		'tipo'                => array(
			'help'  => 'Tipo da norma. Ex.: Lei, Decreto.',
			'label'   => 'Tipo',
			'type'    => 'select',
			'options' => array(
				'lei'                  => 'Lei',
				'lei_complementar'     => 'Lei Complementar',
				'lei_organica'         => 'Lei Orgânica',
				'emenda_lei_organica'  => 'Emenda à Lei Orgânica',
				'decreto'              => 'Decreto',
				'decreto_legislativo'  => 'Decreto Legislativo',
				'decreto_lei'          => 'Decreto-Lei',
				'resolucao'            => 'Resolução',
				'portaria'             => 'Portaria',
				'emenda_constitucional' => 'Emenda Constitucional',
				'constituicao_estadual' => 'Constituição Estadual',
				'constituicao_federal' => 'Constituição Federal',
				'medida_provisoria'    => 'Medida Provisória',
				'regimento_interno'    => 'Regimento Interno',
				'outro'                => 'Outro',
			),
		),
		'numero'              => array(
			'label' => 'Número',
			'type'  => 'text',
			'help'  => 'Ex.: 1771. Com tipo, esfera e ano, identifica a norma.',
		),
		'ano'                 => array(
			'help'  => 'Ano da norma, com quatro dígitos. Ex.: 1984.',
			'label' => 'Ano',
			'type'  => 'number',
			'min'   => 1800,
			'max'   => 2100,
		),
		'data'                => array(
			'label' => 'Data de publicação',
			'type'  => 'data_br',
			'help'  => 'Dia, mês e ano da publicação. A barra entra sozinha ao digitar.',
		),
		'ementa'              => array(
			'help'  => 'Resumo oficial do conteúdo da norma, como consta na publicação.',
			'label' => 'Ementa',
			'type'  => 'textarea',
		),
		'complemento'         => array(
			'label' => 'Complemento para citação completa',
			'type'  => 'text',
			'help'  => 'Ex.: que consolida o regime jurídico dos servidores municipais. Aparece só na forma completa.',
		),
		'fonte'               => array(
			'label'   => 'Fonte',
			'type'    => 'select',
			'options' => array(
				'manual'     => 'Manual (cadastrada ou editada à mão)',
				'automatica' => 'Automática (importada da fonte oficial)',
			),
			'help'    => 'Manual não é atualizada pela importação.',
		),
		'fonte_id'            => array(
			'help'  => 'Número que identifica a norma no site oficial de origem, quando houver. Preenchido na importação.',
			'label' => 'Código na fonte oficial',
			'type'  => 'text',
		),
		'url_oficial'         => array(
			'help'  => 'Página da norma no site oficial (Câmara, Assembleia ou Diário Oficial).',
			'label' => 'Página oficial',
			'type'  => 'url',
		),
		'url_pdf'             => array(
			'help'  => 'Arquivo PDF oficial da norma, quando disponível.',
			'label' => 'PDF oficial',
			'type'  => 'url',
		),
		'observacao'          => array(
			'label' => 'Observação para revisão',
			'type'  => 'textarea',
			'help'  => 'Notas internas. Não aparecem no site.',
		),
	);
	$dicas = array(
		'fonte_id'    => 'Número da norma no site da Câmara (código da página de detalhe). Preenchido pela importação; não precisa alterar.',
		'url_oficial' => 'Página da norma no site da Câmara. Usada no link "Página oficial" e na referência ABNT.',
		'url_pdf'     => 'Arquivo PDF oficial da norma. Preenchido pela importação.',
	);
	foreach ( $campos as $k => $c ) {
		if ( isset( $dicas[ $k ] ) && empty( $c['help'] ) ) {
			$campos[ $k ]['help'] = $dicas[ $k ];
		}
		if ( ! empty( $campos[ $k ]['help'] ) ) {
			$campos[ $k ]['icone'] = true;
		}
	}
	return $campos;
}

/**
 * Chave que identifica uma norma: esfera, tipo, número e ano.
 *
 * @param string $esfera Esfera.
 * @param string $tipo   Tipo.
 * @param string $numero Número.
 * @param int    $ano    Ano.
 * @return string
 */
function hbv_norma_chave( $esfera, $tipo, $numero, $ano ) {
	return strtolower( trim( $esfera ) ) . '|' . strtolower( trim( $tipo ) ) . '|' . ltrim( trim( (string) $numero ), '0' ) . '|' . (int) $ano;
}

/**
 * Procura uma norma já cadastrada com a mesma chave.
 *
 * @param string $esfera Esfera.
 * @param string $tipo   Tipo.
 * @param string $numero Número.
 * @param int    $ano    Ano.
 * @return int ID da norma, ou 0 se não existir.
 */
function hbv_norma_buscar( $esfera, $tipo, $numero, $ano ) {
	$chave = hbv_norma_chave( $esfera, $tipo, $numero, $ano );
	$ids   = get_posts(
		array(
			'post_type'      => hbv_norma_slug(),
			'post_status'    => array( 'publish', 'draft', 'private', 'pending' ),
			'meta_key'       => 'hbv_norma_chave',
			'meta_value'     => $chave,
			'fields'         => 'ids',
			'posts_per_page' => 1,
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Grava a chave da norma sempre que ela é salva, para a busca por chave funcionar.
 *
 * @param int     $post_id ID.
 * @param WP_Post $post    Post.
 */
function hbv_norma_gravar_chave( $post_id, $post ) {
	if ( hbv_norma_slug() !== $post->post_type || wp_is_post_revision( $post_id ) || 'auto-draft' === $post->post_status ) {
		return;
	}
	$esfera = get_post_meta( $post_id, 'hbv_esfera', true );
	$tipo   = get_post_meta( $post_id, 'hbv_tipo', true );
	$numero = get_post_meta( $post_id, 'hbv_numero', true );
	$ano    = get_post_meta( $post_id, 'hbv_ano', true );
	if ( '' === $tipo || '' === $numero || '' === $ano ) {
		delete_post_meta( $post_id, 'hbv_norma_chave' );
		return;
	}
	update_post_meta( $post_id, 'hbv_norma_chave', hbv_norma_chave( $esfera, $tipo, $numero, $ano ) );
}
add_action( 'save_post', 'hbv_norma_gravar_chave', 20, 2 );

/**
 * Se o revisor alterar um campo vindo da fonte de uma norma automática, ela passa a manual
 * e deixa de ser atualizada automaticamente. Detecta a mudança antes de gravar.
 *
 * @param int     $post_id ID.
 * @param WP_Post $post    Post.
 */
function hbv_norma_detectar_edicao( $post_id, $post ) {
	if ( hbv_norma_slug() !== $post->post_type || wp_is_post_revision( $post_id ) || ! isset( $_POST['hbv_meta_nonce'] ) ) {
		return;
	}
	if ( 'automatica' !== get_post_meta( $post_id, 'hbv_fonte', true ) ) {
		return;
	}
	$campos_fonte = array( 'tipo', 'esfera', 'numero', 'ano', 'data', 'ementa', 'url_oficial', 'url_pdf' );
	foreach ( $campos_fonte as $c ) {
		if ( ! isset( $_POST[ 'hbv_' . $c ] ) ) {
			continue;
		}
		$novo  = trim( (string) wp_unslash( $_POST[ 'hbv_' . $c ] ) );
		$antigo = trim( (string) get_post_meta( $post_id, 'hbv_' . $c, true ) );
		if ( 'data' === $c ) {
			$novo   = hbv_data_normalizar( $novo );
			$antigo = hbv_data_normalizar( $antigo );
		}
		if ( $novo !== $antigo ) {
			$GLOBALS['hbv_norma_virou_manual'] = (int) $post_id;
			return;
		}
	}
}
add_action( 'save_post', 'hbv_norma_detectar_edicao', 5, 2 );

/**
 * Aplica a mudança para manual depois que os campos são gravados.
 *
 * @param int     $post_id ID.
 * @param WP_Post $post    Post.
 */
function hbv_norma_aplicar_manual( $post_id, $post ) {
	if ( ! empty( $GLOBALS['hbv_norma_virou_manual'] ) && (int) $GLOBALS['hbv_norma_virou_manual'] === (int) $post_id ) {
		update_post_meta( $post_id, 'hbv_fonte', 'manual' );
		unset( $GLOBALS['hbv_norma_virou_manual'] );
	}
}
add_action( 'save_post', 'hbv_norma_aplicar_manual', 21, 2 );
