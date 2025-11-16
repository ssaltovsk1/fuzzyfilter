<?php
class FzflFuzfilters_Widget extends FzflModule {
	public function init() {
		parent::init();
		add_action('widgets_init', array($this, 'registerWidget'));
		if (did_action('elementor/loaded')) {
			add_action('elementor/widgets/register', array($this, 'registerElementorWidget'));
			
		}
		add_action( 'elementor/editor/before_enqueue_scripts', array($this, 'fuzfiltersElementorEditorScripts') );
	}
	public function registerWidget() {
		require_once __DIR__ . '/elementor/widget.php';
		return register_widget('FzflFuzfiltersWidget');
	}
	private function includeElementorWidgetsFiles() {
		require_once __DIR__ . '/elementor/fuzfilters.php';
	}
	public function registerElementorWidget() {
		$this->includeElementorWidgetsFiles();
		\Elementor\Plugin::instance()->widgets_manager->register( new FzflFuzfilters_ElementorWidget() );
	}
	public function fuzfiltersElementorEditorScripts() {
		if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			$isPro = FzflFrame::_()->isPro();
			$modPath = FzflFrame::_()->getModule('fuzfilters')->getModPath();
			$modPathW = FzflFrame::_()->getModule('fuzfilters_widget')->getModPath();

			FzflFrame::_()->getModule('templates')->loadCoreJs();
			FzflFrame::_()->getModule('templates')->loadAdminCoreJs();
			wp_enqueue_style( 'wp-color-picker' );

			FzflFrame::_()->getModule('templates')->loadCoreCss();
			FzflFrame::_()->getModule('templates')->loadChosenSelects();
			FzflFrame::_()->addScript('notify-js', FZFL_JS_PATH . 'notify.js', array(), false, true);
			FzflFrame::_()->addScript('chosen.order.jquery.min.js', $modPath . 'js/chosen.order.jquery.min.js');
			FzflFrame::_()->addJSVar('wp-color-picker', 'wpColorPickerL10n', array());
			FzflFrame::_()->addScript('admin.filters', $modPath . 'js/admin.fuzfilters.js', array('wp-color-picker'));
			FzflFrame::_()->addScript('admin.wp.colorpicker.alhpa.js', FZFL_JS_PATH . 'admin.wp.colorpicker.alpha.js', array('wp-color-picker'), FZFL_VERSION);

			FzflFrame::_()->addStyle('admin.filters', $modPath . 'css/admin.fuzfilters.css');
			FzflFrame::_()->addStyle('frontend.multiselect', $modPath . 'css/frontend.multiselect.css');
			FzflFrame::_()->addScript('frontend.multiselect', $modPath . 'js/frontend.multiselect.js');
			
			if ( $isPro ) {
				$modPathPRO = FzflFrame::_()->getModule('fuzfilterpro')->getModPath();
				$modDirPRO = FzflFrame::_()->getModule('fuzfilterpro')->getModDir();
				FzflFrame::_()->addScript('admin.filters.pro', $modPathPRO . 'js/admin.fuzfilters.pro.js', array('jquery'));
				FzflFrame::_()->addStyle('admin.filters.pro', $modPathPRO . 'css/admin.fuzfilters.pro.css');
				$jsData = file_exists($modDirPRO . 'files/fontAwesomeList.txt') ? file($modDirPRO . 'files/fontAwesomeList.txt') : array();
				if (!empty($jsData)) {
					$jsData = array_map(function( $item ) {
						return 'fa-' . trim($item); 
					}, $jsData);
				}
				FzflFrame::_()->addJSVar('admin.filters.pro', 'FONT_AWESOME_DATA', $jsData);
			}
			
			FzflFrame::_()->addStyle('admin.fuzfilters.elementor', $modPathW . 'css/admin.fuzfilters.elementor.css', false, FZFL_VERSION);
			FzflFrame::_()->addScript('admin.fuzfilters.elementor', $modPathW . 'js/admin.fuzfilters.elementor.js', array('admin.filters'), FZFL_VERSION, true);
			
			FzflFrame::_()->addJSVar('admin.filters', 'isElementorEditMode', '1');

			FzflFrame::_()->addJSVar('admin.filters', 'url', admin_url('admin-ajax.php'));
			list( $filtersOpts, $filtersSettings ) = $this->getFiltersSettings();
			FzflFrame::_()->addJSVar('admin.filters', 'filtersSettings', $filtersSettings);
			FzflFrame::_()->addJSVar('admin.filters', 'fzflNonce', wp_create_nonce('fzfl-save-nonce'));
		}

	}
	protected function getFiltersSettings() {
		$filters = FzflFrame::_()->getModule('fuzfilters')->getModel()->getFromTbl();
		$filtersOpts = array();
		$filtersOpts[0] = 'Select';
		$filtersOpts['new'] = 'Create New';
		$filtersSettings = array();
		foreach ($filters as $filter) {
			$filtersOpts[ $filter['id'] ] = $filter['title'];
			$filtersSettings[ $filter['id'] ] = unserialize($filter['setting_data']);
		}
		
		return array( $filtersOpts, $filtersSettings );
	}
	
}
