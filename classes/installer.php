<?php
class FzflInstaller {
	public static $update_to_version_method = '';
	private static $_firstTimeActivated = false;
	public static function init( $isUpdate = false ) {
		global $wpdb;
		$wpPrefix = $wpdb->prefix; /* add to 0.0.3 Versiom */
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$current_version = get_option($wpPrefix . FZFL_DB_PREF . 'db_version', 0);
		if (!$current_version) {
			self::$_firstTimeActivated = true;
		}
		/**
		 * Table modules 
		 */
		if (!FzflDb::exist('@__modules')) {
			dbDelta(FzflDb::prepareQuery("CREATE TABLE IF NOT EXISTS `@__modules` (
			  `id` smallint(3) NOT NULL AUTO_INCREMENT,
			  `code` varchar(32) NOT NULL,
			  `active` tinyint(1) NOT NULL DEFAULT '0',
			  `type_id` tinyint(1) NOT NULL DEFAULT '0',
			  `label` varchar(64) DEFAULT NULL,
			  PRIMARY KEY (`id`),
			  UNIQUE INDEX `code` (`code`)
			) DEFAULT CHARSET=utf8;"));
			FzflDb::query("INSERT INTO `@__modules` (id, code, active, type_id, label) VALUES
				(NULL, 'adminmenu',1,1,'Admin Menu'),
				(NULL, 'options',1,1,'Options'),
				(NULL, 'user',1,1,'Users'),
				(NULL, 'templates',1,1,'templates'),
				(NULL, 'fuzfilters',1,1,'fuzfilters'),
				(NULL, 'fuzfilters_widget',1,1,'fuzfilters_widget'),
				(NULL, 'license',1,1,'license'),
				(NULL, 'meta',1,1,'meta');");
		}
		/**
		 * Table filters
		 */
		if (!FzflDb::exist('@__filters')) {
			dbDelta(FzflDb::prepareQuery('CREATE TABLE IF NOT EXISTS `@__filters` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`title` VARCHAR(128) NULL DEFAULT NULL,
				`setting_data` MEDIUMTEXT NOT NULL,
				`is_stats` smallint(3) NOT NULL DEFAULT 0,
				`meta_keys` varchar(255) DEFAULT NULL,
				PRIMARY KEY (`id`)
			) DEFAULT CHARSET=utf8;'));
		}
		if (version_compare($current_version, '1.3.6') != 1) {
			FzflDb::query('ALTER TABLE `@__filters` MODIFY setting_data MEDIUMTEXT;');
		}
		/**
		 *  Table meta_keys 
		 */
		if (!FzflDb::exist('@__meta_keys')) {
			dbDelta(FzflDb::prepareQuery('CREATE TABLE IF NOT EXISTS `@__meta_keys` (
			  `id` INT(11) NOT NULL AUTO_INCREMENT,
			  `meta_mode` smallint(3) NOT NULL,
			  `meta_key` varchar(255) NOT NULL,
			  `taxonomy` varchar(255) NOT NULL,
			  `meta_like` smallint(3) NOT NULL,
			  `parent` INT(11) NOT NULL,
			  `meta_type` smallint(3) NOT NULL,
			  `status` smallint(3) NOT NULL,
			  `added` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
			  `updated` TIMESTAMP,
			  `locked` TIMESTAMP,
			  `calculated` TIMESTAMP,
			  PRIMARY KEY (`id`),
			  UNIQUE INDEX `meta_key` (`meta_key`)
			) DEFAULT CHARSET=utf8;'));
			FzflDb::query("INSERT INTO `@__meta_keys` VALUES
				(NULL,0,'_fzfl_product_type','',0,0,0,0,CURRENT_TIMESTAMP,NULL,NULL,NULL),
				(NULL,0,'_product_attributes','',0,0,8,0,CURRENT_TIMESTAMP,NULL,NULL,NULL),
				(NULL,0,'attribute_%','',1,0,0,0,CURRENT_TIMESTAMP,NULL,NULL,NULL),
				(NULL,0,'_wc_average_rating','',0,0,3,0,CURRENT_TIMESTAMP,NULL,NULL,NULL),
				(NULL,0,'_stock_status','',0,0,0,0,CURRENT_TIMESTAMP,NULL,NULL,NULL),
				(NULL,0,'_price','',0,0,1,0,CURRENT_TIMESTAMP,NULL,NULL,NULL),
				(NULL,0,'_sale_price','',0,0,1,0,CURRENT_TIMESTAMP,NULL,NULL,NULL);");
		}
		/**
		 *  Table meta_data 
		 */
		if (!FzflDb::exist('@__meta_data')) {
			dbDelta(FzflDb::prepareQuery('CREATE TABLE IF NOT EXISTS `@__meta_data` (
			  `id` bigint NOT NULL AUTO_INCREMENT,
			  `product_id` bigint NOT NULL,
			  `is_var` smallint(3) NOT NULL DEFAULT 0,
			  `key_id` INT(11) NOT NULL,
			  `val_int` bigint,
			  `val_dec` decimal(19,4),
			  `val_id` bigint,
			  `updated` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
			  PRIMARY KEY (`id`)
			) DEFAULT CHARSET=utf8;'));
		}
		/**
		 *  Table meta_values 
		 */
		if (!FzflDb::exist('@__meta_values')) {
			dbDelta(FzflDb::prepareQuery('CREATE TABLE IF NOT EXISTS `@__meta_values` (
			  `id` bigint NOT NULL AUTO_INCREMENT,
			  `key_id` INT(11) NOT NULL,
			  `key2` varchar(32) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
			  `key3` varchar(32) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
			  `key4` varchar(32) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
			  `value` varchar(150) CHARACTER SET utf8 COLLATE utf8_bin,
			  `product_cnt` INT(11) NOT NULL DEFAULT 0,
			  `variation_cnt` INT(11) NOT NULL DEFAULT 0,
			  PRIMARY KEY (`id`)
			) DEFAULT CHARSET=utf8;'));
		}
		/**
		 *  Table meta_values_bk
		 */
		if (!FzflDb::exist('@__meta_values_bk')) {
			dbDelta(FzflDb::prepareQuery('CREATE TABLE IF NOT EXISTS `@__meta_values_bk` (
			  `id` bigint NOT NULL,
			  `key_id` INT(11) NOT NULL,
			  `key2` varchar(32) NOT NULL,
			  `key3` varchar(32) NOT NULL,
			  `key4` varchar(32) NOT NULL,
			  `value` varchar(150),
			  PRIMARY KEY (`id`),
			  INDEX `key_id` (`key_id`)
			) DEFAULT CHARSET=utf8;'));
		}
		if (!FzflDb::exist('@__statistics')) {
			dbDelta(FzflDb::prepareQuery('CREATE TABLE IF NOT EXISTS `@__statistics` (
			  `id` bigint NOT NULL AUTO_INCREMENT,
			  `filter_id` INT(11) NOT NULL,
			  `page_id` INT(11) NOT NULL,
			  `user_id` INT(11) NOT NULL,
			  `filter_date` DATE NOT NULL,
			  `is_found` smallint(3) NOT NULL,
			  PRIMARY KEY (`id`),
			  INDEX `filter_id` (`filter_id`, `filter_date`)
				) DEFAULT CHARSET=utf8;'));
		}
		if (!FzflDb::exist('@__statistics_det')) {
			dbDelta(FzflDb::prepareQuery('CREATE TABLE IF NOT EXISTS `@__statistics_det` (
			  `id` bigint NOT NULL AUTO_INCREMENT,
			  `st_id` INT(11) NOT NULL,
			  `block_id` varchar(9) NOT NULL,
			  `val1` varchar(150) CHARACTER SET utf8 COLLATE utf8_bin,
			  `val2` varchar(150) CHARACTER SET utf8 COLLATE utf8_bin,
			  PRIMARY KEY (`id`),
			  INDEX `st_id` (`st_id`)
			) DEFAULT CHARSET=utf8;'));
		}
		if (!FzflDb::exist('@__statistics_val')) {
			dbDelta(FzflDb::prepareQuery('CREATE TABLE IF NOT EXISTS `@__statistics_val` (
			  `id` bigint NOT NULL AUTO_INCREMENT,
			  `value` varchar(150) CHARACTER SET utf8 COLLATE utf8_bin,
			  PRIMARY KEY (`id`),
			  UNIQUE INDEX `value` (`value`)
			) DEFAULT CHARSET=utf8;'));
		}
		if (!FzflDb::exist('@__statistics_sum')) {
			dbDelta(FzflDb::prepareQuery("CREATE TABLE IF NOT EXISTS `@__statistics_sum` (
			  `id` bigint NOT NULL AUTO_INCREMENT,
			  `filter_date` DATE NOT NULL,
			  `filter_id` INT(11) NOT NULL DEFAULT '0',
			  `page_id` INT(11) NOT NULL DEFAULT '0',
			  `block_id` varchar(9) NOT NULL DEFAULT '',
			  `users` INT(11) NOT NULL DEFAULT '0',
			  `is_max` smallint(11) NOT NULL DEFAULT '0',
			  `val_id` INT(11) NOT NULL DEFAULT '0',
			  `cnt_ok` INT(11) NOT NULL DEFAULT '0',
			  `cnt_no` INT(11) NOT NULL DEFAULT '0',
			  PRIMARY KEY (`id`),
			  INDEX `filter_id` (`filter_id`, `filter_date`)
			) DEFAULT CHARSET=utf8;"));
		}
		
		FzflInstallerDbUpdater::runUpdate($current_version);
		if ($current_version && !self::$_firstTimeActivated) {
			self::setUsed();
			// For users that just updated our plugin - don't need tp show step-by-step tutorial
			update_user_meta(get_current_user_id(), FZFL_CODE . '-tour-hst', array('closed' => 1));
		}
		update_option($wpPrefix . FZFL_DB_PREF . 'db_version', FZFL_VERSION);
		add_option($wpPrefix . FZFL_DB_PREF . 'db_installed', 1);
		if ( !wp_next_scheduled( 'fzfl_calc_meta_indexing' ) ) {
			wp_schedule_single_event( time() + 5, 'fzfl_calc_meta_indexing' );
		}
	}
	public static function setUsed() {
		update_option(FZFL_DB_PREF . 'plug_was_used', 1);
	}
	public static function isUsed() {
		return (int) get_option(FZFL_DB_PREF . 'plug_was_used');
	}
	public static function delete() {
		global $wpdb;
		$wpPrefix = $wpdb->prefix;
		$wpdb->query('DROP TABLE IF EXISTS `' . $wpdb->prefix . esc_sql(FZFL_DB_PREF) . 'modules`');
		$wpdb->query('DROP TABLE IF EXISTS `' . $wpdb->prefix . esc_sql(FZFL_DB_PREF) . 'modules_type`');
		$wpdb->query('DROP TABLE IF EXISTS `' . $wpdb->prefix . esc_sql(FZFL_DB_PREF) . 'usage_stat`');
		$wpdb->query('DROP TABLE IF EXISTS `' . $wpdb->prefix . esc_sql(FZFL_DB_PREF) . 'meta_data`');
		delete_option($wpPrefix . FZFL_DB_PREF . 'db_version');
		delete_option($wpPrefix . FZFL_DB_PREF . 'db_installed');
	}
	public static function deactivate() {
	}
	public static function update() {
		global $wpdb;
		$wpPrefix = $wpdb->prefix; /* add to 0.0.3 Versiom */
		$currentVersion = get_option($wpPrefix . FZFL_DB_PREF . 'db_version', 0);
		if (!$currentVersion || version_compare(FZFL_VERSION, $currentVersion, '>')) {
			self::init( true );
			update_option($wpPrefix . FZFL_DB_PREF . 'db_version', FZFL_VERSION);
		}
	}
}
