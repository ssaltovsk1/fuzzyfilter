<?php
$isPro = FzflFrame::_()->isPro();
$labelPro = '';
if (!$isPro) {
	$adPath = FzflFrame::_()->getModule('fuzfilters')->getModPath() . 'img/ad/';
	$labelPro = ' Pro';
}

list($categoryDisplay, $parentCategories) = FzflFrame::_()->getModule('fuzfilters')->getCategoriesDisplay();

list($tagsDisplay) = FzflFrame::_()->getModule('fuzfilters')->getTagsDisplay();

list($attrDisplay, $attrTypes, $attrNames) = FzflFrame::_()->getModule('fuzfilters')->getAttributesDisplay();

list($roles) = FzflFrame::_()->getModule('fuzfilters')->getRolesDisplay();

$fzflBrand = array(
	'exist' => taxonomy_exists('product_brand')
);

$catArgs = array(
	'taxonomy' => 'pwb-brand',
	'orderby' => 'name',
	'order' => 'asc',
	'hide_empty' => false,
);
$brandDisplay = array();
$parentBrands = array();
if (taxonomy_exists('pwb-brand')) {
	$productBrands = get_terms( $catArgs );
	foreach ($productBrands as $c) {
		if (0 == $c->parent) {
			array_push($parentBrands, $c->term_id);
		}
		$brandDisplay[$c->term_id] = $c->name;
	}
}

$formLink = FzflFrame::_()->getModule('options')->getTabUrl( FzflFrame::_()->getModule('fuzfilters')->getView()->getCode() );
?>

<div class="fuzwp-plugin" id="containerWrapperElementor">
	<form id="fzflFiltersEditForm" data-href="<?php echo esc_attr($formLink); ?>">
		<div class="row">
			<div class="col-md-12">
				<div class="fuzwp-input-group" id="fzflChooseFiltersBlock" data-no-preview="1">
					<div class="fuzwp-group-label">
						<?php echo esc_html__('Filter name:', 'fuzfilter'); ?>
					</div>
					<?php
					FzflHtml::text('title', array(
						'value' => '',
					));
					?>
				</div>
			</div>
		</div>
		<div class="fzflMainTabsContainer">
			<div class="row">
				<div class="col-md-12 fzflFiltersTabContents">
					<?php include_once 'fuzfiltersEditTabFilters.php'; ?>
				</div>
			</div>
		</div>
		<?php
		FzflHtml::hidden('settings', array(
			'value' => '',
		));
		FzflHtml::hidden('settings[filters][order]', array(
			'value' => '',
		));
		FzflHtml::hidden('settings[filters][preselect]', array(
			'value' => ''
		));
		FzflHtml::hidden('esettings', array(
			'value' => ''
		));
		?>
		
		
		<?php FzflHtml::hidden( 'mod', array( 'value' => 'fuzfilters' ) ); ?>
		<?php FzflHtml::hidden( 'action', array( 'value' => 'save' ) ); ?>
		<?php FzflHtml::hidden( 'id', array( 'value' => '' ) ); ?>
	</form>
	<div class="fuzwp-clear"></div>
</div>
