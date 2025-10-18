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
 * UR_PDF_Submission_Admin Class.
 */
class UR_PDF_Submission_Admin {

	/**
	 * Constructor.
	 */
	public function __construct() {
		urpdf_check_plugin_compatibility();

		$message = urpdf_is_compatible();
		if ( 'YES' !== $message ) {
			return;
		}

		add_filter( 'user_registration_get_settings_pages', array( $this, 'add_pdf_setting' ), 10, 1 );
		add_action( 'load-users.php', array( $this, 'get_user_data' ) );
		add_filter( 'user_registration_get_form_settings', array( $this, 'urpdf_admin_pdf_setting' ), 10, 1 );
		add_filter( 'user_row_actions', array( $this, 'create_export_link' ), 10, 2 );
	}

	/**
	 * Add pdf settings to User Regsitration Settings page.
	 *
	 * @param array $settings Get list of pdf form submission settings.
	 *
	 * @return array $settings
	 */
	public function add_pdf_setting( $settings ) {
		if ( class_exists( 'UR_Settings_Page' ) ) {

			$settings[] = include 'settings/class-urpdf-setting.php';
		}
		return $settings;
	}

	/**
	 * Enable/Disable PDF submission settings
	 *
	 * @param  array $setting Get list of pdf form submission settings.
	 * @return array $setting
	 */
	public function urpdf_admin_pdf_setting( $setting ) {

		$form_id     = isset( $_GET['edit-registration'] ) ? absint( $_GET['edit-registration'] ) : 0;
		$pdf_setting = array(
			array(
				'type'              => 'checkbox',
				'label'             => __( 'Enable PDF submission to Admin', 'user-registration-pdf-form-submission' ),
				'description'       => '',
				'required'          => false,
				'id'                => 'user_registration_pdf_submission_to_admin',
				'class'             => array( 'ur-enhanced-select' ),
				'input_class'       => array(),
				'custom_attributes' => array(),
				'default'           => ur_get_single_post_meta( $form_id, 'user_registration_pdf_submission_to_admin', 'no' ),
				'tip'               => __( 'Whether to attach a PDF containing the form data with the admin email.', 'user-registration-pdf-form-submission' ),
			),
			array(
				'type'              => 'checkbox',
				'label'             => __( 'Enable PDF submission to User', 'user-registration-pdf-form-submission' ),
				'description'       => '',
				'required'          => false,
				'id'                => 'user_registration_pdf_submission_to_user',
				'class'             => array( 'ur-enhanced-select' ),
				'input_class'       => array(),
				'custom_attributes' => array(),
				'default'           => ur_get_single_post_meta( $form_id, 'user_registration_pdf_submission_to_user', 'no' ),
				'tip'               => __( 'Whether to attach a PDF containing the form data with the user email.', 'user-registration-pdf-form-submission' ),
			),
		);

		$setting['setting_data'] = array_merge( $setting['setting_data'], $pdf_setting );
		return $setting;
	}

	/**
	 * Create quick link Export PDF.
	 *
	 * @param array  $actions Get list of previous quick links.
	 * @param object $user Gets current user data.
	 *
	 * @return array
	 */
	public function create_export_link( $actions, $user ) {
		if ( ! current_user_can( 'promote_users' ) ) {
			return $actions;
		}

		$export_link    = add_query_arg(
			array(
				'action' => 'export_to_pdf',
				'user'   => $user->ID,
			)
		);
		$export_action  = '<a  href="' . esc_url( $export_link ) . '">' . _x( 'Export PDF', 'The action on users list page', 'user-registration-pdf-form-submission' ) . '</a>';
		$actions['PDF'] = $export_action;
		return $actions;
	}

