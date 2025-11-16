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

<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Custom title', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php
			FzflHtml::text('f_custom_title', array('placeholder' => esc_attr__('Featured', 'fuzfilter'), 'attrs' => 'class="fuzwp-flat-input"'));
			?>
		</div>
	</div>
</div>

<?php
if ($isPro) {
	FzflDispatcher::doAction('addEditTabFilters', 'partEditTabFiltersSwitchType');
}
?>
