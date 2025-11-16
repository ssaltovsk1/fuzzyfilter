<?php
$isPro = $this->is_pro;
$labelPro = '';
if (!$isPro) {
	$adPath = $this->getModule()->getModPath() . 'img/ad/';
	$labelPro = ' Pro';
}
$isWCLicense = FzflFrame::_()->isWCLicense();

list($categoryDisplay, $parentCategories) = $this->getModule()->getCategoriesDisplay();

list($tagsDisplay) = $this->getModule()->getTagsDisplay();

$settings = $this->getFilterSetting($this->settings, 'settings', array());

list($attrDisplay, $attrTypes, $attrNames) = $this->getModule()->getAttributesDisplay();

list($roles) = $this->getModule()->getRolesDisplay();

$fzflBrand = array(
	'exist' => taxonomy_exists('product_brand')
);

$catArgs = array(
	'orderby' => 'name',
	'order' => 'asc',
	'hide_empty' => false,
);
$brandDisplay = array();
$parentBrands = array();
if (taxonomy_exists('pwb-brand')) {
	list($brandDisplay, $parentBrands) = $this->getModule()->getCategoriesDisplay('pwb-brand');
}

?>

<div id="fzflFiltersEditTabs">
	<section>
		<div class="fuzwp-item fuzwp-panel">
			<div id="containerWrapper">
				<div id="fzflFiltersEditForm" data-table-id="<?php echo esc_attr($this->filter['id']); ?>" data-href="<?php echo esc_attr($this->link); ?>">
					

					<div class="row">
						<div class="col-md-9">
							<ul class="fzflSub tabs-wrapper fzflMainTabs">
								<li>
									<a href="#row-tab-filters" class="current button fzflFilters"><?php echo esc_html__('Filters', 'fuzfilter'); ?></a>
								</li>
								<li>
									<a href="#row-tab-options" class="button"><?php echo esc_html__('Options', 'fuzfilter'); ?></a>
								</li>
								<li>
									<a href="#row-tab-design" class="button"><?php echo esc_html__('Design', 'fuzfilter'); ?></a>
								</li>
							</ul>
							<span id="fzflFilterTitleEditMsg"></span>
						</div>
						<div class="col-md-3 no-l-padding hidden-sm hidden-xs">
							<?php
								FzflHtml::text('title', array(
									'value' => ( isset($this->filter['title']) ? $this->filter['title'] : 'empty' ),
									'attrs' => 'class="fuzwp-width-full" id="fzflFilterTitleTxt"',
									'required' => true,
								));
							?>
						</div>
					</div>
					<div class="col-lg-12 col-md-12 fzflMainTabsContainer">
						<div class="row">
							<div class="col-md-9 fzflFiltersTabContents">
								<?php //All templates in the same folder now. This is simplest way to include all. ?>
								<?php include_once 'fuzfiltersEditTabFilters.php'; ?>
								<?php include_once 'fuzfiltersEditTabOptions.php'; ?>
								<?php include_once 'fuzfiltersEditTabDesign.php'; ?>
							</div>
							<div class="col-md-3">
								<div class="hidden-lg hidden-md">
									<div class="fzflPreviewTitle"><?php echo esc_html__('Preview', 'fuzfilter'); ?></div>
								</div>
								<div class="fzflFiltersBlockPreview"></div>
							</div>
						</div>
					</div>

					<?php
					if (isset($this->settings['settings']['filters']['order'])) {
						$orderTab = $this->resolveDepricatedOptionality($this->settings['settings']['filters']['order']);
					} else {
						$orderTab = '';
					}

					FzflHtml::hidden('settings[filters][order]', array(
						'value' => $orderTab,
					));
					FzflHtml::hidden('settings[filters][preselect]', array(
						'value' => ( isset($this->settings['settings']['filters']['preselect']) ? htmlentities($this->settings['settings']['filters']['preselect'], ENT_COMPAT) : '' ),
					));
					?>

					<?php FzflHtml::hidden( 'mod', array( 'value' => 'fuzfilters' ) ); ?>
					<?php FzflHtml::hidden( 'action', array( 'value' => 'save' ) ); ?>
					<?php FzflHtml::hidden( 'id', array( 'value' => $this->filter['id'] ) ); ?>
				</div>
				<div class="fuzwp-clear"></div>
			</div>
		</div>
	</section>
</div>
