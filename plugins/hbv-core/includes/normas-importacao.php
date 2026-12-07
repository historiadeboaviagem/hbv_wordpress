<?php
/**
 * Busca e importação de normas da Câmara Municipal de Boa Viagem.
 *
 * O administrador busca por tipo, ano e número (um de cada vez) e importa a norma
 * escolhida, já publicada, com fonte automática. Nada é importado em lote.
 * Usa a exportação e a página de detalhe públicas da Câmara; só faz leitura no site da Câmara.
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HBV_CAMARA_BASE', 'https://camaraboaviagem.ce.gov.br' );

/**
 * Tipos da busca da Câmara: código usado no filtro, nome exibido e tipo correspondente no site.
 *
 * @return array code => array( label, key )
 */
function hbv_norma_tipos_camara() {
	return array(
		'1'  => array( 'Lei', 'lei' ),
		'2'  => array( 'Lei Complementar', 'lei_complementar' ),
		'3'  => array( 'Decreto Legislativo', 'decreto_legislativo' ),
		'4'  => array( 'Decreto', 'decreto' ),
		'5'  => array( 'Lei Orgânica', 'lei_organica' ),
		'6'  => array( 'Resolução', 'resolucao' ),
		'7'  => array( 'Regimento Interno', 'regimento_interno' ),
		'8'  => array( 'Medida Provisória', 'medida_provisoria' ),
		'9'  => array( 'Decreto Lei', 'decreto_lei' ),
		'10' => array( 'Lei Delegada', 'outro' ),
		'11' => array( 'Emenda Constitucional', 'emenda_constitucional' ),
		'12' => array( 'Constituição Estadual', 'constituicao_estadual' ),
		'13' => array( 'Constituição Federal', 'constituicao_federal' ),
		'14' => array( 'Emenda à Lei Orgânica', 'emenda_lei_organica' ),
		'15' => array( 'Portaria', 'portaria' ),
		'16' => array( 'Emenda Constitucional de Revisão', 'outro' ),
	);
}

/**
 * Registra a página de busca e importação dentro de Normas jurídicas.
 */
function hbv_norma_menu_importar() {
	add_submenu_page(
		'edit.php?post_type=' . hbv_norma_slug(),
		'Buscar e importar',
		'Buscar e importar',
		'edit_posts',
		'hbv-normas-importar',
		'hbv_norma_pagina_importar'
	);
}
add_action( 'admin_menu', 'hbv_norma_menu_importar' );

/**
 * GET à Câmara, com erro tratado.
 *
 * @param string $url Endereço.
 * @return string|WP_Error
 */
function hbv_norma_camara_get( $url ) {
	$resposta = wp_remote_get(
		$url,
		array(
			'timeout' => 25,
			'headers' => array( 'User-Agent' => 'HBV-Memoria/1.0 (consulta de leitura)' ),
		)
	);
	if ( is_wp_error( $resposta ) ) {
		return $resposta;
	}
	$codigo = wp_remote_retrieve_response_code( $resposta );
	if ( 200 !== (int) $codigo ) {
		return new WP_Error( 'hbv_camara_http', 'A Câmara respondeu com o código ' . $codigo . '.' );
	}
	return wp_remote_retrieve_body( $resposta );
}

/**
 * Busca normas na Câmara. Filtra por tipo e ano; o número é opcional.
 *
 * @param string $codigo Código do tipo na Câmara.
 * @param int    $ano    Ano.
 * @param string $numero Número (vazio para listar).
 * @return array|WP_Error Lista de normas: numero, ano, data, ementa, url.
 */
function hbv_norma_camara_buscar( $codigo, $ano, $numero = '' ) {
	$qs = http_build_query(
		array(
			'ano'              => $ano,
			'tipo'             => $codigo,
			'esfera_federacao' => 'M',
			'ementa'           => '',
			'tab'              => 'coletanea-de-leis',
			'numero'           => $numero,
		)
	);
	$html = hbv_norma_camara_get( HBV_CAMARA_BASE . '/institucional/legislacao/?' . $qs );
	if ( is_wp_error( $html ) ) {
		return $html;
	}

	$pos = strpos( $html, 'id="tabela"' );
	if ( false === $pos ) {
		return array();
	}
	$corpo = substr( $html, $pos );

	$normas = array();
	if ( ! preg_match_all( '#<tr>(.*?)</tr>#s', $corpo, $linhas ) ) {
		return $normas;
	}
	foreach ( $linhas[1] as $linha ) {
		if ( ! preg_match( '#N°\s*(\d+)/(\d{4})\s*</span>\s*<br>\s*(\d{2})/(\d{2})/(\d{4})#u', $linha, $m ) ) {
			continue;
		}
		if ( ! preg_match( '#href="(/atividade-legislativa/materias-legislativas/norma-juridica/\d+/detalhe/)#', $linha, $d ) ) {
			continue;
		}
		$ementa = '';
		if ( preg_match( '#<span title="([^"]*)"#u', $linha, $e ) ) {
			$ementa = html_entity_decode( $e[1], ENT_QUOTES, 'UTF-8' );
		}
		$normas[] = array(
			'numero' => $m[1],
			'ano'    => $m[2],
			'data'   => $m[5] . '-' . $m[4] . '-' . $m[3],
			'ementa' => trim( $ementa ),
			'url'    => HBV_CAMARA_BASE . trim( $d[1] ),
		);
	}
	return $normas;
}

