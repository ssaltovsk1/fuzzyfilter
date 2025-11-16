<div class="row-settings-block fzflTypeSwitchable fzflDependencyHidden" data-parent-switch="f_multi_collapsible" data-type="multi list">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3" >
		<?php esc_html_e('Collapse level', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('The level of child categories from which to start collapsing', 'fuzfilter')); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php
			FzflHtml::text('f_collapse_level', array(
				'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width60"',
			));
			?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-type="multi list buttons">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3" >
		<?php esc_html_e('Check page category', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('On the category page automatically put a check mark for current category', 'fuzfilter')); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_set_page_category', array()); ?>
		</div>
		<div class="settings-value settings-w100 fzflDependencyHidden fzflTypeSwitchable fzflAddTypeControl" data-parent-switch="f_set_page_category" data-type="multi">
			<div class="settings-value-label" >
				<?php esc_html_e('Check parents', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::checkboxToggle('f_set_parent_page_category', array()); ?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-type="multi list">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3" >
		<?php esc_html_e('Check product category', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('On the product page automatically put the check marks for categories of the current product', 'fuzfilter')); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_set_product_category', array()); ?>
		</div>
	</div>
</div>

<div class="row-settings-block">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e( 'Hide current page category', 'fuzfilter' ); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr( __( 'The category page automatically hides the current category', 'fuzfilter' ) ); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle( 'f_hide_page_category', array() ); ?>
		</div>
	</div>
</div>
