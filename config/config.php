<?php
/**
 * Configuration file
 * 
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Keywords Rank
 * @version 1.0
 * @since 02/20/2017
 */

/**
 * Make application directory loaction relative to the document root
 * Define application directory path
 */
if (is_dir(DOC_ROOT . APPLICATION_DIR)) {
    define('APP_PATH', realpath(DOC_ROOT . APPLICATION_DIR) . DIRECTORY_SEPARATOR);
}
else {
    die('Undefined application path');
}

/**
 * Define directory to upload csv files
 */
define('FILES_PATH', DOC_ROOT . 'files');

/**
 * Define controllers directory path
 */
define('CONTROLLERS_PATH', APP_PATH . 'controllers' . DIRECTORY_SEPARATOR);

/**
 * Define models directory path
 */
define('MODELS_PATH', APP_PATH . 'models' . DIRECTORY_SEPARATOR);

/**
 * Define views directory path
 */
define('VIEWS_PATH', APP_PATH . 'views' . DIRECTORY_SEPARATOR);

/**
 * Define database directory path
 */
define('DATABASE_PATH', APP_PATH . 'database' . DIRECTORY_SEPARATOR);

/**
 * Define css directory path
 */
define('CSS_PATH', VIEWS_PATH . 'css' . DIRECTORY_SEPARATOR);

/**
 * Define relative path (URI) to css directory
 */
define('CSS_URI', 'application/views/css/');

/**
 * Define js directory path
 */
define('JS_PATH', VIEWS_PATH . 'js' . DIRECTORY_SEPARATOR);

/**
 * Define relative path (URI) to js directory
 */
define('JS_URI', 'application/views/js/');

/**
 * Define relative path (URI) to images directory
 */
define('IMG_URI', 'application/views/img/');

/**
 * Define templates directory path
 */
define('TEMPLATES_PATH', VIEWS_PATH . 'templates' . DIRECTORY_SEPARATOR);

/**
 * Define SQL queries directory path
 */
define('QUERIES_PATH', DATABASE_PATH . 'sql_queries' . DIRECTORY_SEPARATOR);

/**
 * Define config directory path
 */
define('CONFIG_PATH', DOC_ROOT . CONFIG_DIR . DIRECTORY_SEPARATOR);

/**
 * Define domain root path
 */
define('DOMAIN_ROOT', '/');

/**
 * Alert message for access denied case
 */
define('MESSAGE_NO_PERMISSION', 'You have no permission to access this page. Call your server administrator.');

/**
 * Path to uploaded keywords source file folder
 */
define('KEYWORDS_PATH', DOC_ROOT . 'keywords' . DIRECTORY_SEPARATOR);

/**
 * Path to uploaded domains source file folder
 */
define('DOMAINS_PATH', DOC_ROOT . 'domains' . DIRECTORY_SEPARATOR);

/**
 * Timezone
 */
define('APP_TIMEZONE', 'America/Los_Angeles');