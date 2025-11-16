<div class="row-settings-block fzflTypeSwitchable" data-type="mul_dropdown">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e( 'Single select mode', 'fuzfilter' ); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip"
		   title="<?php echo esc_attr__( 'Allow only one item from the list to be selected at a time', 'fuzfilter' ); ?>"></i>
	</div>
	<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle( 'f_single_select', array() ); ?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-type="mul_dropdown">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e( 'Hide checkboxes', 'fuzfilter' ); ?>
	</div>
	<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle( 'f_hide_checkboxes', array() ); ?>
		</div>
	</div>
</div>
