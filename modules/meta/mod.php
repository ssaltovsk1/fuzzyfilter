<?php

class FzflMeta extends FzflModule {
	private $calculated = false;
	public static $fzflPreviousProductId = -1;
	public static $fzflPreviousProductIdAcf = -1;

	public function init() {
		parent::init();
		FzflDispatcher::addFilter( 'optionsDefine', array( $this, 'addOptions' ) );
		add_action( 'woocommerce_update_product', array( $this, 'recalcProductMetaValues' ), 99999, 1 );
		add_action( 'acf/save_post', array( $this, 'recalcProductMetaValuesAcf' ), 99999, 1);
		add_action( 'woocommerce_product_set_stock_status', array( $this, 'recalcProductStockStatus' ), 100, 1 );
		add_action( 'woocommerce_variation_set_stock_status', array( $this, 'recalcProductStockStatus' ), 100, 1 );
		add_action( 'fzfl_calc_meta_indexing', array( $this->getModel(), 'recalcMetaValues' ), 10, 1 );
		add_action( 'fzfl_calc_meta_indexing_shedule', array( $this, 'recalcMetaIndexingShedule' ), 10, 1 );
		add_action( 'fzfl_calc_meta_optimizing_shedule', array( $this, 'recalcMetaOptimizingShedule' ), 10, 1 );

		add_filter('woocommerce_product_csv_importer_steps', array($this, 'recalcAfterImporting'));
	}
	public function isGlobalCalcRunning() {
		return FzflFrame::_()->getModule('options')->getModel()->get('start_indexing') == 2;
	}
	public function isDisabledAutoindexing() {
		$param = FzflFrame::_()->getModule('options')->getModel()->get('disable_autoindexing');
		return false === $param ? 0 : ( (int) $param );
	}
	public function isDisabledAutoindexingBySS() {
		$param = FzflFrame::_()->getModule('options')->getModel()->get('disable_autoindexing_by_ss');
		return false === $param ? 0 : ( (int) $param );
	}

	public function recalcAfterImporting( $steps ) {
		$step = FzflReq::getVar('step');
		if (!is_null($step) && 'done' == $step && !$this->isDisabledAutoindexing()) {
			wp_schedule_single_event( time() + 1, 'fzfl_calc_meta_indexing' );
		}
		return $steps;
	}

	public function addOptions( $options ) {
		$opts = array_merge(array(
			'start_indexing' => array(
				'label' => esc_html__('Start indexing product parameters', 'fuzfilter'),
				'desc' => esc_html__('For correct and fast operation of filters, the plugin creates index tables for product parameters. This tables are automatically rebuilt by editing / creating products. But if you edited products with third-party plugins or methods, and/or noticed that the filter does not work correctly, then click this button to forcefully rebuild the index tables. If you have a lot of products, the process may take a while.', 'fuzfilter') .
					'<br><br>' . esc_html__('There is a way to start indexing with a URL: ', 'fuzfilter') . '<br><b>/wp-admin/admin-ajax.php?mod=meta&action=doMetaIndexingFree&pl=fzfl&reqType=ajax</b><br>' .
					esc_html__('Add a parameter &inCron=1 if you need to run in the background (via cron).', 'fuzfilter'),
				'html' => 'startMetaButton',
				'def' => '',
				'add_sub_opts' => '<div class="fuzwp-check-group"><input type="checkbox" id="fzflStartIndexingCron"><label class="fuzwp-group-label">' . esc_html__( 'run in background ', 'fuzfilter' ) . '</label></div>',
			),
			'disable_autoindexing' => array(
				'label' => esc_html__( 'Disable automatic calculation of index tables after editing products.', 'fuzfilter' ),
				'desc'  => esc_html__( 'This can be useful if you add products only through imports. Then after importing, just do a full recalculation of the index tables once by clicking the button above.', 'fuzfilter' ),
				'html'  => 'checkboxHiddenVal',
				'def'   => '0',
			),
			'disable_autoindexing_by_ss' => array(
				'label' => esc_html__( 'Disable automatic calculation of index tables after product stock changes.', 'fuzfilter' ),
				'desc'  => esc_html__( 'This can be useful when changing inventory status in bulk. Then after changing, just do a full recalculation of the index tables once by clicking the button above.', 'fuzfilter' ),
				'html'  => 'checkboxHiddenVal',
				'def'   => '0',
			),
			'indexing_schedule'    => array(
				'label'        => esc_html__( 'Start indexing on a schedule', 'fuzfilter' ),
				'desc'         => esc_html__( 'Indexing will start at the selected time according to the schedule', 'fuzfilter' ),
				'html'         => 'checkboxHiddenVal',
				'def'          => '0',
				'add_sub_opts' => array( $this, 'getSettingsIndexingSchedule' ),
			),
			'logging' => array(
				'label' => esc_html__('Logging', 'fuzfilter'),
				'desc' => esc_html__('Save debug messages to the WooCommerce SystemStatus Log', 'fuzfilter'),
				'html' => 'checkboxHiddenVal',
				'def' => '0',
			),
			'start_optimization' => array(
				'label' => esc_html__('Start index tables optimization', 'fuzfilter'),
				'desc' => esc_html__('Sometimes index tables take up more space than they should, and product filtering takes longer than they should. Start optimizing your index tables to defragment them and rebuild your data in the most efficient way.', 'fuzfilter'),
				'html' => 'startOptimizingButton',
				'def' => '',
			),
			'optimizing_schedule'    => array(
				'label'        => esc_html__( 'Start optimization on a schedule', 'fuzfilter' ),
				'desc'         => esc_html__( 'Index tables optimization will start at the selected time according to the schedule', 'fuzfilter' ),
				'html'         => 'checkboxHiddenVal',
				'def'          => '0',
				'add_sub_opts' => array( $this, 'getSettingsOptimizingSchedule' ),
			),
		), $options['general']['opts']);

		$options['general']['opts'] = $opts;
		return $options;
	}
	public function getSettingsOptimizingSchedule( $options ) {
		return $this->getSettingsIndexingSchedule( $options, '_optimizing' );
	}

