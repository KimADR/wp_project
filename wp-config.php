<?php
define( 'WP_CACHE', true );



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
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'tekfutur_db' );

/** Database username */
define( 'DB_USER', 'tekfutur_db' );

/** Database password */
define( 'DB_PASSWORD', 'jyczZ8qbwct!' );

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
define( 'AUTH_KEY',         '6oQmx|cc3@w<;GerPf#WT/;Xk=A].s4_VEv3~Fz.g3^+p]]=9E2*UeJ-Gy<B*5LV' );
define( 'SECURE_AUTH_KEY',  '6*g#tK: QiX|sw V3=T2T[ B8W**uAGBQ9wYLn<$,bv[cyBQr$[DA_pc|ox(ei#z' );
define( 'LOGGED_IN_KEY',    'K4z#S4}yqE!aru;TD3AXq)k>|UN*dxt6<Vtxz$/;aFgT1~K?*a;?rB(6)2&h^hVI' );
define( 'NONCE_KEY',        '<_{IwqrXg^)8A&Z@5(@+2GnHR;d$x6cTNFxI3|zL(F$i796nI@y`lS=s,y~`:Tr ' );
define( 'AUTH_SALT',        '^Db_4z/mhpv6}(v@SBT^,;O*ts$l=2a.j]&Llz](:jMJ-x1HOi2-szR^6@Id<-2@' );
define( 'SECURE_AUTH_SALT', '*-neCR_W]K 42--Y5yMTjI8&/sTZ;$8hueI5H1W}LyPOE8]qlX`#uDY_5=>B8tIo' );
define( 'LOGGED_IN_SALT',   '+Hyh/j-:J98{V_M*I`MkW9Yq+{B6t(X2E~f+19/1A|pinwN^z#8 hW[y[Gi/.!pX' );
define( 'NONCE_SALT',       '8<EGzOeKL/2)/&*{:Bu}e1<Jtw7<Pei)$kSOgq9Oc$(mdsEp.K/{pMQ3}MYNC?`<' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'tkf_';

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
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
