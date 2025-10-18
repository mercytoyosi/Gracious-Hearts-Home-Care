<?php
/**
 * PDF submission class
 *
 * Generate pdf and attach pdf on email.
 *
 * @package  UserRegistrationPdfFormSubmission/Classes
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * UR_PDF_Submission_Frontend Class.
 */
class UR_PDF_Submission_Frontend {

	/**
	 * UR PDF form submission Constructor.
	 */
	public function __construct() {
		urpdf_check_plugin_compatibility();

		$message = urpdf_is_compatible();
		if ( 'YES' !== $message ) {
			return;
		}
		add_filter( 'user_registration_email_attachment', array( $this, 'pdf_attachment_data' ), 10, 4 );
	}

	/**
	 * PDF file Email attachement
	 *
	 * @param  array $attachment Uploaded file details.
	 * @param  array $form_data Valid form data submitted.
	 * @param  int   $form_id Form ID of form through which the user is registered.
	 * @param  int   $user_id User ID of the user.
	 * @return array $attachement
	 */
	public function pdf_attachment_data( $attachment, $form_data, $form_id, $user_id ) {

		$country                        = new UR_Form_Field_Country();
		$country_list                   = $country->get_country();
		$content_post                   = get_post( $form_id );
		$post_meta                      = get_post_meta( $form_id );
		$enable_pdf_setting_to_user     = $post_meta['user_registration_pdf_submission_to_user'][0];
		$enable_pdf_setting_to_admin    = $post_meta['user_registration_pdf_submission_to_admin'][0];
		$filtered_data['billing_info']  = array();
		$filtered_data['general_info']  = array();
		$filtered_data['shipping_info'] = array();
		$hide_empty_fields       = get_option( 'user_registration_pdf_hide_empty_fields' );

		foreach ( $form_data as $key => $value ) {

			$value = is_array( $value ) ? (object) $value : $value;

			// Hide empty fields.
			if ( 'yes' === $hide_empty_fields && ( empty( $value->value ) || '' === $value->value ) ) {
				continue;
			}

			if ( in_array( $key, urpdf_get_woocommerce_billing_fields(), true ) ) {
					$filtered_data['billing_info'][ $key ] = $value;
					$filtered_data['billing_info'][ $key ]->field_key = isset( $value->extra_params['field_key'] ) ? $value->extra_params['field_key'] : '';
			} elseif ( in_array( $key, urpdf_get_woocommerce_shipping_fields(), true ) ) {
					$filtered_data['shipping_info'][ $key ] = $value;
					$filtered_data['shipping_info'][ $key ]->field_key = isset( $value->extra_params['field_key'] ) ? $value->extra_params['field_key'] : '';
			} else {
				if ( 'Country' === $value->label && isset( $country_list[ $value->value ] ) ) {
					$value->value = $country_list[ $value->value ];
				}
				$filtered_data['general_info'][ $key ] = $value;
				$filtered_data['general_info'][ $key ]->field_key = isset( $value->extra_params['field_key'] ) ? $value->extra_params['field_key'] : '';
			}
		}

		$show_header_in_attachment_pdf_file = get_option( 'user_registration_show_pdf_header_in_pdf', '1' );
		$html                               = '<table class="user-registration-pdf"><tr><td>';

		if ( '1' === $show_header_in_attachment_pdf_file ) {
			$header_details = (array) get_option( 'user_registration_pdf_submission_header_details', array( 'form-name', 'site-title', 'url' ) );

			if ( in_array( 'form-name', array_values( $header_details ), true ) ) {
				$html .= '<table class="title"><tr><td><h2>' . esc_html( $content_post->post_title ) . '</h2></td></tr></table>';
			}
		}
		/**
		 * User Details
		 */
		$html .= '<h3>' . __( 'User Details', 'user-registration-pdf-form-submission' ) . '</h3>';
		$html .= '<div></div><table cellspadding="2"><tbody>';
		$html = urpdf_generate_pdf_body( $html, $filtered_data['general_info'] );
		$html .= '</tbody></table>';

		/**
		 * Billing Details
		 */
		if ( ! empty( $filtered_data['billing_info'] ) ) {
			$html .= '<div style="page-break-before:always"></div>'; // page break.
			$html .= '<h3>' . __( 'Billing Details', 'user-registration-pdf-form-submission' ) . '</h3>';
			$html .= '<table><tbody>';
			$html .= '<div></div><table cellspadding="2"><tbody>';
			$html  = urpdf_generate_pdf_body( $html, $filtered_data['billing_info'] );
			$html .= '</tbody></table>';
		}

		/**
		* Shipping Details
		*/
		if ( ! empty( $filtered_data['shipping_info'] ) ) {
			$html .= '<div style="page-break-before:always"></div>'; // page break.
			$html .= '<h3>' . __( 'Shipping Details', 'user-registration-pdf-form-submission' ) . '</h3>';
			$html .= '<div></div><table cellspadding="2"><tbody>';
			$html  = urpdf_generate_pdf_body( $html, $filtered_data['shipping_info'] );
			$html .= '</tbody></table>';
		}
		$html .= '</td></tr></table>';

		$path   = WP_CONTENT_DIR . '/uploads/user-registraton-pdf/';

		if ( ! is_dir( $path ) ) {
			mkdir( $path, 0777, true );
		}

		// get user name as file name.
		$user_name = get_user_by( 'ID', $user_id );
		$file_name = str_replace( '.', '_', $user_name->user_login );

		$tcpdf = urpdf_generate_pdf_file( $html );
		$output = $tcpdf->output( $file_name . '.pdf', 'S' );

		file_put_contents( $path . '/' . $file_name . '.pdf', $output );
		$new_attachment = array();

		if ( 'yes' === $enable_pdf_setting_to_user || '1' === $enable_pdf_setting_to_user ) {
			$new_attachment['user'] = $path . '/' . $file_name . '.pdf';
		}

		if ( 'yes' === $enable_pdf_setting_to_admin || '1' === $enable_pdf_setting_to_admin ) {
			$new_attachment['admin'] = $path . '/' . $file_name . '.pdf';
		}
		return $new_attachment;
	}
}
new UR_PDF_Submission_Frontend();
