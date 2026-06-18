<?php

/***********************************/
/*    CUSTOM CONSTANT DEFINITIONS  */
/***********************************/

/* WordPress Localized Language, defaults to English. */
    // define('WPLANG', 'OTHER_LANGUAGE');
    /**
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

/* For developers: WordPress debugging mode.  */

    
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);

/*******************************************************************************************/
/*******************************************************************************************/
/*                                                                                         */
/*    Settings ABOVE this file will take place BEFORE your hosting settings have been set  */
/*                                                                                         */
/*******************************************************************************************/
/*******************************************************************************************/

    /**
     * Your wp-config settings are managed automatically including database configs
     * To make custom changes please know what you are doing or contact a support agent for assistance
     */

	/** Sets up WordPress vars and configs */


/*******************************************************************************************/
/*******************************************************************************************/
/*                                                                                         */
/*    Settings BELOW this file will take place AFTER your hosting settings have been set   */
/*                                                                                         */
/*******************************************************************************************/
/*******************************************************************************************/


    /***********************************/
    /*    CUSTOM Variable DEFINITIONS  */
    /***********************************/
    
//Defaults are already set correctly in file above

    $table_prefix = 'wp_d09edcd814_';
    define( 'WP_HOME', 'http://cc.local/' );
    define( 'WP_SITEURL', 'http://cc.local/' );



define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
