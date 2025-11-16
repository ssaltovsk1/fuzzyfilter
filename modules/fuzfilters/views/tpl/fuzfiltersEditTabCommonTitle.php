<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Show title label', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Show title label with open/close filter functionality. Be carefull when show it as close with "Hide filter by title click" filter oprionality. In such case users do not see filter content.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/how-to-create-product-filter-accordion/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width60">
				<?php esc_html_e('desktop', 'fuzfilter'); ?>
			</div>
			<?php 
				FzflHtml::selectbox('f_enable_title', array(
					'options' => array( 'no' => esc_attr__( 'No', 'fuzfilter'), 'yes_close' => esc_attr__( 'Yes, show as close', 'fuzfilter'), 'yes_open' => esc_attr__( 'Yes, show as opened', 'fuzfilter') ),
					'attrs' => 'class="fuzwp-flat-input"'
				));
				?>
		</div>
		<div class="settings-value settings-w100">
			<div class="settings-value-label fuzwp-width60">
				<?php esc_html_e('mobile', 'fuzfilter'); ?>
			</div>
			<?php 
				FzflHtml::selectbox('f_enable_title_mobile', array(
					'options' => array( 'no' => esc_attr__( 'No', 'fuzfilter'), 'yes_close' => esc_attr__( 'Yes, show as close', 'fuzfilter'), 'yes_open' => esc_attr__( 'Yes, show as opened', 'fuzfilter') ),
					'attrs' => 'class="fuzwp-flat-input"'
				));
				?>
		</div>
	</div>
</div>
