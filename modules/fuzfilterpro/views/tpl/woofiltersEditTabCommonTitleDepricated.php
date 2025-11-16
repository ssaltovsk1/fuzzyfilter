<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Show title label', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Show title label', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value">
			<?php
				FzflHtml::selectbox('f_enable_title', array(
					'options' => array(
						'no' => esc_attr__( 'No', 'fuzfilter' ),
						'yes_close' => esc_attr__( 'Yes, show as close', 'fuzfilter' ),
						'yes_open' => esc_attr__( 'Yes, show as opened', 'fuzfilter' ),
					),
					'attrs' => 'class="fuzwp-flat-input"',
				));
				?>
		</div>
	</div>
</div>
