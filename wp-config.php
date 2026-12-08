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
define( 'DB_NAME', 'dr_ketan_db' );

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
define( 'AUTH_KEY',         '+x(J5+AQjnjS`z72a*`}YZ|i;Y]Ay;ixmzsRD@)Rr8<%j6U3dneqM*pdE6Z+6 Tw' );
define( 'SECURE_AUTH_KEY',  '4tpLn^de*};lSYDwi_hIWfowm[7Ia<`@;rW|v{ti[r6w]YE47$~;-eJAMczuPbsC' );
define( 'LOGGED_IN_KEY',    'oExf~-6%/!pi=4j>:AbXJY<g6e%1:cZ.G8y!m%4tSN%9I-4|HY1xl&>/1b@22d:9' );
define( 'NONCE_KEY',        'cJ8DDi|VwBjW&r.V$J+}@BpZ+X:YJDm>@_5F!#j9s(DIlyPY{ Chwke om*%KwkS' );
define( 'AUTH_SALT',        '+Bs*KJRtQ>2$Lj9fpBC]PB.,T{nz23TU%TmAHv&EmiB;<:CK$*HP$dcKKDZCxTtW' );
define( 'SECURE_AUTH_SALT', 'K%:cw<#<dP[w=ISPY[x6:p1QmC{Rs6Ea`1<oS:lWj%bI4-OW@UM0mNSq7%Bj _X_' );
define( 'LOGGED_IN_SALT',   '!G`B:e`c:6cNn]Y1a[8auqGV_U%+x;pAn=)Mm&Wt1pv#DA`)5R.]JR1ICNEkjL5@' );
define( 'NONCE_SALT',       'nU~j&`$h>e1p8FSpu7vEhH3Bsr<>d03WuG=Q@$902<HH)hnx}v&,je_-2zo?FPe3' );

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
