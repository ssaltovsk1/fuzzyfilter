<?php
$skins = array(
	'default' => esc_attr__('Default', 'fuzfilter'),
	'flat' => esc_attr__('Flat skin', 'fuzfilter'),
	'big' => esc_attr__('Big skin', 'fuzfilter'),
	'modern' => esc_attr__('Modern skin', 'fuzfilter'),
	'sharp' => esc_attr__('Sharp skin', 'fuzfilter'),
	'round' => esc_attr__('Round skin', 'fuzfilter'),
	'square' => esc_attr__('Square skin', 'fuzfilter'),
	'compact' => esc_attr__('Compact skin', 'fuzfilter'),
	'circle' => esc_attr__('Circle skin', 'fuzfilter'),
	'rail' => esc_attr__('Rail skin', 'fuzfilter'),
	'trolley' => esc_attr__('Trolley skin', 'fuzfilter'),
);
?>
<div class="row-settings-block fzflSliderTypeBlock fzflTypeSwitchable" data-type="slider">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Slider skin', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Select the attribute slider skin.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/attribute-filter-settings/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="sub-block-values col-xs-8 col-sm-9">
		<div class="settings-value">
			<?php
			FzflHtml::selectbox('f_skin_type', array(
				'options' => $skins,
				'attrs' => 'class="fuzwp-flat-input"',
			));
			?>
		</div>
		<div class="settings-value">
			<?php FzflDispatcher::doAction('addEditTabFilters', 'partEditTabFiltersPriceSkin'); ?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable"  data-type="slider">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Show attribute input fields', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_show_inputs_slider_attr', array('checked' => 0)); ?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable"  data-type="slider">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Disable number formatting', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_disable_number_formatting', array('checked' => 0)); ?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable"  data-type="slider">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Use text tooltip instead of input fields', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_attribute_tooltip_show_as', array('checked' => 1)); ?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-type="slider">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Force numeric values', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Transform attribute values to numeric', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_force_numeric', array()); ?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-type="slider">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Show all slider attributes', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Even if values are selected don\'t decrease slider start and end values', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_show_all_slider_attributes', array()); ?>
		</div>
	</div>
</div>
