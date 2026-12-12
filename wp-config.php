<?php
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
define( 'DB_NAME', "taxiapscpam" );

/** Database username */
define( 'DB_USER', "taxiapscpam" );

/** Database password */
define( 'DB_PASSWORD', "06140Vence" );

/** Database hostname */
define( 'DB_HOST', "taxiapscpam.mysql.db" );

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
define( 'AUTH_KEY',         ')As98/wB7_6*8;G,,DoCWc.IU4#({w}r<>@1?,)~783rvG}v)&~dlu;-B,Fv0cbZ' );
define( 'SECURE_AUTH_KEY',  'ULK]wl<;7rL>J$4HuEQ?1I#],Z5ow1bX*5V:LH9,_crH.G9~HSZH(f}89Nfeh8J]' );
define( 'LOGGED_IN_KEY',    'u-p%2:3FEWnMR2s|k=fX51cXQl7XyR>?[`+W_l`5`{vU;/qSPWG{9% 66))}s lh' );
define( 'NONCE_KEY',        'Ptc,ojmzE4m5WM]fJ}56+9%e,IM3^D(tm[OcP7^IU5j4u.&[9XHM2=ebV1 iAik6' );
define( 'AUTH_SALT',        'v>#01Ib~&I^iBjAZ9Q%%`^:56E >}4q|/6b/gyhy|aY9(+z~)8~O/dMI!XW72l&J' );
define( 'SECURE_AUTH_SALT', '7;}>JxzX~wk0IZ}-(J5<}=BZ$ 2bNMPk&Ks(/B3Y.L0o=!L>2bziVb&p%FSE=+v`' );
define( 'LOGGED_IN_SALT',   '_caLcfnwJ#F4P72BI_Zw~X>ha2qq^MpN~uf2-+I]M;*&F;]omJIAEzHz>mW++fyP' );
define( 'NONCE_SALT',       'wG$p|KhJ}7qL[Sen.qv$YH|5m}n4nCuVnhp,:>@s/^sh.KpE5Q[PAxZFPF]x7t_D' );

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
$table_prefix = 'wp_taxi';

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
