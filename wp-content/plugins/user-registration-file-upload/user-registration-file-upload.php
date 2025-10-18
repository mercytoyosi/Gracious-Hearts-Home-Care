<?php
/**
 * Plugin Name: User Registration File Upload
 * Plugin URI: https://wpuserregistration.com/features/file-uploads
 * Description: File upload addon for user registration plugin.
 * Version: 1.3.17
 * Author: WPEverest
 * Author URI: https://wpuserregistration.com
 * Text Domain: user-registration-file-upload
 * Domain Path: /languages/
 * UR Pro requires at least: 4.0.0
 * UR Pro tested up to: 5.3.0
 *
 * Copyright: © 2017 WPEverest.
 * License: GNU General Public License v3.0
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! class_exists( 'UserRegistrationFileUpload' ) ) :

	/**
	 * Main UserRegistrationFileUpload Class.
	 *
	 * @class   UserRegistrationFileUpload
	 * @version 1.0.0
	 */
	final class UserRegistrationFileUpload {

		/**
		 * Plugin version.
		 *
		 * @var string
		 */
		public $version = '1.3.17';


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
			_doing_it_wrong( __FUNCTION__, __( 'Cheatin&#8217; huh?', 'user-registration-file-upload' ), '1.0' );
		}

		/**
		 * Unserializing instances of this class is forbidden.
		 *
		 * @since 1.0
		 */
		public function __wakeup() {
			_doing_it_wrong( __FUNCTION__, __( 'Cheatin&#8217; huh?', 'user-registration-file-upload' ), '1.0' );
		}

		/**
		 * FlashToolkit Constructor.
		 */
		public function __construct() {
			$this->define_constants();
			$this->includes();
			$this->init_hooks();

			do_action( 'user_registration_file_upload_loaded' );
		}

		/**
		 * Hook into actions and filters.
		 */
		private function init_hooks() {
			register_activation_hook( __FILE__, array( 'URFU_Install', 'install' ) );
			add_action( 'admin_init', array( $this, 'plugin_updater' ) );
			add_action( 'init', array( $this, 'init' ), 0 );
		}

		/**
		 * Plugin Updater.
		 */
		public function plugin_updater() {
			global $pagenow;
			if ( 'update-core.php' === $pagenow && ( isset( $_GET['force-check'] ) ) && ( '1' === $_GET['force-check'] ) ) {
				delete_transient( 'user_registration_pro_get_latest_version_update' );
			}

			if ( function_exists( 'ur_addon_updater' ) ) {
				if ( is_plugin_active( 'user-registration-pro/user-registration.php' ) ) {

					if ( version_compare( UR()->version, '4.1.4', '=' ) ) {
						$addon_update = get_transient( 'user_registration_pro_get_latest_version_update' );

						if ( false === $addon_update ) {
							delete_site_transient( 'update_plugins' );
							ur_addon_updater( UR_PLUGIN_FILE, 167196, UR()->version );
							set_transient( 'user_registration_pro_get_latest_version_update', true, 12 * HOUR_IN_SECONDS );
						}
					}
				}
			}
		}

		/**
		 * Define FT Constants.
		 */
		private function define_constants() {
			$this->define( 'URFU_DS', DIRECTORY_SEPARATOR );
			$this->define( 'URFU_PLUGIN_FILE', __FILE__ );
			$this->define( 'URFU_ABSPATH', __DIR__ . URFU_DS );
			$this->define( 'URFU_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
			$this->define( 'URFU_PLUGIN_ASSETS', plugin_dir_url( __FILE__ ) . 'assets' );
			$this->define( 'URFU_VERSION', $this->version );

			$upload_dir = apply_filters( 'user_registration_upload_dir', wp_upload_dir() );
			$this->define( 'UR_UPLOAD_PATH', $upload_dir['basedir'] . '/user_registration_uploads/' );
			$this->define( 'UR_UPLOAD_URL', $upload_dir['baseurl'] . '/user_registration_uploads/' );
		}

		/**
		 * Define constant if not already set.
		 *
		 * @param string      $name
		 * @param string|bool $value
		 */
		private function define( $name, $value ) {
			if ( ! defined( $name ) ) {
				define( $name, $value );
			}
		}

		/**
		 * What type of request is this?
		 *
		 * @param  string $type admin, ajax, cron or frontend.
		 *
		 * @return bool
		 */
		private function is_request( $type ) {
			switch ( $type ) {
				case 'admin':
					return is_admin();
				case 'ajax':
					return defined( 'DOING_AJAX' );
				case 'cron':
					return defined( 'DOING_CRON' );
				case 'frontend':
					return ( ! is_admin() || defined( 'DOING_AJAX' ) ) && ! defined( 'DOING_CRON' );
			}
		}

		/**
		 * Includes.
		 */
		private function includes() {

			/**
			 * Core classes.
			 */
			include_once URFU_ABSPATH . 'includes/class-urfu-autoloader.php';

			/**
			 * Abstract classes
			 */

			include_once URFU_ABSPATH . 'includes/functions-urfu-core.php';

			/*
			 * Core classes
			 */
			include_once URFU_ABSPATH . 'includes/class-urfu-install.php';

			include_once URFU_ABSPATH . 'includes/class-urfu-ajax.php';

			if ( $this->is_request( 'admin' ) ) {
				include_once URFU_ABSPATH . 'includes/admin/class-urfu-admin.php';
			}

			if ( $this->is_request( 'frontend' ) ) {

				include_once URFU_ABSPATH . 'includes/class-urfu-frontend.php';               // Frontend Scripts
			}
		}

		/**
		 * Init UserRegistrationFileUpload when WordPress Initialises.
		 */
		public function init() {
			// Before init action.
			do_action( 'before_user_registration_file_upload_init' );

			// Set up localisation.
			$this->load_plugin_textdomain();

			// Init action.
			do_action( 'user_registration_file_upload_init' );
		}

		/**
		 * Load Localisation files.
		 *
		 * Note: the first-loaded translation file overrides any following ones if the same translation is present.
		 *
		 * Locales found in:
		 *      - WP_LANG_DIR/user-registration-file-upload/user-registration-file-upload-LOCALE.mo
		 *      - WP_LANG_DIR/plugins/user-registration-file-upload-LOCALE.mo
		 */
		public function load_plugin_textdomain() {
			$locale = is_admin() && function_exists( 'get_user_locale' ) ? get_user_locale() : get_locale();
			$locale = apply_filters( 'plugin_locale', $locale, 'user-registration-file-upload' );

			unload_textdomain( 'user-registration-file-upload' );
			load_textdomain( 'user-registration-file-upload', WP_LANG_DIR . '/user-registration-file-upload/user-registration-file-upload-' . $locale . '.mo' );
			load_plugin_textdomain( 'user-registration-file-upload', false, plugin_basename( __DIR__ ) . '/languages' );
		}

		/**
		 * Get the plugin url.
		 *
		 * @return string
		 */
		public function plugin_url() {
			return untrailingslashit( plugins_url( '/', __FILE__ ) );
		}

		/**
		 * Get the plugin path.
		 *
		 * @return string
		 */
		public function plugin_path() {
			return untrailingslashit( plugin_dir_path( __FILE__ ) );
		}

		/**
		 * Get the template path.
		 *
		 * @return string
		 */
		public function template_path() {
			return apply_filters( 'user_registration_file_upload_template_path', 'user-registration-file-upload/' );
		}

		/**
		 * Get Ajax URL.
		 *
		 * @return string
		 */
		public function ajax_url() {
			return admin_url( 'admin-ajax.php', 'relative' );
		}
	}

endif;

/**
 * Main instance of UserRegistrationFileUpload.
 *
 * Returns the main instance of FT to prevent the need to use globals.
 *
 * @since  1.0.0
 * @return UserRegistrationFileUpload
 */
function URFU() {
	return UserRegistrationFileUpload::instance();
}

// Global for backwards compatibility.
$GLOBALS['user-registration-file-upload'] = URFU();
