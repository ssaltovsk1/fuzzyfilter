<div class="row row-tab" id="row-tab-design">
	<div class="sub-tab fuzwp-input-group col-xs-12">
		<a href="#sub-tab-design-general" class="button"><?php esc_html_e('General', 'fuzfilter'); ?></a>
		<a href="#sub-tab-design-blocks" class="button disabled"><?php esc_html_e('Blocks', 'fuzfilter'); ?></a>
		<a href="#sub-tab-design-titles" class="button disabled"><?php esc_html_e('Titles', 'fuzfilter'); ?></a>
		<a href="#sub-tab-design-buttons" class="button disabled"><?php esc_html_e('Buttons', 'fuzfilter'); ?></a>
		<a href="#sub-tab-design-floating" class="button disabled"><?php esc_html_e('Floating mode', 'fuzfilter'); ?></a>
	</div>
	<div class="col-xs-12 sub-tab-content" id="sub-tab-design-general">
		<div class="settings-block-title">
			<?php esc_html_e('General styles', 'fuzfilter'); ?>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-sm-3">
				<?php esc_html_e('Filter Width', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Set the filter width in pixels or percent.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/filter-and-block-widthfzfl/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
				<div class="settings-value settings-w50">
					<div class="settings-value-label fuzwp-width60">
						<?php esc_html_e('desktop', 'fuzfilter'); ?>
					</div>
				</div>
				<div class="settings-value settings-w50">
					<?php
						FzflHtml::text('settings[filter_width]', array(
							'value' => isset($this->settings['settings']['filter_width']) ? $this->settings['settings']['filter_width'] : '100',
							'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"'));
						FzflHtml::selectbox('settings[filter_width_in]', array(
							'options' => array('%' => '%', 'px' => 'px'),
							'value' => ( isset($this->settings['settings']['filter_width_in']) ? $this->settings['settings']['filter_width_in'] : '%' ),
							'attrs' => 'class="fuzwp-flat-input"'
						));
						?>
				</div>
				<div class="settings-value settings-w50">
					<div class="settings-value-label fuzwp-width60">
						<?php esc_html_e('mobile', 'fuzfilter'); ?>
					</div>
				</div>
				<div class="settings-value settings-w50">
					<?php
						FzflHtml::text('settings[filter_width_mobile]', array(
							'value' => isset($this->settings['settings']['filter_width_mobile']) ? $this->settings['settings']['filter_width_mobile'] : '100',
							'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"'));
						FzflHtml::selectbox('settings[filter_width_in_mobile]', array(
							'options' => array('%' => '%', 'px' => 'px'),
							'value' => ( isset($this->settings['settings']['filter_width_in_mobile']) ? $this->settings['settings']['filter_width_in_mobile'] : '%' ),
							'attrs' => 'class="fuzwp-flat-input"'
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-sm-3">
				<?php esc_html_e('Filter Block Width', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Set the filter width in pixels or percent.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/filter-and-block-widthfzfl/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
				<div class="settings-value settings-w50">
					<div class="settings-value-label fuzwp-width60">
						<?php esc_html_e('desktop', 'fuzfilter'); ?>
					</div>
				</div>
				<div class="settings-value settings-w50">
					<?php
						FzflHtml::text('settings[filter_block_width]', array(
							'value' => isset($this->settings['settings']['filter_block_width']) ? $this->settings['settings']['filter_block_width'] : '100',
							'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"'));
						FzflHtml::selectbox('settings[filter_block_width_in]', array(
							'options' => array('%' => '%', 'px' => 'px'),
							'value' => ( isset($this->settings['settings']['filter_block_width_in']) ? $this->settings['settings']['filter_block_width_in'] : '%' ),
							'attrs' => 'class="fuzwp-flat-input"'
						));
						?>
				</div>
				<div class="settings-value settings-w50">
					<div class="settings-value-label fuzwp-width60">
						<?php esc_html_e('mobile', 'fuzfilter'); ?>
					</div>
				</div>
				<div class="settings-value settings-w50">
					<?php
						FzflHtml::text('settings[filter_block_width_mobile]', array(
							'value' => isset($this->settings['settings']['filter_block_width_mobile']) ? $this->settings['settings']['filter_block_width_mobile'] : '100',
							'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"'));
						FzflHtml::selectbox('settings[filter_block_width_in_mobile]', array(
							'options' => array('%' => '%', 'px' => 'px'),
							'value' => ( isset($this->settings['settings']['filter_block_width_in_mobile']) ? $this->settings['settings']['filter_block_width_in_mobile'] : '%' ),
							'attrs' => 'class="fuzwp-flat-input"'
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-sm-3">
				<?php esc_html_e('Filter Block Height', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Set the filter block height in pixels. If not filled, then the height is calculated automatically based on the content of the filter. Please note that if the value of the Maximum height in frontend of the filter is greater than the specified value, some data may be hidden.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/general-design-tab/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-sm-9">
				<div class="settings-value">
					<?php
						FzflHtml::text('settings[filter_block_height]', array(
						'value' => isset($this->settings['settings']['filter_block_height']) ? $this->settings['settings']['filter_block_height'] : '',
						'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"'
						));
						?>
					<div class="settings-value-label">px</div>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-sm-3">
				<?php esc_html_e( 'Padding child list', 'fuzfilter' ); ?>
			</div>
			<div class="settings-block-values col-xs-8 col-sm-9">
				<div class="settings-value">
					<?php
					FzflHtml::text( 'settings[padding_child_list]', array(
						'value' => isset( $this->settings['settings']['padding_child_list'] ) ? $this->settings['settings']['padding_child_list'] : '',
						'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"'
					) );
					?>
					<div class="settings-value-label">px</div>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-sm-3">
				<?php esc_html_e('CSS editor', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr__('Custom CSS', 'fuzfilter'); ?>"></i>
			</div>
			<div class="settings-block-values settings-w100 col-xs-12 col-sm-9">
				<?php
					FzflHtml::textarea('settings[css_editor]', array(
						'value' => ( isset($this->settings['settings']['css_editor']) ? stripslashes(base64_decode($this->settings['settings']['css_editor'])) : '' ),
						'auto_width' => true
					)); 
					?>
			</div>
		</div>
		<div class="row row-settings-block" data-no-preview="1">
			<div class="settings-block-label col-xs-4 col-sm-3">
				<?php esc_html_e('JS editor', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr__('Custom JS', 'fuzfilter'); ?>"></i>
			</div>
			<div class="settings-block-values settings-w100 col-xs-12 col-sm-9">
				<?php 
					FzflHtml::textarea('settings[js_editor]', array(
						'value' => ( isset($this->settings['settings']['js_editor']) ? stripslashes(base64_decode($this->settings['settings']['js_editor'])) : '' ),
						'auto_width' => true
					));
					?>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-sm-3">
				<?php esc_html_e('Don\'t load Fontawesome', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr__('Attention! Do not enable this option if you are not sure. It is worth using if your theme loads the Fontawesome library on its own, or if you plan to change filter icons to custom ones with CSS.', 'fuzfilter'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-sm-9">
				<div class="settings-value settings-w100" data-no-preview="1">
					<?php 
						FzflHtml::checkboxToggle('settings[disable_fontawesome_loading]', array(
							'checked' => ( isset($this->settings['settings']['disable_fontawesome_loading']) ? (int) $this->settings['settings']['disable_fontawesome_loading'] : '' )
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-sm-3">
				<?php esc_html_e('Use theme styles', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr__('Disable the use of custom plugin styles for filter elements. This option does not work in admin preview.', 'fuzfilter'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-sm-9">
				<div class="settings-value settings-w100" data-no-preview="1">
					<?php 
						FzflHtml::checkboxToggle('settings[disable_plugin_styles]', array(
							'checked' => ( isset($this->settings['settings']['disable_plugin_styles']) ? (int) $this->settings['settings']['disable_plugin_styles'] : '' )
						));
						?>
				</div>
			</div>
		</div>
	</div>
	<div class="col-xs-12 sub-tab-content" id="sub-tab-design-blocks">
		<div class="settings-block-title">
			<?php esc_html_e('Blocks Styling', 'fuzfilter'); ?>
		</div>
		<?php 
		if ($isPro) {
			FzflDispatcher::doAction('addEditTabDesign', 'partEditTabDesignBlocks', $this->settings);
		} else { 
			?>
			<div class="row row-settings-block">
				<div class="settings-block-label col-xs-4 col-sm-3">
					<?php esc_html_e('Use Custom Styles', 'fuzfilter'); ?>
					<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Choose custom styles for filter blocks. Any settings you leave blank will default.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/filter-block-design/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
				</div>
				<div class="settings-block-values col-xs-8 col-sm-9">
					<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
				</div>
			</div>
		<?php } ?>
	</div>
	<div class="col-xs-12 sub-tab-content" id="sub-tab-design-titles">
		<div class="settings-block-title">
			<?php esc_html_e('Titles Styling', 'fuzfilter'); ?>
		</div>
		<?php 
		if ($isPro) {
			FzflDispatcher::doAction('addEditTabDesign', 'partEditTabDesignTitles', $this->settings);
		} else { 
			?>
			<div class="row row-settings-block">
				<div class="settings-block-label col-xs-4 col-sm-3">
					<?php esc_html_e('Use Custom Styles', 'fuzfilter'); ?>
					<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Choose custom styles for filter titles. Any settings you leave blank will default.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/filter-title-design/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
				</div>
				<div class="settings-block-values col-xs-8 col-sm-9">
					<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
				</div>
			</div>
		<?php } ?>
	</div>
	<div class="col-xs-12 sub-tab-content" id="sub-tab-design-buttons">
		<div class="settings-block-title">
			<?php esc_html_e('Buttons Styling', 'fuzfilter'); ?>
		</div>
		<?php 
		if ($isPro) {
			FzflDispatcher::doAction('addEditTabDesign', 'partEditTabDesignButtons', $this->settings);
		} else { 
			?>
			<div class="row row-settings-block">
				<div class="settings-block-label col-xs-4 col-sm-3">
					<?php esc_html_e('Use Custom Styles', 'fuzfilter'); ?>
					<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Choose custom styles for filter buttons. Any settings you leave blank will default.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/buttons-design/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
				</div>
				<div class="settings-block-values col-xs-8 col-sm-9">
					<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
				</div>
			</div>
		<?php } ?>
	</div>
	<div class="col-xs-12 sub-tab-content" id="sub-tab-design-floating">
		<div class="settings-block-title">
			<?php esc_html_e('Floating Mode Options', 'fuzfilter'); ?>
		</div>
		<?php 
		if ($isPro) {
			FzflDispatcher::doAction('addEditTabDesign', 'partEditTabDesignFloating', $this->settings, $this->filter['id']);
		} else { 
			?>
			<div class="row row-settings-block">
				<div class="settings-block-label col-xs-4 col-sm-3">
					<?php esc_html_e('Use Floating Mode', 'fuzfilter'); ?>
					<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('The filter will be located in a popup.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/buttons-design/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
				</div>
				<div class="settings-block-values col-xs-8 col-sm-9">
					<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
				</div>
			</div>
		<?php } ?>
	</div>
</div>