	/**
	 * Generate and exports PDF file from users tab
	 *
	 * @return void
	 */
	public function get_user_data() {

		if ( ( isset( $_GET['action'] ) && 'export_to_pdf' === $_GET['action'] ) ) {
			$country        = new UR_Form_Field_Country();
			$country_list   = $country->get_country();
			$data_to_export = array();
			$user_id        = isset( $_GET['user'] ) ? absint( $_GET['user'] ) : 0;
			$url            = home_url();
			$user           = get_user_by( 'ID', $user_id );

			if ( ! $user ) {
				return;
			}
			$form_id   = get_user_meta( $user_id, 'ur_form_id', true );
			$form_data = get_post( $form_id );
			$html      = '';

			if ( empty( $form_id ) ) {
				$html .= "<div class ='header'>";    /*header div starts*/
				$html .= "<div class ='form-name'>";
				$html .= '<h3>' . get_bloginfo() . '</h3>';
				$html .= '</div>';   /*end of header content*/
				$html .= '</div>';  /*end of header div*/
				$html .= '<table>
								<tbody>
									<tr class="row">
										<td class="col"><b class="label">' . esc_html( 'User ID', 'user-registration-pdf-form-submission' ) . ':</b><br/>' . esc_html( $user->data->ID ) . '<br/></td>
									</tr>
									<tr class="row">
										<td class="col"><b class="label">' . esc_html( 'User Nicename', 'user-registration-pdf-form-submission' ) . ':</b><br/>' . esc_html( $user->data->user_nicename ) . '<br/></td>
									</tr>
									<tr class="row">
										<td class="col"><b class="label">' . esc_html( 'User Login', 'user-registration-pdf-form-submission' ) . ':</b><br/>' . esc_html( $user->data->user_login ) . '<br/></td>
									</tr>
									<tr class="row">
										<td class="col"><b class="label">' . esc_html( 'User Email', 'user-registration-pdf-form-submission' ) . ':</b><br/>' . esc_html( $user->data->user_email ) . '<br/></td>
									</tr>
									<tr class="row">
										<td class="col"><b class="label">' . esc_html( 'User URL', 'user-registration-pdf-form-submission' ) . ':</b><br/>' . esc_html( $user->data->user_url ) . '<br/></td>
									</tr>
									<tr class="row">
										<td class="col"><b class="label">' . esc_html( 'User Role', 'user-registration-pdf-form-submission' ) . ':</b><br/>' . implode( ',', $user->roles ) . '<br/></td>
									</tr>
								</tbody>
							</table>';
			} else {

				$content_post   = get_post( $form_id );
				$post_content   = isset( $content_post->post_content ) ? json_decode( $content_post->post_content ) : array();

				$show_header_in_attachment_pdf_file = get_option( 'user_registration_show_pdf_header_in_pdf', '1' );
				$html                               = '<table class="user-registration-pdf"><tr><td>';

				if ( '1' === $show_header_in_attachment_pdf_file ) {
					$header_details = (array) get_option( 'user_registration_pdf_submission_header_details', array( 'form-name', 'site-title', 'url' ) );

					if ( in_array( 'form-name', array_values( $header_details ), true ) ) {
						$html .= '<table class="title"><tr><td><h2>' . esc_html( $content_post->post_title ) . '</h2></td></tr></table>';
					}
				}

				$label_name_key = array();
				$i              = 0;
				foreach ( $post_content as $post_content_row ) {
					foreach ( $post_content_row as $post_content_grid ) {
						foreach ( $post_content_grid as $key => $fields ) {
							$label                              = isset( $fields->general_setting->label ) ? $fields->general_setting->label : '';
							$field_name                         = isset( $fields->general_setting->field_name ) ? $fields->general_setting->field_name : '';
							$field_key                          = isset( $fields->field_key ) ? $fields->field_key : '';
							$label_name_key[ $i ]['field_key']  = $field_key;
							$label_name_key[ $i ]['field_name'] = $field_name;
							$label_name_key[ $i ]['label']      = $label;
							$i++;
						}
					}
				}
				global $wpdb;
				$user_extra_information = array();
				$user_registration_meta = $wpdb->get_results( "SELECT meta_key, meta_value FROM $wpdb->prefix" . 'usermeta WHERE user_id = ' . $user->ID . " AND meta_key LIKE 'user_registration%'" );

				foreach ( $user_registration_meta as $meta ) {
					$meta->meta_key = str_replace( 'user_registration_', '', $meta->meta_key );
					foreach ( $label_name_key as $data ) {

						if ( 'password' === $data['field_key'] ) {
							continue;
						}

						if ( $data['field_key'] === 'country' && $meta->meta_key == $data['field_name'] ) {
							if ( isset( $country_list[ $meta->meta_value ] ) ) {
								$meta->meta_value = $country_list[ $meta->meta_value ];
							}

							$user_extra_information[ $data['label'] ] = $meta->meta_value;
						}
					}
				}
				$html .= '<h3>' . esc_html__( 'User Account Details', 'user-registration-pdf-form-submission' ) . '</h3>';
				$html .= '<div></div><table cellspadding="2"><tbody>';

				if ( empty( $form_id ) ) {
					$html .= $this->get_user_default_data( $user );
				}

				$user_default            = (array) $user->data;
				$user_default_data_value = array();
				$hide_empty_fields       = get_option( 'user_registration_pdf_hide_empty_fields' );
				foreach ( $label_name_key as $key => $label ) {

					if ( isset( $user_default[ $label['field_name'] ] ) ) {
						if ( 'user_pass' === $label['field_name'] ) {
							continue;
						}
						$user_general_field_data[$label['field_name']][ 'field_key' ] = $label['field_key'];
						$user_general_field_data[$label['field_name']][ 'label' ] =isset( $label['label'] ) ?  $label['label'] : '' ;
						$user_general_field_data[$label['field_key']][ 'value' ] = $user_default[$label['field_key']];
					}
				}

				$default_user_meta_data     = ur_get_registered_user_meta_fields();
				$user_default_general_value = $this->default_user_meta_value( $user );
				$default_general_details    = $user_default_general_value['default'];
				foreach ( $default_general_details as  $value ) {
					foreach ( $label_name_key as $label ) {

						if ( $value == $label['field_key'] ) {
							$user_general_field_data[$label['field_name']][ 'field_key' ] = $label['field_key'];
							$user_general_field_data[$label['field_key']][ 'label' ] = isset( $label['label'] ) ?  $label['label'] : '';
							$user_general_field_data[$label['field_key']][ 'value' ] = get_user_meta( $user->ID, $value, true );
						}
					}
				}
				$user_extra_row = ur_get_user_extra_fields( $user->data->ID );
				$user_extra_field_data = array();
				$field_label = ur_get_meta_key_label( $form_id );

				foreach ( $user_extra_row as $user_extra_data_key => $user_extra_data ) {

					$field_data = ur_get_field_data_by_field_name( $form_id, $user_extra_data_key );
					$user_extra_field_data[$user_extra_data_key]['field_key'] = isset( $field_data['field_key'] ) ? $field_data['field_key'] : '';
					$user_extra_field_data[$user_extra_data_key][ 'label' ] = isset( $field_label[ $user_extra_data_key ] ) ? $field_label[ $user_extra_data_key ] : '';
					$user_extra_field_data[$user_extra_data_key][ 'value' ] = $user_extra_data;
				}
				// Replace Country code with Country Name.
				foreach ( $user_extra_field_data as $key => $arr ) {
					if ( 'country' === $arr['field_key'] ) {
						if ( isset( $country_list[ $arr['value'] ] ) ) {
							$user_extra_field_data[ $key ]['value'] = $country_list[ $arr['value'] ];
						}
					}
				}

				$user_general_field_data = array_merge( $user_general_field_data, $user_extra_field_data );
				$html .= '<div></div><table cellspadding="2"><tbody>';
				$html = urpdf_generate_pdf_body( $html, $user_general_field_data );
				$html .= '</tbody></table>';
			}
			$html .= '</tbody></table></td></tr></table>';
			$file_name = str_replace( '.', '_', $user->user_login );

			$tcpdf = urpdf_generate_pdf_file( $html );
			$tcpdf->output( $file_name . '.pdf', 'D' );
		}
	}

