<?php
/**
 * Sert https://cpam.taxiapp.club/llms.txt : présentation du site pour les moteurs IA.
 * Le texte se modifie dans le fichier llms.txt, à la racine du thème.
 * sitemap.xml et robots.txt sont générés par l'extension The SEO Framework.
 *
 * @package Ipsum_CPAM
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) : '';
		$file = get_stylesheet_directory() . '/llms.txt';
		if ( '/llms.txt' !== $path || ! is_readable( $file ) ) {
			return;
		}
		status_header( 200 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'Cache-Control: public, max-age=3600' );
		header( 'X-Robots-Tag: noindex' );
		readfile( $file );
		exit;
	},
	0
);
