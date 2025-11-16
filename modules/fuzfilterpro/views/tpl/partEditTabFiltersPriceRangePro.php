<div class="row-settings-block" data-value="hand">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Use Under/Over values', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Use Under/Over label instead of minimum and maximum values.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_under_over', array()); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_under_over">
			<?php FzflHtml::text('f_under_text', array('attrs' => 'class="fuzwp-flat-input fuzwp-width100" placeholder="' . esc_attr__('Under', 'fuzfilter') . '"')); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_under_over">
			<?php FzflHtml::text('f_over_text', array('attrs' => 'class="fuzwp-flat-input fuzwp-width100" placeholder="' . esc_attr__('Over', 'fuzfilter') . '"')); ?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-type="list">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Show price input fields', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Add fields for manually entering a price range.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_custom_fields', array()); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_custom_fields">
			<?php FzflHtml::text('f_custom_text', array('attrs' => 'class="fuzwp-flat-input fuzwp-width100" placeholder="' . esc_attr__('Custom', 'fuzfilter') . '"')); ?>
		</div>
	</div>
</div>
<div class="row-settings-block" data-value="decimals">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Use custom number of decimals', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('This sets the number of decimal points shown in displayed prices.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_custom_decimals', array()); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_custom_decimals">
			<?php
			FzflHtml::input( 'f_custom_decimals_range', array(
				'attrs' => 'class="fuzwp-flat-input fuzwp-width100" min="0"',
				'type'  => 'number',
			) );
			?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Set tax rates', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('The values will be changed by the specified percentage', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::text('f_set_tax_rates', array('attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"')); ?> %
		</div>
	</div>
</div>
