<?php
/**
 * Gera os casos da revisão editorial a partir do próprio banco (sem TSV externo).
 *
 * Tipos cobertos: obra_capa, obra_resenha (só literatura), duplicado, link_quebrado e novo.
 * Cada caso usa a mesma chave que a importação de TSV (md5 de tipo|post_id|detalhe), então
 * gerar de novo não duplica casos já existentes, e as decisões já tomadas não são tocadas.
 *
 * Ver docs/hbv-core/REVISAO.md e wp hbv revisao gerar.
 *
 * @package hbv-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HBV_Revisao_Gerador {

	/**
	 * Gera (ou, com $simular, só conta) os casos.
	 *
	 * @param bool   $simular Não grava nada quando true.
	 * @param string $lote    Nome do lote (vazio = padrão).
	 * @return array{por_tipo: array, gravados: int, ja_existem: int, invalidos: array, exemplos: array}
	 */
	public static function gerar( $simular, $lote = '' ) {
		$lote = '' !== $lote ? $lote : HBV_Revisao::lote_padrao();

		$candidatos = array_merge(
			self::obras_sem_capa(),
			self::obras_sem_resenha(),
			self::obras_duplicadas(),
			self::links_quebrados(),
			self::conteudo_novo()
		);

		$r = array(
			'por_tipo'   => array(),
			'gravados'   => 0,
			'ja_existem' => 0,
			'invalidos'  => array(),
			'exemplos'   => array(),
			'lote'       => $lote,
		);

		foreach ( $candidatos as $c ) {
			$tipo = $c['tipo'];
			if ( ! isset( $r['por_tipo'][ $tipo ] ) ) {
				$r['por_tipo'][ $tipo ] = array( 'casos' => 0, 'ja_existem' => 0, 'invalidos' => 0 );
			}
			$r['por_tipo'][ $tipo ]['casos']++;

			$chave = md5( $tipo . '|' . $c['post_id'] . '|' . $c['detalhe'] );
			$linha = array(
				'chave'      => $chave,
				'tipo'       => $tipo,
				'post_id'    => (string) $c['post_id'],
				'resumo'     => mb_substr( $c['resumo'], 0, HBV_Revisao::TAMANHO_RESUMO ),
				'evidencia'  => $c['evidencia'],
				'acao'       => $c['acao'],
				'parametros' => HBV_Revisao::json( (object) $c['parametros'] ),
			);

			$v = HBV_Revisao::validar( $linha );
			if ( empty( $v['ok'] ) ) {
				$r['por_tipo'][ $tipo ]['invalidos']++;
				$r['invalidos'][] = $chave . ' (' . $tipo . ' ' . $c['post_id'] . '): ' . $v['motivo'];
				continue;
			}
			$linha['parametros'] = $v['parametros'];

			if ( HBV_Revisao::existe_chave( $chave ) ) {
				$r['por_tipo'][ $tipo ]['ja_existem']++;
				$r['ja_existem']++;
				continue;
			}

			if ( count( $r['exemplos'][ $tipo ] ?? array() ) < 3 ) {
				$r['exemplos'][ $tipo ][] = $c['resumo'];
			}

			if ( ! $simular ) {
				$linha['lote'] = $lote;
				if ( HBV_Revisao::criar( $linha ) ) {
					$r['gravados']++;
				} else {
					$r['invalidos'][] = $chave . ': falha ao gravar';
					$r['por_tipo'][ $tipo ]['invalidos']++;
				}
			} else {
				$r['gravados']++;
			}
		}

		return $r;
	}

	/**
	 * Obras publicadas sem imagem destacada que seja um anexo.
	 *
	 * @return array
	 */
	private static function obras_sem_capa() {
		$casos = array();
		foreach ( self::ids_obras() as $id ) {
			$capa = (int) get_post_thumbnail_id( $id );
			if ( $capa && 'attachment' === get_post_type( $capa ) ) {
				continue;
			}
			$titulo  = get_the_title( $id );
			$casos[] = array(
				'tipo'       => 'obra_capa',
				'post_id'    => $id,
				'detalhe'    => 'capa',
				'resumo'     => 'Obra sem capa: ' . $titulo,
				'evidencia'  => "A obra não tem imagem de capa. Se houver foto da capa, envie e defina como imagem destacada; depois marque “Resolvi à mão”. Se não houver, rejeite.",
				'acao'       => 'nenhuma',
				'parametros' => array(),
			);
		}
		return $casos;
	}

	/**
	 * Livros (tipo literatura) cujo texto não traz a palavra "RESENHA".
	 *
	 * @return array
	 */
	private static function obras_sem_resenha() {
		$casos = array();
		foreach ( self::ids_obras() as $id ) {
			$tipos = wp_get_object_terms( $id, 'hbv_tipo_obra', array( 'fields' => 'slugs' ) );
			if ( is_wp_error( $tipos ) || ! in_array( 'literatura', $tipos, true ) ) {
				continue;
			}
			$texto = (string) get_post_field( 'post_content', $id );
			if ( preg_match( '/resenha/i', $texto ) ) {
				continue;
			}
			$casos[] = array(
				'tipo'       => 'obra_resenha',
				'post_id'    => $id,
				'detalhe'    => 'resenha',
				'resumo'     => 'Livro sem resenha: ' . get_the_title( $id ),
				'evidencia'  => 'O texto da obra não traz resenha. Escreva uma resenha curta, se quiser, ou rejeite (fica só a ficha).',
				'acao'       => 'nenhuma',
				'parametros' => array(),
			);
		}
		return $casos;
	}

	/**
	 * Obras publicadas com o mesmo título: um caso por grupo, no menor ID.
	 *
	 * @return array
	 */
	private static function obras_duplicadas() {
		$grupos = array();
		foreach ( self::ids_obras() as $id ) {
			$chave = mb_strtolower( trim( get_the_title( $id ) ), 'UTF-8' );
			if ( '' === $chave ) {
				continue;
			}
			$grupos[ $chave ][] = $id;
		}

		$casos = array();
		foreach ( $grupos as $chave => $ids ) {
			if ( count( $ids ) < 2 ) {
				continue;
			}
			sort( $ids );
			$linhas = array();
			foreach ( $ids as $id ) {
				$linhas[] = '- ID ' . $id . ' (' . get_post_field( 'post_name', $id ) . ')';
			}
			$casos[] = array(
				'tipo'       => 'duplicado',
				'post_id'    => $ids[0],
				'detalhe'    => 'obra:' . $chave,
				'resumo'     => count( $ids ) . ' obras com o título “' . get_the_title( $ids[0] ) . '”',
				'evidencia'  => implode( "\n", $linhas ) . "\n\nPodem ser volumes ou edições diferentes (então está certo; marque “Resolvi à mão”) ou a mesma obra repetida. Nesse caso, avise o administrador quais IDs são a mesma obra.",
				'acao'       => 'nenhuma',
				'parametros' => array(),
			);
		}
		return $casos;
	}

	/**
	 * Links internos dos textos que não levam a nenhum conteúdo, termo, página fixa, arquivo
	 * de mídia ou arquivo de tipo do acervo.
	 *
	 * @return array
	 */
	private static function links_quebrados() {
		$casos = array();
		$tipos = array_merge( array( 'post', 'page' ), self::tipos_hbv() );
		$posts = get_posts(
			array(
				'post_type'        => $tipos,
				'post_status'      => 'publish',
				'numberposts'      => -1,
				'no_found_rows'    => true,
				'suppress_filters' => true,
			)
		);

		foreach ( $posts as $post ) {
			$vistos = array();
			$padrao = '#<a\s[^>]*?href\s*=\s*(["\'])(.*?)\1[^>]*>(.*?)</a>#is';
			if ( ! preg_match_all( $padrao, (string) $post->post_content, $achados, PREG_SET_ORDER ) ) {
				continue;
			}
			foreach ( $achados as $a ) {
				$bruto = $a[2];
				if ( isset( $vistos[ $bruto ] ) ) {
					continue;
				}
				$vistos[ $bruto ] = true;

				$caminho = self::caminho_interno( html_entity_decode( $bruto, ENT_QUOTES, 'UTF-8' ) );
				if ( null === $caminho || self::caminho_existe( $caminho ) ) {
					continue;
				}

				$ancora  = trim( wp_strip_all_tags( $a[3] ) );
				$casos[] = array(
					'tipo'       => 'link_quebrado',
					'post_id'    => $post->ID,
					'detalhe'    => $bruto,
					'resumo'     => 'Link quebrado em “' . get_the_title( $post ) . '”: ' . $caminho,
					'evidencia'  => 'Texto do link: «' . ( '' !== $ancora ? $ancora : '(imagem ou sem texto)' ) . "»\nEndereço que não existe: " . $bruto . "\n\nInforme o endereço certo e aplique, ou marque “remover o link e manter o texto”.",
					'acao'       => 'link',
					'parametros' => array( 'de' => $bruto, 'para' => '' ),
				);
			}
		}
		return $casos;
	}

	/**
	 * Conteúdo criado pela migração que ainda está em rascunho (_hbv_migracao com acao "criada").
	 * Rascunhos de origem "dividida" (páginas originais guardadas para desfazer) não entram.
	 *
	 * @return array
	 */
	private static function conteudo_novo() {
		global $wpdb;
		$ids = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT p.ID FROM {$wpdb->posts} p
				INNER JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = %s
				WHERE p.post_status = %s AND m.meta_value LIKE %s",
				'_hbv_migracao',
				'draft',
				'%"acao":"criada"%'
			)
		);

		$casos = array();
		foreach ( $ids as $id ) {
			$registro = json_decode( (string) get_post_meta( $id, '_hbv_migracao', true ), true );
			if ( ! is_array( $registro ) || ( $registro['acao'] ?? '' ) !== 'criada' ) {
				continue;
			}
			$casos[] = array(
				'tipo'       => 'novo',
				'post_id'    => (int) $id,
				'detalhe'    => 'novo',
				'resumo'     => 'Conteúdo novo aguardando aprovação: ' . get_the_title( $id ),
				'evidencia'  => 'Criado pela migração e ainda em rascunho. Leia; estando bom, aplique a sugestão (publicar).',
				'acao'       => 'publicar',
				'parametros' => array(),
			);
		}
		return $casos;
	}

	/* ------------------------------------------------------------------
	 * Auxiliares
	 * ---------------------------------------------------------------- */

	/**
	 * IDs das obras publicadas.
	 *
	 * @return int[]
	 */
	private static function ids_obras() {
		return array_map(
			'intval',
			get_posts(
				array(
					'post_type'        => 'hbv_obra',
					'post_status'      => 'publish',
					'numberposts'      => -1,
					'fields'           => 'ids',
					'no_found_rows'    => true,
					'suppress_filters' => true,
				)
			)
		);
	}

	/**
	 * Tipos de conteúdo do acervo (hbv_*).
	 *
	 * @return string[]
	 */
	private static function tipos_hbv() {
		return array_values( array_filter( array_keys( get_post_types() ), static function ( $t ) {
			return 0 === strpos( $t, 'hbv_' );
		} ) );
	}

	/**
	 * Caminho (sem domínio, query ou fragmento) de um href que aponta para este site ou para
	 * um dos endereços antigos. Null para links externos, âncoras, mailto e afins.
	 *
	 * @param string $href Href já decodificado.
	 * @return string|null
	 */
	private static function caminho_interno( $href ) {
		$href = trim( $href );
		if ( '' === $href || '#' === $href[0] || 0 === strpos( $href, '//' ) ) {
			return null;
		}
		if ( '/' === $href[0] ) {
			$partes = wp_parse_url( $href );
		} elseif ( preg_match( '#^https?://#i', $href ) ) {
			$partes = wp_parse_url( $href );
			if ( empty( $partes['host'] ) || ! in_array( strtolower( $partes['host'] ), self::hosts_internos(), true ) ) {
				return null;
			}
		} else {
			return null;
		}
		$caminho = isset( $partes['path'] ) ? $partes['path'] : '/';
		return '' === $caminho ? '/' : $caminho;
	}

	/**
	 * Hosts que contam como "este site": o atual e os endereços antigos do acervo.
	 *
	 * @return string[]
	 */
	private static function hosts_internos() {
		$hosts = array(
			(string) wp_parse_url( home_url(), PHP_URL_HOST ),
			'homolog.historiadeboaviagem.com.br',
			'www.historiadeboaviagem.com.br',
			'historiadeboaviagem.com.br',
		);
		return array_values( array_unique( array_filter( array_map( 'strtolower', $hosts ) ) ) );
	}

	/**
	 * Confere se um caminho interno resolve para algo que existe.
	 *
	 * @param string $caminho Caminho (começa com /).
	 * @return bool
	 */
	private static function caminho_existe( $caminho ) {
		$normal = function_exists( 'hbv_core_normalizar_caminho' ) ? hbv_core_normalizar_caminho( $caminho ) : $caminho;

		if ( '/' === $normal || '' === $normal ) {
			return true;
		}

		// Arquivo de mídia.
		$upload = wp_upload_dir();
		if ( 0 === strpos( $caminho, (string) wp_parse_url( $upload['baseurl'], PHP_URL_PATH ) ) ) {
			$arquivo = $upload['basedir'] . substr( $caminho, strlen( (string) wp_parse_url( $upload['baseurl'], PHP_URL_PATH ) ) );
			return is_file( $arquivo );
		}

		// Conteúdo publicado (permalink atual) ou endereço antigo registrado.
		if ( url_to_postid( home_url( $caminho ) ) > 0 ) {
			return true;
		}
		if ( function_exists( 'hbv_core_resolver_caminho' ) && hbv_core_resolver_caminho( $caminho ) ) {
			return true;
		}
		if ( function_exists( 'hbv_core_resolver_caminho_fixo' ) && null !== hbv_core_resolver_caminho_fixo( $normal ) ) {
			return true;
		}

		// Arquivo de tipo do acervo.
		foreach ( self::tipos_hbv() as $tipo ) {
			$arquivo = get_post_type_archive_link( $tipo );
			if ( $arquivo && rtrim( (string) wp_parse_url( $arquivo, PHP_URL_PATH ), '/' ) === rtrim( $caminho, '/' ) ) {
				return true;
			}
		}

		// Arquivo de termo: /<slug da taxonomia>/<slug do termo>/.
		$partes = array_values( array_filter( explode( '/', trim( $caminho, '/' ) ), 'strlen' ) );
		if ( count( $partes ) === 2 ) {
			foreach ( get_taxonomies( array(), 'objects' ) as $tax ) {
				if ( 0 !== strpos( $tax->name, 'hbv_' ) || empty( $tax->rewrite['slug'] ) ) {
					continue;
				}
				if ( $tax->rewrite['slug'] === $partes[0] && get_term_by( 'slug', $partes[1], $tax->name ) ) {
					return true;
				}
			}
		}

		return false;
	}
}
