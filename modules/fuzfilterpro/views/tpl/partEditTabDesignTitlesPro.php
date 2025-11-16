<?php
$settings = $this->getFilterSetting($this->settings, 'settings', array());
$styles = $this->getFilterSetting($settings, 'styles', array());
$module = $this->getModule();
$fontsList = $module->getAllFontsList();
$defaultFont = $module->defaultFont;
$fontStyles = $module->getFontStyles();
$borderStyles = $module->getBorderStyles();

$useTitleStyles = $this->getFilterSetting($settings, 'use_title_styles', 0);
$hiddenStyle = $useTitleStyles ? '' : 'fzflHidden';
?>
<div class="row row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Use Custom Styles', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Choose custom styles for filter titles. Any settings you leave blank will default.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/filter-title-design/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::checkboxToggle('settings[use_title_styles]', array(
					'checked' => $useTitleStyles,
				));
				?>
		</div>
	</div>
</div>
<div class="row row-settings-block <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[use_title_styles]">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Font', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w50">
			<?php 
				FzflHtml::selectbox('settings[styles][title_font_family]', array(
					'value' => $this->getFilterSetting($styles, 'title_font_family', $defaultFont),
					'options' => $fontsList,
					'attrs' => 'class="fuzwp-flat-input"',
				));
				?>
		</div>
		<div class="settings-value settings-w50">
			<?php 
				FzflHtml::text('settings[styles][title_font_size]', array(
					'value' => $this->getFilterSetting($styles, 'title_font_size', ''),
					'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"',
				));
				?>
			<div class="settings-value-label">px</div>
		</div>
		<div class="settings-value settings-w50">
			<?php 
				FzflHtml::selectbox('settings[styles][title_font_style]', array(
					'value' => $this->getFilterSetting($styles, 'title_font_style', ''),
					'options' => $fontStyles,
					'attrs' => 'class="fuzwp-flat-input"',
				));
				?>
		</div>
		<div class="settings-value settings-w50">
			<?php 
				FzflHtml::colorpicker('settings[styles][title_font_color]', array(
					'value' => $this->getFilterSetting($styles, 'title_font_color', ''),
				));
				?>
		</div>
	</div>
</div>
<div class="row row-settings-block <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[use_title_styles]">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Background', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::colorpicker('settings[styles][title_bg_color]', array(
					'value' => $this->getFilterSetting($styles, 'title_bg_color', ''),
				));
				?>
		</div>
	</div>
</div>
<div class="row row-settings-block <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[use_title_styles]">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Borders', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value">
			<?php 
				FzflHtml::colorpicker('settings[styles][title_border_color]', array(
					'value' => $this->getFilterSetting($styles, 'title_border_color', ''),
				));
				?>
		</div>
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::selectbox('settings[styles][title_border_style]', array(
					'value' => $this->getFilterSetting($styles, 'title_border_style', ''),
					'options' => $borderStyles,
					'attrs' => 'class="fuzwp-flat-input"',
				));
				?>
		</div>
	</div>
</div>
<div class="row row-settings-block <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[use_title_styles]">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Borders size', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_html(__('Set borders width in this order: top, right, bottom, left.', 'fuzfilter')); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::text('settings[styles][title_border_top]', array(
					'value' => $this->getFilterSetting($styles, 'title_border_top', '', true, false, true),
					'attrs' => 'class="fzflMiniInput"',
				));
				FzflHtml::text('settings[styles][title_border_right]', array(
					'value' => $this->getFilterSetting($styles, 'title_border_right', '', true, false, true),
					'attrs' => 'class="fzflMiniInput"',
				));
				FzflHtml::text('settings[styles][title_border_bottom]', array(
					'value' => $this->getFilterSetting($styles, 'title_border_bottom', '', true, false, true),
					'attrs' => 'class="fzflMiniInput"',
				));
				FzflHtml::text('settings[styles][title_border_left]', array(
					'value' => $this->getFilterSetting($styles, 'title_border_left', '', true, false, true),
					'attrs' => 'class="fzflMiniInput"',
				));
				?>
			<div class="fzflRightLabel">px</div>
		</div>
	</div>
