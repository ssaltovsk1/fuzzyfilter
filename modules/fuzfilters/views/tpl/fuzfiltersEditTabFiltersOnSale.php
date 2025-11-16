<?php
	FzflView::display('fuzfiltersEditTabCommonTitle');
?>
<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Show on frontend as', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::selectbox('f_frontend_type', array(
					'options' => array('list' => esc_attr__( 'Checkbox', 'fuzfilter' ), 'switch' => esc_attr__( 'Toggle Switch', 'fuzfilter' ) . $labelPro),
					'attrs' => 'class="fuzwp-flat-input"'
				));
				?>
		</div>
	</div>
</div>
<?php
if ($isPro) {
	FzflDispatcher::doAction('addEditTabFilters', 'partEditTabFiltersSwitchType');
}
?>
<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Checkbox label', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				$labels = $this->getModel('fuzfilters')->getFilterLabels('OnSale');
				FzflHtml::text('f_checkbox_label', array(
					'placeholder' => esc_attr($labels['onsale']),
					'attrs' => 'class="fuzwp-flat-input"'
				));
				?>
		</div>
	</div>
</div>
<?php
if ($isPro) {
	FzflDispatcher::doAction('addEditTabFilters', 'partEditTabFiltersOnSale');
}
?>
