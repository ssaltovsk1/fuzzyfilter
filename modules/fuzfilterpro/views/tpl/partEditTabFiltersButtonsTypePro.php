<?php 
	$colorsLimit = ( 1 == FzflFrame::_()->getModule( 'options' )->get( 'unlimited_color_filter' ) ? 100000 : 300 );
?>
<div class="row-settings-block fzflButtonsTypeBlock fzflTypeSwitchable" data-type="buttons">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Buttons Settings', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Buttons Settings', 'fuzfilter'); ?>"></i>
	</div>
	<div class="sub-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Button Type', 'fuzfilter'); ?>
			</div>
			<?php 
				FzflHtml::selectbox('f_buttons_type', array(
					'options' => array(
						'square' => esc_attr__('Square', 'fuzfilter'),
						'corners' => esc_attr__('Square rounded corners', 'fuzfilter'),
						'edges' => esc_attr__('Square round edges', 'fuzfilter'),
						'circle' => esc_attr__('Circle', 'fuzfilter'),
					),
					'attrs' => 'class="fuzwp-flat-input"',
				));
				?>
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Multi selection', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::checkboxToggle('f_buttons_multiselect', array('checked' => 1)); ?>
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Inner spacing', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::text('f_buttons_inner_spacing', array('value' => 5, 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"')); ?> px
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Outer spacing', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::text('f_buttons_outer_spacing', array('value' => 5, 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"')); ?> px
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Font size', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::text('f_buttons_font_size', array('value' => 15, 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"')); ?> px
		</div>
		<div class="settings-value settings-w100 inner-float">
			<div class="settings-value-label fuzwp-width120 settings-float">
				<?php esc_html_e('Font color', 'fuzfilter'); ?>
			</div>
			<div class="settings-float">
				<?php FzflHtml::colorpicker('f_buttons_font_color', array('value' => '#6d6d6d')); ?> 
				<div class="settings-label-after">
					<?php esc_html_e('normal', 'fuzfilter'); ?>
				</div>
			</div>
			<div class="settings-float">
				<?php FzflHtml::colorpicker('f_buttons_font_color_checked', array('value' => '#000000')); ?>
				<div class="settings-label-after">
					<?php esc_html_e('checked', 'fuzfilter'); ?>
				</div>
			</div>
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Border width', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::text('f_buttons_border_width', array('value' => 2, 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"')); ?> px
		</div>
		<div class="settings-value settings-w100 inner-float">
			<div class="settings-value-label fuzwp-width120 settings-float">
				<?php esc_html_e('Border color', 'fuzfilter'); ?>
			</div>
			<div class="settings-float">
				<?php FzflHtml::colorpicker('f_buttons_border_color', array('value' => '#6d6d6d')); ?>
				<div class="settings-label-after">
					<?php esc_html_e('normal', 'fuzfilter'); ?>
				</div>
			</div>
			<div class="settings-float">
				<?php FzflHtml::colorpicker('f_buttons_border_color_checked', array('value' => '#000000')); ?>
				<div class="settings-label-after">
					<?php esc_html_e('checked', 'fuzfilter'); ?>
				</div>
			</div>
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Button width', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('If the value is set, all buttons will have the same width and text that does not fit will be hidden. Otherwise the width will depend on the contents of each button.', 'fuzfilter'); ?>"></i>
			</div>
			<?php FzflHtml::text('f_buttons_width', array('value' => '', 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"')); ?> px
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Button height', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('If the value is set, all buttons will have the same height and text that does not fit will be hidden. Otherwise the height will depend on the contents of each button.', 'fuzfilter'); ?>"></i>
			</div>
			<?php FzflHtml::text('f_buttons_height', array('value' => '', 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"')); ?> px
		</div>
		<div class="settings-value settings-w100 inner-float">
			<div class="settings-value-label fuzwp-width120 settings-float">
				<?php esc_html_e('Background color', 'fuzfilter'); ?>
			</div>
			<div class="settings-float">
				<?php FzflHtml::colorpicker('f_buttons_bg_color', array('value' => '#ffffff')); ?>
				<div class="settings-label-after">
					<?php esc_html_e('normal', 'fuzfilter'); ?>
				</div>
			</div>
			<div class="settings-float">
				<?php FzflHtml::colorpicker('f_buttons_bg_color_checked', array('value' => '#ffffff')); ?>
				<div class="settings-label-after">
					<?php esc_html_e('checked', 'fuzfilter'); ?>
				</div>
			</div>
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-label-right fuzwp-width120">
				<?php esc_html_e('per button', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::checkboxToggle('f_buttons_per_button', array('checked' => 0)); ?>
		</div>

		<div class="settings-value settings-w100 fzflSettingsPerTerm">
			<div class="settings-value-label fuzwp-width120">
			</div>
			<ul class="fzflTermsOptions" data-normal-text="<?php echo esc_attr__('normal', 'fuzfilter'); ?>" data-checked-text="<?php echo esc_attr__('checked', 'fuzfilter'); ?>" data-max-terms="<?php echo esc_attr($colorsLimit); ?>" data-error="<?php esc_attr_e('This option is not available due to the large number of elements. You can remove this limit in the plugin settings.', 'fuzfilter'); ?>">
				<li></li>
			</ul>
		</div>
		<div class="settings-block-values settings-w100 fzflTermsOptionsForm" data-no-preview="1">
			<div class="settings-value settings-w100 fzflTermsColorBg" data-field-temp="color_bg" data-field-type="color-picker">
				<div class="settings-value-label">
					<?php esc_html_e('normal', 'fuzfilter'); ?>
				</div>
				<?php FzflHtml::colorpicker('', array()); ?>
			</div>
			<div class="settings-value fzflTermsColorBg" data-field-temp="color_bg_check" data-field-type="color-picker">
				<div class="settings-value-label">
					<?php esc_html_e('checked', 'fuzfilter'); ?>
				</div>
				<?php FzflHtml::colorpicker('', array()); ?>
			</div>
			<div class="settings-value fzflTermsTextLabel" data-field-temp="text_label" data-field-type="text">
				<div class="settings-value-label">
					<?php esc_html_e('text', 'fuzfilter'); ?>
				</div>
				<?php FzflHtml::text('', array('value' => '', 'attrs' => 'class="fuzwp-flat-input fuzwp-width100" placeholder=""')); ?>
			</div>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-type="text">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Single selection', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('When this option is enabled, the filter will only allow a single selection in this box.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="sub-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_text_singleselection', array('checked' => 0)); ?>
		</div>
	</div>
</div>
