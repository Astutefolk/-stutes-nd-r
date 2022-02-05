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
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'astutese_wp290' );

/** Database username */
define( 'DB_USER', 'astutese_wp290' );

/** Database password */
define( 'DB_PASSWORD', ']]103ru2Sp' );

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
define( 'AUTH_KEY',         'o6bupydbhp3eqlhsaisro2wnk7juiwgymeaqbt8uumj03ftpz9jb7uoe1jpqtcoq' );
define( 'SECURE_AUTH_KEY',  'wnnknwufaaa6qznauygfswft0x1upvied6whuwbt8unnpdealrq4tb3iiyhyrus3' );
define( 'LOGGED_IN_KEY',    'y9yjsytyja0paekve0k8pdto4sdwlabogpm02nmtfyyhoa0pykgyqhmsyfrmtpad' );
define( 'NONCE_KEY',        '8fjlev4hshe5dwzphs13nzkksmtiusy9xxj1hz35ewzsxzapxoysohwl1k6ewfdt' );
define( 'AUTH_SALT',        'ntt3m2jvknhyz21lwjzz6vflgpefg9aoxtltykukh6jy3aybwika5qzzbynucler' );
define( 'SECURE_AUTH_SALT', 'ympznvsbudz1xgrmvzf1bjmhpsxxyqzdv02hkfbxtloywgy24ilzb7tbmy5raqav' );
define( 'LOGGED_IN_SALT',   'qweb5wesubsabb7dnvkvizqzsckoki1jtjn3f6qtlqqj2xtnqsg5fhqlkxa3fadn' );
define( 'NONCE_SALT',       'igkymnlcddmjmqegeodfdw6xaj9fvdxhpzduhmt6wr1oubeqqrtczx0jnudfxb9d' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wppl_';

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
