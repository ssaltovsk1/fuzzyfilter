<?php
if ($isPro) {
	FzflDispatcher::doAction('addEditTabFilters', 'partEditTabFiltersSearchNumber', array('attrDisplay' => $attrDisplay));
} else {
	?>
	<div class="row-settings-block col-md-12">
		<?php if (FzflFrame::_()->isWCLicense()) { ?>
		<img class="fzflProAd" src="<?php echo esc_url($adPath . 'search_number.png'); ?>">
		<?php } else { ?>
		<a href="<?php echo esc_url('https://' . FZFL_WP_PLUGIN_URL . '/plugins/woocommerce-filter/'); ?>" target="_blank">
			<img class="fzflProAd" src="<?php echo esc_url($adPath . 'search_number.png'); ?>">
		</a>
		<?php } ?>
	</div>
<?php } ?>
