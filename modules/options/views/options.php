<?php
class FzflOptionsView extends FzflView {
	private $_news = array();
	public function getNewFeatures() {
		$res = array();
		$readmePath = FZFL_DIR . 'readme.txt';
		if (file_exists($readmePath)) {
			$readmeContent = @file_get_contents($readmePath);
			if (!empty($readmeContent)) {
				$matchedData = '';
				if (preg_match('/= ' . FZFL_VERSION . ' =(.+)=.+=/isU', $readmeContent, $matches)) {
					$matchedData = $matches[1];
				} elseif (preg_match('/= ' . FZFL_VERSION . ' =(.+)/is', $readmeContent, $matches)) {
					$matchedData = $matches[1];
				}
				$matchedData = trim($matchedData);
				if (!empty($matchedData)) {
					$res = array_map('trim', explode("\n", $matchedData));
				}
			}
		}
		return $res;
	}
	/*public function getAdminPage() {
		$tabs = $this->getModule()->getTabs();
		$activeTab = $this->getModule()->getActiveTab();
		$content = 'No tab content found - ERROR';

		if (isset($tabs[ $activeTab ]) && isset($tabs[ $activeTab ]['callback'])) {
			$content = call_user_func($tabs[ $activeTab ]['callback']);
		}

		$activeParentTabs = array();
		foreach ($tabs as $tabKey => $tab) {
			if ($tabKey == $activeTab && isset($tab['child_of'])) {
				$activeTab = $tab['child_of'];
			}
		}

		FzflFrame::_()->addJSVar('adminOptionsFzfl', 'fzflActiveTab', $activeTab);
		$this->assign('tabs', $tabs);
		$this->assign('activeTab', $activeTab);
		$this->assign('content', $content);
		$this->assign('mainUrl', $this->getModule()->getTabUrl());
		$this->assign('activeParentTabs', $activeParentTabs);
		$this->assign('breadcrumbs', FzflFrame::_()->getModule('admin_nav')->getView()->getBreadcrumbs());

		FzflFrame::_()->addScript('adminCreateTableFzfl', FzflFrame::_()->getModule('fuzfilters')->getModPath() . 'js/create-filter.js', array(), false, true);
		FzflFrame::_()->addJSVar('adminCreateTableFzfl', 'url', admin_url('admin-ajax.php'));
		FzflFrame::_()->addJSVar('adminCreateTableFzfl', 'fzflNonce', wp_create_nonce('fzfl-save-nonce'));

		parent::display('optionsAdminPage');
	}*/
	public function sortOptsSet( $a, $b ) {
		if ($a['weight'] > $b['weight']) {
			return -1;
		}
		if ($a['weight'] < $b['weight']) {
			return 1;
		}
		return 0;
	}
	public function getTabContent() {
		FzflFrame::_()->addScript('admin.mainoptions', $this->getModule()->getModPath() . 'js/admin.mainoptions.js');
		return parent::getContent('optionsAdminMain');
	}
	public function serverSettings() {
		global $wpdb;
		$this->assign('systemInfo', array(
			'Operating System' => array('value' => PHP_OS),
			'PHP Version' => array('value' => PHP_VERSION),
			'Server Software' => array('value' => ( empty($_SERVER['SERVER_SOFTWARE']) ? '' : sanitize_text_field($_SERVER['SERVER_SOFTWARE']) )),
			'MySQL' => array('value' =>  $wpdb->db_version()),
			'PHP Allow URL Fopen' => array('value' => ini_get('allow_url_fopen') ? 'Yes' : 'No'),
			'PHP Memory Limit' => array('value' => ini_get('memory_limit')),
			'PHP Max Post Size' => array('value' => ini_get('post_max_size')),
			'PHP Max Upload Filesize' => array('value' => ini_get('upload_max_filesize')),
			'PHP Max Script Execute Time' => array('value' => ini_get('max_execution_time')),
			'PHP EXIF Support' => array('value' => extension_loaded('exif') ? 'Yes' : 'No'),
			'PHP EXIF Version' => array('value' => phpversion('exif')),
			'PHP XML Support' => array('value' => extension_loaded('libxml') ? 'Yes' : 'No', 'error' => !extension_loaded('libxml')),
			'PHP CURL Support' => array('value' => extension_loaded('curl') ? 'Yes' : 'No', 'error' => !extension_loaded('curl')),
		));
		return parent::display('_serverSettings');
	}
	public function getSettingsTabContent() {
		FzflFrame::_()->addScript('admin.settings', $this->getModule()->getModPath() . 'js/admin.settings.js');
		FzflFrame::_()->addStyle('admin.settings.css', $this->getModule()->getModPath() . 'css/admin.settings.css');
		FzflFrame::_()->getModule('templates')->loadJqueryUi();
		FzflFrame::_()->addScript('notify-js', FZFL_JS_PATH . 'notify.js', array(), false, true);
		if (FzflFrame::_()->isPro()) {
			FzflFrame::_()->addJSVar('wp-color-picker', 'wpColorPickerL10n', array());
			FzflFrame::_()->addScript('admin.wp.colorpicker.alhpa.js', FZFL_JS_PATH . 'admin.wp.colorpicker.alpha.js');
			FzflFrame::_()->addStyle('loaders', FzflFrame::_()->getModule('fuzfilters')->getModPath() . 'css/loaders.css');
		}
		
		$options = FzflFrame::_()->getModule('options')->getAll();
		$this->assign('options', $options);
		$this->assign('exportAllSubscribersUrl', FzflUri::mod('subscribe', 'getWpCsvList'));
		return parent::getContent('optionsSettingsTabContent');
	}
	public function getProTabContent() {
		FzflFrame::_()->addScript('admin.settings', $this->getModule()->getModPath() . 'js/admin.settings.js');
		FzflFrame::_()->addStyle('admin.settings.css', $this->getModule()->getModPath() . 'css/admin.settings.css');
		FzflFrame::_()->getModule('templates')->loadBootstrap();
		FzflFrame::_()->getModule('templates')->loadJqueryUi();
		FzflFrame::_()->addScript('notify-js', FZFL_JS_PATH . 'notify.js', array(), false, true);

		return parent::getContent('optionsProTabContent');
	}
}
