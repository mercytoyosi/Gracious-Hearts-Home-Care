<?php
/**
 * UserRegistration PDF Submission PDF Header
 *
 * @package UR_DATA_PDF
 * @since   1.5.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * UR_DATA_PDF : Extend the TCPDF class to create custom Header and Footer.
 */
class UR_DATA_PDF extends TCPDF {

	/**
	 * Header Function for PDF rendering.
	 */
	public function Header() {
		$blog_info = '';
		$url       = '';
		$font      = get_option( 'everest_forms_pdf_font', 'dejavusanscondensed' );

		// Load appropriate font files.
		if ( file_exists( URPDF_DIR . 'vendor/tecnickcom/tcpdf/fonts/' . $font . '.php' ) ) {
			$font_file = URPDF_DIR . 'vendor/tecnickcom/tcpdf/fonts/' . $font . '.php';
		}

		$fontname = TCPDF_FONTS::addTTFfont( $font_file, 'TrueTypeUnicode', '', 96 );

		$this->SetMargins( 0, 0, 0, true );
		$this->setFont( $fontname );

		if ( 1 === $this->page ) {
			$this->writeHTML( UR_PDF_Templates::generate_template_header( get_option( 'user_registration_pdf_template', '' ), true, false, true, false, '' ) );
		}
	}
}
