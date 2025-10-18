<?php
/**
 * PDF Templates class
 *
 * Templates for pdf.
 *
 * @package UserRegistration_PDF_Submission
 * @version 1.1.0
 *
 * @since 1.1.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * UR_PDF_Templates Class.
 */
class UR_PDF_Templates {

	/**
	 * Constructor
	 */
	public function __construct() {
	}

	/**
	 * Generate PDF HEADER.
	 *
	 * @param String $name Name of Template.
	 *
	 * @return String Template;
	 */
	public static function generate_template_header( $name ) {
		$template       = self::get_template( $name );
		$header         = $template['header'];
		$style          = '<style>' . $template['header_style'] . '</style>';
		$header_details = get_option( 'user_registration_pdf_setting_header', array( 'form-name', 'site-title', 'url', 'logo' ) );

		$custom_header_text = get_option( 'user_registration_pdf_custom_header_text' );

		$logo_url = get_option( 'user_registration_pdf_logo_image' );
		if ( ! empty( $custom_header_text ) ) {
			$header = str_replace( '{site-title}', nl2br( $custom_header_text ), $header );
			$header = str_replace( '{url}', '', $header );
		} else {
			if ( in_array( 'site-title', array_values( $header_details ), true ) ) {
				$blog_info = get_bloginfo();
				$header    = str_replace( '{site-title}', $blog_info, $header );
			} else {
				$header = str_replace( '{site-title}', '', $header );
			}
			if ( in_array( 'url', array_values( $header_details ), true ) ) {
				$url    = home_url();
				$header = str_replace( '{url}', $url, $header );
			} else {
				$header = str_replace( '{url}', '', $header );
			}
		}

		if ( in_array( 'logo', array_values( $header_details ), true ) ) {
			$logo   = '<img src="' . $logo_url . '">';
			$header = str_replace( '{img}', $logo, $header );
		} else {
			$header = str_replace( '{img}', '', $header );
		}

		$color      = get_option( 'user_registration_pdf_header_font_color', '#000000' );
		$background = get_option( 'user_registration_pdf_header_background_color', '#ffffff' );
		$style      = str_replace( '{color}', $color, $style );
		$style      = str_replace( '{background}', $background, $style );

		return $style . $header;
	}

	/**
	 * Generate PDF HEADER BODY.
	 *
	 * @param String $name Name of Template.
	 * @param  String $html PDF Body HTML.
	 *
	 * @return String Template;
	 */
	public static function generate_template_body( $name, $html = '' ) {
		$template = self::get_template( $name );
		$body     = $template['body'];
		$style    = '<style>' . $template['body_style'] . '</style>';

		$color      = get_option( 'user_registration_pdf_font_color', '#000000' );
		$background = get_option( 'user_registration_pdf_background_color', '#ffffff' );

		$style = str_replace( '{color}', $color, $style );
		$style = str_replace( '{background}', $background, $style );

		return str_replace(
			'{body}',
			$html,
			$style . $body
		);
	}

	/**
	 * Templates
	 *
	 * @param String $name Name of Template.
	 *
	 * @return array Template setting;
	 */
	public static function get_template( $name ) {

		$templates = array(
			'default' => array(
				'header'       => '<div class="header-container"><table class="header-main-table"><tr><td>&nbsp;</td></tr><tr><td><table class="header-table"><tr><td style="margin-top: 200px;">{img}</td></tr><tr style="font-size: 20px; font-weight: bold;"><td style="margin-top: 20px">{site-title}</td></tr><tr style="font-size: 12px;"><td>{url}</td></tr></table></td></tr></table></div>',
				'body'         => '<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><div class="body-container"><table class="body-main-table"><tr><td>&nbsp;</td></tr><tr><td>{body}</td></tr></table></div>',
				'header_style' => '.header-container{color:{color};background-color:{background};} .header-main-table{padding-left:15px;}.header-table{margin-top:5px;}img{height:50px;}',
				'body_style'   => '.body-main-table{padding-left:50px;padding-right:30px;background-color:{background};color:{color};position:relative;height:100%}tr.row{padding:20px;}',
			),
			'center'  => array(
				'header'       => '<div class="header-container"><table class="header-main-table"><tr><td>&nbsp;</td></tr><tr><td><table class="header-table"><tr><td style="margin-top: 200px;" align="center">{img}</td></tr><tr style="font-size: 20px; font-weight: bold;"><td style="margin-top: 20px" align="center">{site-title}</td></tr><tr style="font-size: 12px;"><td align="center">{url}</td></tr></table></td></tr></table></div>',
				'body'         => '<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><div class="body-container"><table class="body-main-table"><tr><td>&nbsp;</td></tr><tr><td>{body}</td></tr></table></div>',
				'header_style' => '.header-container{color:{color};background-color:{background};} .header-main-table{padding:0px;margin:0px;}.header-table{margin-top:5px;}img{height:50px;}',
				'body_style'   => '.body-main-table{padding-left:50px;padding-right:30px;background-color:{background};color:{color};position:relative;height:100%}tr.row{padding:20px;}',
			),
			'right'   => array(
				'header'       => '<div class="header-container"><table class="header-main-table"><tr><td>&nbsp;</td></tr><tr><td><table class="header-table"><tr><td style="margin-top: 200px;" align="right">{img}</td></tr><tr style="font-size: 20px; font-weight: bold;"><td style="margin-top: 20px" align="right">{site-title}</td></tr><tr style="font-size: 12px;"><td align="right">{url}</td></tr></table></td></tr></table></div>',
				'body'         => '<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><div class="body-container"><table class="body-main-table"><tr><td>&nbsp;</td></tr><tr><td>{body}</td></tr></table></div>',
				'header_style' => '.header-container{color:{color};background-color:{background};} .header-main-table{padding-right:10px;margin:0px;}.header-table{margin-top:5px;}img{height:50px;}',
				'body_style'   => '.body-main-table{padding-left:50px;padding-right:30px;background-color:{background};color:{color};position:relative;height:100%}tr.row{padding:20px;}',
			),
		);
		return array_key_exists( $name, $templates ) ? $templates[ $name ] : $templates['default'];
	}
}
