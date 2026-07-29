<?php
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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'm0V`eCPlf*Gw8?K{rXU_=46k$>@RNIGi<4<7e-;K0<yrj3#rpe`V(6T9w<*^8{Wu' );
define( 'SECURE_AUTH_KEY',   '7xoC|[K[LRLW-;[v.b?Gy8`X_$4;$b^7c[5qSX~P@$:!N[T-0]pMJ>3yzWpOyfs:' );
define( 'LOGGED_IN_KEY',     'MVq_j@*XI!Dnv&K(XfRD]hEVm_UbLuP7?NLC`F3oCRPa>?cfVdbh38OJ@+H;9e&&' );
define( 'NONCE_KEY',         '!D;SmHWIF@#;Ctoz=%;b`.*ZBt6,~0b5fJUZufb5G@e55Jf1M)PeRL,lg2o<w9`u' );
define( 'AUTH_SALT',         'Bx9Nl1.,x>K3Kbb8^@3Q-4Kx6%-,T=<5E)fNEEcdn,c4s?xY|4:[6Fy%%^dP ?$l' );
define( 'SECURE_AUTH_SALT',  '@+,L. gUdNW}qOh^b2Ezi{[2+=qx/M90a5poR[b@?|Hd%f[yNx6gx~FN!+597Zft' );
define( 'LOGGED_IN_SALT',    'z)zoAym#EAV/Z$j_)G=z*%JaAMv-pHsaz6^b#L9idbAElGrkACw*w%KAp`&Yb70v' );
define( 'NONCE_SALT',        'lXF>f~ALjl|$YlY!4cor[bl9xIb`Vg7ONh|u]@/}xwZOdF<U5c&6MPAbWMBn$CJ=' );
define( 'WP_CACHE_KEY_SALT', 'j~UMFTj5jC$|{lQbK&zYYjt[:q~YCq^b8Q7/6cid)eE9& F53VK/33CAK:35SG8H' );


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
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