/**
 * PDF oficial da norma, a partir da página de detalhe. Ignora o certificado de transparência do portal.
 *
 * @param string $url Página de detalhe.
 * @return string|WP_Error URL do PDF, ou vazio se não houver.
 */
function hbv_norma_camara_pdf( $url ) {
	$html = hbv_norma_camara_get( $url );
	if ( is_wp_error( $html ) ) {
		return $html;
	}
	if ( ! preg_match_all( '#href="([^"]+\.pdf[^"]*)"#i', $html, $m ) ) {
		return '';
	}
	foreach ( array_unique( $m[1] ) as $pdf ) {
		$pdf    = html_entity_decode( trim( $pdf ), ENT_QUOTES, 'UTF-8' );
		$nome   = basename( (string) wp_parse_url( $pdf, PHP_URL_PATH ) );
		if ( preg_match( '#^certidao_#i', $nome ) ) {
			continue;
		}
		return esc_url_raw( $pdf );
	}
	return '';
}

/**
 * Título legível: "Lei 1771/2026".
 *
 * @param string $tipo   Chave do tipo no site.
 * @param string $numero Número.
 * @param int    $ano    Ano.
 * @return string
 */
function hbv_norma_titulo( $tipo, $numero, $ano ) {
	$campos = hbv_norma_campos();
	$rotulo = isset( $campos['tipo']['options'][ $tipo ] ) ? $campos['tipo']['options'][ $tipo ] : 'Norma';
	return $rotulo . ' ' . $numero . '/' . $ano;
}

/**
 * Diz se quem está importando pode publicar normas. Sem essa permissão, a norma entra como rascunho.
 *
 * @return bool
 */
function hbv_norma_pode_publicar() {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return true;
	}
	$tipo = get_post_type_object( hbv_norma_slug() );
	return $tipo && current_user_can( $tipo->cap->publish_posts );
}

/**
 * Importa uma norma da Câmara e a publica, se quem importa pode publicar. Não importa se a chave já existir.
 *
 * @param string $codigo Código do tipo na Câmara.
 * @param string $numero Número.
 * @param int    $ano    Ano.
 * @return array|WP_Error status (criada|existe), id, publicada (só em criada) e aviso opcional.
 */
