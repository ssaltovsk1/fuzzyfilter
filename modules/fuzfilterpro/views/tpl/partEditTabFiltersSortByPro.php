<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('In stock always show first', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Sort products by stock status first then by the selected criterion.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_first_instock', array()); ?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Use as default', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Select some sort option as default.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_default_sortby', array()); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_default_sortby">
			<?php
			$options = array();
			$labels  = FzflFrame::_()->getModule('fuzfilters')->getModel('fuzfilters')->getFilterLabels('SortBy');
			foreach ($labels as $key => $value) {
				$options[$key] = $value;
			}
			FzflHtml::selectbox('f_hidden_sortby', array(
				'options' => $options,
				'attrs' => 'class="fuzwp-flat-input"',
			));
			?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_default_sortby">
			<div class="settings-value-label fuzwp-width60">
				<?php esc_html_e('Hide filter', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::checkboxToggle('f_hidden_sort', array('attrs' => 'data-preselect-flag="1"')); ?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-type="dropdown">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Show number of products', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Show dropdouwn box to choose the number of products shown on the page. In the next field you can set the number of products to be displayed on one pagination page. Set multiple numbers, separated by commas, so users can choose them personally.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_show_per_page', array()); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_show_per_page">
			<?php
			FzflHtml::text('f_per_page_list', array(
				'placeholder' => '48,24,12',
				'attrs' => 'class="fuzwp-flat-input"',
			));
			?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_show_per_page">
			<div class="settings-value-label fuzwp-width60">
				<?php esc_html_e('position', 'fuzfilter'); ?>
			</div>
			<?php
			FzflHtml::selectbox('f_per_page_position', array(
				'options' => array('left' => __('left', 'fuzfilter'), 'right' => __('right', 'fuzfilter')),
				'attrs' => 'class="fuzwp-flat-input"',
			));
			?>
		</div>
	</div>
</div>
