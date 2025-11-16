<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class FzflFuzfilters_ElementorWidget extends Widget_Base {
	
	public static $adPath = '';
	public static $labelPro = '';
	public static $scriptsLoaded = false;
	
	public function __construct ( $data = array(), $args = null ) {
		parent::__construct($data, $args);
		
		$isWooCommercePluginActivated = FzflFrame::_()->getModule('fuzfilters')->isWooCommercePluginActivated();
		if (!$isWooCommercePluginActivated) {
			return;
		}

		if (static::$scriptsLoaded) {
			return;
		}
		
		if ( !is_admin() && !( \Elementor\Plugin::$instance->preview->is_preview_mode() ) ) {
			return;
		}

		$isPro = FzflFrame::_()->isPro();
		$modPath = FzflFrame::_()->getModule('fuzfilters')->getModPath();
		$tempPath = FzflFrame::_()->getModule('templates')->getModPath();

		wp_register_script('commonFzfl', FZFL_JS_PATH . 'common.js', array('jquery'), FZFL_VERSION);
		wp_register_script('coreFzfl', FZFL_JS_PATH . 'core.js', array('jquery'), FZFL_VERSION);

		wp_register_script('tooltipster', $tempPath . 'lib/tooltipster/jquery.tooltipster.min.js', false, FZFL_VERSION);
		wp_register_style('tooltipster', $tempPath . 'lib/tooltipster/tooltipster.css', false, FZFL_VERSION);

		//addCommonAssets
		$options = FzflFrame::_()->getModule( 'options' )->getModel( 'options' )->getAll();
		wp_register_style('frontend.filters', $modPath . 'css/frontend.fuzfilters.css', false, FZFL_VERSION);
		wp_register_script('frontend.filters', $modPath . 'js/frontend.fuzfilters.js', false, FZFL_VERSION);
		if ( \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
			$code = 'var isElementorPreview=1;';
			wp_add_inline_script('frontend.filters', $code, 'before');
		}

		if ( isset( $options['content_accessibility'] ) && '1' === $options['content_accessibility']['value'] ) {
			wp_register_style('frontend.filters.accessibility', $modPath . 'css/frontend.fuzfilters.accessibility.css', false, FZFL_VERSION);
		}

		wp_register_style('frontend.multiselect', $modPath . 'css/frontend.multiselect.css', false, FZFL_VERSION);
		wp_register_script('frontend.multiselect', $modPath . 'js/frontend.multiselect.js', false, FZFL_VERSION);
		$selectedTitle = esc_attr__(( isset($options['selected_title']['value']) && ''!==$options['selected_title']['value'] ) ? $options['selected_title']['value'] : 'selected', 'fuzfilter');
		wp_add_inline_script( 'frontend.multiselect', "var fzflMultySelectedTraslate = '{$selectedTitle}';", 'before' );
		
		//loadJqueryUi
		wp_register_style('jquery-ui', FZFL_CSS_PATH . 'jquery-ui.min.css', false, FZFL_VERSION);
		wp_register_style('jquery-ui.structure', FZFL_CSS_PATH . 'jquery-ui.structure.min.css', false, FZFL_VERSION);
		wp_register_style('jquery-ui.theme', FZFL_CSS_PATH . 'jquery-ui.theme.min.css', false, FZFL_VERSION);
		wp_register_style('jquery-slider', FZFL_CSS_PATH . 'jquery-slider.css', false, FZFL_VERSION);
		wp_register_script('jquery-ui-slider', '', false, FZFL_VERSION);
			
		//addPluginCustomStyles
		$params = FzflReq::get( 'get' );
		if ( !is_admin() || ( isset($params['page']) && 'fzfl-filters' === $params['page'] ) ) {
			wp_register_style('custom.filters', $modPath . 'css/custom.fuzfilters.css', false, FZFL_VERSION);
		}

		//addScriptsContent
		if ( $isPro ) {
			$modPathPRO = FzflFrame::_()->getModule('fuzfilterpro')->getModPath();		
			wp_register_script('frontend.filters.pro', $modPathPRO . 'js/frontend.fuzfilters.pro.js', array('frontend.filters'), FZFL_VERSION, true);
			wp_localize_script('frontend.filters.pro', 'fzflTraslate', array(
				'ShowMore'  => __( 'Show More', 'fuzfilter' ),
				'ShowFewer' => __( 'Show Fewer', 'fuzfilter' ),
			));
			wp_register_style('frontend.filters.pro', $modPathPRO . 'css/frontend.fuzfilters.pro.css', false, FZFL_VERSION);
			wp_register_style('custom.filters.pro', $modPathPRO . 'css/custom.fuzfilters.pro.css', false, FZFL_VERSION);
			wp_register_script('jquery-ui-autocomplete', '', false, FZFL_VERSION);
			wp_register_style('jquery-ui-autocomplete', $modPathPRO . 'css/jquery-ui-autocomplete.css', false, FZFL_VERSION);
			wp_register_script('ion.slider', $modPathPRO . 'js/ion.rangeSlider.min.js', false, FZFL_VERSION);
			wp_register_style('ion.slider', $modPathPRO . 'css/ion.rangeSlider.css', false, FZFL_VERSION);
		
		}
		
		if (!$isPro) {
			static::$adPath = FzflFrame::_()->getModule('fuzfilters')->getModPath() . 'img/ad/';
			static::$labelPro = ' Pro';
		}
		static::$scriptsLoaded = true;	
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

	public function get_script_depends() {
		return array('commonFzfl', 'coreFzfl', 'jquery-ui-slider', 'tooltipster', 'frontend.filters', 'frontend.multiselect', 'frontend.filters.pro', 'jquery-ui-autocomplete', 'ion.slider');
	}

	public function get_style_depends() {
		return array('frontend.filters', 'tooltipster', 'frontend.filters.accessibility', 'frontend.multiselect', 'frontend.filters.pro',
			 'jquery-ui', 'jquery-ui.structure', 'jquery-ui.theme', 'jquery-slider', 'custom.filters', 'custom.filters.pro', 'jquery-ui-autocomplete', 'ion.slider');
	}
	
	public function get_name() {
		return 'fuzfilters';
	}
	
	public function get_title() {
		return __( 'Fuzfilters', 'fuzfilter' );
	}
	
	public function get_icon() {
		return 'eicon-table-of-contents';
	}
	
	public function get_keywords() {
		return array( 'fuzfilters', 'filter', 'woocommerce' );
	}
	
	public function get_categories() {
		return array( 'general', 'woocommerce-elements' );
	}
	
	public function is_reload_preview_required() {
		return true;
	}
	
	protected function register_controls() {
		if (!is_admin()) {
			return false;
		}
		list( $filtersOpts ) = $this->getFiltersSettings();
		
		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'Select Fuzfilter', 'fuzfilter' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			)
		);
		
		$this->add_control(
			'filter_id',
			array(
				'label' => __( 'Select Filter', 'fuzfilter' ),
				'type' => Controls_Manager::SELECT,
				'options' => $filtersOpts,
				'default' => 0,
			)
		);
		
		$this->add_control(
			'filter_name',
			array(
				'label' => __( 'Filter Name', 'fuzfilter' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter product filter name', 'fuzfilter' ),
				'default' => '',
				'label_block' => true,
				'condition' => array(
					'filter_id' => 'new',
				),
			)
		);
		
		$this->add_control(
			'filter_create',
			array(
				'label' => __( 'Create Filter', 'fuzfilter' ),
				'type' => Controls_Manager::BUTTON,
				'separator' => 'none',
				'text' => __( 'Create', 'fuzfilter' ),
				'button_type' => 'success',
				'event' => 'createFilter',
				'condition' => array(
					'filter_id' => 'new',
				),
			)
		);

		$this->end_controls_section();
		
		$this->addFuzFilterContentTabControls();
		
		$this->addFuzFilterStyleTabControls();
		
		$this->addFuzFilterAndvancedTabControls();
	}
	
	protected function render() {
		$shortcode = $this->get_settings_for_display( 'filter_id' );
		?>
		<div class="elementor-fuzfilters"><?php echo $shortcode ? do_shortcode( '[fzfl-filters id="' . $shortcode . '"]' ) : ''; ?></div>
		<?php
	}
	
	public function render_plain_content() {
		$shortcode = $this->get_settings_for_display( 'filter_id' );
		echo $shortcode ? do_shortcode( '[fzfl-filters id="' . $shortcode . '"]' ) : '';
	}
	
	protected function content_template() {}
	
	public function addFuzFilterContentTabControls() {
		$this->start_controls_section(
			'section_filters',
			array(
				'label' => 'Filters',
				'tab' => Controls_Manager::TAB_CONTENT,
			)
		);
		
		$this->add_control(
			'filter_trigger',
			array(
				'type' => Controls_Manager::TEXT,
				'default' => '',
				'label_block' => false,
			)
		);
		
		$this->add_control(
			'filters_raw',
			array(
				'type' => Controls_Manager::RAW_HTML,
				'raw' => FzflFrame::_()->getModule('fuzfilters')->getView()->getContent('fuzfiltersEditTabElementorFilters'),
			)
		);
		
		$this->add_control(
			'filter_save',
			array(
				'type' => Controls_Manager::BUTTON,
				'separator' => 'none',
				'text' => __( 'Save', 'fuzfilter' ),
				'button_type' => 'success',
				'event' => 'saveFilter',
				'label_block' => false,
				'condition' => array(
					'filter_id!' => 'new',
				),
			)
		);
		
		$this->end_controls_section();
	}
	
	public function addFuzFilterStyleTabControls() {
		
		$this->start_controls_section(
			'section_options',
			array(
				'label' => 'Options',
				'tab' => Controls_Manager::TAB_STYLE,
			)
		);
		
		$this->add_control(
			'filter_options_trigger',
			array(
				'type' => Controls_Manager::TEXT,
				'default' => '',
				'label_block' => false,
			)
		);
		
		$this->add_control(
			'filters_raw_options',
			array(
				'type' => Controls_Manager::RAW_HTML,
				'raw' => FzflFrame::_()->getModule('fuzfilters')->getView()->getContent('fuzfiltersEditTabElementorOptions'),
			)
		);
		
		$this->add_control(
			'filter_save_options',
			array(
				'type' => Controls_Manager::BUTTON,
				'separator' => 'none',
				'text' => __( 'Save', 'fuzfilter' ),
				'button_type' => 'success',
				'event' => 'saveFilter',
				'label_block' => false,
				'condition' => array(
					'filter_id!' => 'new',
				),
			)
		);
		
		$this->end_controls_section();
	}
	
	public function addFuzFilterAndvancedTabControls() {
		$this->start_controls_section(
			'section_design',
			array(
				'label' => __( 'Design', 'fuzfilter' ),
				'tab' => Controls_Manager::TAB_ADVANCED,
			)
		);
		
		$this->add_control(
			'filter_design_trigger',
			array(
				'type' => Controls_Manager::TEXT,
				'default' => '',
				'label_block' => false,
			)
		);
		
		$this->add_control(
			'filters_raw_design',
			array(
				'type' => Controls_Manager::RAW_HTML,
				'raw' => FzflFrame::_()->getModule('fuzfilters')->getView()->getContent('fuzfiltersEditTabElementorDesign'),
			)
		);
		
		$this->add_control(
			'filter_save_design',
			array(
				'type' => Controls_Manager::BUTTON,
				'separator' => 'none',
				'text' => __( 'Save', 'fuzfilter' ),
				'button_type' => 'success',
				'event' => 'saveFilter',
				'label_block' => false,
				'condition' => array(
					'filter_id!' => 'new',
				),
			)
		);
		
		$this->end_controls_section();
	}
}
