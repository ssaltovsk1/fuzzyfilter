<?php
class FzflAdminmenu extends FzflModule {
	private $_sections = array();
	protected $_mainSlug = 'fzfl-filters';
	private $_mainCap = 'manage_options';
	private $_mainUrl = '';
	public function init() {
		parent::init();
		//add_action('admin_menu', array($this, 'initMenu'), 90);
		$plugName = plugin_basename(FZFL_DIR . FZFL_MAIN_FILE);
		add_filter('plugin_action_links_' . $plugName, array($this, 'addSettingsLinkForPlug'));
		add_action('woocommerce_settings_tabs_array', array($this, 'updateWooSettingsTabs'), 9999);
		//add_filter('woocommerce_sections_' . $this->_mainSlug, array($this, 'addAdminSections'), 9999);
		add_action('woocommerce_settings_tabs_' . $this->_mainSlug, array($this, 'getAdminPage'), 9999);
	}
	public function addSettingsLinkForPlug( $links ) {
		$mainLink = FZFL_WP_PLUGIN_URL;
		/* translators: %s: plugin name */
		$twitterStatus = sprintf(esc_html__('Cool WordPress plugins from fuzwp.com developers. I tried %s - and this was what I need! #fuzwp.com', 'fuzfilter'), FZFL_WP_PLUGIN_NAME);
		array_unshift($links, '<a href="' . esc_url($this->getMainLink()) . '">' . esc_html__('Settings', 'fuzfilter') . '</a>');
		array_push($links, '<a title="' . esc_attr__('More plugins for your WordPress site here!', 'fuzfilter') . '" href="' . esc_url($mainLink) . '" target="_blank">' . esc_html(FZFL_WP_PLUGIN_URL) . '</a>');
		array_push($links, '<a title="' . esc_attr__('Spread the word!', 'fuzfilter') . '" href="https://www.facebook.com/sharer/sharer.php?u=' . urlencode($mainLink) . '" target="_blank" class="dashicons-before dashicons-facebook-alt"></a>');
		array_push($links, '<a title="' . esc_attr__('Spread the word!', 'fuzfilter') . '" href="https://twitter.com/home?status=' . urlencode($twitterStatus) . '" target="_blank" class="dashicons-before dashicons-twitter"></a>');
		array_push($links, '<a title="' . esc_attr__('Spread the word!', 'fuzfilter') . '" href="https://plus.google.com/share?url=' . urlencode($mainLink) . '" target="_blank" class="dashicons-before dashicons-googleplus"></a>');
		return $links;
	}
	public function updateWooSettingsTabs( $tabs ) {
		$tabs[$this->_mainSlug] = __('FuzFilter', 'fuzfilter');
		return $tabs;
	}
	public function getAdminPage() {
		return $this->getView()->getAdminPage();
	}
	public function initMenu() {
		$mainCap = $this->getMainCap();
		$mainSlug = FzflDispatcher::applyFilters('adminMenuMainSlug', $this->_mainSlug);
		$mainMenuPageOptions = array(
			'page_title' => FZFL_WP_PLUGIN_NAME, 
			'menu_title' => FZFL_WP_PLUGIN_NAME, 
			'capability' => $mainCap,
			'menu_slug' => $mainSlug,
			'function' => array(FzflFrame::_()->getModule('options'), 'getAdminPage'));
		//$mainMenuPageOptions = FzflDispatcher::applyFilters('adminMenuMainOption', $mainMenuPageOptions);
		if (FzflFrame::_()->isWCLicense()) {
			add_submenu_page('woocommerce', $mainMenuPageOptions['menu_title'], $mainMenuPageOptions['menu_title'], $mainMenuPageOptions['capability'], $mainMenuPageOptions['menu_slug'], $mainMenuPageOptions['function']);
			return;
		}
	}
	public function getMainLink() {
		if (empty($this->_mainUrl)) {
			$this->_mainUrl = FzflUri::_(array('baseUrl' => admin_url('admin.php'), 'page' => 'wc-settings', 'tab' => $this->_mainSlug));
		}
		return $this->_mainUrl;
	}
	
	public function getMainSlug() {
		return $this->_mainSlug;
	}
	public function getMainCap() {
		return FzflDispatcher::applyFilters('adminMenuAccessCap', $this->_mainCap);
	}
	
	public function getSections() {
		if (empty($this->_sections)) {
			$this->_sections = FzflDispatcher::applyFilters('mainAdminSections', array(
				// example: 'main_page' => array('label' => esc_html__('Main Page', 'ai-copilot-content-generator'), 'callback' => array($this, 'getTabContent'), 'wp_icon' => 'dashicons-admin-home', 'sort_order' => 0),
			));
			foreach ($this->_sections as $key => $section) {
				if (!isset($this->_sections[ $key ]['url'])) {
					$this->_sections[ $key ]['url'] = is_array($section['callback']) ? $this->getSectionUrl( $key ) : $section['callback'];
				}
			}
			uasort($this->_sections, array($this, 'sortClb'));
		}
		return $this->_sections;
	}
	public function sortClb( $a, $b ) {
		if (isset($a['sort_order']) && isset($b['sort_order'])) {
			if ($a['sort_order'] > $b['sort_order']) {
				return 1;
			}
			if ($a['sort_order'] < $b['sort_order']) {
				return -1;
			}
		} else {
			return -1;
		}
		return 0;
	}
	public function getSection( $key ) {
		$sections = $this->getSections();
		return isset($sections[$key]) ? $sections[$key] : false;
	}
	public function getSectionContent() {
		return $this->getView()->getSectionContent();
	}
	public function getActiveSection() {
		$section = sanitize_text_field(FzflReq::getVar('sec'));
		return empty($section) ? 'fuzfilters' : $section;
	}
	public function getSectionUrl( $section = '' ) {
		return $this->getMainLink() . ( empty($section) ? '' : '&sec=' . $section );
	}
	public function setActiveTab( $tab ) {
		$this->_activeTab = $tab;
	}
}
