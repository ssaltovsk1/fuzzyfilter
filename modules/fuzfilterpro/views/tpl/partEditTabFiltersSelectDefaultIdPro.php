<div class="row-settings-block fzflTypeSwitchable dataParentIgnore" data-type="dropdown radio list mul_dropdown buttons text multi" data-parent="f_list" data-no-values="custom_meta_field_check">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Select default id', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Selects the default filter value by id', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value" data-error="<?php esc_attr_e('Please enter numeric values only for the ID', 'fuzfilter'); ?>">
			<?php
			FzflHtml::text('f_select_default_id', array(
				'value' => ( isset($this->settings['f_select_default_id']) ? (int) $this->settings['f_select_default_id'] : '' ),
				'attrs' => 'class="fuzwp-flat-input"',
			));
			?>
		</div>
	</div>
</div>
<?php if (!empty($this->settings['customFilter']) && 'Tag' == $this->settings['customFilter']) { ?>
<div class="row-settings-block fzflTypeSwitchable" data-type="list buttons dropdown mul_dropdown text">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3" >
		<?php esc_html_e('Check page tag', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr(__('On the tag page automatically put a check mark for current tag', 'fuzfilter')); ?>"></i>
	</div>
	<div class="settings-block-values settings-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_set_page_tag', array()); ?>
		</div>
	</div>
</div>
<?php } ?>

