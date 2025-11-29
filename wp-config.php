<?php
/* That's all, stop editing! */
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
define( 'DB_NAME', 'videohub_db' );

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

define('DISALLOW_FILE_MODS', false);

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
define( 'AUTH_KEY',         '}m3~:Sy&^>56<1`JkQpa9P0nBFhpypP=FH9vmM^UCwdMi+4y{HN6LUMbqN@C3hzk' );
define( 'SECURE_AUTH_KEY',  '7}Rv)eK+0E;73qY/gV-6F6nZAlo*+(a(Yl)Kc,*J<|}@+--Ceg`;XPCumc*+pO4^' );
define( 'LOGGED_IN_KEY',    '(aeg(MA_/mu3 DXn/EJPYvXqDb>z1hryl19I2!+7i*C3/W{nn[*TTF?01t}k;sLe' );
define( 'NONCE_KEY',        '<@C.A0m#+R-%5QCt+-ZN|o03]RF~)Hceio_;qFfur:C/%r2crsaJJvSfoxP+>9&n' );
define( 'AUTH_SALT',        'w_Ei=1/Cb9U?Ye;Rpb5-I@9d=vZlNxg%<.W%oSn;p%Sd1A*9%DuO5i!1=(~BF=*i' );
define( 'SECURE_AUTH_SALT', 'dr0]y[{DW#G+FiY}h]Kqa&rALhW:%iPOH,KPt},%Yc6-<*C)D{o`@F07#7GZGemF' );
define( 'LOGGED_IN_SALT',   '`.%=oEK2`pWkDGtpzJ[vvMzN;SWis{U|IjGm%Kw2=n%rCe=;eJY4<AKJ$02t`uO,' );
define( 'NONCE_SALT',       '?)#i%}J|.,.*9pFBp9.f)@JT1ZgB%qOw*Y[f%cpAQpYG>SAwZ;ZJk,KzlwlzB0ve' );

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
