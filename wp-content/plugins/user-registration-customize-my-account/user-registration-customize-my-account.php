<?php
/**
 * Plugin Name: User Registration Customize My Account
 * Plugin URI: https://wpuserregistration.com/features/customize-my-account/
 * Description: Customize My Account addon for user registration plugin.
 * Version: 1.2.8
 * Author: WPEverest
 * Author URI: https://wpuserregistration.com
 * Text Domain: user-registration-customize-my-account
 * Domain Path: /languages/
 * UR Pro requires at least: 4.0
 * UR Pro tested up to: 5.2.0
 *
 * Copyright: © 2017 WPEverest.
 * License: GNU General Public License v3.0
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 *
 * @package User_Registration_Customize_My_Account
 */

defined( 'ABSPATH' ) || exit;

if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
	require __DIR__ . '/vendor/autoload.php';
} else {
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		error_log( // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			sprintf(
			/* translators: 1: composer command. 2: plugin directory */
				esc_html__( 'Your installation of the User Registration Customize My Account plugin is incomplete. Please run %1$s within the %2$s directory.', 'user-registration-customize-my-account' ),
				'`composer install`',
				'`' . esc_html( str_replace( ABSPATH, '', __DIR__ ) ) . '`'
			)
		);
	}

	/**
	 * Outputs an admin notice if composer install has not been ran.
	 */
	add_action(
		'admin_notices',
		function () {
			?>
			<div class="notice notice-error">
				<p>
					<?php
					printf(
						/* translators: 1: composer command. 2: plugin directory */
						esc_html__( 'Your installation of the  User Registration Customize My Account plugin is incomplete. Please run %1$s within the %2$s directory.', 'user-registration-customize-my-account' ),
						'<code>composer install</code>',
						'<code>' . esc_html( str_replace( ABSPATH, '', __DIR__ ) ) . '</code>'
					);
					?>
				</p>
			</div>
			<?php
		}
	);
	return;
}

if ( ! defined( 'URCMA_VERSION' ) ) {
	define( 'URCMA_VERSION', '1.2.8' );
}

// Define UR_CUSTOMIZE_MY_ACCOUNT_PLUGIN_FILE.
if ( ! defined( 'UR_CUSTOMIZE_MY_ACCOUNT_PLUGIN_FILE' ) ) {
	define( 'UR_CUSTOMIZE_MY_ACCOUNT_PLUGIN_FILE', __FILE__ );
}

// Include the main User_Registration_Customize_My_Account class.
if ( ! class_exists( 'User_Registration_Customize_My_Account' ) ) {
	include_once __DIR__ . '/includes/class-user-registration-customize-my-account.php';
}

if ( ! defined( 'URCMA_DIR' ) ) {
	define( 'URCMA_DIR', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'URCMA_URL' ) ) {
	define( 'URCMA_URL', plugin_dir_url( __FILE__ ) );
}

if ( ! defined( 'URCMA_TEMPLATE_PATH' ) ) {
	define( 'URCMA_TEMPLATE_PATH', URCMA_DIR . 'templates' );
}

if ( ! defined( 'URCMA_ASSETS_URL' ) ) {
	define( 'URCMA_ASSETS_URL', URCMA_URL . 'assets' );
}

if ( ! defined( 'URCMA_DS' ) ) {
	define( 'URCMA_DS', DIRECTORY_SEPARATOR );
}
// Initialize the plugin.
add_action( 'plugins_loaded', array( 'User_Registration_Customize_My_Account', 'get_instance' ) );
