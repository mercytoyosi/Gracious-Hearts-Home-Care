<?php
/**
 * Plugin Name: User Registration PDF Form Submission
 * Plugin URI: https://wpeverest.com/wordpress-plugins/user-registration/pdf-form-submission
 * Description: Generate PDF for registered users.
 * Version: 1.1.3
 * Author: WPEverest
 * Author URI: https://wpeverest.com
 * Text Domain: user-registration-pdf-form-submission
 * Domain Path: /languages/
 * UR requires at least: 1.4.3
 * UR tested up to: 2.2.3
 *
 * Copyright: © 2017 WPEverest.
 * License: GNU General Public License v3.0
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

if ( ! class_exists( 'UR_PDF_Form_Submission' ) ) :

	/**
	 * Main UserRegistrationPdfFormSubmission Class.
	 *
	 * @class   UserRegistrationPdfFormSubmission
	 * @version 1.0.0
	*/
	final class UR_PDF_Form_Submission {

		/**
		 * Plugin version.
		 *
		 * @var string
		 */
		public $version = '1.121';

		/**
		 * Instance of this class.
		 *
		 * @var object
		 */
		protected static $_instance = null;

		/**
		 * Return an instance of this class.
		 *
		 * @return object A single instance of this class.
		 */
		public static function instance() {
			// If the single instance hasn't been set, set it now.
			if ( is_null( self::$_instance ) ) {
				self::$_instance = new self();
			}

			return self::$_instance;
		}

		/**
		 * Cloning is forbidden.
		 *
		 * @since 1.0
		 */
		public function __clone() {
			_doing_it_wrong( __FUNCTION__, __( 'Cheatin&#8217; huh?', 'user-registration-pdf-form-submission' ), '1.0' );
		}

		/**
		 * Unserializing instances of this class is forbidden.
		 *
		 * @since 1.0
		 */
		public function __wakeup() {
			_doing_it_wrong( __FUNCTION__, __( 'Cheatin&#8217; huh?', 'user-registration-pdf-form-submission' ), '1.0' );
		}

		/**
		 * UR PDF form submission Constructor.
		 */
		public function __construct() {
			$this->define_constants();
			$this->includes();
			$this->init_hooks();
		}

		/**
		 * Hook into actions and filters.
		 */
		private function init_hooks() {
			add_action( 'user_registration_loaded', array( $this, 'plugin_updater' ) );
		}

		/**
		 * Plugin Updater.
		 */
		public function plugin_updater() {
			if ( function_exists( 'ur_addon_updater' ) ) {
				ur_addon_updater( __FILE__, 3021, $this->version );
			}
		}

		/**
		 * Define UR_PDF Constants.
		 */
		private function define_constants() {
			$this->define( 'URPDF_DS', DIRECTORY_SEPARATOR );
			$this->define( 'URPDF_ABSPATH', dirname( __FILE__ ) . URPDF_DS );
			$this->define( 'URPDF_DIR', plugin_dir_path( __FILE__ ) );
			$this->define( 'URPDF_URL', plugin_dir_url( __FILE__ ) );
			$this->define( 'URPDF_ASSETS_URL', URPDF_URL . 'assets' );
		}

		/**
		 *
		 * @param string $name  Constant name.
		 * @param string $value Constant value.
		 */
		private function define( $name, $value ) {
			if ( ! defined( $name ) ) {
				define( $name, $value );
			}
		}

		/**
		 * Includes.
		 */
		public function includes() {
			include_once URPDF_ABSPATH . 'includes/function-ur-pdf-core.php';
			include_once URPDF_ABSPATH . 'includes/class-ur-pdf-frontend.php';
			include_once URPDF_ABSPATH . 'includes/class-ur-pdf-templates.php';

			require_once dirname( __FILE__ ) . '/vendor/autoload.php';
			include_once URPDF_ABSPATH . 'includes/class-ur-data-pdf.php';

			if ( is_admin() ) {
				include_once URPDF_ABSPATH . 'includes/admin/class-ur-pdf-admin.php';
			}
		}

	}

endif;

/**
 * Main instance of UR_PDF_Form_Submission.
 *
 * Returns the main instance of URPDF to prevent the need to use globals.
 *
 * @since  1.0.0
 * @return UserRegistrationFileUpload
 */
function URPDF() {
	return UR_PDF_Form_Submission::instance();
}

// Global for backwards compatibility.
$GLOBALS['UR_PDF_Form_Submission'] = URPDF();
