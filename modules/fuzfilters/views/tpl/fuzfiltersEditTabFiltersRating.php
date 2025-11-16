<?php
FzflView::display('fuzfiltersEditTabCommonTitle');

$ratingTypes = array(
	'list' => esc_attr__( 'Radiobuttons list', 'fuzfilter' ),
	'dropdown' => esc_attr__( 'Dropdown', 'fuzfilter' ),
	'linestars' => esc_attr__( 'Single line star rating', 'fuzfilter' ) . $labelPro,
	'liststars' => esc_attr__( 'Multiline star rating', 'fuzfilter' ) . $labelPro,
);
?>
<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Show on frontend as', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="
		<?php 
		echo esc_attr(__('Depending on whether you need one or several attributes to be available at the same time, show your attributes list as checkbox or dropdown.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/product-rating-settings-and-filtering/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>')
		; 
		?>
		"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::selectbox('f_frontend_type', array(
					'options' => $ratingTypes,
					'attrs' => 'class="fuzwp-flat-input' . ( $isPro ? '' : ' fzflWithProAd' ) . '"'
				));
				?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-type="dropdown">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Dropdown label', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Dropdown first option text.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/product-rating-settings-and-filtering/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::text('f_dropdown_first_option_text', array(
					'placeholder' => esc_attr__('Select all', 'fuzfilter'),
					'attrs' => 'class="fuzwp-flat-input"'
				));
				?>
		</div>
	</div>
</div>
<?php
if ( $isPro ) :
	FzflDispatcher::doAction( 'addEditTabFilters', 'partEditTabFiltersRatingStars' );
else :
	foreach ( $ratingTypes as $key => $value ) {
		if ( strpos( $value, $labelPro ) ) {
			?>
			<div class="row-settings-block col-md-12 fzflFilterTypePro fzflHidden" data-type="<?php echo esc_attr( $key ); ?>">
				<?php if (FzflFrame::_()->isWCLicense()) { ?>
				<img class="fzflProAd" src="<?php echo esc_url( $adPath . 'rating_' . $key . '.png' ); ?>">
				<?php } else { ?>
				<a href="<?php echo esc_url('https://' . FZFL_WP_PLUGIN_URL . '/plugins/woocommerce-filter/' ); ?>" target="_blank">
					<img class="fzflProAd" src="<?php echo esc_url( $adPath . 'rating_' . $key . '.png' ); ?>">
				</a>
				<?php } ?>
			</div>
			<?php
		}
	}
	?>
	<div class="row-settings-block">
		<div class="settings-block-label col-xs-4 col-sm-3">
			<?php esc_html_e( 'Use exact values', 'fuzfilter' ); ?>
			<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__( 'Use exact values instead of range', 'fuzfilter' ); ?>"></i>
		</div>
		<div class="settings-block-values col-xs-8 col-sm-9">
			<div class="settings-value">
				<span class="fzflProLabel"><a href="<?php echo esc_url( $this->proLink ); ?>" target="_blank"><?php esc_html_e( 'PRO Option', 'fuzfilter' ); ?></a></span>
			</div>
		</div>
	</div>
<?php
endif;
?>
<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Additional text for 1-4', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Additional text for 1-4 rating filter.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/product-rating-settings-and-filtering/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::text('f_add_text', array(
					'placeholder' => esc_attr__('and up', 'fuzfilter'),
					'attrs' => 'class="fuzwp-flat-input fuzwp-width60"'
				));
				?>
		</div>
	</div>
</div>
<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Additional text for 5', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('Additional text for 5-star rating filter.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/product-rating-settings-and-filtering/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::text('f_add_text5', array(
					'placeholder' => esc_attr__('5 only', 'fuzfilter'),
					'attrs' => 'class="fuzwp-flat-input fuzwp-width60"'
				));
				?>
		</div>
	</div>
</div>
