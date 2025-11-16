<div class="row-settings-block fzflSkinsBlock">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Skin Settings', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Appearance on a frontend', 'fuzfilter'); ?>"></i>
	</div>
	<div class="sub-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width150">
				<?php esc_html_e('Color', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::colorpicker('f_skin_color', array('value' => '#000000')); ?>
			<input type="hidden" name="f_skin_css" value="">
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width150">
				<?php esc_html_e('Show min and max labels', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::checkboxToggle('f_skin_labels_minmax', array('checked' => 1)); ?>
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width150">
				<?php esc_html_e('Show from and to labels', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::checkboxToggle('f_skin_labels_fromto', array('checked' => 1)); ?>
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width150">
				<?php esc_html_e('Step', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_html(__('Set sliders step. Always > 0. Could be fractional.', 'fuzfilter')); ?>"></i>
			</div>
			<?php FzflHtml::text('f_skin_step', array('value' => '1', 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"')); ?>
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width150">
				<?php esc_html_e('Show grid', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::checkboxToggle('f_skin_grid', array('checked' => 1)); ?>
		</div>
	</div>
	<div class="fzflHidden fzflAttributeStyleAdd"></div>
</div>
