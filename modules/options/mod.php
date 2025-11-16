<?php
class FzflOptions extends FzflModule {
	private $_tabs = array();
	private $_options = array();
	private $_optionsToCategoires = array();	// For faster search

	public function init() {
		add_action('init', array($this, 'startSession'), -1);
		add_action('init', array($this, 'initAllOptValues'), 99);	// It should be init after all languages was inited (frame::connectLang)
		FzflDispatcher::addFilter('mainAdminSections', array($this, 'addAdminSections'));
	}

	public function startSession() {
		$isMultiLogicOr = false;
		$filters        = FzflFrame::_()->getModule( 'fuzfilters' )->getModel()->getFromTbl();

		foreach ( $filters as $filter ) {
			$filtersSettings = unserialize( $filter['setting_data'] );
			$multiLogic      = $this->getFilterSetting( $filtersSettings['settings'], 'f_multi_logic', 'and' );

			if ( 'or' === $multiLogic ) {
				$isMultiLogicOr = true;
				break;
			}

		}

		if ( $isMultiLogicOr ) {
			FzflReq::startSession();
		}
	}

	public function initAllOptValues() {
		// Just to make sure - that we loaded all default options values
		$this->getAll();
	}
	/**
	 * This method provides fast access to options model method get
	 *
	 * @see optionsModel::get($d)
	 */
	public function get( $code ) {
		return $this->getModel()->get($code);
	}
	/**
	 * This method provides fast access to options model method get
	 *
	 * @see optionsModel::get($d)
	 */
	public function isEmpty( $code ) {
		return $this->getModel()->isEmpty($code);
	}
	public function getAllowedPublicOptions() {
		$allowKeys = array('add_love_link', 'disable_autosave');
		$res = array();
		foreach ($allowKeys as $k) {
			$res[ $k ] = $this->get($k);
		}
		return $res;
	}
	/*public function getAdminPage() {
		if (!FzflInstaller::isUsed()) {
			FzflInstaller::setUsed();	// Show this welcome page - only one time
			FzflFrame::_()->getModule('options')->getModel()->save('plug_welcome_show', time());	// Remember this
		}
		return $this->getView()->getAdminPage();
	}*/
	public function addAdminSections( $sections ) {
		$sections['settings'] = array(
			'label' => esc_html__('Settings', 'fuzfilter'), 'callback' => array($this, 'getSettingsTabContent'), 'save_button' => true, 'sort_order' => 30,
		);
		return $sections;
	}
	public function getSettingsTabContent() {
		return $this->getView()->getSettingsTabContent();
	}
	public function getProTabContent() {
		return $this->getView()->getProTabContent();
	}
	/*public function getTabs() {
		if (empty($this->_tabs)) {
			$this->_tabs = FzflDispatcher::applyFilters('mainAdminTabs', array(
				// example: 'main_page' => array('label' => esc_html__('Main Page', 'fuzfilter'), 'callback' => array($this, 'getTabContent'), 'wp_icon' => 'dashicons-admin-home', 'sort_order' => 0),
			));
			foreach ($this->_tabs as $tabKey => $tab) {
				if (!isset($this->_tabs[ $tabKey ]['url'])) {
					$this->_tabs[ $tabKey ]['url'] = is_array($tab['callback']) ? $this->getTabUrl( $tabKey ) : $tab['callback'];
				}
			}
			uasort($this->_tabs, array($this, 'sortTabsClb'));
		}
		return $this->_tabs;
	}
	public function sortTabsClb( $a, $b ) {
		if (isset($a['sort_order']) && isset($b['sort_order'])) {
			if ($a['sort_order'] > $b['sort_order']) {
				return 1;
			}
			if ($a['sort_order'] < $b['sort_order']) {
				return -1;
			}
		}
		return 0;
	}
	public function getTab( $tabKey ) {
		$this->getTabs();
		return isset($this->_tabs[ $tabKey ]) ? $this->_tabs[ $tabKey ] : false;
	}*/
	/*public function getTabContent() {
		return $this->getView()->getTabContent();
	}
	public function getActiveTab() {
		$reqTab = sanitize_text_field(FzflReq::getVar('tab'));
		return empty($reqTab) ? 'fuzfilters' : $reqTab;
	}
	public function getTabUrl( $tab = '' ) {
		static $mainUrl;
		if (empty($mainUrl)) {
			$mainUrl = FzflFrame::_()->getModule('adminmenu')->getMainLink();
		}
		return empty($tab) ? $mainUrl : $mainUrl . '&tab=' . $tab;
	}*/
	public function getRolesList() {
		if (!function_exists('get_editable_roles')) {
			require_once( ABSPATH . '/wp-admin/includes/user.php' );
		}
		return get_editable_roles();
	}
	public function getAvailableUserRolesSelect() {
		$rolesList = $this->getRolesList();
		$rolesListForSelect = array();
		foreach ($rolesList as $rKey => $rData) {
			$rolesListForSelect[ $rKey ] = $rData['name'];
		}
		return $rolesListForSelect;
	}
	public function getAll() {
		if (empty($this->_options)) {
			$defSendmailPath = @ini_get('sendmail_path');
			if ( empty($defSendmailPath) && !stristr($defSendmailPath, 'sendmail') ) {
				$defSendmailPath = '/usr/sbin/sendmail';
			}
			$this->_options = FzflDispatcher::applyFilters('optionsDefine', array(
				'general' => array(
					'label' => esc_html__('General', 'fuzfilter'),
					'opts' => array(
						'send_stats' => array(
							'label' => esc_html__(
							'Send usage statistics',
							'fuzfilter'),
							'desc' => esc_html__('Send information about what plugin options you prefer to use, this will help us make our solution better for You.', 'fuzfilter'),
							'def' => '0',
							'html' => 'checkboxHiddenVal'
						),
						'count_product_shop' => array(
							'label' => esc_html__(
							'Set number of displayed products', 'fuzfilter'),
							'desc' => esc_html__('Set number of displayed products. Leave blank for the default value.', 'fuzfilter'),
							'def' => '',
							'html' => 'input'
						),
						'move_sidebar' => array(
							'label' => esc_html__(
							'Move Sidebar To Top For Mobile',
							'fuzfilter'),
							'desc' => esc_html__('Turn on if you want the sidebar to appear above content on mobile devices. Some themes do not have blocks required for this option.', 'fuzfilter'),
							'def' => '0',
							'html' => 'checkboxHiddenVal'
						),
						'not_found_products_message' => array(
							'label' => esc_html__(
							'Display a message about not found products',
							'fuzfilter'),
							'desc' => esc_html__('If no products were found, display a message about it', 'fuzfilter'),
							'def' => '0',
							'html' => 'checkboxHiddenVal'
						),
						'content_accessibility' => array(
							'label' => esc_html__( 'Generate HTML based on WCAG standards', 'fuzfilter' ),
							'desc'  => esc_html__( 'Use Web Content Accessibility Guidelines', 'fuzfilter' ),
							'def'   => '0',
							'html'  => 'checkboxHiddenVal',
						),
						'disable_clean_rocket_cache' => array(
							'label' => esc_html__( 'Disable clearing WP Rocket cache', 'fuzfilter' ),
							'desc'  => esc_html__( 'Disable clearing WP Rocket cache by saving filter settings', 'fuzfilter' ),
							'def'   => '0',
							'html'  => 'checkboxHiddenVal',
						),
						'disable_plugin_sorting' => array(
							'label' => esc_html__( 'Disable plugin sorting', 'fuzfilter' ),
							'desc'  => esc_html__( 'If this option is enabled, then the Product Filter by WBW will not use its sorting functionality. Woocommerce or other plugins sorting algorithms will be used.', 'fuzfilter' ),
							'def'   => '0',
							'html'  => 'checkboxHiddenVal',
						),
						'index_group_bundle' => array(
							'label' => esc_html__( 'Indexing stockstatus for Grouped+Bundle Products', 'fuzfilter' ),
							'desc'  => esc_html__( 'If you have groupped products and have bundle products in them and you go to properly index the stockstatus of these groupped products, then enable this option. Attention: enable this option only if it is really necessary, as it can significantly slow down the indexing process.', 'fuzfilter' ),
							'def'   => '0',
							'html'  => 'checkboxHiddenVal',
						),
					),
				),
			));
			if (class_exists('WooCommerceB2B')) {
				$this->_options['general']['opts']['use_wcb2b_prices'] = array(
					'label' => esc_html__( 'Use WooCommerce B2B prices', 'fuzfilter' ),
					'desc'  => esc_html__( 'If you are using the WooCommerce B2B plugin and want the WBW Filter plugin to work with price lists created by this plugin, enable this option and resave the filter with the price block and then start indexing.', 'fuzfilter' ),
					'def'   => '0',
					'html'  => 'checkboxHiddenVal',
				);
			}
			$isPro = FzflFrame::_()->isPro();
			foreach ($this->_options as $catKey => $cData) {
				foreach ($cData['opts'] as $optKey => $opt) {
					$this->_optionsToCategoires[ $optKey ] = $catKey;
					if (isset($opt['pro']) && !$isPro) {
						$this->_options[ $catKey ]['opts'][ $optKey ]['pro'] = '';
					}
				}
			}
			$this->getModel()->fillInValues( $this->_options );
		}
		return $this->_options;
	}
	public function getFullCat( $cat ) {
		$this->getAll();
		return isset($this->_options[ $cat ]) ? $this->_options[ $cat ] : false;
	}
	public function getCatOpts( $cat ) {
		$opts = $this->getFullCat($cat);
		return $opts ? $opts['opts'] : false;
	}
}
