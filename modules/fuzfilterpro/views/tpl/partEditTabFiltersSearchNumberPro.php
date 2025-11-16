<?php
$attrDisplay = $this->settings['attrDisplay'];
$tamplatePath = FzflFrame::_()->getModule('fuzfilters')->getView()->getPath('fuzfiltersEditTabCommonTitle');

// fallback for depricated optionality
if ( $tamplatePath ) {
	FzflFrame::_()->getModule('fuzfilters')->getView()->display('fuzfiltersEditTabCommonTitle');
} else {
	FzflView::display('fuzfiltersEditTabCommonTitleDepricated');
}
?>
<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Select attribute', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php
			$attrDisplay['custom_meta_field_check'] = 'Custom meta field';
			FzflHtml::selectbox( 'f_list', array(
				'options' => $attrDisplay,
				'attrs'   => 'class="fuzwp-flat-input"',
			) );
			?>
		</div>
		<?php
			include 'partEditTabFiltersCustomMetaFieldPro.php';
		?>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Use title as placeholder', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="
		<?php 
			echo esc_attr(__('Set filter title as search input placeholder.', 'fuzfilter')); 
		?>
		"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_title_as_placeholder', array()); ?>
		</div>
	</div>
</div>
<div class="row-settings-block fzfl-multi-attributes">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Use additional attributes', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="
		<?php 
			echo esc_attr(__('Select additional attributes for filtration.', 'fuzfilter')); 
		?>
		"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_multi_attributes', array()); ?>
		</div>
		<div class="settings-value settings-w100 fzfl-multi-select" data-parent="f_multi_attributes">
			<?php
			list( $attrDisplay ) = FzflFrame::_()->getModule('fuzfilters')->getAttributesDisplay(false);
			unset($attrDisplay[0]);
			FzflHtml::selectlist( 'f_additional_attributes_list', array(
				'options' => $attrDisplay,
			) );
			?>
		</div>
	</div>
</div>

<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Search logic', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::selectbox('f_search_logic', array(
					'options' => array(
						'min' => esc_attr__( 'min', 'fuzfilter' ),
						'max' => esc_attr__( 'max', 'fuzfilter' ),
						'more' => esc_attr__( 'more', 'fuzfilter' ),
						'less' => esc_attr__( 'less', 'fuzfilter' ),
						'equ' => esc_attr__( 'equals', 'fuzfilter' ),
					),
					'value' => 'min',
					'attrs' => 'class="fuzwp-flat-input"',
				));
				?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Label before', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Set label before input field.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::text('f_label_before', array('attrs' => 'class="fuzwp-flat-input"')); ?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Label after', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Set label after input field.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::text('f_label_after', array('attrs' => 'class="fuzwp-flat-input"')); ?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Disable auto filtering when focus out', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('You can disable filtering products if focus out search input', 'fuzfilter')); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9 settings-value-elementor-row-revert">
		<div class="settings-value">
			<?php FzflHtml::checkboxToggle('f_disable_autofiltering', array()); ?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Hide without products', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Hide this block if there are no products with this attribute.', 'fuzfilter')); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9 settings-value-elementor-row-revert">
		<div class="settings-value">
			<?php FzflHtml::checkboxToggle('f_conrol_products', array()); ?>
		</div>
	</div>
</div>

