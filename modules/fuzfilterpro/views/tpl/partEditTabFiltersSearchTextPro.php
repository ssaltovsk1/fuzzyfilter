<?php
$tamplatePath = FzflFrame::_()->getModule('fuzfilters')->getView()->getPath('fuzfiltersEditTabCommonTitle');
list( $attrDisplay ) = FzflFrame::_()->getModule('fuzfilters')->getAttributesDisplay(false);
unset($attrDisplay[0]);

// fallback for depricated optionality
if ( $tamplatePath ) {
	FzflFrame::_()->getModule('fuzfilters')->getView()->display('fuzfiltersEditTabCommonTitle');
} else {
	FzflView::display('fuzfiltersEditTabCommonTitleDepricated');
}
?>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Use title as placeholder', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Set filter title as search input placeholder.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/search-by-text-optionsfzfl/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_title_as_placeholder', array()); ?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Search by', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Chose searching params.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/search-by-text-optionsfzfl/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="sub-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<div class="settings-value fzflTypeSwitchable settings-w100 settings-value-elementor-row-revert">
				<?php FzflHtml::checkboxToggle('f_search_by_title', array()); ?>
				<div class="settings-label-after">
					<?php esc_html_e('Title', 'fuzfilter'); ?>
				</div>
			</div>
		</div>
		<div class="settings-value settings-w100 settings-value-elementor-row-revert">
			<?php FzflHtml::checkboxToggle('f_search_by_content', array()); ?>
			<div class="settings-label-after">
				<?php esc_html_e('Content', 'fuzfilter'); ?>
			</div>
		</div>
		<div class="settings-value settings-w100 settings-value-elementor-row-revert">
			<?php FzflHtml::checkboxToggle('f_search_by_excerpt', array()); ?>
			<div class="settings-label-after">
				<?php esc_html_e('Excerpt', 'fuzfilter'); ?>
			</div>
		</div>
		<div class="settings-value settings-w100 settings-value-elementor-row-revert">
			<?php FzflHtml::checkboxToggle('f_search_by_tax_categories', array()); ?>
			<div class="settings-label-after">
				<?php esc_html_e('Categories', 'fuzfilter'); ?>
			</div>
		</div>
		<div class="settings-value settings-w100 settings-value-elementor-row-revert">
			<?php FzflHtml::checkboxToggle('f_search_by_tax_tags', array()); ?>
			<div class="settings-label-after">
				<?php esc_html_e('Tags', 'fuzfilter'); ?>
			</div>
		</div>
		<div class="settings-value settings-w100 settings-value-elementor-row-revert">
			<?php FzflHtml::checkboxToggle('f_search_by_attributes', array()); ?>
			<div class="settings-label-after">
				<?php esc_html_e('Attributes', 'fuzfilter'); ?>
			</div>
		</div>
		<div class="settings-value settings-w100 fzfl-multi-select" data-parent="f_search_by_attributes">
			<div class="settings-value-label">
				<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__( 'If you need to search by all attributes, then leave the field empty', 'fuzfilter' ); ?>"></i>
			</div>
			<?php
			FzflHtml::selectlist( 'f_search_by_attributes_list', array(
				'options' => $attrDisplay,
			) );
			?>
		</div>
		<div class="settings-value settings-w100 settings-value-elementor-row-revert">
			<?php FzflHtml::checkboxToggle('f_search_by_meta_sku', array()); ?>
			<div class="settings-label-after">
				<?php esc_html_e('SKU', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Only full matches search by default.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/search-by-text-optionsfzfl/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
		</div>
		<?php if (taxonomy_exists('pwb-brand')) { ?>
			<div class="settings-value settings-w100 settings-value-elementor-row-revert">
				<?php FzflHtml::checkboxToggle('f_search_by_perfect_brand', array()); ?>
				<div class="settings-label-after">
					<?php esc_html_e('Brand', 'fuzfilter'); ?>
					<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr('For plugin Perfect Brands for WooCommerce'); ?>"></i>
				</div>
			</div>
		<?php } ?>
		<div class="settings-value settings-w100 settings-value-elementor-row-revert">
			<?php FzflHtml::checkboxToggle( 'f_search_by_meta_fields', array() ); ?>
			<div class="settings-label-after">
				<?php esc_html_e( 'Meta fields', 'fuzfilter' ); ?>
			</div>
		</div>
		<div class="settings-value settings-w100" data-parent="f_search_by_meta_fields">
			<div class="settings-value-label">
				<?php esc_html_e( 'If you do not add field names, search by meta fields will not be (List separated by commas)', 'fuzfilter' ); ?>
				<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__( 'List meta fields to search only in them', 'fuzfilter' ); ?>"></i>
			</div>
			<?php
			FzflHtml::text( 'f_search_by_meta_fields_list', array(
				'attrs' => 'class="fuzwp-flat-input"',
			) );
			?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Logic', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::selectbox('f_query_logic', array(
					'options' => array(
						'and' => esc_attr__( 'And', 'fuzfilter' ),
						'or' => esc_attr__( 'Or', 'fuzfilter' ),
					),
					'value' => 'or',
					'attrs' => 'class="fuzwp-flat-input"',
				));
				?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Search by full word only', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Search only by full words only.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/search-by-text-optionsfzfl/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_search_only_by_full_word', array()); ?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Exclude from search results', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Exclude from search results selected items or items with selected taxonomies.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/search-by-text-optionsfzfl/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value fuzwp-width-full settings-w100">
			<?php FzflHtml::selectlist('f_mlist', array('size' => 10, 'options' => $this->excludedOptions)); ?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Autocomplete', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Autocomplete relevant variants. Works only when searching by title, categories and tags.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/search-by-text-optionsfzfl/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9 settings-value-elementor-row-revert">
		<div class="settings-value">
			<?php FzflHtml::checkboxToggle('f_search_autocomplete', array()); ?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Disable auto filtering when focus out', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('You can disable filtering products if focus out search input', 'fuzfilter')); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9 settings-value-elementor-row-revert">
		<div class="settings-value">
			<?php FzflHtml::checkboxToggle('f_disable_autofiltering', array()); ?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Not display the result type', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('will not display the result type (e.g. product title:, product category: etc. )', 'fuzfilter')); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9 settings-value-elementor-row-revert">
		<div class="settings-value">
			<?php FzflHtml::checkboxToggle('f_not_display_result_type', array()); ?>
		</div>
	</div>
</div>
