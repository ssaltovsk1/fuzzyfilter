<?php
	FzflView::display('fuzfiltersEditTabCommonTitle');
?>
<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Show on frontend as', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('You can choose to display the sorting by dropdown or radio buttons', 'fuzfilter')); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php
				FzflHtml::selectbox('f_frontend_type', array(
					'options' => array(
						'dropdown' => esc_attr__( 'Dropdown (single select)', 'fuzfilter' ),
						'mul_dropdown' => esc_attr__( 'Stylized Dropdown', 'fuzfilter' ) . $labelPro,
						'radio' => esc_attr__( 'Radiobuttons list (single select)', 'fuzfilter' ),
					),
					'attrs' => 'class="fuzwp-flat-input"'
				));
				?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Sort options', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip"  title="<?php echo esc_attr(__('Select the sorting options available for site users (min two options).', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/sort-by/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="sub-block-values settings-w100 col-xs-8 col-sm-9" id="fzflContainerSortBy">
		<?php
			$classMobile = ( FzflUtils::isMobile() ) ? ' fzflMoveWrapMobile' : '';
		?>
		<div class="settings-value settings-value-elementor-row-revert js-fzfl-row-move">
			<?php
			$options = array();
			$strMove = '';

			if (isset($this->settings['settings']['filters']['order'])) {
				$labels = $this->getModel('fuzfilters')->getSortByFilterLabels(json_decode($this->settings['settings']['filters']['order']));
			} else {
				$labels = array();
			}

			foreach ($labels as $key => $value) {
				$strMove = '<div class="fzflMoveWrap' . $classMobile . '"><a href="#" class="fzflMove fzflMoveUp js-fzflMove"><i class="fa fa-chevron-up"></i></a><a href="#" class="fzflMove fzflMoveDown js-fzflMove"><i class="fa fa-chevron-down"></i></a></div>';
				$options[] = array(
					'id' => 'f_sortby_' . $key,
					'value' => $key, 
					'checked' => 1, 
					'text' => '<div><input type="text" class="fuzwp-flat-input js-sortby-item" name="f_option_labels[' . $key . ']" data-name="' . $key . '" placeholder="' . esc_attr($value) . '"/></div>' . $strMove
					);
			}
			FzflHtml::checkboxlist('f_options', array('options' => $options), '</div><div class="settings-value settings-value-elementor-row-revert js-fzfl-row-move">');
			?>
		</div>
	</div>
</div>

<?php
if ( $isPro ) {
	FzflDispatcher::doAction( 'addEditTabFilters', 'partEditTabFiltersSortBy' );
}
?>
