<?php 
	$colorsLimit = ( 1 == FzflFrame::_()->getModule( 'options' )->get( 'unlimited_color_filter' ) ? 100000 : 300 );
?>
<div class="row-settings-block fzflColorsTypeBlock fzflTypeSwitchable" data-type="colors">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Colors Settings', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Colors Settings', 'fuzfilter'); ?>"></i>
	</div>
	<div class="sub-block-values fzflColorsTypeOptions col-xs-8 col-sm-9">
		<div class="settings-value">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Icon Type', 'fuzfilter'); ?>
			</div>
			<?php 
				FzflHtml::selectbox('f_colors_type', array(
					'options' => array(
						'circle' => esc_attr__('Circle', 'fuzfilter'),
						'square' => esc_attr__('Square', 'fuzfilter'),
						'round' => esc_attr__('Square rounded corners', 'fuzfilter'),
					),
					'attrs' => 'class="fuzwp-flat-input"',
				));
				?>
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Single selection', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::checkboxToggle('f_colors_singleselect', array()); ?>
		</div>
		<div class="settings-value">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Layout', 'fuzfilter'); ?>
			</div>
			<?php 
				FzflHtml::selectbox('f_colors_layout', array(
					'options' => array('hor' => esc_attr__('Horizontal', 'fuzfilter'), 'ver' => esc_attr__('Vertical', 'fuzfilter')),
					'attrs' => 'class="fuzwp-flat-input"',
				));
				?>
		</div>
		<div class="settings-value" data-select="f_colors_layout" data-select-value="ver">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Show labels', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::checkboxToggle('f_colors_labels', array('checked' => 1)); ?>
		</div>
		<div class="settings-value" data-select="f_colors_layout" data-select-value="ver">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Count columns', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::text('f_colors_ver_columns', array('value' => 2, 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width40"')); ?>
		</div>
		<div class="settings-value" data-select="f_colors_layout" data-select-value="hor">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Rotate if checked', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::checkboxToggle('f_colors_rotate_checked', array()); ?>
		</div>
		<div class="settings-value" data-select="f_colors_layout" data-select-value="hor">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Disable tooltip', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::checkboxToggle('f_colors_disable_tooltip', array()); ?>
		</div>
		<div class="settings-value" data-select="f_colors_layout" data-select-value="hor">
			<div class="settings-value-label fuzwp-width150">
				<?php esc_html_e('Show count on icons', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('"Show count" should be activated', 'fuzfilter'); ?>"></i>
			</div>
			<?php FzflHtml::checkboxToggle('f_colors_label_count', array()); ?>
		</div>
		<div class="settings-value" data-select="f_colors_layout" data-select-value="hor">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Colors in row', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::text('f_colors_hor_row', array('value' => 0, 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width40"')); ?>
		</div>
		<div class="settings-value" data-select="f_colors_layout" data-select-value="hor">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Icons spacing', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::text('f_colors_hor_spacing', array('value' => 2, 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width40"')); ?> px
		</div>
		<div class="settings-value">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Icon size', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::text('f_colors_size', array('value' => 16, 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width40"')); ?> px
		</div>
		<div class="settings-value">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Show border', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::checkboxToggle('f_colors_border', array()); ?>
		</div>
		<div class="settings-value" data-parent="f_colors_border">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Border width', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::text('f_colors_border_width', array('value' => 1, 'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width40"')); ?> px
		</div>
		<div class="settings-value" data-parent="f_colors_border">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Border color', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::colorpicker('f_colors_border_color', array('value' => '#000000')); ?>
		</div>
		<div class="settings-value fzflAttributesColors">
			<div class="settings-value-label fuzwp-width120">
				<?php esc_html_e('Icon colors', 'fuzfilter'); ?>
			</div>
			<ul class="fzflTermsOptions" data-max-terms="<?php echo esc_attr($colorsLimit); ?>" data-error="<?php esc_attr_e('The color filter is not available due to the large number of elements. You can remove this limit in the plugin settings.', 'fuzfilter'); ?>">
				<li></li>
			</ul>
		</div>
		<div class="clear"></div>
		<div class="settings-block-values fzflTermsOptionsForm" data-no-preview="1">
			<div class="settings-value">
				<div class="settings-value-label fuzwp-width100">
					<?php esc_html_e('Background', 'fuzfilter'); ?>
				</div>
			</div>
			<div class="settings-value fzflTermsColorBg" data-field-temp="color_bg" data-field-type="color-picker">
				<?php FzflHtml::colorpicker('', array('attrs' => 'data-type="temp_color_bg"')); ?>
			</div>
			<div class="clear"></div>
			<div class="settings-value">
				<div class="settings-value-label fuzwp-width100">
					<?php esc_html_e('Background bicolor', 'fuzfilter'); ?>
				</div>
			</div>
			<div class="settings-value fzflTermsColorBgBicolor" data-field-temp="bicolor_bg" data-field-type="color-picker">
				<?php FzflHtml::colorpicker('', array()); ?>
			</div>
			<div class="clear"></div>
			<div class="settings-value">
				<div class="settings-value-label fuzwp-width100">
					<?php esc_html_e('Background icon', 'fuzfilter'); ?>
				</div>
			</div>
			<div class="settings-value fzflTermsSelectIcon">
				<?php 
				FzflHtml::buttonA(array(
					'value' => esc_attr__('Select icon', 'fuzfilter'),
					'attrs' => 'data-type="image"',
				));
				?>
				<i class="fa fa-times fzflTermsRemoveIcon" title="<?php echo esc_attr__('Remove icon', 'fuzfilter'); ?>"></i>
			</div>
			<div class="clear"></div>
			<div class="settings-value">
				<div class="settings-value-label fuzwp-width100">
					<?php esc_html_e('Label', 'fuzfilter'); ?>
				</div>
			</div>
			<div class="settings-value fzflTermsColorLabel" data-field-temp="color_label" data-field-type="color-picker">
				<?php FzflHtml::colorpicker('', array()); ?>
			</div>
			<div class="settings-value fzflTermsTextLabel" data-field-temp="text_label" data-field-type="text">
				<?php FzflHtml::text('', array('value' => '', 'attrs' => 'class="fuzwp-flat-input fuzwp-width100"')); ?>
			</div>
		</div>

		<div class="settings-value">
			<div class="color-group settings-block-values settings-w100 col-xs-8 col-sm-9" data-max-terms="<?php echo esc_attr($colorsLimit); ?>">
				<?php esc_html_e( 'Color group', 'fuzfilter' ); ?>
				<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('You can combine attributes into attribute groups. Only parent attributes on the front will be displayed, but at the same time, all products that have child attributes assigned will be selected', 'fuzfilter'); ?>"></i>
			</div>
		</div>

	</div>
</div>

<?php
FzflDispatcher::doAction('addEditTabFilters', 'partEditTabFiltersSelectDefaultId');
FzflDispatcher::doAction('addEditTabFilters', 'partEditTabFiltersButtonsType');
?>

<div class="row-settings-block fzflTypeSwitchable" data-type="list">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Alphabetical index', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Show Alphabetical index.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_abc_index', array()); ?>
		</div>
	</div>
</div>
<?php FzflDispatcher::doAction('addEditTabFilters', 'partEditTabFiltersSwitchType'); ?>
