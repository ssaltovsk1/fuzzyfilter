<?php
$isPro = FzflFrame::_()->isPro();
$labelPro = '';
if (!$isPro) {
	$adPath = FzflFrame::_()->getModule('fuzfilters')->getModPath() . 'img/ad/';
	$labelPro = ' Pro';
}

$formLink = FzflFrame::_()->getModule('options')->getTabUrl( FzflFrame::_()->getModule('fuzfilters')->getView()->getCode() );
?>

<div class="fuzwp-plugin containerWrapperElementor" id="containerWrapperElementorOptions">
	<form id="fzflFiltersEditForm" data-href="<?php echo esc_attr($formLink); ?>">
		<?php
		FzflHtml::hidden('settings', array(
			'value' => '',
		));
		?>
		<div class="row">
			<div class="col-md-12">
				<div class="fuzwp-input-group" id="fzflChooseFiltersBlock" data-no-preview="1">
					<?php FzflHtml::hidden( 'title', array( 'value' => '' ) ); ?>
				</div>
			</div>
		</div>
		<div class="fzflMainTabsContainer">
			<div class="row">
				<div class="col-md-12 fzflFiltersTabContents">
					<?php include 'fuzfiltersEditTabOptions.php'; ?>
					<div class="fzflHidden">
						<?php include 'fuzfiltersEditTabDesign.php'; ?>
					</div>
				</div>
			</div>
		</div>
		<?php
		FzflHtml::hidden('settings[filters][order]', array(
			'value' => '',
		));
		FzflHtml::hidden('settings[filters][preselect]', array(
			'value' => ''
		));
		?>
		<?php FzflHtml::hidden( 'mod', array( 'value' => 'fuzfilters' ) ); ?>
		<?php FzflHtml::hidden( 'action', array( 'value' => 'save' ) ); ?>
		<?php FzflHtml::hidden( 'id', array( 'value' => '' ) ); ?>
	</form>
	<div class="fuzwp-clear"></div>
</div>
