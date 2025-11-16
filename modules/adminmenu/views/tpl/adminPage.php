<style type="text/css">
.fuzwp-main {
	display:none;
}
.fuzwp-plugin-loader {
	width: 100%;
	height: 100px;
	text-align: center;
}
.fuzwp-plugin-loader div {
	font-size: 30px;
	position: relation;
	margin-top: 40px;
}
</style>
<?php 
$props = $this->_props;
$sections = $props['sections'];
$lastSection = array_key_last($sections);
$activeSection = $props['activeSection'];
$dataSection = $props['dataSection'];
?>
<div class="wrap fuzwp-wrap">
	<div class="fuzwp-plugin fuzwp-main">
		<section class="fuzwp-content">
			<ul class="fuzwp-navigation subsubsub">
				<?php foreach ($sections as $key => $t) { ?>
					<?php 
					if (isset($t['hidden']) && $t['hidden']) {
						continue;
					}
					?>
					<li class="fuzwp-tab-<?php echo esc_attr($key); ?>">
						<a href="<?php echo esc_url($t['url']); ?>" <?php echo ( $activeSection == $key ? 'class="current"' : '' ); ?> title="<?php echo esc_attr($t['label']); ?>"<?php echo empty($t['blank']) ? '' : ' target="_blank"'; ?>>
							<?php echo esc_html($t['label']); ?>
						</a>
						<?php echo ( $key == $lastSection ? '' : ' | ' ); ?>
					</li>
				<?php } ?>
			</ul>
			<ul class="fuzwp-mainbuttons">
				<? if (!empty($dataSection['save_button'])) { ?>
				<li>
					<button class="button button-primary" id="fzflMainSaveBtn">
						<i class="fa fa-fw fa-save"></i>
						<?php esc_html_e('Save', 'fuzfilter'); ?>
					</button>
				</li>
				<?php } ?>
				<? if (!empty($dataSection['delete_button'])) { ?>
				<li>
					<button class="button" id="fzflMainDeleteBtn">
						<i class="fa fa-fw fa-trash-o"></i>
						<?php esc_html_e('Delete', 'fuzfilter'); ?>
					</button>
				</li>
				<?php } ?>
			</ul>
			<div class="clear"></div>
			<div class="fuzwp-container fuzwp-<?php echo esc_attr($activeSection); ?>">
				<?php FzflHtml::echoEscapedHtml($this->content); ?>
				<div class="clear"></div>
			</div>
		</section>
		<?php
			$filtersList = FzflFrame::_()->getModule('fuzfilters')->getModel()->getAllFilters();
		?>
		<div id="fzflAddDialog" class="fuzwp-plugin fuzwp-hidden" title="<?php echo esc_attr__('Add new product filter', 'fuzfilter'); ?>" data-button="<?php echo esc_attr__('Create', 'fuzfilter'); ?>">
			<div>
				<form id="tableForm">
					<div class="fzflPopupBlock">
						<label class="fzflPopupLabel"><?php esc_html_e('Filter name', 'fuzfilter'); ?></label>
						<input id="addDialog_title" class="fuzwp-text fuzwp-width-full" type="text"/>
					</div>
					<div class="fzflPopupBlock">
						<label class="fzflPopupLabel"><?php esc_html_e('Select Filters (You can change them later)', 'fuzfilter'); ?></label>
						<ul class="fzflPopupList" id="addDialog_list">
							<?php
							foreach ($filtersList as $filter => $data) {
								if ('fzflPriceRange' != $filter) {
									echo '<li><input type="checkbox" data-unique-id="' . esc_attr(uniqid('fzfl_')) .
										'" data-value="' . esc_attr($filter) .
										'"><label>' . esc_html($data['name']) .
									'</label></li>';
								}
							}
							?>
						</ul>
					</div>
					<input type="hidden" id="addDialog_duplicateid" class="fuzwp-text fuzwp-width-full"/>
				</form>
				<div id="formError" class="fuzwp-hidden">
					<p></p>
				</div>
			</div>
		</div>
        <div id="fzflDuplicateDialog" class="fuzwp-plugin fuzwp-hidden" title="<?php echo esc_attr__('Duplicate product filter', 'fuzfilter'); ?>" data-button="<?php echo esc_attr__('Duplicate', 'fuzfilter'); ?>">
			<div>
				<form id="tableForm">
					<div class="fzflPopupBlock">
						<label class="fzflPopupLabel"><?php esc_html_e('Filter name', 'fuzfilter'); ?></label>
						<input id="addDialog_title" class="fuzwp-text fuzwp-width-full" type="text"/>
					</div>
					<input type="hidden" id="addDialog_duplicateid" class="fuzwp-text fuzwp-width-full"/>
				</form>
				<div id="formError" class="fuzwp-hidden">
					<p></p>
				</div>
			</div>
		</div>
	</div>
	<div class="fuzwp-plugin-loader">
		<div>Loading...<i class="fa fa-spinner fa-spin"></i></div>
	</div>
</div>
<?php FzflDispatcher::doAction('afterFuzwpWrap'); ?>
