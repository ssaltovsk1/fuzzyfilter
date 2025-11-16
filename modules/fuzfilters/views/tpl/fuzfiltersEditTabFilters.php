<?php
	$filtersList = $this->getModel()->getAllFilters();
?>
<div class="row row-tab active" id="row-tab-filters">
	<div class="col-xs-12 row-settings-block">
		<div class="fuzwp-input-group" id="fzflChooseFiltersBlock" data-no-preview="1">
			<div class="fuzwp-group-label">
				<?php esc_html_e('Select block to add', 'fuzfilter'); ?>
			</div>
			<select id="fzflChooseFilters">
				<?php
				foreach ($filtersList as $filter => $data) {
					echo '<option value="' . esc_attr($filter) .
							'" data-enabled="' . esc_attr((int) $data['enabled']) .
							'" data-unique-id="' . esc_attr(uniqid('fzfl_')) .
							'" data-unique="' . esc_attr((int) $data['unique']) .
							'" data-filtername="' . esc_attr($this->getFilterSetting($data, 'filtername', '')) .
							'" data-group="' . esc_attr($this->getFilterSetting($data, 'group', '')) .
							'">' .
								esc_html($data['name']) .
						'</option>';
				}
				?>
			</select>
			<button id="fzflAddFilterButton" data-option='add' class="button button-small">
				<span><?php esc_html_e('Add', 'fuzfilter'); ?></span>
			</button>
			<span data-option='pro' class="fzflProLabel fzflHidden"><a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a></span>
			<span data-option='uniq' class="fzflProLabel fzflHidden"><?php esc_html_e('Already in the list', 'fuzfilter'); ?></span>
			<span data-option='group' class="fzflProLabel fzflHidden">
			<?php 
			echo esc_html__('Only one of', 'fuzfilter') . ' <span class="light">' . esc_html($filtersList['fzflPrice']['name']) .
				'</span>/<span class="light">' . esc_html($filtersList['fzflPriceRange']['name']) . '</span> ' .	esc_html__('is available', 'fuzfilter');
			?>
			</span>
		</div>
	</div>

	<div class="col-xs-12 row-settings-block">
		<div class="fzflFiltersBlock">

		</div>
	</div>

	<div class="fzflTemplates fzflHidden">
		<div class="fzflAttributesTerms">
			<?php
			echo '<input type="hidden" name="attr_types" value="' . esc_attr(FzflUtils::jsonEncode($attrTypes)) . '">';
			echo '<input type="hidden" name="attr_filternames" value="' . esc_attr(FzflUtils::jsonEncode($attrNames)) . '">';

			if (isset($this->settings['settings']['filters']['order'])) {
				$filtersOrder = FzflUtils::jsonDecode($this->settings['settings']['filters']['order']);
				$module = $this->getModule();
				$slugs = array();
				foreach ($filtersOrder as $filter) {
					if ('fzflAttribute' == $filter['id'] && !empty($filter['settings']['f_list'])) {
						$slug = $filter['settings']['f_list'];
						if (!in_array($slug, $slugs)) {
							$slugs[] = $slug;
							$terms = $module->getAttributeTerms($slug);
							$keys = array_keys($terms);

							echo '<input type="hidden" name="attr-' . esc_attr($slug) . '" data-order="' . esc_attr(FzflUtils::jsonEncode($keys)) . '" value="' .
								esc_attr(FzflUtils::jsonEncode($terms)) . '">';
						}
					}
				}
			}
			?>
		</div>
		<div class="fzflRangeByHandTemplate">
			<div class="fzflRangeByHand">
				<div class="fzflRangeByHandHandlerFrom">
					<?php esc_html_e('From', 'fuzfilter'); ?>
					<input type="text" name="from" value="">
				</div>
				<div class="fzflRangeByHandHandlerTo">
					<?php esc_html_e('To', 'fuzfilter'); ?>
					<input type="text" name="to" value="">
				</div>
				<div class="fzflRangeByHandHandler">
					<i class="fa fa-arrows-v"></i>
				</div>
				<div class="fzflRangeByHandRemove">
					<i class="fa fa-trash-o"></i>
				</div>
			</div>
		</div>

		<div class="fzflRangeByHandTemplateAddButton">
			<div class="fzflRangeByHandAddButton">
				<button class="button fzflAddPriceRange"><?php esc_html_e('Add', 'fuzfilter'); ?></button>
			</div>
		</br>
			<div>
				<?php 
					esc_html_e('Do not leave empty fields. Enter `i` if you want the value to be calculated automatically (for From field this will be the minimum price, for field To - the maximum price', 'fuzfilter'); 
				?>
			</div>
		</div>

		<div class="fzflFilter fzflFiltersBlockTemplate">
			<div class="fzflHeaders">
				<?php FzflHtml::checkbox('f_enable', array('checked' => 1, 'attrs' => 'class="fzflHidden"')); ?>
				<a href="#" class="fzflMoveVert"><i class="fa fa-fw fa-arrows-v"></i></a>
				<div class="fzflFilterTitle"></div>
				<a href="#" class="fzflDelete"><i class="fa fa-fw fa-times"></i></a>
				<a href="#" class="fzflToggle"><i class="fa fa-chevron-down"></i></a>
				<div class="fzflFilterFrontTitleOpt">
					<?php
						FzflHtml::text('f_title', array(
							'placeholder' => esc_attr__('Title', 'fuzfilter'),
						));
						?>
				</div>
			</div>
			<div class="fzflOptions fzflHidden"></div>
		</div>
		<div class="fzflOptionsTemplate fzflHidden">
			<?php 
			foreach ($filtersList as $filter => $data) { 
				if (!$data['enabled']) {
					continue;
				}
				?>
			<div class="fzflFilterOptions" data-filter="<?php echo esc_attr($filter); ?>">
				<?php 
				FzflHtml::hidden('f_name', array('value' => $data['name']));
				include_once 'fuzfiltersEditTabFilters' . substr($filter, 4) . '.php';
				?>
			</div>
			<?php } ?>
		</div>
	</div>
</div>
