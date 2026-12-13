<?php
/**
 * Router for PHP's built-in server (php -S), so pretty permalinks work.
 * Usage: php -S localhost:8081 router.php
 */
$root = __DIR__;
$path = urldecode( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) );

if ( $path !== '/' && file_exists( $root . $path ) && ! is_dir( $root . $path ) ) {
	return false;
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
require $root . '/index.php';
