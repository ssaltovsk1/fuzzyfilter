<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Use as default', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Select On Sale status as default.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_default_onsale', array()); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_default_onsale">
			<div class="settings-value-label fuzwp-width60">
				<?php esc_html_e('Hide filter', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::checkboxToggle('f_hidden_onsale', array('attrs' => 'data-preselect-flag="1"')); ?>
		</div>
	</div>
</div>
