<?php
/**
 * Shortcode [pdf_form] : formulaire PDF remplissable dans la page (visionneuse PDF.js du thème).
 *
 * Remplace le shortcode du mu-plugin « TSPDV PDF Shortcode », qui attendait une extension PDF.js jamais installée.
 * Le thème se charge après les mu-plugins : ce shortcode l'emporte.
 *
 * Attributs : src (PDF de la médiathèque), height (hauteur sur ordinateur, en px), name (nom du fichier enregistré).
 * Les saisies restent dans le navigateur du visiteur : rien n'est envoyé au site.
 *
 * @package Ipsum_CPAM
 */

defined( 'ABSPATH' ) || exit;

add_shortcode(
	'pdf_form',
	function ( $atts ) {
		$a = shortcode_atts(
			array(
				'src'    => '',
				'height' => '1100',
				'name'   => '',
				'zoom'   => '',
				'page'   => '',
			),
			$atts,
			'pdf_form'
		);

		// Chemin relatif au site, limité à la médiathèque.
		$src  = trim( (string) $a['src'] );
		$host = wp_parse_url( home_url(), PHP_URL_HOST );
		if ( wp_parse_url( $src, PHP_URL_HOST ) && strcasecmp( (string) wp_parse_url( $src, PHP_URL_HOST ), (string) $host ) === 0 ) {
			$src = (string) wp_parse_url( $src, PHP_URL_PATH );
		}
		if ( ! preg_match( '~^/wp-content/uploads/[^?#]+\.pdf$~i', $src ) || false !== strpos( $src, '..' ) ) {
			return '';
		}

		$name = $a['name'] ? sanitize_title( $a['name'] ) : sanitize_title( pathinfo( $src, PATHINFO_FILENAME ) );
		$viewer = add_query_arg(
			array(
				'file' => rawurlencode( $src ),
				'name' => rawurlencode( $name ),
			),
			get_stylesheet_directory_uri() . '/assets/pdfjs/viewer.html'
		);
		$height = max( 400, (int) $a['height'] );

		ob_start();
		?>
		<div class="cpam-pdf">
			<div class="cpam-pdf__actions">
				<a class="cpam-pdf__btn cpam-pdf__btn--primary" href="<?php echo esc_url( $viewer ); ?>" target="_blank" rel="noopener">Remplir en plein écran</a>
				<a class="cpam-pdf__btn" href="<?php echo esc_url( $src ); ?>" download>Télécharger le PDF vierge</a>
			</div>
			<p class="cpam-pdf__note">Remplissez les champs, puis « Enregistrer » ou « Imprimer ». Vos saisies restent sur votre appareil : rien n'est envoyé au site.</p>
			<iframe class="cpam-pdf__frame" src="<?php echo esc_url( $viewer ); ?>" title="Formulaire PDF à remplir" loading="lazy" style="height:<?php echo (int) $height; ?>px" allow="fullscreen"></iframe>
		</div>
		<?php
		return ob_get_clean();
	}
);