	public function getSettingsIndexingSchedule( $options, $addName = '' ) {
		$hourSelect = FzflFrame::_()->getModule( 'options' )->getModel()->get( 'shedule_hour' . $addName );
		$hours      = array(
			'00',
			'01',
			'02',
			'03',
			'04',
			'05',
			'06',
			'07',
			'08',
			'09',
			'10',
			'11',
			'12',
			'13',
			'14',
			'15',
			'16',
			'17',
			'18',
			'19',
			'20',
			'21',
			'22',
			'23',
		);
		$hoursHtml  = '';
		foreach ( $hours as $value => $name ) {
			$selected  = ( (int) $hourSelect === $value ) ? 'selected' : '';
			$hoursHtml .= "<option value=\"{$value}\" {$selected}>{$name}</option>";
		}

		$daySelect = FzflFrame::_()->getModule( 'options' )->getModel()->get( 'shedule_day' . $addName );
		$days      = array(
			__( 'Everyday', 'fuzfilter' ),
			__( 'Monday', 'fuzfilter' ),
			__( 'Tuesday', 'fuzfilter' ),
			__( 'Wednesday', 'fuzfilter' ),
			__( 'Thursday', 'fuzfilter' ),
			__( 'Friday', 'fuzfilter' ),
			__( 'Saturday', 'fuzfilter' ),
			__( 'Sunday', 'fuzfilter' ),
		);
		$daysHtml  = '';
		foreach ( $days as $value => $name ) {
			$selected = ( (int) $daySelect === $value ) ? 'selected' : '';
			$daysHtml .= "<option value=\"{$value}\" {$selected}>{$name}</option>";
		}

		return "<div><select name=\"opt_values[shedule_hour{$addName}]\">{$hoursHtml}</select> <select name=\"opt_values[shedule_day{$addName}]\">{$daysHtml}</select></div>";
	}

	public function recalcProductMetaValues( $productId ) {
		if ( ! $this->isDisabledAutoindexing() ) {
			if (self::$fzflPreviousProductId !== $productId) {
				self::$fzflPreviousProductId = $productId;
				$this->getModel()->recalcMetaValues( $productId );
			}
		}
	}
	public function recalcProductMetaValuesAcf( $productId ) {
		if ( ! $this->isDisabledAutoindexing() ) {
			if (self::$fzflPreviousProductIdAcf !== $productId) {
				self::$fzflPreviousProductIdAcf = $productId;
				$this->getModel()->recalcMetaValues( $productId );
			}
		}
	}

	public function recalcProductStockStatus( $productId ) {
		if ( ! $this->isDisabledAutoindexingBySS() ) {
			$this->getModel()->recalcMetaValues( $productId, array( 'meta_key' => '_stock_status' ) );
		}
	}

	public function calcNeededMetaValues( $one = false ) {
		if ( ! $this->isGlobalCalcRunning() ) {
			if ($one && $this->isDisabledAutoindexingBySS() && $this->isDisabledAutoindexing()) {
				return;
			}
			if ( ! $one || ! $this->calculated ) {
				$this->getModel()->recalcMetaValues( 0, array( 'status' => array( 0, 2 ) ) );
			}
			$this->calculated = true;
		}
	}


	public function recalcMetaIndexingShedule() {
		$daySelect = FzflFrame::_()->getModule( 'options' )->getModel()->get( 'shedule_day' );

		if ( '0' !== $daySelect && gmdate( 'N' ) !== $daySelect ) {
			return false;
		}

		$hourSelect       = FzflFrame::_()->getModule( 'options' )->getModel()->get( 'shedule_hour' );
		$timestampShedule = mktime( $hourSelect, 0, 0 );
		if ( time() < $timestampShedule ) {
			return false;
		}

		$timestampLastIndexing = FzflFrame::_()->getModule( 'options' )->getModel()->getChanged( 'start_indexing' );
		if ( $timestampLastIndexing > $timestampShedule ) {
			return false;
		}

		$this->getModel()->recalcMetaValues();

	}
	public function recalcMetaOptimizingShedule() {
		$daySelect = FzflFrame::_()->getModule( 'options' )->getModel()->get( 'shedule_day_optimizing' );
		if ( '0' !== $daySelect && gmdate( 'N' ) !== $daySelect ) {
			return false;
		}
		$hourSelect       = FzflFrame::_()->getModule( 'options' )->getModel()->get( 'shedule_hour_optimizing' );
		$timestampShedule = mktime( $hourSelect, 0, 0 );
		if ( time() < $timestampShedule ) {
			return false;
		}
		$this->getModel()->optimizeMetaTables();
	}


}
