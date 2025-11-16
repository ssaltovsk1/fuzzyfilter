<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Set min/max prices', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Set the price min/max value. Doesn\'t working with recount prices option!', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_set_min_max_price'); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_set_min_max_price">
			<div class="settings-block-label fuzwp-width80">
				<?php esc_html_e('Min price', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::text('f_min_price', array('attrs' => 'class="fuzwp-flat-input"')); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_set_min_max_price">
			<div class="settings-block-label fuzwp-width80">
				<?php esc_html_e('Max price', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::text('f_max_price', array('attrs' => 'class="fuzwp-flat-input"')); ?>
		</div>
		<div class="settings-value" data-parent="f_set_min_max_price">
			<div class="settings-value-label">
				<?php esc_html_e('Use as default', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::checkboxToggle('f_use_as_preselect', array('attrs' => 'data-preselect-flag="1"')); ?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Set tax rates', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('The values will be changed by the specified percentage', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::text('f_set_tax_rates', array('attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"')); ?> %
		</div>
	</div>

</div>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Hide if there are no products with price', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_hide_if_no_prices'); ?>
		</div>
	</div>

</div>