</div>
<div class="row row-settings-block <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[use_title_styles]">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Padding', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_html(__('Set paddings in this order: top, right, bottom, left.', 'fuzfilter')); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::text('settings[styles][title_padding_top]', array(
					'value' => $this->getFilterSetting($styles, 'title_padding_top', '', true, false, true),
					'attrs' => 'class="fzflMiniInput"',
				));
				FzflHtml::text('settings[styles][title_padding_right]', array(
					'value' => $this->getFilterSetting($styles, 'title_padding_right', '', true, false, true),
					'attrs' => 'class="fzflMiniInput"',
				));
				FzflHtml::text('settings[styles][title_padding_bottom]', array(
					'value' => $this->getFilterSetting($styles, 'title_padding_bottom', '', true, false, true),
					'attrs' => 'class="fzflMiniInput"',
				));
				FzflHtml::text('settings[styles][title_padding_left]', array(
					'value' => $this->getFilterSetting($styles, 'title_padding_left', '', true, false, true),
					'attrs' => 'class="fzflMiniInput"',
				));
				?>
			<div class="fzflRightLabel">px</div>
		</div>
	</div>
</div>
<div class="row row-settings-block <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[use_title_styles]">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Margin', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_html(__('Set margins in this order: top, right, bottom, left.', 'fuzfilter')); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php
				FzflHtml::text('settings[styles][title_margin_top]', array(
					'value' => $this->getFilterSetting($styles, 'title_margin_top', '', true, false, true),
					'attrs' => 'class="fzflMiniInput"',
				));
				FzflHtml::text('settings[styles][title_margin_right]', array(
					'value' => $this->getFilterSetting($styles, 'title_margin_right', '', true, false, true),
					'attrs' => 'class="fzflMiniInput"',
				));
				FzflHtml::text('settings[styles][title_margin_bottom]', array(
					'value' => $this->getFilterSetting($styles, 'title_margin_bottom', '', true, false, true),
					'attrs' => 'class="fzflMiniInput"',
				));
				FzflHtml::text('settings[styles][title_margin_left]', array(
					'value' => $this->getFilterSetting($styles, 'title_margin_left', '', true, false, true),
					'attrs' => 'class="fzflMiniInput"',
				));
				?>
			<div class="fzflRightLabel">px</div>
		</div>
	</div>
</div>
<div class="row row-settings-block <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[use_title_styles]">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Height', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_html(__('You can set title height by that increase clickable title area for a open / close functionality.', 'fuzfilter')); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-6 col-sm-8">
		<div class="settings-value settings-w100">
			<?php
				FzflHtml::text('settings[styles][title_min_height]', array(
					'value' => $this->getFilterSetting($styles, 'title_min_height', ''),
					'attrs' => 'class="fzflSmallerInput"',
				));
				?>
			<div class="fzflRightLabel">px</div>
		</div>
	</div>
</div>
<div class="row row-settings-block <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[use_title_styles]">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Open / Close icon', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value">
			<?php
				FzflHtml::selectbox('settings[styles][title_icons]', array(
					'value' => $this->getFilterSetting($styles, 'title_icons', ''),
					'options' => array(
						'' => __('plus/minus', 'fuzfilter'), 
						'chevron' => __('chevron', 'fuzfilter'),
						'angle-double' => __('angle double', 'fuzfilter'), 
					),
					'attrs' => 'class="fuzwp-flat-input"',
				));
				?>
		</div>
	</div>
</div>
<div class="row row-settings-block <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[use_title_styles]">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Open / Close icon position', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value">
			<?php
				FzflHtml::selectbox('settings[styles][title_icons_position]', array(
					'value' => $this->getFilterSetting($styles, 'title_icons_position', ''),
					'options' => array(
						'after-right' => esc_attr__('After / Right', 'fuzfilter'),
						'before-left' => esc_attr__('Before / Left', 'fuzfilter'),
						'before'      => esc_attr__('Before', 'fuzfilter'),
						'after'       => esc_attr__('After', 'fuzfilter'),
					),
					'attrs' => 'class="fuzwp-flat-input"',
				));
				?>
		</div>
	</div>
</div>
