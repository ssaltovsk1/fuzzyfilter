<div class="row-settings-block fzflTypeSwitchable" data-type="list multi mul_dropdown buttons text">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Product selection', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Filter products by different categories using and/or logic.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value">
			<?php
				FzflHtml::selectbox('f_multi_logic', array(
					'options' => array(
						'or'  => esc_attr__('Should be at least in one', 'fuzfilter'),
						'and' => esc_attr__('Should be in all selected', 'fuzfilter'),
					),
					'attrs' => 'class="fuzwp-flat-input"',
				));
				?>
		</div>
	</div>
</div>

<div class="row-settings-block fzflTypeSwitchable" data-not-type="dropdown mul_dropdown">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Show images', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Show element image. Not working with dropdown.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_show_images', array('checked' => 0)); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_show_images">
			<div class="settings-value-label">
				<?php esc_html_e('Images size', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Set images width and height.', 'fuzfilter'); ?>"></i>
			</div>
			<?php 
				FzflHtml::text('f_images_width', array(
					'placeholder' => '20',
					'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width40"',
				));
				?>
			x
			<?php 
				FzflHtml::text('f_images_height', array(
					'placeholder' => '20',
					'attrs' => 'class="fuzwp-flat-input fuzwp-number fuzwp-width40"',
				));
				?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-type="list">
	<div class="settings-block-label col-xs-4 col-sm-3">
		<?php esc_html_e('Alphabetical index', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Show Alphabetical index. Works only for parent elements.', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_abc_index', array()); ?>
		</div>
	</div>
</div>
<div class="row-settings-block fzflTypeSwitchable" data-type="mul_dropdown">
	<div class="settings-block-label settings-w100 col-xs-4 col-sm-3">
		<?php esc_html_e('Show search for dropdown', 'fuzfilter'); ?>
		<i class="fa fa-question fuzwp-tooltip no-tooltip" title="<?php echo esc_attr__('Show search field in multiple dropdown box', 'fuzfilter'); ?>"></i>
	</div>
	<div class="settings-block-values settings-values-w100 col-xs-8 col-sm-9">
		<div class="settings-value settings-w100">
			<?php FzflHtml::checkboxToggle('f_dropdown_search', array()); ?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_dropdown_search">
			<?php FzflHtml::text('f_dropdown_search_text', array('placeholder' => esc_attr__('Search', 'fuzfilter'), 'attrs' => 'class="fuzwp-flat-input"')); ?>
		</div>
	</div>
</div>
