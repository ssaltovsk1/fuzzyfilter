<?php
class FzflStatistics extends FzflModule {
	public function init() {
		parent::init();
		FzflDispatcher::addFilter('mainAdminSections', array($this, 'addAdminSections'));
		FzflDispatcher::addFilter('prepareFilterListTitle', array($this, 'prepareFilterListTitle'), 10, 2);
		FzflDispatcher::addAction( 'saveStatistics', array( $this, 'saveStatistics' ), 10, 2 );
	}
	
	public function addAdminSections( $sections ) {
		$show = true;
		if ( function_exists('is_multisite') && is_multisite() && get_option( 'wpmuclone_default_blog' ) ) {
			$availableSites = array( SITE_ID_CURRENT_SITE, get_option( 'wpmuclone_default_blog' ) );
			if ( !in_array( get_current_blog_id(), $availableSites ) ) {
				$show = false;
			}
		}
		if ( $show ) {
			$sections[ $this->getCode() ] = array(
				'label' => esc_html__('Statistics', 'fuzfilter'), 
				'callback' => array($this, 'getTabContent'), 
				'sort_order' => 990,
			);
		}
		return $sections;
	}
	public function getTabContent() {
		return $this->getView()->getTabContent();
	}
	public function prepareFilterListTitle( $title, $filter ) {
		if (isset($filter['is_stats'])) {
			$title .= ' <a href="#" data-id="' . $filter['id'] . '" class="fzfl-statistics fzfl-action-' . ( empty($filter['is_stats']) ? 'off' : 'on' ) . '" title="' . ( empty($filter['is_stats']) ? esc_attr__('Enable statistics collection', 'fuzfilter') : esc_attr__('Disable statistics collection', 'fuzfilter') ) . '"><i class="fa fa-line-chart"></i> </a>';
		}
		return $title;
	}

	public function getReportsTypes( $key = false ) {
		$types = array(
			'requests' => esc_html__('Count of filter requests', 'fuzfilter'),
			'users' => esc_html__('Count of unique users who used filtering', 'fuzfilter'),
			'blocks' => esc_html__('What blocks were used for filtering', 'fuzfilter'),
			'values' => esc_html__('What values ​​were chosen for a particular block', 'fuzfilter'),
			'no_result' => esc_html__('No result', 'fuzfilter'),
		);
		return $key ? ( isset($types[$key]) ? $types[$key] : '???' ) : $types;
	}
	public function getReportsPeriods() {
		return array(
			'week' => __('Last 7 days', 'fuzfilter'),
			'month' => __('Last Month', 'fuzfilter'),
			'cur_month' => __('This Month', 'fuzfilter'),
			'year' => __('Last Year', 'fuzfilter'),
			'cur_year' => __('This Year', 'fuzfilter'),
			'custom' => __('Custom', 'fuzfilters'),
		);
	}
	public function saveStatistics( $isFound ) {
		$statistics = FzflReq::getVar('statistics');
		$statistics = FzflUtils::jsonDecode(stripslashes($statistics));
		if (!empty($statistics)) {
			$statistics['found'] = $isFound;
			$this->getModel()->saveStatistics($statistics);
		}
	} 
}
