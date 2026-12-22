<?php
/**
 * Ipsum CPAM : thème enfant d'Ipsum.
 *
 * - Charge la feuille de style du thème enfant.
 * - Utilise automatiquement le gabarit « Calculateur » (templates/page-calculateur.html)
 *   pour toute page qui contient le shortcode [cpam_calculateur2].
 * - Charge la mise en page du calculateur (CSS + petit script mobile) uniquement quand
 *   le shortcode est affiché, après les styles du snippet pour pouvoir les remplacer.
 *
 * Le calculateur lui-même est dans inc/cpam-calculateur.php.
 *
 * @package Ipsum_CPAM
 */

defined( 'ABSPATH' ) || exit;

define( 'IPSUM_CPAM_VERSION', '1.6.0' );

/*
 * Calculateur CPAM : shortcode [cpam_calculateur2].
 * Le code vit dans le thème (inc/cpam-calculateur.php), versionné sur GitHub.
 * Il remplace l'ancien snippet « Calculateur CPAM (shortcode + enqueue) » de Code Snippets :
 * le thème se charge après les snippets, donc son shortcode l'emporte même si le snippet est encore actif.
 */
require_once get_stylesheet_directory() . '/inc/cpam-calculateur.php';

/*
 * Formulaire PDF remplissable : shortcode [pdf_form] (page « Facture et annexe »),
 * avec la visionneuse PDF.js hébergée dans assets/pdfjs.
 */
require_once get_stylesheet_directory() . '/inc/pdf-form.php';

/* Fichier /llms.txt pour les moteurs IA. */
require_once get_stylesheet_directory() . '/inc/llms.php';

/**
 * Nom du site de secours : tant que « Titre du site » est vide dans Réglages > Général,
 * l'en-tête et l'onglet du navigateur affichent « Taxi CPAM ».
 * Dès qu'un titre est saisi dans WordPress, c'est lui qui s'affiche.
 *
 * @param string $name Titre du site.
 * @return string
 */
function ipsum_cpam_blogname_fallback( $name ) {
	return '' === trim( (string) $name ) ? 'Taxi CPAM' : $name;
}
add_filter( 'option_blogname', 'ipsum_cpam_blogname_fallback' );

/**
 * Titre de l'onglet de la page d'accueil : précise que c'est le calculateur
 * quand aucun slogan n'est renseigné.
 *
 * @param array $parts Parties du titre.
 * @return array
 */
function ipsum_cpam_front_title( $parts ) {
	if ( is_front_page() && empty( $parts['tagline'] ) ) {
		$parts['tagline'] = 'Calculateur taxi conventionné CPAM';
	}
	return $parts;
}
add_filter( 'document_title_parts', 'ipsum_cpam_front_title' );

/**
 * Feuille de style du thème enfant (les thèmes à blocs ne la chargent pas d'eux-mêmes).
 */
function ipsum_cpam_enqueue_styles() {
	wp_enqueue_style(
		'ipsum-cpam-style',
		get_stylesheet_uri(),
		array( 'ipsum-style' ),
		IPSUM_CPAM_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'ipsum_cpam_enqueue_styles', 20 );

/**
 * La page courante contient-elle le calculateur ?
 *
 * @return bool
 */
function ipsum_cpam_has_calculator() {
	if ( ! is_singular() ) {
		return false;
	}
	$post = get_queried_object();
	return $post instanceof WP_Post && has_shortcode( $post->post_content, 'cpam_calculateur2' );
}

/**
 * Gabarit « Calculateur » en tête de la hiérarchie des pages qui contiennent le shortcode.
 * Il reste possible de choisir un autre gabarit à la main dans l'éditeur de la page.
 *
 * @param string[] $templates Hiérarchie des gabarits.
 * @return string[]
 */
function ipsum_cpam_page_template_hierarchy( $templates ) {
	if ( ! ipsum_cpam_has_calculator() ) {
		return $templates;
	}
	// Un gabarit choisi explicitement dans l'éditeur garde la priorité.
	$chosen = get_page_template_slug( get_queried_object_id() );
	if ( $chosen && 'page-calculateur' !== $chosen ) {
		return $templates;
	}
	array_unshift( $templates, 'page-calculateur.php' );
	return $templates;
}
add_filter( 'page_template_hierarchy', 'ipsum_cpam_page_template_hierarchy' );

/**
 * Classe sur <body> pour les pages du calculateur.
 *
 * @param string[] $classes Classes du body.
 * @return string[]
 */
function ipsum_cpam_body_class( $classes ) {
	if ( ipsum_cpam_has_calculator() ) {
		$classes[] = 'has-cpam-calc';
	}
	return $classes;
}
add_filter( 'body_class', 'ipsum_cpam_body_class' );

/**
 * Charge la mise en page du calculateur au moment où le shortcode s'affiche.
 * La dépendance à « cpam2-style » (CSS du snippet) place notre feuille après la sienne.
 *
 * @param string $output Sortie du shortcode.
 * @param string $tag    Nom du shortcode.
 * @return string
 */
function ipsum_cpam_calculator_assets( $output, $tag ) {
	if ( 'cpam_calculateur2' !== $tag ) {
		return $output;
	}
	$deps = wp_style_is( 'cpam2-style', 'registered' ) ? array( 'cpam2-style' ) : array();
	wp_enqueue_style(
		'ipsum-cpam-calculateur',
		get_stylesheet_directory_uri() . '/assets/css/calculateur.css',
		$deps,
		IPSUM_CPAM_VERSION
	);
	wp_enqueue_script(
		'ipsum-cpam-calculateur',
		get_stylesheet_directory_uri() . '/assets/js/calculateur-mobile.js',
		array(),
		IPSUM_CPAM_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	return $output;
}
add_filter( 'do_shortcode_tag', 'ipsum_cpam_calculator_assets', 10, 2 );
