<?php
defined( 'ABSPATH' ) || exit;
/**
 * User Registration PDF Form Submission Functions.
 *
 * General core functions available on both the front-end and admin.
 *
 * @author   WPEverest
 * @category Core
 * @package  UserRegistrationFileUpload/Functions
 * @version  1.0.0
 */
function urpdf_is_compatible() {
	$ur_plugins_path = WP_PLUGIN_DIR . URPDF_DS . 'user-registration' . URPDF_DS . 'user-registration.php';
	$ur_pro_plugins_path = WP_PLUGIN_DIR . URPDF_DS . 'user-registration-pro' . URPDF_DS . 'user-registration.php';

	if ( ! file_exists( $ur_plugins_path ) && ! file_exists( $ur_pro_plugins_path ) ) {
			return __( 'Please install <code>user-registration-pro</code> plugin to use <code>user-registration-pdf-submission</code> addon.', 'user-registration-pdf-form-submission' );
	}

	$ur_plugin_file_path = 'user-registration/user-registration.php';
	$ur_pro_plugin_file_path = 'user-registration-pro/user-registration.php';

	include_once ABSPATH . 'wp-admin/includes/plugin.php';

	if ( ! is_plugin_active( $ur_plugin_file_path ) && ! is_plugin_active( $ur_pro_plugin_file_path ) ) {
		return __( 'Please activate <code>user-registration-pro</code> plugin to use <code>user-registration-pdf-submission</code> addon.', 'user-registration-pdf-form-submission' );
	}

	if ( function_exists( 'UR' ) ) {
		$user_registration_version = UR()->version;
	} else {
		$user_registration_version = get_option( 'user_registration_version' );
	}

	if ( ! is_plugin_active( $ur_pro_plugin_file_path ) ) {

		if ( version_compare( $user_registration_version, '1.1.0', '<' ) ) {
			return __( 'Please update your <code>user-registration</code> plugin(to at least 1.1.0 version) to use <code>user-registration-pdf-form-submission</code> addon.', 'user-registration-pdf-form-submission' );
		}
	} else {

		if ( version_compare( $user_registration_version, '3.0.0', '<' ) ) {
			return __( 'Please update your <code>user-registration-pro</code> plugin(to at least 3.0.0 version) to use <code>user-registration-pdf-form-submission</code> addon.', 'user-registration-pdf-form-submission' );
		}
	}

	return 'YES';
}

/**
 * Check if pdf form submission is compatible.
 */
function urpdf_check_plugin_compatibility() {
	add_action( 'admin_notices', 'user_registration_pdf_admin_notice', 10 );
}

/**
 * Print pdf form submission incompatibility notice.
 */
function user_registration_pdf_admin_notice() {
	$class   = 'notice notice-error';
	$message = urpdf_is_compatible();

	if ( 'YES' !== $message ) {
		printf( '<div class="%1$s"><p>%2$s</p></div>', esc_attr( $class ), ( $message ) );
	}
}

/**
 * Deprecate plugin missing notice.
 *
 * @deprecated 1.0.6
 *
 * @return void
 */
function urpdf_admin_notices() {
	ur_deprecated_function( 'urpdf_admin_notices', '1.0.6', 'user_registration_pdf_admin_notice' );
}
/**
 * All WooCommerce Billing fields
 *
 * @return array
 */
function urpdf_get_woocommerce_billing_fields() {
	return apply_filters(
		'user_registration_woocommerce_billing_fields',
		array(
			'billing_country',
			'billing_first_name',
			'billing_last_name',
			'billing_company',
			'billing_address_1',
			'billing_address_2',
			'billing_city',
			'billing_state',
			'billing_postcode',
			'billing_email',
			'billing_phone',
		)
	);
}

/**
 * All WooCommerce Shipping fields
 *
 * @return array
 */
function urpdf_get_woocommerce_shipping_fields() {
	return apply_filters(
		'user_registration_woocommerce_shipping_fields',
		array(
			'shipping_country',
			'shipping_first_name',
			'shipping_last_name',
			'shipping_company',
			'shipping_address_1',
			'shipping_address_2',
			'shipping_city',
			'shipping_state',
			'shipping_postcode',
		)
	);
}

if ( ! function_exists( 'ur_add_pdf_fonts' ) ) {

	function ur_add_pdf_fonts() {
		$font = get_option( 'user_registration_pdf_font', 'dejavusanscondensed' );

		// Load appropriate font files.
		if ( file_exists( URPDF_DIR . 'vendor/tecnickcom/tcpdf/fonts/' . $font . '.php' ) ) {
			$font_file = URPDF_DIR . 'vendor/tecnickcom/tcpdf/fonts/' . $font . '.php';
		}

		$fontname = TCPDF_FONTS::addTTFfont( $font_file, 'TrueTypeUnicode', '', 96 );
		return $fontname;
	}
}


