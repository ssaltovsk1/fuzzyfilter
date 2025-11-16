<div class="row-settings-block fzflTypeSwitchable" data-not-type="dropdown mul_dropdown">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Max terms show', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('The maximum number of terms to be shown before Show more button', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value">
			<?php
			FzflHtml::text('f_max_show_more', array(
				'value' => ( isset($this->settings['f_max_show_more']) ? (int) $this->settings['f_max_show_more'] : '' ),
				'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"',
			));
			?>
		</div>
	</div>
</div>
