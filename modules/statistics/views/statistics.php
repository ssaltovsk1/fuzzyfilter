<?php
class FzflStatisticsView extends FzflView {
	public function getTabContent() {
		$modPath = $this->getModule()->getModPath();
		FzflFrame::_()->getModule('templates')->loadJqGrid();
		FzflFrame::_()->addScript('fzfl.admin.statistics', $modPath . 'js/admin.statistics.js');
		FzflFrame::_()->addStyle('fzfl.admin.statistics', $modPath . 'css/admin.statistics.css');
		FzflFrame::_()->addScript('fzfl.plotly', $modPath . 'js/plotly.min.js');
		FzflFrame::_()->getModule('templates')->loadBootstrap();
		FzflFrame::_()->getModule('templates')->loadJqueryUi();
		FzflFrame::_()->getModule('templates')->loadDatePicker();

		$this->assign('reports', $this->getModule()->getReportsTypes());
		$this->assign('filters', $this->getModel()->getFiltersBlocksList());
		$this->assign('pages', array('') + FzflFrame::_()->getModule('fuzfilters')->getAllPages());
		$this->assign('periods', $this->getModule()->getReportsPeriods());
		$this->assign('typesBlocks', array('pie' => __('Pie', 'fuzfilter'), 'bar' => __('Bar', 'fuzfilter'), 'table' => __('Table', 'fuzfilter')));
		$this->assign('typesValues', array('pie' => __('Pie', 'fuzfilter'), 'bar' => __('Bar', 'fuzfilter'), 'bubble' => __('Bubble', 'fuzfilter'), 'table' => __('Table', 'fuzfilter')));
		
		$this->assign('tops', array(10 => 10, 20 => 20, 50 => 50, 1000 => __('All', 'fuzfilter')));
		$this->assign('from', $this->getModel()->addPeriod(-7));
		$this->assign('to', gmdate('Y-m-d'));
		
		$langs = array(
			'col-values' => esc_html__('Value', 'fuzfilter'),
			'col-users' => esc_html__('Unique users', 'fuzfilter'),
			'col-count' => esc_html__('Count requests', 'fuzfilter'),
			'col-not' => esc_html__('Not found', 'fuzfilter'),
			'empty-table' => esc_html__('You have no data for now.', 'fuzfilter'),
		);
		$this->assign('langs', $langs);
		
		return parent::getContent('statisticsAdmin');
	}
}
