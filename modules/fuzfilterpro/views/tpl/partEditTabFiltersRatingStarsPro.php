<div class="row-settings-block fzflStarsTypeBlock fzflTypeSwitchable" data-type="linestars liststars">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Stars Settings', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Stars Settings', 'fuzfilter'); ?>"></i>
	</div>
	<div class="sub-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width150">
				<?php esc_html_e('Icon size', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Size of stars in pixels.', 'fuzfilter'); ?>"></i>
			</div>
			<?php FzflHtml::text('f_stars_icon_size', array('value' => '20', 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"')); ?> px
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width150">
				<?php esc_html_e('Icon color', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Select the color of rating stars.', 'fuzfilter'); ?>"></i>
			</div>
			<?php FzflHtml::colorpicker('f_stars_icon_color', array('value' => '#eeee22')); ?>
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width150">
				<?php esc_html_e('Unselected icon color', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Choose the color for unselected star\'s.', 'fuzfilter'); ?>"></i>
			</div>
			<?php FzflHtml::colorpicker('f_stars_leer_color', array('value' => '#eeeeee')); ?>
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width150">
				<?php esc_html_e('Border color', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Choose the color of the star\'s borders.', 'fuzfilter'); ?>"></i>
			</div>
			<?php FzflHtml::colorpicker('f_stars_icon_border', array('value' => '#a3a3a3')); ?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Use exact values', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Use exact values instead of range', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_use_exact_values', array()); ?>
		</div>
	</div>
</div>
