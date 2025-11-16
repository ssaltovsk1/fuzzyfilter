<?php
global $wpdb;
if (!defined('WPLANG') || WPLANG == '') {
	define('FZFL_WPLANG', 'en_GB');
} else {
	define('FZFL_WPLANG', WPLANG);
}
if (!defined('DS')) {
	define('DS', DIRECTORY_SEPARATOR);
}

define('FZFL_PLUG_NAME', basename(dirname(__FILE__)));
define('FZFL_DIR', WP_PLUGIN_DIR . DS . FZFL_PLUG_NAME . DS);
define('FZFL_CLASSES_DIR', FZFL_DIR . 'classes' . DS);
define('FZFL_TABLES_DIR', FZFL_CLASSES_DIR . 'tables' . DS);
define('FZFL_HELPERS_DIR', FZFL_CLASSES_DIR . 'helpers' . DS);
define('FZFL_LANG_DIR', FZFL_DIR . 'languages' . DS);
define('FZFL_IMG_DIR', FZFL_DIR . 'img' . DS);
define('FZFL_MODULES_DIR', FZFL_DIR . 'modules' . DS);

define('FZFL_PLUGINS_URL', plugins_url());
if (!defined('FZFL_SITE_URL')) {
	define('FZFL_SITE_URL', get_bloginfo('wpurl') . '/');
}
define('FZFL_JS_PATH', FZFL_PLUGINS_URL . '/' . FZFL_PLUG_NAME . '/js/');
define('FZFL_CSS_PATH', FZFL_PLUGINS_URL . '/' . FZFL_PLUG_NAME . '/css/');
define('FZFL_IMG_PATH', FZFL_PLUGINS_URL . '/' . FZFL_PLUG_NAME . '/img/');
define('FZFL_MODULES_PATH', FZFL_PLUGINS_URL . '/' . FZFL_PLUG_NAME . '/modules/');
define('FZFL_JS_DIR', FZFL_DIR . 'js/');

define('FZFL_URL', FZFL_SITE_URL);

define('FZFL_LOADER_IMG', FZFL_IMG_PATH . 'loading.gif');
define('FZFL_TIME_FORMAT', 'H:i:s');
define('FZFL_DATE_DL', '/');
define('FZFL_DATE_FORMAT', 'm/d/Y');
define('FZFL_DATE_FORMAT_HIS', 'm/d/Y (' . FZFL_TIME_FORMAT . ')');
define('FZFL_DATE_FORMAT_JS', 'mm/dd/yy');
define('FZFL_DATE_FORMAT_CONVERT', '%m/%d/%Y');
define('FZFL_DB_PREF', 'fzfl_');
define('FZFL_MAIN_FILE', 'fuzfilter.php');

define('FZFL_DEFAULT', 'default');
define('FZFL_CURRENT', 'current');

define('FZFL_VERSION', '1.0.0');

define('FZFL_CLASS_PREFIX', 'fzfl');
define('FZFL_TEST_MODE', true);

define('FZFL_ADMIN', 'admin');
define('FZFL_LOGGED', 'logged');
define('FZFL_GUEST', 'guest');

define('FZFL_METHODS', 'methods');
define('FZFL_USERLEVELS', 'userlevels');
/**
 * Framework instance code
 */
define('FZFL_CODE', 'fzfl');
/**
 * Plugin name
 */
define('FZFL_WP_PLUGIN_NAME', 'FuzFilter by FuzWP');
define('FZFL_WP_PLUGIN_URL', 'fuzwp.com');
/**
 * Custom defined for plugin
 */
define('FZFL_SHORTCODE', 'fzfl-filters');
define('FZFL_SHORTCODE_PRODUCTS', 'fzfl-products');
define('FZFL_SHORTCODE_SELECTED_FILTERS', 'fzfl-selected-filters');
