<?php
	FzflView::display('fuzfiltersEditTabCommonTitle');
?>
<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Show on frontend as', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Depending on whether you need one or several categories to be available at the same time, show your categories list as checkbox or dropdown.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/price-range-filter/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::selectbox('f_frontend_type', array(
					'options' => array(
						'list' => esc_attr__( 'Checkbox list', 'fuzfilter' ),
						'dropdown' => esc_attr__( 'Dropdown', 'fuzfilter' )
					),
					'attrs' => 'class="fuzwp-flat-input"'
				));
				?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-type="dropdown">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Dropdown label', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Dropdown first option text.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::text('f_dropdown_first_option_text', array(
					'placeholder' => esc_attr__('Select all', 'fuzfilter'),
					'attrs' => 'class="fuzwp-flat-input"'
				));
				?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflAutomaticOrByHand" data-value="authomatic">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Set range automatically', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('If this option is enabled, set the price range settings automatically.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/price-range-filter/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_range_automatic', array('checked' => 1)); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_range_automatic">
			<div class="settings-value-label">
				<?php esc_html_e('Step', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Set the value of prise increase step. The default value is set to 20. All the steps are equal. When setting the step, please note that the number of elements in the list should not exceed 100, otherwise the step setting will be reset and automatically calculated.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/price-range-filter/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<?php 
				FzflHtml::text('f_step', array(
					'value' => 20,
					'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"'
				));
				?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflAutomaticOrByHand" data-value="hand">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Set range manually', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('If this option is enabled, press the "Setup" button and customize price range settings. Increase or decrease the number of steps and set different values for each step.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/price-range-filter/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_range_by_hands', array('attrs' => 'data-preselect-flag="1"')); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_range_by_hands">
			<button class="button button-mini fzflRangeByHandSetup"><?php echo esc_html__('Setup', 'fuzfilter'); ?></button>
		</div>
	</div>
</div>
<?php 
if ($isPro) {
	FzflDispatcher::doAction('addEditTabFilters', 'partEditTabFiltersPriceRange');
} else {
	?>
	<div class="row-settings-block">
		<div class="settings-block-label col-xs-4 col-sm-3">
			<?php esc_html_e('Use Under/Over values', 'fuzfilter'); ?>
			<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Use Under/Over label instead of minimum and maximum values.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/price-range-filter/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
		</div>
		<div class="settings-block-values col-xs-6 col-sm-7 col-xl-8">
			<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
		</div>
	</div>
	<div class="row-settings-block fzflTypeSwitchable" data-type="list">
		<div class="settings-block-label col-xs-4 col-sm-3">
			<?php esc_html_e('Show price input fields', 'fuzfilter'); ?>
			<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Use Under/Over label instead of minimum and maximum values.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/price-range-filter/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
		</div>
		<div class="settings-block-values col-xs-6 col-sm-7 col-xl-8">
			<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
		</div>
	</div>
	<div class="row-settings-block" data-value="decimals">
		<div class="settings-block-label col-xs-4 col-sm-3">
			<?php esc_html_e('Use custom number of decimals', 'fuzfilter'); ?>
			<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('This sets the number of decimal points shown in displayed prices.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/price-range-filter/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
		</div>
		<div class="settings-block-values col-xs-6 col-sm-7 col-xl-8">
			<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
		</div>
	</div>
	<div class="row-settings-block">
		<div class="settings-block-label col-xs-4 col-sm-3">
			<?php esc_html_e( 'Set tax rates', 'fuzfilter' ); ?>
			<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__( 'The values will be changed by the specified percentage', 'fuzfilter' ); ?>"></i>
		</div>
		<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
			<span class="settings-value fzflProLabel"><a href="<?php echo esc_url( $this->proLink ); ?>" target="_blank"><?php esc_html_e( 'PRO Option', 'fuzfilter' ); ?></a></span>
		</div>
	</div>
<?php } ?>
<div class="row-settings-block fzflTypeSwitchable" data-type="list">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Layout', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Select a vertical or horizontal layout and set the count of columns.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/price-range-filter/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w50">
			<?php 
				FzflHtml::selectbox('f_layout', array(
					'options' => array(
						'ver' => esc_attr__('Vertical', 'fuzfilter'),
						'hor' => esc_attr__('Horizontal', 'fuzfilter')
					),
					'attrs' => 'class="fuzwp-flat-input"'
				));
				?>
		</div>
		<div class="settings-value settings-w50" data-select="f_layout" data-select-value="ver">
			<div class="settings-value-label">
				<?php esc_html_e('Columns', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::text('f_ver_columns', array('value' => 1, 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width40"')); ?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-type="list">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Maximum height in frontend', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Set maximum displayed height in frontend.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/price-range-filter/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::text('f_max_height', array('value'=>'200', 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"')); ?> px
		</div>
	</div>
</div>
<?php FzflHtml::hidden('f_range_by_hands_values', array()); ?>
<?php FzflHtml::hidden('f_range_by_hands_default', array()); ?>
<?php FzflHtml::hidden('f_preselect', array()); ?>
