<?php
/**
 * Plugin Name: FuzFilter by FuzWP
 * Plugin URI: https://fuzwp.com
 * Description: Filter products in your store in most efficient way
 * Version: 1.0.0
 * Author: fuzwp
 * Author URI: https://fuzwp.com/
 * Text Domain: fuzfilter
 * Domain Path: /languages
 * WC requires at least: 3.4.1
 * WC tested up to: 9.8.5
 * Requires Plugins: woocommerce
 * Woo: 9999999:0044c2f1ec117aea18fef1f92000000b
 **/
/**
 * Base config constants and functions
 */
require_once dirname(__FILE__) . DIRECTORY_SEPARATOR . 'config.php';
require_once dirname(__FILE__) . DIRECTORY_SEPARATOR . 'functions.php';
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
} );
if (!function_exists('fzflGetProPlugFullPath')) {
    function fzflGetProPlugFullPath() {
        return __FILE__;
    }
}
if (!function_exists('fzflGetProPlugDir')) {
    function fzflGetProPlugDir() {
        return basename(dirname(__FILE__));
    }
}
if (!function_exists('fzflGetProPlugFile')) {
    function fzflGetProPlugFile() {
        return basename(__FILE__);
    }
}
/**
 * Connect all required core classes 
 */
if ( fzflTrueRequest() ) {
	fzflImportClass( 'FzflDb' );
	fzflImportClass( 'FzflInstaller' );
	fzflImportClass( 'FzflBaseObject' );
	fzflImportClass( 'FzflModule' );
	fzflImportClass( 'FzflModel' );
	fzflImportClass( 'FzflView' );
	fzflImportClass( 'FzflController' );
	fzflImportClass( 'FzflHelper' );
	fzflImportClass( 'FzflDispatcher' );
	fzflImportClass( 'FzflField' );
	fzflImportClass( 'FzflTable' );
	fzflImportClass( 'FzflFrame' );
	fzflImportClass( 'FzflReq' );
	fzflImportClass( 'FzflUri' );
	fzflImportClass( 'FzflHtml' );
	fzflImportClass( 'FzflResponse' );
	fzflImportClass( 'FzflFieldAdapter' );
	fzflImportClass( 'FzflValidator' );
	fzflImportClass( 'FzflErrors' );
	fzflImportClass( 'FzflUtils' );
	//fzflImportClass( 'FzflModInstaller' );
	fzflImportClass( 'FzflInstallerDbUpdater' );
	fzflImportClass(' FzflAssets');
	fzflImportClass( 'FzflDate' );
	/**
	 * Check plugin version - maybe we need to update database, and check global errors in request
	 */
	FzflInstaller::update();
	FzflErrors::init();
	/**
	 * Start application
	 */
	FzflFrame::_()->parseRoute();
	FzflFrame::_()->init();
	FzflFrame::_()->exec();
}
