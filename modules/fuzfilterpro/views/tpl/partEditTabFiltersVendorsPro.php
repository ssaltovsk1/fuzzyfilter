<?php
$tamplatePath = FzflFrame::_()->getModule('fuzfilters')->getView()->getPath('fuzfiltersEditTabCommonTitle');

// fallback for depricated optionality
if ( $tamplatePath ) {
	FzflFrame::_()->getModule('fuzfilters')->getView()->display('fuzfiltersEditTabCommonTitle');
} else {
	FzflView::display('fuzfiltersEditTabCommonTitleDepricated');
}
?>
<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Show on frontend as', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Show your roles list as checkbox or dropdown.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php
			FzflHtml::selectbox('f_frontend_type', array(
				'options' => array(
					'list' => 'Checkbox list',
					'dropdown' => 'Dropdown',
					'mul_dropdown' => 'Multiple Dropdown',
				),
				'attrs' => 'class="fuzwp-flat-input"',
			));
			?>
		</div>
	</div>
</div>
<?php
FzflDispatcher::doAction( 'addEditTabFilters', 'partEditTabFiltersMultiSelect');
?>
<div class="row-settings-block fzflTypeSwitchable" data-type="dropdown mul_dropdown">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Dropdown label', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Dropdown first option text.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php
			FzflHtml::text('f_dropdown_first_option_text', array(
				'placeholder' => esc_attr__('Select all', 'fuzfilter'),
				'attrs' => 'class="fuzwp-flat-input"',
			));
			?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-type="mul_dropdown">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Show search for dropdown', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Show search field in multiple dropdown box.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/product-tags/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_dropdown_search', array()); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_dropdown_search">
			<?php FzflHtml::text('f_dropdown_search_text', array('placeholder' => esc_attr__('Search', 'fuzfilter'), 'attrs' => 'class="fuzwp-flat-input"')); ?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-type="list">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Show search', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Show search display the bar for searching by author name in the filter.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_show_search_input', array()); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_show_search_input">
			<?php
			$labels = FzflFrame::_()->getModule('fuzfilters')->getModel('fuzfilters')->getFilterLabels('Author');
			FzflHtml::text('f_search_label', array('placeholder' => esc_attr($labels['search']), 'attrs' => 'class="fuzwp-flat-input"'));
			?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-not-type="dropdown">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Layout', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Select a vertical or horizontal layout and set the count of columns.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w50">
			<?php
			FzflHtml::selectbox('f_layout', array(
				'options' => array('ver' => esc_attr__('Vertical', 'fuzfilter'), 'hor' => esc_attr__('Horizontal', 'fuzfilter')),
				'attrs' => 'class="fuzwp-flat-input"',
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
<div class="row-settings-block fzflTypeSwitchable" data-not-type="dropdown">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Maximum height in frontend', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Set maximum displayed height in frontend.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::text('f_max_height', array('value'=>'200', 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"')); ?> px
		</div>
	</div>
</div>