if ( ! function_exists( 'urpdf_generate_pdf_body' ) ) {

	/**
	 * Generate pdf html body from user data.
	 *
	 * @param string $html HTML content.
	 * @param array  $filtered_data Data of user.
	 */
	function urpdf_generate_pdf_body( $html, $filtered_data ) {
		$row_index = 1;

		foreach ( $filtered_data as $key => $value ) {

			$value = is_array( $value ) ? (object) $value : $value;

			if ( ! isset( $value->field_key ) || ! isset( $value->label ) ) {
				continue;
			}

			if ( 'country' === $value->field_key || 'billing_country' === $value->field_key || 'shipping_country' === $value->field_key ) {
				if ( isset( $country_list[ $value->value ] ) ) {
					$value->value = $country_list[ $value->value ];
				}
			}

			if ( 'user_pass' === $value->field_key ) {
				continue;
			}

			if ( 'password' === $value->field_key ) {
				continue;
			}

			if ( is_array( $value->value ) ) {
				$value->value = implode( ',', $value->value );
			}

			if ( 'profile_picture' === $value->field_key ) {
				$file_path = '';
				if ( is_numeric( $value->value ) ) {
					$file_path = wp_get_attachment_url( $value->value );
					$filename_only = basename( get_attached_file( absint( $value->value ) ) ); // Just the file name.
				} else {
					$file_path = $value->value;
					$user_registration_profile_pic_attachment = attachment_url_to_postid( $value->value );
					$filename_only = basename( get_attached_file( absint( $user_registration_profile_pic_attachment ) ) ); // Just the file name.
				}
				$value->value = '<img src="' . $file_path . '" >';
			}

			if ( 'learndash_course' === $value->field_key ) {
				$course_titles = array();
				$course_ids = explode( ',', $value->value );

				foreach ( $course_ids as $course_id ) {
					array_push( $course_titles, get_post( $course_id )->post_title );
				}
				$value->value = implode( ', ', $course_titles );
			}

			$file_attachments = array();
			if ( 'file' === $value->field_key ) {
				$attachment_urls = explode( ',', $value->value );

				foreach ( $attachment_urls as $attachment_url ) {

					$attachment_id = is_numeric( $attachment_url ) ? $attachment_url : attachment_url_to_postid( $attachment_url );
					$filename  = basename( get_attached_file( $attachment_id ) ); // Just the file name.
					$file_url = wp_get_attachment_url( $attachment_id );

					if ( $file_url ) {
						array_push( $file_attachments, '<a href="' . $file_url . '" >"' . $filename . '"</a>' );
						continue;
					}
				}
				$value->value = implode( ', ', $file_attachments );
			}

			$last_item = array_key_last( $filtered_data ) === $key;

			// Show in multiple columns.
			if ( 'yes' === get_option( 'user_registration_pdf_multiple_column', 'no' ) ) {
				if ( 1 === $row_index ) {
					$html .= '<tr class="row">';
					$html .= '<td class="col"><b class="label">' . esc_html( $value->label ) . ':</b><br/>' . wp_kses_post( $value->value ) . '<br/></td>';
					$row_index++;

					if ( $last_item ) {
						$html .= '</tr>';
					}
					continue;

				} else {
					$row_index = 1;
					$html .= '<td class="col"><b class="label">' . esc_html( $value->label ) . ':</b><br/>' . wp_kses_post( $value->value ) . '<br/></td>';
					$html .= '</tr>';
				}
			} else {

				$html .= '<tr class="row">';
				$html .= '<td class="col"><b class="label">' . esc_html( $value->label ) . ':</b><br/>' . wp_kses_post( $value->value ) . '<br/></td>';
				$html .= '</tr>';
				$row_index++;
			}
		}

		return $html;
	}
}


if ( ! function_exists( 'urpdf_generate_pdf_file' ) ) {

	/**
	 * Generate pdf file for user.
	 *
	 * @param string $html HTML content.
	 */
	function urpdf_generate_pdf_file( $html ) {

		$paper_size  = get_option( 'user_registration_pdf_paper_size', 'A4' );
		$orientation = get_option( 'user_registration_pdf_orientation', 'portrait' );
		$fontname    = ur_add_pdf_fonts();
		$fontname    = apply_filters( 'user_registration_add_font', $fontname );
		$font_size   = get_option( 'user_registration_pdf_font_size', 12 );
		$font_size   = ( 0 !== absint( $font_size ) ) ? $font_size : 12;
		$rtl         = ur_string_to_bool( get_option( 'user_registration_pdf_rtl', 'no' ) );

		$tcpdf = new UR_DATA_PDF( $orientation, PDF_UNIT, $paper_size, true, 'UTF-8', false );

		$tcpdf->SetPrintHeader( true );
		$tcpdf->SetMargins( 0, 0, 0, false );
		$tcpdf->SetAutoPageBreak( true, PDF_MARGIN_BOTTOM );
		$tcpdf->addPage( '', $paper_size );
		$tcpdf->setFont( $fontname, '', ( 0 === absint( $font_size ) ) ? 12 : absint( $font_size ) );
		$tcpdf->setRtl( $rtl );
		$template = UR_PDF_Templates::generate_template_body( get_option( 'user_registration_pdf_template', '' ), $html );

		$tcpdf->writeHTML( $template, true, false, true, false, '' );
		return $tcpdf;
	}
}
