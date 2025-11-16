<div class="settings-value fzflTypeSwitchable" data-type="multi list radio switch" data-parent-switch="f_show_hierarchical">
	<div class="settings-value-label">
		<?php esc_html_e('Collapsible', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('If enabled, then show only parent elements, if there are children, they are minimized.', 'fuzfilter'); ?>"></i>
	</div>
	<?php FzflHtml::checkboxToggle('f_multi_collapsible', array()); ?>
</div>
<div class="settings-value fzflTypeSwitchable fzflDependencyHidden" data-type="multi list radio switch" data-parent-switch="f_multi_collapsible">
	<div class="settings-value-label">
		<?php esc_html_e('Unfolding children', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('When you select a parent filter element, all child nodes will be automatically opened.', 'fuzfilter'); ?>"></i>
	</div>
	<?php FzflHtml::checkboxToggle('f_multi_unfold_child', array()); ?>
</div>
<div class="settings-value fzflTypeSwitchable fzflDependencyHidden" data-type="multi list radio switch" data-parent-switch="f_multi_unfold_child">
	<div class="settings-value-label">
		<?php esc_html_e('Unfolding all nesting levels', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Unfold all nesting levels of children, not just the first', 'fuzfilter'); ?>"></i>
	</div>
	<?php FzflHtml::checkboxToggle('f_multi_unfold_all_levels', array()); ?>
</div>
<div class="settings-value fzflTypeSwitchable fzflDependencyHidden" data-type="multi list radio switch" data-parent-switch="f_multi_collapsible">
	<div class="settings-value-label">
		<?php esc_html_e('Automatically collapses parent', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Automatically collapses the parent if all child categories collapse', 'fuzfilter'); ?>"></i>
	</div>
	<?php FzflHtml::checkboxToggle('f_multi_auto_collapses_parent', array('checked' => 0)); ?>
</div>
<div class="settings-value fzflTypeSwitchable" data-type="<?php echo ( empty($this->settings['attrDisplay']) ? 'multi' : 'list switch' ); ?>" data-parent-switch="f_show_hierarchical">
	<div class="settings-value-label">
		<?php esc_html_e('Extend parent select', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('If parent filter element was selected then extend selection to child elements.', 'fuzfilter'); ?>"></i>
	</div>
	<?php FzflHtml::checkboxToggle('f_multi_extend_parent_select', array('checked' => 1)); ?>
</div>
