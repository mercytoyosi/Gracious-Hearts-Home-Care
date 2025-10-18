<?php
/**
 * PDF submission classes
 * Generate pdf and attach pdf on email.
 *
 * @package  UserRegistrationPdfFormSubmission/Classes
 * @version   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'URPDF_Setting' ) ) :

	/**
	 * UR PDF Setting.
	 */
	class URPDF_Setting extends UR_Settings_Page {
		/**
		 * Constructor.
		 */
		public function __construct() {

			$this->id    = 'pdf_submission';
			$this->label = esc_html__( 'PDF Submission', 'user-registration-pdf-form-submission' );
			add_filter( 'user_registration_settings_tabs_array', array( $this, 'add_settings_page' ), 20 );
			add_action( 'user_registration_settings_' . $this->id, array( $this, 'output' ) );
			add_action( 'user_registration_settings_save_' . $this->id, array( $this, 'save' ) );
		}

		/**
		 * Set settings for pdf form submission.
		 */
		public function get_settings() {
			$settings = array(
				'title' => __( 'PDF Submission', 'user-registration-pdf-form-submission' ),
				'sections' => array(
					'user_registration_pdf_submission_setting_title' => array(
						'title' => esc_html__( 'General', 'user-registration-pdf-form-submission' ),
						'type'  => 'card',
						'desc'  => '',
						'settings' => array(
							array(
								'title'   => esc_html__( 'PDF Template', 'user-registration-pdf-form-submission' ),
								'type'    => 'radio-image',
								'id'      => 'user_registration_pdf_template',
								'desc'    => esc_html__( 'Determine which format of pdf to send. Left Header Template is default.', '' ),
								'default' => 'default',
								'options' => array(
									'default' => array(
										'name'  => esc_html__( 'Left Header', 'user-registration-pdf-form-submission' ),
										'image' => esc_url( URPDF_ASSETS_URL . '/images/left.png' ),
									),
									'center'  => array(
										'name'  => esc_html__( 'Center Header', 'user-registration-pdf-form-submission' ),
										'image' => esc_url( URPDF_ASSETS_URL . '/images/center.png' ),
									),
									'right'   => array(
										'name'  => esc_html__( 'Right Header', 'user-registration-pdf-form-submission' ),
										'image' => esc_url( URPDF_ASSETS_URL . '/images/right.png' ),
									),
								),
								'desc_tip' => true,
							),
							array(
								'title'    => __( 'Header Logo', 'user-registration-pdf-form-submission' ),
								'desc'     => __( 'Set the logo in header when generating PDFs.', 'user-registration-pdf-form-submission' ),
								'id'       => 'user_registration_pdf_logo_image',
								'type'     => 'image',
								'desc_tip' => true,
							),
							array(
								'title'    => esc_html__( 'Header Details', 'user-registration-pdf-form-submission' ),
								'desc'     => 'Choose header details for PDF Template',
								'id'       => 'user_registration_pdf_setting_header',
								'default'  => array( 'form-name', 'site-title', 'url' ),
								'type'     => 'multiselect',
								'class'    => 'ur-enhanced-select',
								'css'      => 'min-width: 350px;',
								'desc_tip' => true,
								'options'  => array(
									'form-name'  => __( 'Form Name', 'user-registration-pdf-form-submission' ),
									'site-title' => __( 'Site Title', 'user-registration-pdf-form-submission' ),
									'url'        => __( 'Site URL', 'user-registration-pdf-form-submission' ),
									'logo'       => __( 'Header Logo', 'user-registration-pdf-form-submission' ),
								),
							),
							array(
								'title'    => __( 'Custom Header Text', 'user-registration-pdf-form-submission' ),
								'desc'     => __( 'Set your own custom header text in PDFs', 'user-registration-pdf-form-submission' ),
								'id'       => 'user_registration_pdf_custom_header_text',
								'type'     => 'textarea',
								'css'      => 'min-width: 350px;',
								'desc_tip' => true,
							),
							array(
								'title'    => __( 'Paper Size', 'user-registration-pdf-form-submission' ),
								'desc'     => __( 'Set the default paper size used when generating PDFs.', 'user-registration-pdf-form-submission' ),
								'id'       => 'user_registration_pdf_paper_size',
								'type'     => 'select',
								'css'      => 'min-width: 350px;',
								'desc_tip' => true,
								'options'  => apply_filters(
									'user_registration_get_paper_size',
									array(
										'A4'        => esc_html__( 'A4 (210 x 297mm)', 'user-registration-pdf-form-submission' ),
										'LETTER'    => esc_html__( 'Letter (8.5 x 11in)', 'user-registration-pdf-form-submission' ),
										'LEGAL'     => esc_html__( 'Legal (8.5 x 14in)', 'user-registration-pdf-form-submission' ),
										'LEDGER'    => esc_html__( 'Ledger / Tabloid (11 x 17in)', 'user-registration-pdf-form-submission' ),
										'EXECUTIVE' => esc_html__( 'Executive (7 x 10in)', 'user-registration-pdf-form-submission' ),
									)
								),
							),
							array(
								'title'    => __( 'Orientation', 'user-registration-pdf-form-submission' ),
								'desc'     => __( 'Set the default orientation when generating PDFs.', 'user-registration-pdf-form-submission' ),
								'id'       => 'user_registration_pdf_orientation',
								'type'     => 'radio',
								'default'  => 'portrait',
								'desc_tip' => true,
								'options'  => array(
									'portrait'  => esc_html__( 'Portrait', 'user-registration-pdf-form-submission' ),
									'landscape' => esc_html__( 'Landscape', 'user-registration-pdf-form-submission' ),
								),
							),
							array(
								'title'    => __( 'Font', 'user-registration-pdf-form-submission' ),
								'desc'     => __( 'Set the default font used when generating PDFs.', 'user-registration-pdf-form-submission' ),
								'id'       => 'user_registration_pdf_font',
								'type'     => 'select',
								'css'      => 'min-width: 350px;',
								'desc_tip' => true,
								'options'  => apply_filters(
									'user_registration_get_font',
									array(
										'dejavusanscondensed'  => 'Dejavu Sans Condensed',
										'dejavusans'           => 'Dejavu Sans',
										'dejavuserifcondensed' => 'Dejavu Serif Condensed',
										'dejavuserif'          => 'Dejavu Serif',
										'dejavusansmono'       => 'Dejavu Sans Mono',
										'freesans'             => 'Free Sans',
										'freeserif'            => 'Free Serif',
										'freemono'             => 'Free Mono',
										'helvetica'            => 'Helvetica',
									)
								),
							),
							array(
								'title'    => __( 'Font Size (Pt)', 'user-registration-pdf-form-submission' ),
								'desc'     => __( 'Set the default font size used when generating PDFs.', 'user-registration-pdf-form-submission' ),
								'id'       => 'user_registration_pdf_font_size',
								'type'     => 'number',
								'default'  => 12,
								'css'      => 'min-width: 350px;',
								'desc_tip' => true,
							),
							array(
								'title'    => __( 'Font Color', 'user-registration-pdf-form-submission' ),
								'desc'     => __( 'Set the default font color used when generating PDFs.', 'user-registration-pdf-form-submission' ),
								'id'       => 'user_registration_pdf_font_color',
								'type'     => 'color',
								'default'  => '#000000',
								'css'      => 'min-width: 350px;',
								'desc_tip' => true,
							),
							array(
								'title'    => __( 'Background Color', 'user-registration-pdf-form-submission' ),
								'desc'     => __( 'Set the default background color used when generating PDFs.', 'user-registration-pdf-form-submission' ),
								'id'       => 'user_registration_pdf_background_color',
								'type'     => 'color',
								'default'  => '#ffffff',
								'css'      => 'min-width: 350px;',
								'desc_tip' => true,
							),
							array(
								'title'    => __( 'Header Font Color', 'user-registration-pdf-form-submission' ),
								'desc'     => __( 'Set the default font color for header used when generating PDFs.', 'user-registration-pdf-form-submission' ),
								'id'       => 'user_registration_pdf_header_font_color',
								'type'     => 'color',
								'default'  => '#000000',
								'css'      => 'min-width: 350px;',
								'desc_tip' => true,
							),
							array(
								'title'    => __( 'Header Background Color', 'user-registration-pdf-form-submission' ),
								'desc'     => __( 'Set the default background color for header used when generating PDFs.', 'user-registration-pdf-form-submission' ),
								'id'       => 'user_registration_pdf_header_background_color',
								'type'     => 'color',
								'default'  => '#ffffff',
								'css'      => 'min-width: 350px;',
								'desc_tip' => true,
							),
							array(
								'title'    => __( 'Enable Multi Column PDF', 'user-registration-pdf-form-submission' ),
								'desc'     => __( 'Two column pdf is generated from the two column form.', 'user-registration-pdf-form-submission' ),
								'id'       => 'user_registration_pdf_multiple_column',
								'type'     => 'toggle',
								'default'  => 'no',
								'desc_tip' => true,
							),
							array(
								'title'    => __( 'Reverse Text (RTL)', 'user-registration-pdf-form-submission' ),
								'desc'     => __( 'Script like Arabic and Hebrew are written right to left.', 'user-registration-pdf-form-submission' ),
								'id'       => 'user_registration_pdf_rtl',
								'type'     => 'toggle',
								'default'  => 'no',
								'desc_tip' => true,
							),
							array(
								'title'    => esc_html__( 'Print User Default Fields', 'user-registration-pdf-form-submission' ),
								'desc'     => 'Display User Default Fields on PDF generated to Admin',
								'id'       => 'user_registration_pdf_print_user_default_fields',
								'default'  => 'no',
								'type'     => 'toggle',
								'desc_tip' => true,
							),
							array(
								'title'    => esc_html__( 'Hide Empty Fields', 'user-registration-pdf-form-submission' ),
								'desc'     => 'Hide empty fields from PDF',
								'id'       => 'user_registration_pdf_hide_empty_fields',
								'default'  => 'no',
								'type'     => 'toggle',
								'autoload' => false,
								'desc_tip' => true,
							),
						),
					),
				),
			);

			return $settings;
		}

		/**
		 * Outputs Extras Page
		 *
		 * @return void
		 */
		public function output() {

			global $current_section;

			$settings = $this->get_settings( $current_section );

			UR_Admin_Settings::output_fields( $settings );

		}

		/**
		 * Save settings
		 */
		public function save() {

			global $current_section;
			$settings = $this->get_settings( $current_section );

			UR_Admin_Settings::save_fields( $settings );

		}
	}

endif;

return new URPDF_Setting();
