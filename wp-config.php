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
define( 'DB_NAME', 'galazka' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         'r0p($YD1^cfF!W=_w*E)W*1Qi~l/.|:2 Y80y-Hl:&sA3|YUwJAC6pqO82ACRwcd' );
define( 'SECURE_AUTH_KEY',  'rbtOO{ k7_Hn+e[y.ajEpEm!/5!I;?e1QIONiql21F8w~&1G2du0I6}SEnnVSf>?' );
define( 'LOGGED_IN_KEY',    '=wcmldNd!$>+#W3D$z.bSOSf P~SCgTN7<h`lhmZ3F|VE!LlxX=&<>Z89a|#Z/kV' );
define( 'NONCE_KEY',        'Eyvw.zxx@6WK,w_s<5w(@h &1@d}?V@ F:{JX^:x0*xccP,tm=NJKrt`o. @()5[' );
define( 'AUTH_SALT',        'ksU].><TGD_w!.p/k6aJb>2v@VCSX6b.pYISsy9x09cry$Wxcncp((Z[Y/S M9&P' );
define( 'SECURE_AUTH_SALT', '}7E,|;S)IG^*~hU6A!RiaLoBy?xWq/ml;h_JU+;HFf(I~AI^{W9cb55]K>mY jET' );
define( 'LOGGED_IN_SALT',   '}})e8/s%e_+!T63/E{uYS;+}LO{Fea/hP[zOIe)eR8 It9]d1Yfr<.uPW~=l?EQ?' );
define( 'NONCE_SALT',       's=0uJOkyy-SfTi @PpKm `~Llk8o3j=yo`M|7+x`$2iiS6i-enI[k?4,6U9wFV@#' );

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
