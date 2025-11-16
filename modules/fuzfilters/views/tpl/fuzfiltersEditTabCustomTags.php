<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Use Custom tags', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Choose tags for filter titles. Any settings you leave blank will default.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/product-tags/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="sub-block-values settings-values-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_custom_tags'); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_custom_tags">
			<div class="settings-block-label fuzwp-width120">
				<?php esc_html_e('Filter header', 'fuzfilter'); ?>
			</div>
			<?php
			FzflHtml::selectbox('f_custom_tags_settings[header]', array(
				'options' => $this->getModule()->getFilterTagsList(),
				'attrs' => 'class="fuzwp-flat-input"'
			));
			?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_custom_tags">
			<div class="settings-block-label fuzwp-width120">
				<?php esc_html_e('1-st level title', 'fuzfilter'); ?>
			</div>
			<?php
			FzflHtml::selectbox('f_custom_tags_settings[title_1]', array(
				'options' => $this->getModule()->getFilterTagsList(),
				'attrs' => 'class="fuzwp-flat-input"'
			));
			?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_custom_tags">
			<div class="settings-block-label fuzwp-width120">
				<?php esc_html_e('2-nd level title', 'fuzfilter'); ?>
			</div>
			<?php
			FzflHtml::selectbox('f_custom_tags_settings[title_2]', array(
				'options' => $this->getModule()->getFilterTagsList(),
				'attrs' => 'class="fuzwp-flat-input"'
			));
			?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_custom_tags">
			<div class="settings-block-label fuzwp-width120">
				<?php esc_html_e('3-rd level title', 'fuzfilter'); ?>
			</div>
			<?php
			FzflHtml::selectbox('f_custom_tags_settings[title_3]', array(
				'options' => $this->getModule()->getFilterTagsList(),
				'attrs' => 'class="fuzwp-flat-input"'
			));
			?>
		</div>
	</div>
</div>
