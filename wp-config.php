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
define( 'DB_NAME', 'u992310621_bhnOr' );

/** Database username */
define( 'DB_USER', 'u992310621_MiCop' );

/** Database password */
define( 'DB_PASSWORD', '5SUHMBfVi4' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          '<Y|Yr%I0n[aS+3bW#5Xd-vy7bNv*Ggta3`QY!Y10=X?rtuo3>L7]iEEb;ur5ipPB' );
define( 'SECURE_AUTH_KEY',   'G5O9R6cFzgo08DBA7}IS5#F:TTFkLz==Ca~txWBK`Vz-ey3d`W8V)}}_| YcJ_{(' );
define( 'LOGGED_IN_KEY',     'ICn~8Ae.&24|OxAh&Xa}=l{{fWC{5h5Lx |iTSuPrVHd~d%Ai2j? ahRjZ3qNf(!' );
define( 'NONCE_KEY',         'rV^s)_ox-TCT#@&:%JK&&BW:M=X+<DZI ra?3MvRafoPY!+ccFt7!+G}R5/i1exa' );
define( 'AUTH_SALT',         'K<Xm!/T%uPj7h{j ]4[X#>}d13OGixEQ8T=u_iNM:tHpKvk%sXr3|~}%+F@![tFR' );
define( 'SECURE_AUTH_SALT',  '#Uf(FiV@HjkCYi>_]WUZzwz;}I}%Zca4nF0Jd+b#6FmQ4Cl@14vVDSMT+w*>u@5j' );
define( 'LOGGED_IN_SALT',    'YmmacrQeHDA4@o Nb0Ro%BaK-9[_f[A;[A8edBg&(-!hJiojO?/{Zcp68D2Bg06%' );
define( 'NONCE_SALT',        'EzORm!^ 5`Z=.hT_U|HO9#%IABBOp4-]ZWqZ}M1qBsW~uWD}epETR|,~JbeE@QdX' );
define( 'WP_CACHE_KEY_SALT', 'K,)qoG2~I*$jX:b{ZH@g<_NiLG;p/`&}x-gwCO)OnY3=#N3UzU<:e6vH$5ntLJtF' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', 'c6430b902aa07d2ac95550b788126f3a' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
