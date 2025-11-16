<?php
FzflView::display('fuzfiltersEditTabCommonTitle');

$skins = array(
	'default' => esc_attr__( 'default', 'fuzfilter' ),
	'flat' => esc_attr__( 'Flat skin', 'fuzfilter' ) . $labelPro,
	'big' => esc_attr__( 'Big skin', 'fuzfilter' ) . $labelPro,
	'modern' => esc_attr__( 'Modern skin', 'fuzfilter' ) . $labelPro,
	'sharp' => esc_attr__( 'Sharp skin', 'fuzfilter' ) . $labelPro,
	'round' => esc_attr__( 'Round skin', 'fuzfilter' ) . $labelPro,
	'square' => esc_attr__( 'Square skin', 'fuzfilter' ) . $labelPro,
	'compact' => esc_attr__( 'Compact skin', 'fuzfilter' ) . $labelPro,
	'circle' => esc_attr__( 'Circle skin', 'fuzfilter' ) . $labelPro,
	'rail' => esc_attr__( 'Rail skin', 'fuzfilter' ) . $labelPro,
	'trolley' => esc_attr__( 'Trolley skin', 'fuzfilter' ) . $labelPro,
);
?>
<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Filter skin', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="
		<?php 
		echo esc_attr(__('Select the price filter skin.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/price-product-filter/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>')
		; 
		?>
		"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php
			FzflHtml::selectbox( 'f_skin_type', array(
				'options' => $skins,
				'attrs'   => 'class="fuzwp-flat-input' . ( $isPro ? '' : ' fzflWithProAd' ) . '"'
			) );
			?>
		</div>

		<span class="fzflProLabel fzflHidden"><a href="<?php echo esc_url( $this->proLink ); ?>" target="_blank"><?php esc_html_e( 'PRO Option', 'fuzfilter' ); ?></a></span>

	</div>
</div>
<?php 
if ($isPro) {
	FzflDispatcher::doAction('addEditTabFilters', 'partEditTabFiltersPriceSkin');
} else {
	foreach ($skins as $key => $value) {
		if (strpos($value, $labelPro)) {
			?>
			<div class="row-settings-block col-md-12 fzflPriceSkinPro fzflHidden" data-type="<?php echo esc_attr($key); ?>">
				<?php if (FzflFrame::_()->isWCLicense()) { ?>
				<img class="fzflProAd" src="<?php echo esc_url($adPath . 'price_skin_' . $key . '.png'); ?>">
				<?php } else { ?>
				<a href="<?php echo esc_url('https://' . FZFL_WP_PLUGIN_URL . '/plugins/woocommerce-filter/'); ?>" target="_blank">
					<img class="fzflProAd" src="<?php echo esc_url($adPath . 'price_skin_' . $key . '.png'); ?>">
				</a>
				<?php } ?>
			</div>
			<?php 
		} 
		if ('square' == $key) {
			break;
		}
	}
}
?>

<div class="row-settings-block">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Show price input fields', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_show_inputs', array('checked' => 1)); ?>
		</div>
	</div>
</div>
<div class="row-settings-block f_show_inputs_enabled_currency">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Symbol position', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::selectbox('f_currency_position', array(
					'options' => array('before' => esc_attr__( 'Before', 'fuzfilter' ), 'after' => esc_attr__( 'After', 'fuzfilter' )),
					'attrs' => 'class="fuzwp-flat-input"'
				));
				?>
		</div>
	</div>
</div>
<div class="row-settings-block f_show_inputs_enabled_currency">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Show currency as', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php 
				FzflHtml::selectbox('f_currency_show_as', array(
					'options' => array('symbol' => esc_attr__( 'Symbol', 'fuzfilter' ), 'code' => esc_attr__( 'Code', 'fuzfilter' )),
					'attrs' => 'class="fuzwp-flat-input"'
				));
				?>
		</div>
	</div>
</div>
<?php
if ($isPro) :
	?>
	<div class="row-settings-block js-block-show-currency-slider" id="jsBlockShowCurrencySlider">
		<div class="settings-block-label col-xs-4 col-sm-3">
			<?php esc_html_e('Show currency in slider', 'fuzfilter'); ?>
		</div>
		<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
			<div class="settings-value settings-w100">
				<?php FzflHtml::checkboxToggle('f_price_show_currency_slider', array('checked' => 0)); ?>
			</div>
		</div>
	</div>
<?php
endif;
?>
<div class="row-settings-block f_show_inputs_enabled_tooltip">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Use text tooltip instead of input fields', 'fuzfilter'); ?>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_price_tooltip_show_as', array('checked' => 1)); ?>
		</div>
	</div>
</div>
<?php
if ($isPro) :
	FzflDispatcher::doAction('addEditTabFilters', 'partEditTabFiltersPriceOptions');
else :
	?>
	<div class="row-settings-block">
		<div class="settings-block-label col-xs-4 col-sm-3">
			<?php esc_html_e( 'Set min/max prices', 'fuzfilter' ); ?>
			<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__( 'Set the price min/max value. Doesn\'t working with recount prices option!', 'fuzfilter' ); ?>"></i>
		</div>
		<div class="settings-block-values col-xs-8 col-sm-9">
			<span class="settings-value fzflProLabel"><a href="<?php echo esc_url( $this->proLink ); ?>" target="_blank"><?php esc_html_e( 'PRO Option', 'fuzfilter' ); ?></a></span>
		</div>
	</div>
	<div class="row-settings-block">
		<div class="settings-block-label col-xs-4 col-sm-3">
			<?php esc_html_e( 'Set tax rates', 'fuzfilter' ); ?>
			<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__( 'The values will be changed by the specified percentage', 'fuzfilter' ); ?>"></i>
		</div>
		<div class="settings-block-values col-xs-8 col-sm-9">
			<span class="settings-value fzflProLabel"><a href="<?php echo esc_url( $this->proLink ); ?>" target="_blank"><?php esc_html_e( 'PRO Option', 'fuzfilter' ); ?></a></span>
		</div>
	</div>
<?php
	endif;
?>