function hbv_norma_importar( $codigo, $numero, $ano ) {
	$tipos = hbv_norma_tipos_camara();
	if ( ! isset( $tipos[ $codigo ] ) ) {
		return new WP_Error( 'hbv_tipo', 'Tipo de norma inválido.' );
	}
	$tipo = $tipos[ $codigo ][1];

	$existente = hbv_norma_buscar( 'municipal', $tipo, $numero, $ano );
	if ( $existente ) {
		return array( 'status' => 'existe', 'id' => $existente );
	}

	$lista = hbv_norma_camara_buscar( $codigo, $ano, $numero );
	if ( is_wp_error( $lista ) ) {
		return $lista;
	}
	$achado = null;
	foreach ( $lista as $item ) {
		if ( $item['numero'] === (string) $numero && $item['ano'] === (string) $ano ) {
			$achado = $item;
			break;
		}
	}
	if ( null === $achado ) {
		return new WP_Error( 'hbv_nao_encontrada', 'A norma não foi encontrada na Câmara.' );
	}

	$pdf = hbv_norma_camara_pdf( $achado['url'] );
	$aviso = '';
	if ( is_wp_error( $pdf ) ) {
		$aviso = 'Não foi possível ler o PDF oficial: ' . $pdf->get_error_message();
		$pdf   = '';
	} elseif ( '' === $pdf ) {
		$aviso = 'A Câmara não informou o PDF desta norma.';
	}

	$id = wp_insert_post(
		array(
			'post_type'   => hbv_norma_slug(),
			'post_status' => 'draft',
			'post_title'  => hbv_norma_titulo( $tipo, $achado['numero'], $achado['ano'] ),
			'post_author' => get_current_user_id(),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return $id;
	}

	update_post_meta( $id, 'hbv_esfera', 'municipal' );
	update_post_meta( $id, 'hbv_tipo', $tipo );
	update_post_meta( $id, 'hbv_numero', $achado['numero'] );
	update_post_meta( $id, 'hbv_ano', (int) $achado['ano'] );
	update_post_meta( $id, 'hbv_data', $achado['data'] );
	update_post_meta( $id, 'hbv_ementa', sanitize_textarea_field( $achado['ementa'] ) );
	update_post_meta( $id, 'hbv_fonte', 'automatica' );
	update_post_meta( $id, 'hbv_url_oficial', esc_url_raw( $achado['url'] ) );
	if ( preg_match( '#/norma-juridica/(\d+)/#', $achado['url'], $fid ) ) {
		update_post_meta( $id, 'hbv_fonte_id', $fid[1] );
	}
	update_post_meta( $id, 'hbv_url_pdf', $pdf );
	update_post_meta( $id, 'hbv_ultima_sincronizacao', current_time( 'Y-m-d H:i' ) );
	hbv_norma_gravar_chave( $id, get_post( $id ) );

	// Só publica depois de gravar os campos, para a página nunca aparecer vazia.
	$publicada = false;
	if ( hbv_norma_pode_publicar() ) {
		$publicada = ! is_wp_error( wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ), true ) );
		if ( ! $publicada ) {
			$aviso = trim( $aviso . ' Não foi possível publicar; a norma ficou como rascunho.' );
		}
	}

	return array( 'status' => 'criada', 'id' => $id, 'publicada' => $publicada, 'aviso' => $aviso );
}

/**
 * Trata o envio do botão de importar.
 *
 * @return array|null Resultado para exibir, ou null se não houve envio.
 */
function hbv_norma_processar_importacao() {
	if ( ! isset( $_POST['hbv_importar'] ) ) {
		return null;
	}
	check_admin_referer( 'hbv_norma_importar', 'hbv_norma_nonce' );
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'Sem permissão.', 'hbv' ) );
	}
	$codigo = isset( $_POST['tipo'] ) ? sanitize_text_field( wp_unslash( $_POST['tipo'] ) ) : '';
	$numero = isset( $_POST['numero'] ) ? preg_replace( '/\D/', '', sanitize_text_field( wp_unslash( $_POST['numero'] ) ) ) : '';
	$ano    = isset( $_POST['ano'] ) ? absint( $_POST['ano'] ) : 0;
	if ( '' === $numero || $ano < 1800 || $ano > 2100 ) {
		return array( 'erro' => 'Número ou ano inválido.' );
	}
	$r = hbv_norma_importar( $codigo, $numero, $ano );
	if ( is_wp_error( $r ) ) {
		return array( 'erro' => $r->get_error_message() );
	}
	return $r;
}

/**
 * Página de busca e importação.
 */