	/**
	 * Default user meta fields of user.
	 *
	 * @param array $user User details.
	 * @return user_meta_value
	 */
	public function default_user_meta( $user ) {
		$default_user_meta = ur_get_user_field_only();
		$user_meta_value   = array();
		foreach ( $default_user_meta as $user_meta ) {
			$user_meta_value[ $user_meta ] = get_user_meta( $user->ID, $user_meta, true );
		}
		return $user_meta_value;
	}

	/**
	 * Default user.
	 *
	 * @param array $user Default user details.
	 * @return array all_meta
	 */
	public function default_user_meta_value( $user ) {
		$default_user_meta_data  = ur_get_registered_user_meta_fields();
		$user_default_meta_value = array();
		$billing                 = array();
		$shipping                = array();
		$all_meta                = array();
		foreach ( $default_user_meta_data as $value ) {

			if ( array_key_exists( $value, $this->user_woocommerce_billing_field_data() ) ) {
				$billing[] = $value;
			} elseif ( array_key_exists( $value, $this->user_woocommerce_shiping_field_data() ) ) {
				$shipping[] = $value;
			} elseif ( in_array( $value, array( 'nickname', 'first_name', 'last_name', 'description' ) ) ) {
				$user_default_meta_value[] = $value;
			}
		}
		$all_meta['billing_address']  = $billing;
		$all_meta['shipping_address'] = $shipping;
		$all_meta['default']          = $user_default_meta_value;
		return $all_meta;
	}

