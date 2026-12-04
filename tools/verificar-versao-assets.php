<?php
/**
 * Confere que todo CSS ou JavaScript enfileirado pelo tema e pelo plugin usa uma versão
 * ligada ao arquivo (hbv_asset_version ou hbv_core_asset_version).
 *
 * Uso: php tools/verificar-versao-assets.php
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

chdir( dirname( __DIR__ ) );
$falhas = 0;

foreach ( explode( "\0", (string) shell_exec( 'git ls-files -z "themes/*.php" "plugins/*.php"' ) ) as $arquivo ) {
	if ( '' === $arquivo || ! is_file( $arquivo ) ) {
		continue;
	}
	$codigo = file_get_contents( $arquivo );
	// Cada chamada, com os parênteses balanceados.
	preg_match_all( '/\bwp_(?:enqueue|register)_(?:style|script)\s*(\((?:[^()]++|(?1))*\))/', $codigo, $chamadas, PREG_OFFSET_CAPTURE );
	foreach ( $chamadas[0] as $chamada ) {
		list( $texto, $posicao ) = $chamada;
		// Só o identificador (arquivo registrado pelo WordPress ou antes): nada a conferir.
		if ( false === strpos( $texto, ',' ) || false !== strpos( $texto, 'asset_version(' ) ) {
			continue;
		}
		$linha = substr_count( substr( $codigo, 0, $posicao ), "\n" ) + 1;
		echo "$arquivo:$linha: use hbv_asset_version() ou hbv_core_asset_version() como versão.\n";
		++$falhas;
	}
}

exit( $falhas ? 1 : 0 );