function hbv_norma_pagina_importar() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'Sem permissão.', 'hbv' ) );
	}

	$resultado_importacao = hbv_norma_processar_importacao();

	$tipo   = isset( $_GET['tipo'] ) ? sanitize_text_field( wp_unslash( $_GET['tipo'] ) ) : '';
	$ano    = isset( $_GET['ano'] ) ? absint( $_GET['ano'] ) : 0;
	$numero = isset( $_GET['numero'] ) ? preg_replace( '/\D/', '', sanitize_text_field( wp_unslash( $_GET['numero'] ) ) ) : '';
	$buscou = isset( $_GET['buscar'] );
	$lista  = array();
	$erro   = '';

	if ( $buscou ) {
		if ( ! isset( hbv_norma_tipos_camara()[ $tipo ] ) || $ano < 1800 || $ano > 2100 ) {
			$erro = 'Escolha o tipo e um ano válido.';
		} else {
			$lista = hbv_norma_camara_buscar( $tipo, $ano, $numero );
			if ( is_wp_error( $lista ) ) {
				$erro  = $lista->get_error_message();
				$lista = array();
			}
		}
	}

	echo '<div class="wrap"><h1>Buscar e importar normas</h1>';
	echo '<p>Busque a norma na Câmara Municipal de Boa Viagem e importe. Só a norma escolhida é importada.</p>';

	if ( $resultado_importacao ) {
		if ( isset( $resultado_importacao['erro'] ) ) {
			echo '<div class="notice notice-error"><p>' . esc_html( $resultado_importacao['erro'] ) . '</p></div>';
		} elseif ( 'existe' === $resultado_importacao['status'] ) {
			echo '<div class="notice notice-warning"><p>Essa norma já estava cadastrada. ';
			echo '<a href="' . esc_url( get_edit_post_link( $resultado_importacao['id'] ) ) . '">Abrir cadastro</a>.</p></div>';
		} else {
			echo '<div class="notice notice-success"><p>';
			echo empty( $resultado_importacao['publicada'] ) ? 'Norma importada como rascunho. ' : 'Norma importada e publicada. ';
			echo '<a href="' . esc_url( get_edit_post_link( $resultado_importacao['id'] ) ) . '">Abrir cadastro</a>.';
			if ( ! empty( $resultado_importacao['aviso'] ) ) {
				echo ' ' . esc_html( $resultado_importacao['aviso'] );
			}
			echo '</p></div>';
		}
	}

	echo '<form method="get" action="' . esc_url( admin_url( 'edit.php' ) ) . '" style="margin:16px 0">';
	echo '<input type="hidden" name="post_type" value="' . esc_attr( hbv_norma_slug() ) . '">';
	echo '<input type="hidden" name="page" value="hbv-normas-importar">';
	echo '<input type="hidden" name="buscar" value="1">';
	echo '<label>Esfera: <select disabled><option>Municipal</option><option>Estadual (em breve)</option><option>Federal (em breve)</option></select></label> ';
	echo '<label>Tipo: <select name="tipo" required><option value="">Escolha</option>';
	foreach ( hbv_norma_tipos_camara() as $codigo => $info ) {
		echo '<option value="' . esc_attr( $codigo ) . '"' . selected( $tipo, $codigo, false ) . '>' . esc_html( $info[0] ) . '</option>';
	}
	echo '</select></label> ';
	echo '<label>Ano: <input type="number" name="ano" min="1800" max="2100" value="' . esc_attr( $ano ?: '' ) . '" required></label> ';
	echo '<label>Número: <input type="text" name="numero" inputmode="numeric" value="' . esc_attr( $numero ) . '" placeholder="opcional"></label> ';
	submit_button( 'Buscar na Câmara', 'primary', 'submit', false );
	echo '</form>';

	if ( '' !== $erro ) {
		echo '<div class="notice notice-error"><p>' . esc_html( $erro ) . '</p></div>';
	}

	if ( $buscou && '' === $erro ) {
		if ( empty( $lista ) ) {
			echo '<p>Nenhuma norma encontrada com esses dados.</p>';
		} else {
			echo '<p>' . esc_html( count( $lista ) ) . ' resultado(s). Se não aparecer a norma procurada, informe o número.</p>';
			echo '<table class="widefat striped"><thead><tr><th>Número/ano</th><th>Data</th><th>Ementa</th><th>Situação</th></tr></thead><tbody>';
			foreach ( $lista as $item ) {
				$existente = hbv_norma_buscar( 'municipal', hbv_norma_tipos_camara()[ $tipo ][1], $item['numero'], $item['ano'] );
				echo '<tr>';
				echo '<td>' . esc_html( $item['numero'] . '/' . $item['ano'] ) . '</td>';
				echo '<td>' . esc_html( date_i18n( 'd/m/Y', strtotime( $item['data'] ) ) ) . '</td>';
				echo '<td>' . esc_html( $item['ementa'] ) . '</td>';
				echo '<td>';
				if ( $existente ) {
					echo '<a href="' . esc_url( get_edit_post_link( $existente ) ) . '">Já cadastrada: abrir</a>';
				} else {
					echo '<form method="post">';
					wp_nonce_field( 'hbv_norma_importar', 'hbv_norma_nonce' );
					echo '<input type="hidden" name="hbv_importar" value="1">';
					echo '<input type="hidden" name="tipo" value="' . esc_attr( $tipo ) . '">';
					echo '<input type="hidden" name="ano" value="' . esc_attr( $item['ano'] ) . '">';
					echo '<input type="hidden" name="numero" value="' . esc_attr( $item['numero'] ) . '">';
					submit_button( hbv_norma_pode_publicar() ? 'Importar e publicar' : 'Importar como rascunho', 'secondary small', 'submit', false );
					echo '</form>';
				}
				echo '</td></tr>';
			}
			echo '</tbody></table>';
		}
	}

	echo '<p style="margin-top:24px"><a href="' . esc_url( admin_url( 'post-new.php?post_type=' . hbv_norma_slug() ) ) . '">Cadastrar norma manualmente</a></p>';
	echo '</div>';
}
