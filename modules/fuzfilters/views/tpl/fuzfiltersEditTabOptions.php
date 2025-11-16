<?php 
	$defaults = FzflFrame::_()->getModule('fuzfilters')->getDefaultSettings();
?>
<div class="row row-tab" id="row-tab-options">
	<div class="sub-tab fuzwp-input-group col-xs-12">
		<a href="#sub-tab-options-main" class="button"><?php esc_html_e('Main', 'fuzfilter'); ?></a>
		<a href="#sub-tab-options-buttons" class="button disabled"><?php esc_html_e('Buttons', 'fuzfilter'); ?></a>
		<a href="#sub-tab-options-content" class="button disabled"><?php esc_html_e('Content', 'fuzfilter'); ?></a>
		<a href="#sub-tab-options-loader" class="button disabled"><?php esc_html_e('Loader', 'fuzfilter'); ?></a>
	</div>
	<div class="col-xs-12 sub-tab-content" id="sub-tab-options-main" data-no-preview="1">
		<div class="settings-block-title">
			<?php esc_html_e('Main Settings', 'fuzfilter'); ?>
		</div>
		<?php
		$displayOnPage = ( isset($this->settings['settings']['display_on_page']) ? $this->settings['settings']['display_on_page'] : 'both' );
		$classHidden   = 'specific' != $displayOnPage ? 'fzflHidden' : '';
		?>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Display On Pages', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Choose page for filter.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/display-only-on-page-fzfl/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values settings-w100 col-xs-6 col-sm-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php
					$selectOptions = array(
						'shop'        => esc_attr__( 'Shop', 'fuzfilter' ),
						'category'    => esc_attr__( 'Product Category', 'fuzfilter' ),
						'tag'         => esc_attr__( 'Product Tag', 'fuzfilter' ),
						'product'     => esc_attr__( 'Product Page', 'fuzfilter' ),
						'both'        => esc_attr__( 'All Woocommerce Pages', 'fuzfilter' ),
						'all_pages'   => esc_attr__( 'All pages', 'fuzfilter' ) . $labelPro,
						'specific'    => esc_attr__( 'Specific pages', 'fuzfilter' ) . $labelPro,
						'custom_cats' => esc_attr__( 'Specific Category', 'fuzfilter' ) . $labelPro
					);

					if ( taxonomy_exists( 'pwb-brand' ) || taxonomy_exists( 'product_brand' ) ) {
						$selectOptions['brand'] = esc_attr__( 'Brand Page', 'fuzfilter' ) . $labelPro;
						$selectOptions['custom_pwb'] = esc_attr__( 'Specific Brand Page', 'fuzfilter' ) . $labelPro;
					}

					FzflHtml::selectbox('settings[display_on_page]', array(
						'options' => $selectOptions,
						'value' => ( isset($this->settings['settings']['display_on_page']) ? $this->settings['settings']['display_on_page'] : 'both' ),
						'attrs' => 'class="fuzwp-flat-input"'
					));
					?>
				</div>
				<div class="settings-value settings-w100 <?php echo esc_attr($classHidden); ?>" data-select="settings[display_on_page]" data-select-value="specific">
					<?php
					if ( $isPro ) :
						$pageList = $this->getFilterSetting( $this->settings['settings'], 'display_page_list', '' );
						if ( is_array( $pageList ) ) {
							$pageList = isset( $pageList[0] ) ? $pageList[0] : '';
						}
						FzflHtml::selectlist( 'settings[display_page_list][]', array(
							'options' => FzflFrame::_()->getModule( 'fuzfilters' )->getAllPages(),
							'value'   => explode( ',', $pageList ),
						) );
					else :
						?>
						<span class="fzflProLabel"><a href="<?php echo esc_url( $this->proLink ); ?>" target="_blank"><?php esc_html_e( 'PRO Option', 'fuzfilter' ); ?></a></span>
					<?php
					endif;
					?>
				</div>

				<?php $classHidden = 'custom_cats' != $displayOnPage ? 'fzflHidden' : ''; ?>
				<div class="settings-value settings-w100 <?php echo esc_attr($classHidden); ?>" data-select="settings[display_on_page]" data-select-value="custom_cats">
					<?php
					if ( $isPro ) :
						$catList = $this->getFilterSetting( $this->settings['settings'], 'display_cat_list', '' );
						list( $categoryDisplay ) = FzflFrame::_()->getModule( 'fuzfilters' )->getCategoriesDisplay();
						if ( is_array( $catList ) ) {
							$catList = isset( $catList[0] ) ? $catList[0] : '';
						}
						FzflHtml::selectlist( 'settings[display_cat_list][]', array(
							'options' => $categoryDisplay,
							'value'   => explode( ',', $catList ),
						) );
					else :
						?>
						<span class="fzflProLabel "><a href="<?php echo esc_url( $this->proLink ); ?>" target="_blank"><?php esc_html_e( 'PRO Option', 'fuzfilter' ); ?></a></span>
					<?php
					endif;
					?>
				</div>

				<div class="settings-value settings-w100 <?php echo esc_attr( $classHidden ); ?>" data-select="settings[display_on_page]" data-select-value="custom_cats">
					<?php
					if ( $isPro ) :
						esc_html_e( 'Include Child Categories', 'fuzfilter' );
						?>
						<i class="fa fa-question fuzwp-tooltip no-tooltip"
						   title="<?php echo esc_attr( __( 'The filter will be displayed on all child categories', 'fuzfilter' ) ); ?>"></i>
						<?php
						FzflHtml::checkboxToggle( 'settings[display_child_cat]', array(
							'checked' => $this->getFilterSetting( $this->settings['settings'], 'display_child_cat', false )
						) );
					else :
						?>
						<span class="fzflProLabel"><a href="<?php echo esc_url( $this->proLink ); ?>" target="_blank"><?php esc_html_e( 'PRO Option', 'fuzfilter' ); ?></a></span>
					<?php
					endif;
					?>
				</div>
				
				<?php $classHidden = 'custom_pwb' != $displayOnPage ? 'fzflHidden' : ''; ?>
				<div class="settings-value settings-w100 <?php echo esc_attr($classHidden); ?>" data-select="settings[display_on_page]" data-select-value="custom_pwb">
					<?php
					if ( $isPro ) :
						$brandList = $this->getFilterSetting( $this->settings['settings'], 'display_pwb_list', '' );
						list( $brandDisplay ) = FzflFrame::_()->getModule( 'fuzfilters' )->getCategoriesDisplay('pwb-brand');
						if ( is_array( $brandList ) ) {
							$brandList = isset( $brandList[0] ) ? $brandList[0] : '';
						}
						FzflHtml::selectlist( 'settings[display_pwb_list][]', array(
							'options' => $brandDisplay,
							'value'   => explode( ',', $brandList ),
						) );
					else :
						?>
						<span class="fzflProLabel "><a href="<?php echo esc_url( $this->proLink ); ?>" target="_blank"><?php esc_html_e( 'PRO Option', 'fuzfilter' ); ?></a></span>
					<?php
					endif;
					?>
				</div>

				<div class="settings-value settings-w100 <?php echo esc_attr( $classHidden ); ?>" data-select="settings[display_on_page]" data-select-value="custom_pwb">
					<?php
					if ( $isPro ) :
						esc_html_e( 'Include Child Brands', 'fuzfilter' );
						?>
						<i class="fa fa-question fuzwp-tooltip no-tooltip"
						   title="<?php echo esc_attr( __( 'The filter will be displayed on all child brands', 'fuzfilter' ) ); ?>"></i>
						<?php
						FzflHtml::checkboxToggle( 'settings[display_child_brand]', array(
							'checked' => $this->getFilterSetting( $this->settings['settings'], 'display_child_brand', false )
						) );
					else :
						?>
						<span class="fzflProLabel"><a href="<?php echo esc_url( $this->proLink ); ?>" target="_blank"><?php esc_html_e( 'PRO Option', 'fuzfilter' ); ?></a></span>
					<?php
					endif;
					?>
				</div>

			</div>
		</div>

		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e( 'Display On Pages Apply For Shortcode', 'fuzfilter' ); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr( __( 'By default, the filter added by the shortcode is displayed everywhere. This option allows you to restrict the display to only those selected in "Display on pages"', 'fuzfilter' ) ); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php
					FzflHtml::checkboxToggle( 'settings[display_on_page_shortcode]', array(
						'checked' => $this->getFilterSetting( $this->settings['settings'], 'display_on_page_shortcode', false )
					) );
					?>
				</div>
			</div>
		</div>

		<?php
		if ($isPro) :
			FzflDispatcher::doAction('addEditTabDesign', 'partEditTabOptionsMain', $this->settings);
		else :
			?>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Redirect After Filter Selection', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('You can select one of the available pages to redirect to it after selecting a filter', 'fuzfilter')); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
			</div>
		</div>

		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Open Filters One By One', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Only when a selection is made in the current filter show the next one', 'fuzfilter')); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
			</div>
		</div>


		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Floating mode', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('The filter will be located in a popup', 'fuzfilter')); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
			</div>
		</div>

		<?php endif; ?>

		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Display Filter On', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Choose where display filter.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/options-main-tab/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values settings-w100 col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php
					FzflHtml::selectbox( 'settings[display_for]', array(
						'options' => [
							'mobile'  => __( 'Only For Mobile' , 'fuzfilter' ),
							'desktop' => __( 'Only For Desktop' , 'fuzfilter' ),
							'both'    => __( 'For All Device' , 'fuzfilter' ),
						],
						'value'   => ( isset( $this->settings['settings']['display_for'] ) ? $this->settings['settings']['display_for'] : 'both' ),
						'attrs'   => 'class="fuzwp-flat-input"'
					) );
					?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Force Show Only Current Filter On Page', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Remove other fuzfilters on page except current filter.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/options-main-tab/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php
					FzflHtml::checkboxToggle('settings[force_show_current]', array(
						'checked' => ( isset($this->settings['settings']['force_show_current']) ? (int) $this->settings['settings']['force_show_current'] : '' )
					));
					?>
				</div>
			</div>
		</div>
		<?php
			$settingValue = ( isset($this->settings['settings']['desctop_mobile_breakpoint_switcher']) ? (int) $this->settings['settings']['desctop_mobile_breakpoint_switcher'] : '' );
			$hiddenStyle  = $settingValue ? '' : 'fzflHidden';
		?>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3 pr-0">
				<?php esc_html_e('Set Mobile/Desktop Breakpoint', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Set breakpoint for all options that depend on a mobile/desktop view. "Show title label", "Display filter on" etc.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/options-main-tab/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php 
						FzflHtml::checkboxToggle('settings[desctop_mobile_breakpoint_switcher]', array(
							'checked' => ( isset($this->settings['settings']['desctop_mobile_breakpoint_switcher']) ? (int) $this->settings['settings']['desctop_mobile_breakpoint_switcher'] : '' )
						));
						?>
				</div>
				<div class="settings-value settings-w100 <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[desctop_mobile_breakpoint_switcher]">
					<?php
						FzflHtml::text(
							'settings[desctop_mobile_breakpoint_width]',
							array(
								'value'=> ( isset($this->settings['settings']['desctop_mobile_breakpoint_width']) ? intval($this->settings['settings']['desctop_mobile_breakpoint_width']) : '' ),
								'attrs' => 'class="fuzwp-flat-input fuzwp-width60"'
							)
						);
						?>
					px
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Hide Filter On Shop Pages Without Products', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Hide filter on shop and categories pages that displays only categories or subcategories without products.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/options-main-tab/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php 
						FzflHtml::checkboxToggle('settings[hide_without_products]', array(
							'checked' => ( isset($this->settings['settings']['hide_without_products']) ? (int) $this->settings['settings']['hide_without_products'] : '' )
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Show filter before initialisation', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('By default, the filter will be hidden behind the loader when the page loads until it is fully initialised. Enable this option if you want the filter to be displayed immediately. Please note that before initialisation some parts of the filter may not look the same and some functionality may not work.', 'fuzfilter') ); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php 
						FzflHtml::checkboxToggle('settings[show_filter_immediately]', array(
							'checked' => ( isset($this->settings['settings']['show_filter_immediately']) ? (int) $this->settings['settings']['show_filter_immediately'] : '' )
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Initialise filter immediately', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('By default, when loading a page, the filter waits for all page content to load before initialising. Enable this option if you want the filter to initialise immediately. Note that this option is experimental and may cause js-script errors, especially if you use script optimisation or minimisation plugins.', 'fuzfilter') ); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php 
						FzflHtml::checkboxToggle('settings[initialise_immediately]', array(
							'checked' => ( isset($this->settings['settings']['initialise_immediately']) ? (int) $this->settings['settings']['initialise_immediately'] : '' )
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Set Number Of Displayed Products', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="
				<?php
				/* translators: %s: value */
				echo esc_attr( sprintf( __( 'Set number of displayed products. This number will only be shown after filter is applied! You must set the same number as in the basic store settings or in the basic filter <a href="%s" target="_blank">settings</a>.', 'fuzfilter' ), $this->linkSetting ) );
				?>
				"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php
						FzflHtml::text('settings[count_product_shop]', array(
							'value' => ( isset($this->settings['settings']['count_product_shop']) ? intval($this->settings['settings']['count_product_shop']) : '' ),
							'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"'
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Set Number Of Products Per Row', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Set number of products per row. This number will only be shown after filter is applied!', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/options-main-tab/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values settings-w100 col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php
						FzflHtml::text('settings[columns_product_shop]', array(
							'value' => ( isset($this->settings['settings']['columns_product_shop']) ? intval($this->settings['settings']['columns_product_shop']) : '' ),
							'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"'
						));
						?>
				</div>
			</div>
		</div>
		<?php
			$settingValue = ( isset($this->settings['settings']['enable_ajax']) ? (int) $this->settings['settings']['enable_ajax'] : 1 );
			$hiddenStyle  = $settingValue ? '' : 'fzflHidden';
		?>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Enable Ajax', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('This option enables Ajax search. Product filtering and displaying results in a browser will be run in the background without full page reload.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/enable-ajax/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-6 col-sm-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php
						FzflHtml::checkboxToggle('settings[enable_ajax]', array(
							'checked' => $settingValue
						));
						?>
				</div>
				<div class="settings-value settings-w100 <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[enable_ajax]">
					<div class="settings-value-label">
						<?php esc_html_e('Remove Actions Before Filtering', 'fuzfilter'); ?>
						<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Enable this option when ajax filtering does not work as expected. For example, sorting does not work. Removes filters such as posts_orderby and pre_get_posts.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/options-main-tab/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
					</div>
					<?php
						FzflHtml::checkboxToggle('settings[remove_actions]', array(
							'checked' => ( isset($this->settings['settings']['remove_actions']) ? (int) $this->settings['settings']['remove_actions'] : '' )
						));
						?>
				</div>
				<div class="settings-value settings-w100 <?php echo esc_attr( $hiddenStyle ); ?>" data-parent="settings[enable_ajax]">
					<div class="settings-value-label">
						<?php esc_html_e( 'Display Products With The Status "Private"', 'fuzfilter' ); ?>
						<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr( __( 'When filtering, products will be displayed not only with the "publish" status, but also with the "private" status', 'fuzfilter' ) ); ?>"></i>
					</div>
					<?php
					FzflHtml::checkboxToggle( 'settings[display_status_private]', array(
						'checked' => ( isset( $this->settings['settings']['display_status_private'] ) ? (int) $this->settings['settings']['display_status_private'] : '' )
					) );
					?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[enable_ajax]">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Product List / Loader Selector', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Custom selector for loading a loader and updating the product list. The default product selector is `ul.products`. If the Filter after ajax filtering does not find the product block and cannot replace it with the filtered list of products, the page will reload. In this case, you need to specify the product block selector in this setting.', 'fuzfilter')); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value">
					<?php
						FzflHtml::input('settings[product_list_selector]', array(
							'value' => $this->getFilterSetting($this->settings['settings'], 'product_list_selector', ''),
							'attrs' => 'class="fuzwp-flat-input"'
						));
						?>
				</div>
			</div>
		</div>

		<div class="row row-settings-block <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[enable_ajax]">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Product Container Selector', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('If there are several product shortcodes on the page, you can add a container selector that will limit the effect of this filter only inside it.', 'fuzfilter')); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value">
					<?php
						FzflHtml::input('settings[product_container_selector]', array(
							'value' => $this->getFilterSetting($this->settings['settings'], 'product_container_selector', ''),
							'attrs' => 'class="fuzwp-flat-input"'
						));
						?>
				</div>
			</div>
		</div>
<?php
	$settingValue = $this->getFilterSetting( $this->settings['settings'], 'force_theme_templates', $defaults['force_theme_templates'], false, false, true, true );
?>
		<div class="row row-settings-block <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[enable_ajax]">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Force Theme Templates', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('If after ajax filtering there are differences in the styles of the list of products, pagination or count-block, then enable this option. Important: for correct operation, we recommend filling the Product container selector option.', 'fuzfilter')); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php 
						FzflHtml::checkboxToggle('settings[force_theme_templates]', array(
							'checked' => $settingValue
						));
						?>
				</div>
				<div class="settings-value settings-w100 <?php echo esc_attr( $settingValue ? '' : 'fzflHidden' ); ?>" data-parent="settings[force_theme_templates]" data-parent-switch="settings[force_theme_templates]">
					<div class="settings-value-label">
						<?php esc_html_e( 'Recalculate Filters', 'fuzfilter' ); ?>
						<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr( __( 'This option recalculates all filters, taking into account third-party filters from other plugins on the page. For example, if the products on the page with the fuzwp filter were already pre-filtered by some third-party plugin filter, as a result of which the counters do not work correctly. But be careful, when the option is enabled, the filter may work slowly if the product base is large.', 'fuzfilter' )); ?>"></i>
					</div>
					<?php
					FzflHtml::checkboxToggle( 'settings[recalculate_filters]', array(
						'checked' => ( isset( $this->settings['settings']['recalculate_filters'] ) ? (int) $this->settings['settings']['recalculate_filters'] : '' )
					) );
					?>
				</div>
				<div class="settings-value settings-w100 <?php echo esc_attr( $settingValue ? '' : 'fzflHidden' ); ?>" data-no-preview="1" data-parent="settings[force_theme_templates]">
					<div class="settings-value-label">
						<?php esc_html_e("Don't allow redirect if there are no products", 'fuzfilter'); ?>
						<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr__('In some themes, if the product is not found, the system redirects to a special page. This option will not allow to make a redirect in this case, but will display a phrase stating that the products were not found.', 'fuzfilter'); ?>"></i>
					</div>
					<?php
						FzflHtml::checkboxToggle( 'settings[no_redirect_by_no_products]', array(
							'checked' => ( isset( $this->settings['settings']['no_redirect_by_no_products'] ) ? (int) $this->settings['settings']['no_redirect_by_no_products'] : '' )
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block <?php echo esc_attr( $hiddenStyle ); ?>" data-parent="settings[enable_ajax]">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e( 'Don\'t Use Shortcode Settings', 'fuzfilter' ); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php esc_attr_e( 'Do not use shortcut settings on standard WooCommers pages', 'fuzfilter' ); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php
					FzflHtml::checkboxToggle( 'settings[do_not_use_shortcut]', array(
						'checked' => ( isset( $this->settings['settings']['do_not_use_shortcut'] ) ? (int) $this->settings['settings']['do_not_use_shortcut'] : '' )
					) );
					?>
				</div>
			</div>
		</div>

	</div>

	<div class="col-xs-12 sub-tab-content" id="sub-tab-options-buttons">
		<div class="settings-block-title">
			<?php esc_html_e('Filter Buttons', 'fuzfilter'); ?>
		</div>
		<?php
			$settingValue = ( isset($this->settings['settings']['show_filtering_button']) ? (int) $this->settings['settings']['show_filtering_button'] : 1 );
			$hiddenStyle  = $settingValue ? '' : 'fzflHidden';
		?>
		<div class="row row-settings-block fzflTypeSwitchable">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Filter Activation Type', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('If "Filtering button" option was selected, the "Filter" button appears at the page. It allows users to set all necessary filter parameters before starting the filtering. If "Auto filtering" option was selected, filtering starts as soon as filter elements change and the data reloads automatically.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/button-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values settings-w100 settings-w100 col-xs-8 col-lg-9">
				<div class="settings-value settings-w50">
					<?php
						FzflHtml::selectbox('settings[show_filtering_button]', array(
							'options' => array(
								'0' => __('Auto Filtering', 'fuzfilter'),
								'1' => __('Filtering Button', 'fuzfilter'),
							),
							'value' => $settingValue,
							'attrs' => 'class="fuzwp-flat-input"'
						));
						?>
				</div>
				<div class="settings-value settings-w50 <?php echo esc_attr($hiddenStyle); ?>" data-select="settings[show_filtering_button]" data-select-value="1">
					<?php
						FzflHtml::text('settings[filtering_button_word]', array(
							'value' => ( isset($this->settings['settings']['filtering_button_word']) ? $this->settings['settings']['filtering_button_word'] : esc_attr__('Filter', 'fuzfilter') ),
							'attrs' => 'class="fuzwp-flat-input"'
						));
						?>
				</div>
				<?php
				$settingValue = ( isset( $this->settings['settings']['auto_update_filter'] ) ? (int) $this->settings['settings']['auto_update_filter'] : '' );
				?>


				<div class="settings-value settings-w50 <?php echo esc_attr( $hiddenStyle ); ?>" data-select="settings[show_filtering_button]" data-select-value="1" data-parent-switch="settings[show_filtering_button]">
					<?php esc_html_e( 'Automatically Update The Filter', 'fuzfilter' ); ?>
					<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr( __( 'When you select one filter element, the rest of the elements will be updated based on its', 'fuzfilter' ) ); ?>"></i>
					<?php
					FzflHtml::checkboxToggle( 'settings[auto_update_filter]', array(
						'checked' => $settingValue
					) );
					?>
				</div>
			</div>
		</div>
		<?php
			$settingValue = ( isset($this->settings['settings']['show_clean_button']) ? (int) $this->settings['settings']['show_clean_button'] : '' );
			$hiddenStyle  = $settingValue ? '' : 'fzflHidden';
		?>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Show Clear All Button', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('If this option is enabled, the "Clear" button appears at the page. All filter presets will be removed after pressing the button.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/button-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php 
						FzflHtml::checkboxToggle('settings[show_clean_button]', array(
							'checked' => $settingValue
						));
						?>
				</div>
				<div class="settings-value settings-w100 <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[show_clean_button]">
					<?php 
						FzflHtml::text('settings[show_clean_button_word]', array(
							'value' => ( isset($this->settings['settings']['show_clean_button_word']) ? $this->settings['settings']['show_clean_button_word'] : esc_attr__('Clear', 'fuzfilter') ),
							'attrs' => 'class="fuzwp-flat-input"'
						));
						?>
				</div>
				<div class="settings-value settings-w100 <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[show_clean_button]">
					<div class="settings-value-label"><?php esc_html_e('Reset All Filters On Page', 'fuzfilter'); ?></div>
					<?php
						FzflHtml::checkboxToggle('settings[reset_all_filters]', array(
							'checked' => ( isset($this->settings['settings']['reset_all_filters']) ? (int) $this->settings['settings']['reset_all_filters'] : '' )
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3 pr-0">
				<?php esc_html_e('Select Filter Buttons Position', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Select the position of filter buttons on the page.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/button-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values settings-w100 col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php 
						FzflHtml::selectbox('settings[main_buttons_position]', array(
							'options' => array(
								'top' => __('Top', 'fuzfilter'),
								'bottom' => __('Bottom', 'fuzfilter'),
								'both' => __('Both', 'fuzfilter'),
							),
							'value' => ( isset($this->settings['settings']['main_buttons_position']) ? $this->settings['settings']['main_buttons_position'] : 'bottom' ),
							'attrs' => 'class="fuzwp-flat-input"'
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3 pr-0">
				<?php esc_html_e('Select Filter Buttons Order', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Change the order of filter buttons on the page.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/button-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values settings-w100 col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php
					FzflHtml::selectbox('settings[main_buttons_order]', array(
						'options' => array(
							'left' => __('Filter-Clear', 'fuzfilter'),
							'right' => __('Clear-Filter', 'fuzfilter'),
						),
						'value' => ( isset($this->settings['settings']['main_buttons_order']) ? $this->settings['settings']['main_buttons_order'] : 'left' ),
						'attrs' => 'class="fuzwp-flat-input"'
					));
					?>
				</div>
			</div>
		</div>

		<?php 
		if ($isPro) {
			FzflDispatcher::doAction('addEditTabDesign', 'partEditTabOptionsButtons', $this->settings);
		} else { 
			?>
			<div class="row row-settings-block">
				<div class="settings-block-label col-xs-4 col-lg-3">
					<?php esc_html_e('Display Hide Filters Button', 'fuzfilter'); ?>
				</div>
				<div class="settings-block-values col-xs-8 col-lg-9">
					<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
				</div>
			</div>
		<?php } ?>
	</div>
	<div class="col-xs-12 sub-tab-content" id="sub-tab-options-content">
		<div class="settings-block-title">
			<?php esc_html_e('Filter Content', 'fuzfilter'); ?>
		</div>
		<?php
			$settingValue = ( isset($this->settings['settings']['all_products_filtering']) ? (int) $this->settings['settings']['all_products_filtering'] : '' );
			$hiddenStyle  = $settingValue ? '' : 'fzflHidden';
		?>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Always Filtering By All Products', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Search for a filtering results among all shop products on any shop pages.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/content-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-6 col-sm-7 col-xl-8">
				<div class="settings-value settings-w100" data-no-preview="1">
					<?php
						FzflHtml::checkboxToggle('settings[all_products_filtering]', array(
							'checked' => $settingValue
						));
						?>
				</div>
				<div class="settings-value settings-w100 <?php echo esc_attr($hiddenStyle); ?>"  data-parent="settings[all_products_filtering]" data-no-preview="1">
					<div class="settings-value-label">
						<?php esc_html_e('By default create filters for all products', 'fuzfilter'); ?>
						<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr__('When forming filter blocks by loading the page without filtering, all products will be analyzed.', 'fuzfilter'); ?>"></i>
					</div>
						<?php
						FzflHtml::checkboxToggle( 'settings[form_filter_by_all_products]', array(
							'checked' => ( isset( $this->settings['settings']['form_filter_by_all_products'] ) ? (int) $this->settings['settings']['form_filter_by_all_products'] : '' )
						));
						?>
				</div>
			</div>
		</div>
		<?php
			$settingValue = ( isset($this->settings['settings']['show_clean_block']) ? (int) $this->settings['settings']['show_clean_block'] : '' );
			$hiddenStyle  = $settingValue ? '' : 'fzflHidden';
		?>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Show Clear Block', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('If this option is enabled, the "< clear" links appears at the page next to the filter block titles. The presets of this filter block will be deleted after clicking on the link.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/content-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php 
						FzflHtml::checkboxToggle('settings[show_clean_block]', array(
							'checked' => $settingValue
						));
						?>
				</div>
				<div class="settings-value settings-w100 <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[show_clean_block]">
					<?php 
						FzflHtml::text('settings[show_clean_block_word]', array(
							'value' => ( isset($this->settings['settings']['show_clean_block_word']) ? $this->settings['settings']['show_clean_block_word'] : esc_attr__('Clear', 'fuzfilter') ),
							'attrs' => 'class="fuzwp-flat-input"'
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Recount Products By Selected Filter', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Automatically recount product by selected filters (If product category loading slowly - Disable this function).', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/content-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100" data-no-preview="1">
					<?php 
						FzflHtml::checkboxToggle('settings[filter_recount]', array(
							'checked' => ( isset($this->settings['settings']['filter_recount']) ? (int) $this->settings['settings']['filter_recount'] : '' )
						));
						?>
				</div>
			</div>
		</div>
		<?php
			$settingValue = ( isset($this->settings['settings']['filter_recount_price']) ? (int) $this->settings['settings']['filter_recount_price'] : '' );
			$hiddenStyle  = $settingValue ? '' : 'fzflHidden';
		?>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Recount Min/Max Price By Selected Filter', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Automatically change min/max price by selected filters (If product category loading slowly - Disable this function).', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/content-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100" data-no-preview="1">
					<?php
					FzflHtml::checkboxToggle('settings[filter_recount_price]', array(
						'checked' => ( isset($this->settings['settings']['filter_recount_price']) ? (int) $this->settings['settings']['filter_recount_price'] : '' )
					));
					?>
				</div>
				<div class="settings-value settings-w100 <?php echo esc_attr($hiddenStyle); ?>"  data-parent="settings[filter_recount_price]">
					<div class="settings-value-label">
						<?php esc_html_e('Keep Min/Max Price By Reload', 'fuzfilter'); ?>
					</div>
						<?php
						FzflHtml::checkboxToggle( 'settings[keep_recount_price]', array(
							'checked' => ( isset( $this->settings['settings']['keep_recount_price'] ) ? (int) $this->settings['settings']['keep_recount_price'] : '' )
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Show Parameters Without Products As Disabled', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Automatically disabled parameters without products. Works only when options Show count and Always display all... are enabled.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/content-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php 
						FzflHtml::checkboxToggle('settings[filter_null_disabled]', array(
							'checked' => ( isset($this->settings['settings']['filter_null_disabled']) ? (int) $this->settings['settings']['filter_null_disabled'] : '' )
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Sort By Title After Filtering', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr__('This option disables any other sorting on the page.', 'fuzfilter'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100" data-no-preview="1">
					<?php 
						FzflHtml::checkboxToggle('settings[sort_by_title]', array(
							'checked' => ( isset($this->settings['settings']['sort_by_title']) ? (int) $this->settings['settings']['sort_by_title'] : '' )
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Checked Items To The Top', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Lets checked terms will be on the top.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/content-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php 
						FzflHtml::checkboxToggle('settings[checked_items_top]', array(
							'checked' => ( isset($this->settings['settings']['checked_items_top']) ? (int) $this->settings['settings']['checked_items_top'] : '' )
						));
						?>
				</div>
			</div>
		</div>

		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Checked Items In Bold', 'fuzfilter'); ?>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php 
						FzflHtml::checkboxToggle('settings[checked_items_bold]', array(
							'checked' => ( isset($this->settings['settings']['checked_items_bold']) ? (int) $this->settings['settings']['checked_items_bold'] : '' )
						));
						?>
				</div>
			</div>
		</div>

		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Set No Products Found Text', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Input "no products found" text for category.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/content-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values settings-w100 col-xs-8 col-lg-9">
				<div class="settings-value settings-w100" data-no-preview="1">
					<?php 
						FzflHtml::text('settings[text_no_products]', array(
							'value' => ( isset($this->settings['settings']['text_no_products']) ? $this->settings['settings']['text_no_products'] : __('No products found', 'fuzfilter') ),
							'attrs' => 'class="fuzwp-flat-input"'
						));
						?>
				</div>
			</div>
		</div>
		<?php 
		if (FzflFrame::_()->proVersionCompare('1.4.8')) {
			$settingValue = ( isset($this->settings['settings']['filtering_by_variations']) ? (int) $this->settings['settings']['filtering_by_variations'] : 1 );
			$hiddenStyle  = $settingValue ? '' : 'fzflHidden';
			?>
			<div class="row row-settings-block">
				<div class="settings-block-label col-xs-4 col-sm-3">
					<?php esc_html_e('Filtering By Variations Attributes', 'fuzfilter'); ?>
					<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr__('After filtration will be display products with variations, what have filtered attributes', 'fuzfilter'); ?>"></i>
				</div>
				<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
					<div class="settings-value settings-w100">
						<?php
						FzflHtml::checkboxToggle('settings[filtering_by_variations]', array(
							'checked' => $settingValue
						));
						?>
					</div>
					<div class="settings-value settings-w100 <?php echo esc_attr($hiddenStyle); ?>"  data-parent="settings[filtering_by_variations]">
						<div class="settings-value-label">
							<?php esc_html_e('Form attribute filters by variations', 'fuzfilter'); ?>
							<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr__('When forming filter blocks with attributes for variable products, only variation attributes will be taken into account. This will affect the displayed number of products in the filter elements and hiding elements without products.', 'fuzfilter'); ?>"></i>
						</div>
							<?php
							FzflHtml::checkboxToggle( 'settings[form_filter_by_variations]', array(
								'checked' => ( isset( $this->settings['settings']['form_filter_by_variations'] ) ? (int) $this->settings['settings']['form_filter_by_variations'] : '' )
							));
							?>
					</div>
					<div class="settings-value settings-w100 <?php echo esc_attr($hiddenStyle); ?>"  data-parent="settings[filtering_by_variations]">
						<div class="settings-value-label">
							<?php esc_html_e('Exclude variations on backorder', 'fuzfilter'); ?>
							<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr__('If the option "Hide out of stock items from the catalog" is enabled, out of stock products will not be filtered. If this option is also enabled, on backorder products will also be excluded.', 'fuzfilter'); ?>"></i>
						</div>
							<?php
							FzflHtml::checkboxToggle( 'settings[exclude_backorder_variations]', array(
								'checked' => ( isset( $this->settings['settings']['exclude_backorder_variations'] ) ? (int) $this->settings['settings']['exclude_backorder_variations'] : '' )
							));
							?>
					</div>
					
						<div class="settings-value settings-w100 <?php echo esc_attr($hiddenStyle); ?>"  data-parent="settings[filtering_by_variations]">
							<div class="settings-value-label">
								<?php esc_html_e('Display Variations Instead Of Variable Product', 'fuzfilter'); ?>
								<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr__('After filtration by attributes will be displayed product variation instead of main variable product', 'fuzfilter'); ?>"></i>
							</div>
							
							<?php
							if ( $isPro ) :
								FzflHtml::checkboxToggle( 'settings[display_product_variations]', array(
									'checked' => ( isset( $this->settings['settings']['display_product_variations'] ) ? (int) $this->settings['settings']['display_product_variations'] : '' )
								) );
							else :
								?>
								<span class="fzflProLabel"><a href="<?php echo esc_url( $this->proLink ); ?>" target="_blank"><?php esc_html_e( 'PRO Option', 'fuzfilter' ); ?></a></span>
							<?php
							endif;
							?>
						</div>
				</div>
			</div>
			<?php 
		}
		if ($isPro) {
			FzflDispatcher::doAction('addEditTabDesign', 'partEditTabOptionsContent', $this->settings, $this->filter['id']);
		} else { 
			?>
			<div class="row row-settings-block">
				<div class="settings-block-label col-xs-4 col-lg-3">
					<?php esc_html_e('Display "Show More"', 'fuzfilter'); ?>
					<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('For long vertical lists, "Show more" will be displayed.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/content-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
				</div>
				<div class="settings-block-values col-xs-8 col-lg-9">
					<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
				</div>
			</div>
			<div class="row row-settings-block">
				<div class="settings-block-label col-xs-4 col-lg-3">
					<?php esc_html_e('Display Selected Parameters Of Filters', 'fuzfilter'); ?>
					<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr('<div class="fuzwp-tooltips-wrapper"><div class="fuzwp-tooltips-text">' . __('Selected parameters will be displayed in the top/bottom of the filter .', 'fuzfilter') . '</div><img src="' . esc_url($this->getModule()->getModPath() . 'img/display_selected_parameters_of_filters.png') . '" height="193"></div>'); ?>"></i>
				</div>
				<div class="settings-block-values col-xs-8 col-lg-9">
					<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
				</div>
			</div>
			<div class="row row-settings-block">
				<div class="settings-block-label col-xs-4 col-lg-3">
					<?php esc_html_e('Autoscroll To Products After Filtering', 'fuzfilter'); ?>
					<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('After filtration will be scroll to products block') ); ?>"></i>
				</div>
				<div class="settings-block-values col-xs-8 col-lg-9">
					<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
				</div>
			</div>
			<div class="row row-settings-block">
				<div class="settings-block-label col-xs-4 col-lg-3">
					<?php esc_html_e( 'If One Filter Block Is Open, Other Blocks Are Closed', 'fuzfilter' ); ?>
					<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr( __( 'When you click on the block open icon, all other open blocks will be automatically closed', 'fuzfilter' ) . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/content-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __( 'Learn More', 'fuzfilter' ) . '</a>' ); ?>"></i>
				</div>
				<div class="settings-block-values col-xs-8 col-lg-9">
					<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
				</div>
			</div>
			<div class="row row-settings-block">
				<div class="settings-block-label col-xs-4 col-lg-3">
					<?php esc_html_e('Show Category Slugs In URL Instead Of IDs ', 'fuzfilter'); ?>
					<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Turn on only when necessary. Please note that "slug" should only contain lowercase Latin letters, numbers and hyphens.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/content-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
				</div>
				<div class="settings-block-values col-xs-8 col-lg-9">
					<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
				</div>
			</div>
		<?php } ?>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Hide Filter By Title Click', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Be careful when deactivate it with filter titles shown as close, In such case users do not see filter content.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/content-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php 
						FzflHtml::checkboxToggle('settings[hide_filter_icon]', array(
							'checked' => ( isset($this->settings['settings']['hide_filter_icon']) ? (int) $this->settings['settings']['hide_filter_icon'] : 1 )
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Use Filter Titles As Slugs For The Filter Clear Buttons', 'fuzfilter'); ?>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php 
						FzflHtml::checkboxToggle('settings[use_title_as_slug]', array(
							'checked' => ( isset($this->settings['settings']['use_title_as_slug']) ? (int) $this->settings['settings']['use_title_as_slug'] : 0 )
						));
						?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Filtering Of Categories List', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Filtering of categories list on filter process.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/content-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php
					FzflHtml::checkboxToggle('settings[use_category_filtration]', array(
						'checked' => ( isset($this->settings['settings']['use_category_filtration']) ? (int) $this->settings['settings']['use_category_filtration'] : 1 )
					));
					?>
				</div>
			</div>
		</div>
        <?php
        $settingValue = $this->getFilterSetting($this->settings['settings'], 'display_only_descendants_category', 0);
        $hiddenStyle = $settingValue ? '' : 'fzflHidden';
        ?>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Display Only Descendants Of Current Category', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('On the category page, display only the child elements of the current category', 'fuzfilter') ); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php
					FzflHtml::checkboxToggle('settings[display_only_descendants_category]', array(
						'checked' => $settingValue,
					));
					?>
				</div>
                	<div class="settings-value settings-w100 <?php echo esc_attr($hiddenStyle); ?>"
                        data-parent="settings[display_only_descendants_category]">
                        <div class="settings-value-label">
                            <?php esc_html_e('Display Only Children Of Current Category', 'fuzfilter'); ?>
                        </div>
                        <?php
                        FzflHtml::checkboxToggle('settings[display_only_children_category]', array(
                            'checked' => $this->getFilterSetting($this->settings['settings'], 'display_only_children_category', 0)
                        ));
                        ?>
                    </div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Apply Parameters From The Address Bar To Display Filter Items', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php esc_attr_e('ATTENTION!!! This option can greatly slow down page loading if you have a lot of products.', 'fuzfilter'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php
					FzflHtml::checkboxToggle('settings[check_get_names]', array(
						'checked' => $this->getFilterSetting($this->settings['settings'], 'check_get_names', 0),
					));
					?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Multiblock Taxonomy Logic', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Warning! Option uses php sessions! Filter products by different filter blocks of categories / tags / attributes by logic and / or.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/content-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php
					FzflHtml::selectbox('settings[f_multi_logic]', array(
						'options' => array('or' => esc_attr__('Or', 'fuzfilter'), 'and' => esc_attr__('And', 'fuzfilter')),
						'value' => ( isset($this->settings['settings']['f_multi_logic']) ? $this->settings['settings']['f_multi_logic'] : 'and' ),
						'attrs' => 'class="fuzwp-flat-input"'
					));
					?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Enable third-party prefilter', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Allows third-party plugins that do not use WooCommerce shortcodes to filter products (required, for example, to work Product Grid Widget with categories preselection from Essential Addons for Elementor).', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/content-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-6 col-sm-7 col-xl-8">
				<div class="settings-value settings-w100" data-no-preview="1">
					<?php
					FzflHtml::checkboxToggle('settings[third_party_prefilter]', array(
						'checked' => ( isset($this->settings['settings']['third_party_prefilter']) ? (int) $this->settings['settings']['third_party_prefilter'] : '' )
					));
					?>
				</div>
			</div>
		</div>
	</div>
	<div class="col-xs-12 sub-tab-content" id="sub-tab-options-loader" data-no-preview="1">
		<div class="settings-block-title">
			<?php esc_html_e( 'Filter Loader', 'fuzfilter' ); ?>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e( 'Enable Filter Icon On Load', 'fuzfilter' ); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr( __( 'Enable filter icon while filtering results are loading.', 'fuzfilter' ) . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/loader-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __( 'Learn More', 'fuzfilter' ) . '</a>' ); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php
					FzflHtml::checkboxToggle( 'settings[filter_loader_icon_onload_enable]', array(
						'checked' => ( isset( $this->settings['settings']['filter_loader_icon_onload_enable'] ) ? (int) $this->settings['settings']['filter_loader_icon_onload_enable'] : 1 ),
						'attrs'   => ' data-loader-settings="1"'
					) );
					?>
				</div>
				<div class="settings-value settings-w100">
					<?php
					if ( $isPro ) :
						echo '<div class="settings-value"><div class="button button-mini fuzwp-tooltip applyLoaderIcon" title="' . esc_attr__( 'Apply loader settings to all filters.', 'fuzfilter' ) . '"><i class="fa fa-share"></i></div></div>';
					else :
						?>
						<div class="settings-value-label">
							<?php esc_html_e( 'Apply loader settings to all filters', 'fuzfilter' ); ?>
						</div>
						<span class="fzflProLabel"><a href="<?php echo esc_url( $this->proLink ); ?>" target="_blank"><?php esc_html_e( 'PRO Option', 'fuzfilter' ); ?></a></span>
					<?php
					endif;
					?>
				</div>
			</div>
		</div>
		<?php
		$iconName   = ( isset($this->settings['settings']['filter_loader_icon_name']) ? $this->settings['settings']['filter_loader_icon_name'] : 'default' );
		$iconNumber = ( isset($this->settings['settings']['filter_loader_icon_number']) ? $this->settings['settings']['filter_loader_icon_number'] : '0' );
		if (!$isPro) {
			$iconName = 'default';
		}
		if ('custom' === $iconName) {
			$htmlPreview = '<div class="fuzwp-filter-loader fzflCustomLoader"></div>';
		} elseif ('default' === $iconName || 'spinner' === $iconName) {
			$htmlPreview = '<div class="fuzwp-filter-loader spinner"></div>';
		} else {
			$htmlPreview = '<div class="fuzwp-filter-loader la-' . $iconName . ' la-2x">';
			for ($i = 1; $i <= $iconNumber; $i++) {
				$htmlPreview .= '<div></div>';
			}
			$htmlPreview .= '</div>';
		}
		?>
		<div class="row row-settings-block fzflLoader">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Filter Loader Icon', 'fuzfilter'); ?>
				<sup class="fzflProOption"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></sup>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr(__('Select the animated loader, which appears when filtering results are loading.', 'fuzfilter') . ' <a href="' . esc_url('https://' . FZFL_WP_PLUGIN_URL . '/documentation/loader-options/') . '" class="wupsales-wc-hidden" target="_blank">' . __('Learn More', 'fuzfilter') . '</a>'); ?>"></i>
			</div>
			<div class="settings-block-values settings-w100 col-xs-8 col-lg-9">
				<div class="settings-value settings-w50">
					<div class="button button-mini chooseLoaderIcon"><?php esc_html_e('Choose Icon', 'fuzfilter'); ?></div>
				</div>
				<div class="settings-value settings-w50">
					<?php 
					FzflHtml::colorpicker('settings[filter_loader_icon_color]', array(
						'value' => ( isset($this->settings['settings']['filter_loader_icon_color']) ? $this->settings['settings']['filter_loader_icon_color'] : '#000000' ),
						'attrs' => 'data-loader-settings="1"'
					));
					?>
				</div>
				<?php 
				if ($isPro) {
					FzflDispatcher::doAction('addEditTabDesign', 'partEditTabOptionsLoader', $this->settings);
				}
				?>
				<div class="clear"></div>
				<div class="settings-value fzflIconPreview">
					<?php FzflHtml::echoEscapedHtml($htmlPreview); ?>
				</div>
				<?php 
					FzflHtml::hidden('settings[filter_loader_icon_name]', array(
						'value' => ( isset($this->settings['settings']['filter_loader_icon_name']) ? $this->settings['settings']['filter_loader_icon_name'] : 'default' ),
						'attrs' => ' data-loader-settings="1"'
					));
					FzflHtml::hidden('settings[filter_loader_icon_number]', array(
						'value' => ( isset($this->settings['settings']['filter_loader_icon_number']) ? $this->settings['settings']['filter_loader_icon_number'] : '0' ),
						'attrs' => ' data-loader-settings="1"'
					));
					?>
			</div>
		</div>
		<?php
			$settingValue     = ( isset($this->settings['settings']['enable_overlay']) ? (int) $this->settings['settings']['enable_overlay'] : '' );
			$settingWordValue = ( isset($this->settings['settings']['enable_overlay_word']) ? (int) $this->settings['settings']['enable_overlay_word'] : '' );
			$hiddenStyle      = $settingValue ? '' : 'fzflHidden';
			$hiddenWordStyle  = $settingValue && $settingWordValue ? '' : 'fzflHidden';
		?>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-4 col-lg-3">
				<?php esc_html_e('Enable Overlay', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr__('Enable overlay.', 'fuzfilter'); ?>"></i>
			</div>
			<div class="settings-block-values col-xs-8 col-lg-9">
				<div class="settings-value settings-w100">
					<?php 
						FzflHtml::checkboxToggle('settings[enable_overlay]', array(
							'checked' => $settingValue,
							'attrs' => ' data-loader-settings="1"'
						));
						?>
				</div>
				<div class="settings-value <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[enable_overlay]">
					<?php 
						FzflHtml::colorpicker('settings[overlay_background]', array(
							'value' => ( isset($this->settings['settings']['overlay_background']) ? $this->settings['settings']['overlay_background'] : 'black' ),
							'attrs' => 'data-loader-settings="1"',
						));
						?>
				</div>
				<div class="clear"></div>
				<div class="settings-value <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[enable_overlay]">
					<div class="settings-value-label fuzwp-width100">
						<?php esc_html_e('loader Icon', 'fuzfilter'); ?>
					</div>
					<?php 
						FzflHtml::checkboxToggle('settings[enable_overlay_icon]', array(
							'checked' => ( isset($this->settings['settings']['enable_overlay_icon']) ? (int) $this->settings['settings']['enable_overlay_icon'] : '' ),
							'attrs' => 'data-loader-settings="1"'
						));
						?>
				</div>
				<div class="clear"></div>
				<div class="settings-value <?php echo esc_attr($hiddenStyle); ?>" data-parent="settings[enable_overlay]">
					<div class="settings-value-label fuzwp-width100">
						<?php esc_html_e('loader Word', 'fuzfilter'); ?>
					</div>
					<?php 
						FzflHtml::checkboxToggle('settings[enable_overlay_word]', array(
							'checked' => $settingWordValue,
							'attrs' => 'data-loader-settings="1"'
						));
						?>
				</div>
				<div class="settings-value <?php echo esc_attr($hiddenWordStyle); ?>" data-parent="settings[enable_overlay_word]">
					<?php 
						FzflHtml::text('settings[overlay_word]', array(
							'value' => ( isset($this->settings['settings']['overlay_word']) ? $this->settings['settings']['overlay_word'] : 'WooBeWoo' ),
							'attrs' => 'data-loader-settings="1" class="fuzwp-flat-input"'
						));
						?>
				</div>
			</div>
		</div>

		<?php
		if ($isPro) {
			FzflDispatcher::doAction('addEditTabDesign', 'partEditTabOptionsLoaderBottom', $this->settings, $this->filter['id']);
		} else {
			?>
			<div class="row row-settings-block">
				<div class="settings-block-label col-xs-4 col-lg-3">
					<?php esc_html_e('Do not remove products while loading', 'fuzfilter'); ?>
					<i class="fa fa-question fuzwp-tooltip" title="<?php esc_attr_e('To prevent products container from collapsing during ajax.', 'fuzfilter'); ?>"></i>
				</div>
				<div class="settings-block-values col-xs-8 col-lg-9">
					<span class="settings-value fzflProLabel"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
				</div>
			</div>
		<?php } ?>
	</div><!-- #sub-tab-options-loader -->
	<div class="fzflLoaderIconTemplate fzflHidden">
		<?php
			$loaderSkins = array(
				'timer' => 1, //number means count of div necessary to display loader
				'ball-beat' => 3,
				'ball-circus' => 5,
				'ball-atom' => 4,
				'ball-spin-clockwise-fade-rotating' => 8,
				'line-scale' => 5,
				'ball-climbing-dot' => 4,
				'square-jelly-box' => 2,
				'ball-rotate' => 1,
				'ball-clip-rotate-multiple' => 2,
				'cube-transition' => 2,
				'square-loader' => 1,
				'ball-8bits' => 16,
				'ball-newton-cradle' => 4,
				'ball-pulse-rise' => 5,
				'triangle-skew-spin' => 1,
				'fire' => 3,
				'ball-zig-zag-deflect' => 2
			);
			?>
		<div class="items items-list">
			<div class="item">
				<div class="item-inner">
					<div class="item-loader-container">
						<div class="preicon_img" data-name="spinner" data-items="0">
							<div class="fuzwp-filter-loader spinner"></div>
						</div>
					</div>
				</div>
				<div class="item-title">fuzwp</div>
			</div>
			<?php
			foreach ($loaderSkins as $name => $number) {
				?>
					<div class="item">
						<div class="item-inner">
							<div class="item-loader-container">
								<div class="fuzwp-filter-loader la-<?php echo esc_attr($name); ?> la-2x preicon_img" data-name="<?php echo esc_attr($name); ?>" data-items="<?php echo esc_attr($number); ?>">
								<?php
								for ($i = 0; $i < $number; $i++) {
									echo '<div></div>';
								}
								?>
								</div>
							</div>
						</div>
						<div class="item-title"><?php echo esc_html($name); ?></div>
					</div>
			<?php }	?>
		</div>
	</div>
</div>
