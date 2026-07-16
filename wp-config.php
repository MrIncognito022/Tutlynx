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
define( 'DB_NAME', 'tutlynxdb' );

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
define( 'AUTH_KEY',         ':9yp472}[w-tScQokQ_ybZ[EQ^a{Bm[4AxMN.n+78Dmy]WGU6NLz.VteQI}853I.' );
define( 'SECURE_AUTH_KEY',  ')j _^C%}b`F?JRfpJQ{2rFo(6Gy? [6o_gHeUO#I:a}gcVE+ W!%|p*B3QLf})Hk' );
define( 'LOGGED_IN_KEY',    'xKfENc[m=_bTX}9@?j]3S5ZH3FXx6fvRILhWjY5RA6Qt%`a+]N(dtkl3tD8%^+R{' );
define( 'NONCE_KEY',        'QuOkPo%jYyME)ap0u+U^0Xxy`Y;{IS@$,rcCCgc5l3)Hh3i&,F{d^04%y;jU-|j)' );
define( 'AUTH_SALT',        'x8i7<T&8c8Oe}e/F&!@!En7:YC1Tjlr/$!hTY~O:Y~ShoPz}ieTZy*]0S^MFz&-S' );
define( 'SECURE_AUTH_SALT', ',*92SW7Svv&oi4xC^<MYBz2hxnmnWQ~4-@`q0SgVb4uf8zg-HOgT*=l>0Z2T_WTw' );
define( 'LOGGED_IN_SALT',   'fFB_sYg0KsY,7A8 z2hQ8i:U, y%m;v[.Q!~x`7EIfpaJi.GEs<0E*U/d.!%].=H' );
define( 'NONCE_SALT',       'B2uZ%Dqv?e33ZQn;+C:BmNt@WVH&0q`b]j^XAjf5r_q2Z}`&U3:~Fvqm=.M:>IA5' );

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
