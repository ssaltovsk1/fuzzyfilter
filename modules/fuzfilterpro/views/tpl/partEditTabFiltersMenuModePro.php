<div class="row-settings-block fzflTypeSwitchable" data-not-type="mul_dropdown multi">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Switch to menu mode', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__( 'When this option is activated, this section of categories loses the ability to filter products and works as a navigation menu', 'fuzfilter' ); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value">
			<?php FzflHtml::checkboxToggle('f_menu_mode', array()); ?>
		</div>
	</div>
</div>
