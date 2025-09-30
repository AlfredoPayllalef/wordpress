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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         's=fw1Uo,NgI:VuS>fP*{hvg6STs4%aw[|Ux.kq&9]02?jUEw3jY9YIoY%i(^u0zo' );
define( 'SECURE_AUTH_KEY',  'N?ZZZ8Y&}IR?+GJ#bt@gA3cb?t9EKI2h`m~0f~J8i266V/`MLu,<uHJVxl8Wu.sa' );
define( 'LOGGED_IN_KEY',    '%U.@v7(h%?o@hk{e1:qU$=#,_lS9LHr{FRF>)6%x.+O:@OZZa2z~aSC&_m12^X)Z' );
define( 'NONCE_KEY',        'SBwx7k;__/s)8aZvM3N__W t?6UK{0%Hxm&WGs`mE}z[Rx<V%.%H%DN%NFY83B$B' );
define( 'AUTH_SALT',        'pek@)l/;JjPkZ:<D*jaolvV;P1e5^7-vAp?vdsQz>=f?;oawO](-.`,YL(Yg+?,S' );
define( 'SECURE_AUTH_SALT', '312A,mL&MQm+8R;aXC3Av9d#y?%`-Hi*~?vWrjRj_KaQ5M|}0#q.k`KjPEB=Y1 c' );
define( 'LOGGED_IN_SALT',   'zU]~<]-~m^}^/v__.QTV6@FnCl(hwGn-V7PV,HoGMe@hn6=kQ}8,n6EGM(kjz|VW' );
define( 'NONCE_SALT',       '4!/ab/{7RV{v,?r?sJmVzb<&~x1+c{;iiLiC!QO@_@ytY+,5FE`D`[rFo#^m~RKF' );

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
