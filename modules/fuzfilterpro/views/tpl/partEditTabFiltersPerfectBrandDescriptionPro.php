<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e( 'Display brand description', 'fuzfilter' ); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip"
		   title="<?php echo esc_attr__( 'Display brand description before product list', 'fuzfilter' ); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle( 'f_display_description', array() ); ?>
		</div>
	</div>
</div>
