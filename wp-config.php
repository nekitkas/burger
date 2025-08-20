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
define( 'AUTH_KEY',          'Xr!Xo=.7*JRb6RydOc*Sc|v*v36Y5{nSjaY:_4_`tMgt&<WAg8v,V7=kEBNJf3`V' );
define( 'SECURE_AUTH_KEY',   '3g+lUYbR`fn1RxC!H$+F{FKu$1=>^=5c;gC1G0^^55;9f;N(jHmT|DE?xw[m7Cj_' );
define( 'LOGGED_IN_KEY',     '2o5ory>l?to_Ld,y`B^rMx#LIbI.I-)9AWnoe^u?zJ{VZ BP_-4Z~!qH[#IH`5vt' );
define( 'NONCE_KEY',         'GX2~H<o&@=cTb/bxp=1UPu,>iZKHXDqw@Bp4g|W`KU,(tYYzKsBgs;:>BBg_&S&6' );
define( 'AUTH_SALT',         ';6K*C#pGpVdm^7@O0/X#UXR&j--R?8l5T,AcP5hBblQv{3jeJ3-j82:gFvxD^=2y' );
define( 'SECURE_AUTH_SALT',  '4-L~6btEiJLJK`p!sW[`:b(DnGbJBEIM2$NHll.yy;oYbFX!%!24JgASv$bxTa!S' );
define( 'LOGGED_IN_SALT',    'F+gB^#F%{k@IRIA#N8&]f+4G8hkVd`%q`e!)kf]/CSRJ@W,9rp3s#D;,}M[_?16+' );
define( 'NONCE_SALT',        'Nv<w4J]XnIN(K+XR8+iN2#DKatp6JP5xJdSbx!dD&58[4qYmK`WBNn9}BU@>GD@G' );
define( 'WP_CACHE_KEY_SALT', 'IxGULn?FYRyD);WD-%xCodH/69kJ4~D2)ugRKMp^dJSX`^y-S@[zG}Fl)VgO9I 8' );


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