	/**
	 * Get user default data if option is set to yes.
	 *
	 * @param  array $user User details.
	 * @return html
	 */
	public function get_user_default_data( $user ) {
		$print_user_default_data = get_option( 'user_registration_pdf_print_user_default_fields' );
		$status                  = $user->data->user_status;
		switch ( $status ) {
			case 1:
			case '';
				$status = esc_html__( 'Approved', 'user-registration-pdf-form-submission' );
				break;
			case 0:
				$status = esc_html__( 'Pending', 'user-registration-pdf-form-submission' );
				break;
			case -1:
				$status = esc_html__( 'Denied', 'user-registration-pdf-form-submission' );
				break;
		}
		if ( 'yes' === $print_user_default_data ) {
			$user_default_data = '<div class="user-info">
										<p>' . esc_html__( 'User ID', 'user-registration-pdf-form-submission' ) . ': ' . esc_html( $user->data->ID ) . '</p>
										<p>' . esc_html__( 'User Role', 'user-registration-pdf-form-submission' ) . ': ' . esc_html( implode( ',', $user->roles ) ) . '</p>
										<p>' . esc_html__( 'User Status', 'user-registration-pdf-form-submission' ) . ': ' . esc_html( $status ) . '</p>
										<p>' . esc_html__( 'User Registration Date', 'user-registration-pdf-form-submission' ) . ': ' . esc_html( $user->data->user_registered ) . '</p>
									</div>';
			return $user_default_data;
		}
	}

	/**
	 * WooCommerce Billing Fields Details.
	 *
	 * @return array[] user_wocommerce_billing_field_data
	 */
	public function user_woocommerce_billing_field_data() {
		$user_wocommerce_billing_field_data = array(
			'billing_country'    => esc_html__( 'Billing Country', 'user-registration-pdf-form-submission' ),
			'billing_first_name' => esc_html__( 'Billing First Name', 'user-registration-pdf-form-submission' ),
			'billing_last_name'  => esc_html__( 'Billing Last Name', 'user-registration-pdf-form-submission' ),
			'billing_company'    => esc_html__( 'Billing Company', 'user-registration-pdf-form-submission' ),
			'billing_address_1'  => esc_html__( 'Billing Address 1', 'user-registration-pdf-form-submission' ),
			'billing_address_2'  => esc_html__( 'Billing Address 2', 'user-registration-pdf-form-submission' ),
			'billing_city'       => esc_html__( 'Billing City', 'user-registration-pdf-form-submission' ),
			'billing_state'      => esc_html__( 'Billing State', 'user-registration-pdf-form-submission' ),
			'billing_postcode'   => esc_html__( 'Billing Post Code', 'user-registration-pdf-form-submission' ),
			'billing_email'      => esc_html__( 'Billing Email', 'user-registration-pdf-form-submission' ),
			'billing_phone'      => esc_html__( 'Billing Phone', 'user-registration-pdf-form-submission' ),
		);

		return $user_wocommerce_billing_field_data;
	}

	/**
	 * WooCommerce Shippling Fields Details.
	 *
	 * @return array[] user_woocommerce_shiping_field_data
	 */
	public function user_woocommerce_shiping_field_data() {
		$user_woocommerce_shiping_field_data = array(
			'shipping_country'    => esc_html__( 'Shipping Country', 'user-registration-pdf-form-submission' ),
			'shipping_first_name' => esc_html__( 'Shipping First Name', 'user-registration-pdf-form-submission' ),
			'shipping_last_name'  => esc_html__( 'Shipping Last Name', 'user-registration-pdf-form-submission' ),
			'shipping_company'    => esc_html__( 'Shipping Company', 'user-registration-pdf-form-submission' ),
			'shipping_address_1'  => esc_html__( 'Shipping Address 1', 'user-registration-pdf-form-submission' ),
			'shipping_address_2'  => esc_html__( 'Shipping Address 2', 'user-registration-pdf-form-submission' ),
			'shipping_city'       => esc_html__( 'Shipping City', 'user-registration-pdf-form-submission' ),
			'shipping_state'      => esc_html__( 'Shipping State', 'user-registration-pdf-form-submission' ),
			'shipping_postcode'   => esc_html__( 'Shipping Postcode', 'user-registration-pdf-form-submission' ),
		);
		return $user_woocommerce_shiping_field_data;
	}
}
new UR_PDF_Submission_Admin();
