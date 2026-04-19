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
define( 'AUTH_KEY',          'Dw$c9?pd(y%7)&S+mrpkC8O].y?q?0|D}/[9!X%XmqP 9/a.Di^}],P%HJ03|y[{' );
define( 'SECURE_AUTH_KEY',   '9_FEQKSDb;;Cx0)@):>~QgN!We3[:$stY/Jp{gp%:nLa0f0#f7R~.b)i*6k62>1~' );
define( 'LOGGED_IN_KEY',     'GWMw86YW9y!LuOQ2BGDb)[iCaT11I;X^l~(24q:nAX4s8ttKo>Ee~V#mU*^ScPi_' );
define( 'NONCE_KEY',         '#]b8esK[L62NgQYdX:$>Oxm|q7s8Xf`i1r)TJPjS-n`baDhb19I9JkgPS<.@:g:)' );
define( 'AUTH_SALT',         'Kq5;C%Z6.(.0:(j<jI$peP2rk`}ll55%z|oPwfr!C2]&B,^!/!tIfR]72L|MOb2i' );
define( 'SECURE_AUTH_SALT',  'L4-gy>s*s$5GW+clM?q$-(S9>zX9;_F14}UmIk4TYFmaSHm(YIsY,V8El[B5Xkex' );
define( 'LOGGED_IN_SALT',    'D.d1Fo&.JlSwBAze1?kWxGE*K=Z.-}x%[:!r2ETIY,1A}cxr0,r56u=Uc/ldAw]Z' );
define( 'NONCE_SALT',        'P[Q#2<2s{bxI]g8S{,<6cYGk<a(/oEH<Xw(7e%6Ig .;LDF5U*]>DoD}GFbY%?;S' );
define( 'WP_CACHE_KEY_SALT', 'b#Yucx,@*HQT9mBYdiQRHW4L)CSOftn(!j%Ibv7JLm>o;2G?hi%pEPI`1m%?PIqX' );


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
