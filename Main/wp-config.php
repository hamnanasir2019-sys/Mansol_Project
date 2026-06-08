<?php
define('AUTOMATIC_UPDATER_DISABLED', true);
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
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'mansolsh_wp288' );

/** Database username */
define( 'DB_USER', 'mansolsh_wp288' );

/** Database password */
define( 'DB_PASSWORD', '4]pVS6Tg]2' );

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
define( 'AUTH_KEY',         '6eaoi7nvywwsogptyrxlwurk120juyb0ncvpct7b03ydnfoheigry23xfhzajlhu' );
define( 'SECURE_AUTH_KEY',  'hemlrhju8sdn5gwdslkwv071xr25bkyfoln3buesn03k3rncwjbwe4xflgfaomxx' );
define( 'LOGGED_IN_KEY',    '16vymkrpu855p4rgknx7ycybqylizutymnfnsv8jfybchmpggka0ck0mekt2tqjn' );
define( 'NONCE_KEY',        'er1jcylqjejj00k3pjrarrynjub0q4kklpj9c28rulcowvzukomzyqwib9uw1rpx' );
define( 'AUTH_SALT',        'gmjdhb6i5v3cwkkonr2e973f9vj6mewtpwnu6mrztnug5vlyjbzy0y7irktdtz7o' );
define( 'SECURE_AUTH_SALT', 'xgcue2amfnf4caecs6ouxbkotgvci9jsgmnf7nebvq2qohgqkuylp0tbagwoojxn' );
define( 'LOGGED_IN_SALT',   'khhnqn66ukexdaii8ldawcxv3cgprewc70nssmmbiytp3aadaclhesjlye5k2cax' );
define( 'NONCE_SALT',       'tccxsz09q7qmxneruwoajabhd6hw1uqbf2vjhsw9jfvdjkcw481ykdqrczzvkstt' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wpwl_';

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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
 */


/* Add any custom values between this line and the "stop editing" line. */

define( 'WP_MEMORY_LIMIT', '512M' );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';