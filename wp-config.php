<?php
define('WP_CACHE', true); // Added by SpeedyCache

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
define( 'DB_NAME', 'shopbans3080_wp839' );

/** Database username */
define( 'DB_USER', 'shopbans3080_wp839' );

/** Database password */
define( 'DB_PASSWORD', 'S]507@8pGW' );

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
define( 'AUTH_KEY',         '9xqcf5swt1hhnfyrnfx7zsm3vikaxteadhco9r7kfq4bz2ypmsp4ploqcwouaphd' );
define( 'SECURE_AUTH_KEY',  'uofhvr8so5koqmlrooirvrc6rpmnbgg80q74oimner7etej0wxe59gyrrckdbqzg' );
define( 'LOGGED_IN_KEY',    'tdxkrajdpi3uuqkpnyvxzhjke3lyieic26rv5u46vh3wf1egy3v1s3es97qhircr' );
define( 'NONCE_KEY',        'gqmmniisrdhkexyibbvzfznumbicqf8byvf2n8qxzk6tdph47vludmwvhbpyvuoo' );
define( 'AUTH_SALT',        'jf9o2ry8ut0z9xcfzc42nboekedx0xkn97qpclw2oky4c7u1ykt3aductm8jz0dg' );
define( 'SECURE_AUTH_SALT', 'aowtal4qenrxcsubuxtjozhv1a6xv4p8o2nmjbxfzsda4lgp2ppy461cwd1u1dnk' );
define( 'LOGGED_IN_SALT',   'ta0duqv4bt0mgua3mhmljn3e7s9i5mh1nb5rkumd8dhvgq9xf2gjvcf90osgtj4u' );
define( 'NONCE_SALT',       '9uqoavxszyn7lxtjih8o8llwbpvngfhkxolpalnyzz79n6adcq9f4afinfocqstf' );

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
$table_prefix = 'wpc9_';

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
