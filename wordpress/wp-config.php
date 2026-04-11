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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'wpuser' );

/** Database password */
define( 'DB_PASSWORD', 'wppassword123' );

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
define( 'AUTH_KEY',          'y{H3U_73bW*$A&^K6fw:?Zd^Fe[{vym8T7n,FvB?&UH!r5!EuW2gj-hw?fS)[%7y' );
define( 'SECURE_AUTH_KEY',   '%.DX[4d$b,e2E^u@GUmS]s#8)J}p^hS{W&Cce#l^9Q)=y{7<Rpt`v-w*7,g[q{V6' );
define( 'LOGGED_IN_KEY',     'r:^N8E.y^2`CNDT0WL]#>R10g`Xr(ch{^cQM^c| )+*66V_W%RISCNuA:Y?cH^%q' );
define( 'NONCE_KEY',         'cS7u<?}<4`a4LlY398H8t_|/Q^I]<w-Fu@1iR^3(v`Se$tik*Ho;S<u_!q3sTYLi' );
define( 'AUTH_SALT',         'VT1Y]2AH^q%RFct(7|e{dE0OPrYE4=gjS3R52#=@SR](8p?rJ;$ [QjtKUhCRJQx' );
define( 'SECURE_AUTH_SALT',  'h,Wi<4M H4v#z Lu;1FWmrccttv`$T SuF4~xrJG}K7%7u})VrYRc?`| ^5#OE^m' );
define( 'LOGGED_IN_SALT',    'Ry(F{]=n|3_p&txO7@] ZC5J6U c`dp{{(D3bvdJDX0kuUYQ$n}m$~#s$Z0Mtlq*' );
define( 'NONCE_SALT',        ',e]A>uAB6})2h -fP{>{N:<6+r/*yH]/.{8kG)yPf3 _^M5/JTK0$PhV*:y+fy^?' );
define( 'WP_CACHE_KEY_SALT', 'dJL-)(r<.J^e ;;8GkCl8tJna}k0XdE$Idk42dn /2jtu5t|n?gHB*X=`&ci!R0!' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
