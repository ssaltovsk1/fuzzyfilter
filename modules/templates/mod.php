<?php
class FzflTemplates extends FzflModule {
	protected $_styles = array();
	private $_cdnUrl = '';


	public function __construct( $d ) {
		parent::__construct($d);
		$this->getCdnUrl();	// Init CDN URL
	}
	public function getCdnUrl() {
		if (empty($this->_cdnUrl)) {
			if ((int) FzflFrame::_()->getModule('options')->get('use_local_cdn')) {
				$uploadsDir = wp_upload_dir( null, false );
				$this->_cdnUrl = $uploadsDir['baseurl'] . '/' . FZFL_CODE . '/';
				if (FzflUri::isHttps()) {
					$this->_cdnUrl = str_replace('http://', 'https://', $this->_cdnUrl);
				}
				FzflDispatcher::addFilter('externalCdnUrl', array($this, 'modifyExternalToLocalCdn'));
			} else {
				$this->_cdnUrl = ( FzflUri::isHttps() ? 'https' : 'http' ) . '://fuzwp-14700.kxcdn.com/';
			}
		}
		return $this->_cdnUrl;
	}
	public function modifyExternalToLocalCdn( $url ) {
		$url = str_replace(
			array('https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css'),
			array(FzflFrame::_()->getModule('templates')->getModPath() . 'css'),
			$url);
		return $url;
	}
	public function init() {
		if (is_admin()) {
			$isAdminPlugOptsPage = FzflFrame::_()->isAdminPlugOptsPage();
			if ($isAdminPlugOptsPage) {
				$this->loadCoreJs();
				$this->loadAdminCoreJs();
				$this->loadCoreCss();
				$this->loadChosenSelects();
				FzflFrame::_()->addScript('adminOptionsFzfl', FZFL_JS_PATH . 'admin.options.js', array(), false, true);
				add_action('admin_enqueue_scripts', array($this, 'loadMediaScripts'));
				add_action('init', array($this, 'connectAdditionalAdminAssets'));
			}
			// Some common styles - that need to be on all admin pages - be careful with them
			FzflFrame::_()->addStyle('fuzwp-for-all-admin-' . FZFL_CODE, FZFL_CSS_PATH . 'fuzwp-for-all-admin.css');
		}
		parent::init();
	}
	public function connectAdditionalAdminAssets() {
		if (is_rtl()) {
			FzflFrame::_()->addStyle('styleFzfl-rtl', FZFL_CSS_PATH . 'style-rtl.css');
		}
	}
	public function loadMediaScripts() {
		if (function_exists('wp_enqueue_media')) {
			wp_enqueue_media();
		}
	}
	public function loadAdminCoreJs() {
		FzflFrame::_()->addScript('jquery-ui-dialog');
		FzflFrame::_()->addScript('jquery-ui-slider');
		FzflFrame::_()->addScript('icheck', FZFL_JS_PATH . 'icheck.min.js', array('wp-i18n', 'jquery-ui-widget', 'iris'));
		FzflFrame::_()->addScript('wp-color-picker');
	}
	public function loadColorpickerAlpha() {
		FzflFrame::_()->addScript('admin.wp.colorpicker.alhpa.js', FZFL_JS_PATH . 'admin.wp.colorpicker.alpha.js', array('wp-color-picker'));
			$colorPickerStrings = array(
			'clear'            => __( 'Clear', 'fuzfilter' ),
			'clearAriaLabel'   => __( 'Clear color', 'fuzfilter' ),
			'defaultString'    => __( 'Default', 'fuzfilter' ),
			'defaultAriaLabel' => __( 'Select default color', 'fuzfilter' ),
			'pick'             => __( 'Select Color', 'fuzfilter' ),
			'defaultLabel'     => __( 'Color value', 'fuzfilter' ),
		);
		FzflFrame::_()->addJSVar('wp-color-picker', 'wpColorPickerL10n', $colorPickerStrings);
		//wp_localize_script( 'admin.wp.colorpicker.alhpa.js', 'wpColorPickerL10n', $colorPickerStrings );
	}
	public function loadCoreJs() {
		FzflFrame::_()->addScript('jquery');

		FzflFrame::_()->addScript('commonFzfl', FZFL_JS_PATH . 'common.js', array('jquery'));
		FzflFrame::_()->addScript('coreFzfl', FZFL_JS_PATH . 'core.js', array('jquery'));

		$ajaxurl = admin_url('admin-ajax.php');
		$jsData = array(
			'siteUrl'					=> FZFL_SITE_URL,
			'imgPath'					=> FZFL_IMG_PATH,
			'cssPath'					=> FZFL_CSS_PATH,
			'loader'					=> FZFL_LOADER_IMG,
			'close'						=> FZFL_IMG_PATH . 'cross.gif',
			'ajaxurl'					=> $ajaxurl,
			'options'					=> FzflFrame::_()->getModule('options')->getAllowedPublicOptions(),
			'FZFL_CODE'					=> FZFL_CODE,
			'jsPath'					=> FZFL_JS_PATH,
		);
		if (is_admin()) {
			$jsData['isPro'] = FzflFrame::_()->isPro();
			$jsData['isWCLicense'] = FzflFrame::_()->isWCLicense();
		}
		$jsData = FzflDispatcher::applyFilters('jsInitVariables', $jsData);
		FzflFrame::_()->addJSVar('coreFzfl', 'FZFL_DATA', $jsData);
		$this->loadTooltipster();
	}
	public function loadTooltipster() {
		FzflFrame::_()->addScript('tooltipster', FzflFrame::_()->getModule('templates')->getModPath() . 'lib/tooltipster/jquery.tooltipster.min.js');
		FzflFrame::_()->addStyle('tooltipster', FzflFrame::_()->getModule('templates')->getModPath() . 'lib/tooltipster/tooltipster.css');
	}
	public function loadSlimscroll() {
		FzflFrame::_()->addScript('jquery.slimscroll', FZFL_JS_PATH . 'slimscroll.min.js');
	}
	public function loadCodemirror() {
		$modPath = FzflFrame::_()->getModule('templates')->getModPath();
		FzflFrame::_()->addStyle('fzflCodemirror', $modPath . 'lib/codemirror/codemirror.css');
		FzflFrame::_()->addStyle('codemirror-addon-hint', $modPath . 'lib/codemirror/addon/hint/show-hint.css');
		FzflFrame::_()->addScript('fzflCodemirror', $modPath . 'lib/codemirror/codemirror.js');
		FzflFrame::_()->addScript('codemirror-addon-show-hint', $modPath . 'lib/codemirror/addon/hint/show-hint.js');
		FzflFrame::_()->addScript('codemirror-addon-xml-hint', $modPath . 'lib/codemirror/addon/hint/xml-hint.js');
		FzflFrame::_()->addScript('codemirror-addon-html-hint', $modPath . 'lib/codemirror/addon/hint/html-hint.js');
		FzflFrame::_()->addScript('codemirror-mode-xml', $modPath . 'lib/codemirror/mode/xml/xml.js');
		FzflFrame::_()->addScript('codemirror-mode-javascript', $modPath . 'lib/codemirror/mode/javascript/javascript.js');
		FzflFrame::_()->addScript('codemirror-mode-css', $modPath . 'lib/codemirror/mode/css/css.js');
		FzflFrame::_()->addScript('codemirror-mode-htmlmixed', $modPath . 'lib/codemirror/mode/htmlmixed/htmlmixed.js');
	}
	public function loadCoreCss( $isElementorEditor = false ) {
		$this->_styles = array(
			'styleFzfl'			=> array('path' => FZFL_CSS_PATH . 'style.css', 'for' => 'admin'),
			'fuzwp-uiFzfl'	=> array('path' => FZFL_CSS_PATH . 'fuzwp-ui.css', 'for' => 'admin'),
			'dashicons'			=> array('for' => 'admin'),
			'bootstrap-alerts'	=> array('path' => FZFL_CSS_PATH . 'bootstrap-alerts.css', 'for' => 'admin'),
			'icheck'			=> array('path' => FZFL_CSS_PATH . 'jquery.icheck.css', 'for' => 'admin'),
			'wp-color-picker'	=> array('for' => 'admin'),
		);
		foreach ($this->_styles as $s => $sInfo) {
			if ($isElementorEditor) {
				$sInfo['for'] = '';
			}
			if (!empty($sInfo['path'])) {
				FzflFrame::_()->addStyle($s, $sInfo['path']);
			} else {
				FzflFrame::_()->addStyle($s);
			}
		}
		$this->loadFontAwesome();
	}
	public function loadJqueryUi( $slider = true ) {
		FzflFrame::_()->addStyle('jquery-ui', FZFL_CSS_PATH . 'jquery-ui.min.css');
		FzflFrame::_()->addStyle('jquery-ui.structure', FZFL_CSS_PATH . 'jquery-ui.structure.min.css');
		FzflFrame::_()->addStyle('jquery-ui.theme', FZFL_CSS_PATH . 'jquery-ui.theme.min.css');
		if ($slider) {
			FzflFrame::_()->addStyle('jquery-slider', FZFL_CSS_PATH . 'jquery-slider.css');
		}
	}
	public function loadJqGrid() {
		static $loaded = false;
		if (!$loaded) {
			$this->loadJqueryUi();
			FzflFrame::_()->addScript('jq-grid', FzflFrame::_()->getModule('templates')->getModPath() . 'lib/jqgrid/jquery.jqGrid.min.js');
			FzflFrame::_()->addStyle('jq-grid', FzflFrame::_()->getModule('templates')->getModPath() . 'lib/jqgrid/ui.jqgrid.css');
			$langToLoad = FzflUtils::getLangCode2Letter();
			$availableLocales = array('ar', 'bg', 'bg1251', 'cat', 'cn', 'cs', 'da', 'de', 'dk', 'el', 'en', 'es', 'fa', 'fi', 'fr', 'gl', 'he', 'hr', 'hr1250', 'hu', 'id', 'is', 'it', 'ja', 'kr', 'lt', 'mne', 'nl', 'no', 'pl', 'pt', 'pt', 'ro', 'ru', 'sk', 'sr', 'sr', 'sv', 'th', 'tr', 'tw', 'ua', 'vi');
			if (!in_array($langToLoad, $availableLocales)) {
				$langToLoad = 'en';
			}
			FzflFrame::_()->addScript('jq-grid-lang', FzflFrame::_()->getModule('templates')->getModPath() . 'lib/jqgrid/i18n/grid.locale-' . $langToLoad . '.js');
			$loaded = true;
		}
	}
	public function loadFontAwesome() {
		//FzflFrame::_()->addStyle('font-awesomeFzfl', FzflDispatcher::applyFilters('externalCdnUrl', 'https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css'));
		FzflFrame::_()->addStyle('font-awesomeFzfl', FzflFrame::_()->getModule('templates')->getModPath() . 'css/font-awesome.min.css');
	}
	public function loadChosenSelects() {
		FzflFrame::_()->addStyle('jquery.chosen', FzflFrame::_()->getModule('templates')->getModPath() . 'lib/chosen/chosen.min.css');
		FzflFrame::_()->addScript('jquery.chosen', FzflFrame::_()->getModule('templates')->getModPath() . 'lib/chosen/chosen.jquery.min.js');
	}
	public function loadDatePicker() {
		FzflFrame::_()->addScript('jquery-ui-datepicker');
	}
	public function loadJqplot() {
		static $loaded = false;
		if (!$loaded) {
			$jqplotDir = FzflFrame::_()->getModule('templates')->getModPath() . 'lib/jqplot/';

			FzflFrame::_()->addStyle('jquery.jqplot', $jqplotDir . 'jquery.jqplot.min.css');

			FzflFrame::_()->addScript('jplot', $jqplotDir . 'jquery.jqplot.min.js');
			FzflFrame::_()->addScript('jqplot.canvasAxisLabelRenderer', $jqplotDir . 'jqplot.canvasAxisLabelRenderer.min.js');
			FzflFrame::_()->addScript('jqplot.canvasTextRenderer', $jqplotDir . 'jqplot.canvasTextRenderer.min.js');
			FzflFrame::_()->addScript('jqplot.dateAxisRenderer', $jqplotDir . 'jqplot.dateAxisRenderer.min.js');
			FzflFrame::_()->addScript('jqplot.canvasAxisTickRenderer', $jqplotDir . 'jqplot.canvasAxisTickRenderer.min.js');
			FzflFrame::_()->addScript('jqplot.highlighter', $jqplotDir . 'jqplot.highlighter.min.js');
			FzflFrame::_()->addScript('jqplot.cursor', $jqplotDir . 'jqplot.cursor.min.js');
			FzflFrame::_()->addScript('jqplot.barRenderer', $jqplotDir . 'jqplot.barRenderer.min.js');
			FzflFrame::_()->addScript('jqplot.categoryAxisRenderer', $jqplotDir . 'jqplot.categoryAxisRenderer.min.js');
			FzflFrame::_()->addScript('jqplot.pointLabels', $jqplotDir . 'jqplot.pointLabels.min.js');
			FzflFrame::_()->addScript('jqplot.pieRenderer', $jqplotDir . 'jqplot.pieRenderer.min.js');
			$loaded = true;
		}
	}
	public function loadSortable() {
		static $loaded = false;
		if (!$loaded) {
			FzflFrame::_()->addScript('jquery-ui-core');
			FzflFrame::_()->addScript('jquery-ui-widget');
			FzflFrame::_()->addScript('jquery-ui-mouse');

			FzflFrame::_()->addScript('jquery-ui-draggable');
			FzflFrame::_()->addScript('jquery-ui-sortable');
			$loaded = true;
		}
	}
	public function loadMagicAnims() {
		static $loaded = false;
		if (!$loaded) {
			FzflFrame::_()->addStyle('magic.anim', FzflFrame::_()->getModule('templates')->getModPath() . 'css/magic.min.css');
			$loaded = true;
		}
	}
	public function loadCssAnims() {
		static $loaded = false;
		if (!$loaded) {
			FzflFrame::_()->addStyle('animate.styles', 'https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.4.0/animate.min.css');
			$loaded = true;
		}
	}
	public function loadBootstrapSimple() {
		static $loaded = false;
		if (!$loaded) {
			FzflFrame::_()->addStyle('bootstrap-simple', FZFL_CSS_PATH . 'bootstrap-simple.css');
			$loaded = true;
		}
	}
	public function loadBootstrap() {
		static $loaded = false;
		if (!$loaded) {
			FzflFrame::_()->addStyle('bootstrap.min', FZFL_CSS_PATH . 'bootstrap.min.css');
			$loaded = true;
		}
	}
	public function loadGoogleFont( $font ) {
		static $loaded = array();
		if (!isset($loaded[ $font ])) {
			FzflFrame::_()->addStyle('google.font.' . str_replace(array(' '), '-', $font), 'https://fonts.googleapis.com/css?family=' . urlencode($font));
			$loaded[ $font ] = 1;
		}
	}
	public function loadBxSlider() {
		static $loaded = false;
		if (!$loaded) {
			FzflFrame::_()->addStyle('bx-slider', FZFL_JS_PATH . 'bx-slider/jquery.bxslider.css');
			FzflFrame::_()->addScript('bx-slider', FZFL_JS_PATH . 'bx-slider/jquery.bxslider.min.js');
			$loaded = true;
		}
	}
}
