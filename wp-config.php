<?php
define( 'WP_CACHE', true );


/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u890683004_ZTz4f' );

/** Database username */
define( 'DB_USER', 'u890683004_nIm05' );

/** Database password */
define( 'DB_PASSWORD', 'v9NYgT2Vsm' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',          'EvM%Xa0Mu^C@])mqgn6%(vIX/v>-_wyn9<5PTRHU#{?qnq46:j)nPyInt<uZzOq2' );
define( 'SECURE_AUTH_KEY',   '<lA;yN5Gu@LL wtjIjqs-EzL]xNSrlIl34~v5)>>}U<LfkSMkd[K@8zO[<;#P)Ly' );
define( 'LOGGED_IN_KEY',     'HCG=u^*_y>;utO&5y`Rjihq#A]gQE-!yH`lub.DZ:#9Uxes4S0{nGBPt=k!x,m[o' );
define( 'NONCE_KEY',         'I{=Gr)f3Y;qKA94?fF{Fj%3Y!I>$LKI5|,?$N0yHs##Gi]#P9EzR-]rnGktH:,N+' );
define( 'AUTH_SALT',         '[>nbmaqdH}|;L>beuMQ9;m:}mz@jH4uBJY0$xtHTPJj3j8>U3Zor=ALY314y.1,d' );
define( 'SECURE_AUTH_SALT',  'Jphs%TG5~wxBi%UpZ}P-cZ7CODC%:qQbkl_UO#2lGVXVE)#n9ERk!HxknJ_g%.C~' );
define( 'LOGGED_IN_SALT',    'LB<f(7B-z*&E;:m^Pmc^PL56gx*R481i|!!F? >bl(a;{riVl5 Y]iJJ1PZ+Fsr!' );
define( 'NONCE_SALT',        'q?(d,<2C~mF9{;xr1q]uW,esS;{uL31cWQb&HfyZ/6s1Dvk$iB(G]ZUYP-/=L?Wx' );
define( 'WP_CACHE_KEY_SALT', 'v.GO/ {4<UJ)QV*tal>i0-5 @_j#KZ^=S*K222nIK2AzcM|TD,fEUy{TBg!fm.lV' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';

/* Add any custom values between this line and the "stop editing" line. */

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );
	
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
