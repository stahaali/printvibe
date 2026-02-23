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
define( 'DB_NAME', 'printvibe' );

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
define( 'AUTH_KEY',         'E@OSz %HH9s=H*?IqXH4UsE4L1$zpqExmMF`3H^N(T?$97a>QS<q8c0N.LQ-TQX(' );
define( 'SECURE_AUTH_KEY',  '&QtA!%i_i<n!(U6z`X3u(*YMR[yCPM+DAOhx/2fF$@jV62lH?@hmkCn7$B(gG~^<' );
define( 'LOGGED_IN_KEY',    '9#Y3}yZ,gWZM;5qP,`7RZ.&IAqusmJ$H-Zfa;xl3W{*k!.LR!bnWHJWtH#^mr@$2' );
define( 'NONCE_KEY',        '$xz],7rW,$N1`P@/Jk7ub>]#N#4gT$@I;GI@D]D}5sN o^O|kK,Vu=C W%4_n]Ix' );
define( 'AUTH_SALT',        '.50pBYb&sX*O+t.E [9h8pE%*uz=(87#ql*h5{x7y?7y:^]f,wrQ65P4TZY?s^W(' );
define( 'SECURE_AUTH_SALT', 'V%yhu3IRV.zwAL/6fGHEt0uYXR$sJF0cQ($vQ& _*rP.J5d_h`6ck|5rHy.n%]z/' );
define( 'LOGGED_IN_SALT',   '`xn=!6e=:AT?+6KN%@#J*[h,{,d4LnB^s*Lnif*x`zG6nHnU=2S[5bcuwDI3))q;' );
define( 'NONCE_SALT',       'WEC$ ?IGqJ[2[/_+R%LZ74</,:ufPV@5(2IW$$5hI%Pc4SSt|2,]-Fk&F#^V&>qw' );
define('WP_MEMORY_LIMIT', '256M');
define('WP_MAX_MEMORY_LIMIT', '256M');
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
