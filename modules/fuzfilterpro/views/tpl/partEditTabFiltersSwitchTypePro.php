<div class="row-settings-block fzflSwitchTypeBlock fzflTypeSwitchable" data-type="switch">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Switch Settings', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Switch Settings', 'fuzfilter'); ?>"></i>
	</div>
	<div class="sub-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width100">
				<?php esc_html_e('Switch Type', 'fuzfilter'); ?>
			</div>
			<?php 
				FzflHtml::selectbox('f_switch_type', array(
					'options' => array(
						'round' => esc_attr__('Rounded', 'fuzfilter'),
						'square' => esc_attr__('Square', 'fuzfilter'),
					),
					'attrs' => 'class="fuzwp-flat-input"',
				));
				?>
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width100">
				<?php esc_html_e('Height', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::text('f_switch_height', array('value' => 16, 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"')); ?> px
		</div>
		<div class="settings-value settings-w100 inner-float">
			<div class="settings-value-label fuzwp-width100 settings-float">
				<?php esc_html_e('Color', 'fuzfilter'); ?>
			</div>
			<div class="settings-float">
				<?php FzflHtml::colorpicker('f_switch_color', array('value' => '#b0bec5')); ?> 
				<div class="settings-label-after">
					<?php esc_html_e('unchecked', 'fuzfilter'); ?>
				</div>
			</div>
			<div class="settings-float">
				<?php FzflHtml::colorpicker('f_switch_color_checked', array('value' => '#81d742')); ?>
				<div class="settings-label-after">
					<?php esc_html_e('checked', 'fuzfilter'); ?>
				</div>
			</div>
		</div>
	</div>
</div>
