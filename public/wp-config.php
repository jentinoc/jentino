<?php
//Begin Really Simple Security session cookie settings
@ini_set('session.cookie_httponly', true);
@ini_set('session.cookie_secure', true);
@ini_set('session.use_only_cookies', true);
//END Really Simple Security cookie settings
//Begin Really Simple Security key
define('RSSSL_KEY', '85yMm7ri4nD0ODnqqIWY70gHFFll3lh7xbgOsP3O2Fw8dLfp9FC4apZYCBKqBv4X');
//END Really Simple Security key
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'meu_wordpress' );

/** Database username */
define( 'DB_USER', 'jentino' );

/** Database password */
define( 'DB_PASSWORD', 'B@8GTAwmAKM8@B' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         'M;rwS/*WkaO9LQOph3`4myd1eUdv~,TNf+E,#<7Py2er..fr1u<FZ Y,MKm1ty(V' );
define( 'SECURE_AUTH_KEY',  '(dpg9Hu)4lHcRSl_:tKdmP-(9q{UhClTFqCE@p/Q,s1zGzz:?#GYl]ziA@fS0BN$' );
define( 'LOGGED_IN_KEY',    'FN:j:vtw R6:]jgS]ri16.>pf5wjY.KBb2jA=C9_fhtq!Q3}ld<7_E|Tka;`hR]x' );
define( 'NONCE_KEY',        'X,s=[c09^kI~/?p<+I3`~F::Gspu%U^&S(`a9 3o40@02KW6&S_!Uo(.z%BKV,8n' );
define( 'AUTH_SALT',        'u~9=J7Q}g&$g7x:;|m,+w:S#jYM0DkAs#NpVY_L%B`4c*Fp2xL?s*qEw5LjH_T6B' );
define( 'SECURE_AUTH_SALT', 'SS][|?cf.s_3GGK=4>baf&gqHp$HhK4Yp`F!nbjxT/b#U2d0mQz{.S(j0)sfuH)m' );
define( 'LOGGED_IN_SALT',   ' q%4R?{Je vFxty:/dT{JT~417/Y3qJKDQ c|1-GNkW<n>s5E|VjxM?eL-P4<m<Y' );
define( 'NONCE_SALT',       '-)rZ>KfV(g#|w@zSR#KUIb!p?#D)ZX3V D2ol{Cr>f-2Apmh]9sZWaAJVf6Du% E' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
