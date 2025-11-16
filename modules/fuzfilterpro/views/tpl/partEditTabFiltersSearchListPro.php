		<div class="settings-value settings-w100" data-parent="f_show_search_input">
			<div class="settings-value-label">
				<?php esc_html_e('Position', 'fuzfilter'); ?>
			</div>
			<?php
				FzflHtml::selectbox('f_search_position', array(
					'options' => array('before' => esc_attr__('Before', 'fuzfilter'), 'after' => esc_attr__('After', 'fuzfilter')),
					'attrs' => 'class="fuzwp-flat-input"',
				));
				?>
		</div>
		<div class="settings-value settings-w100" data-parent="f_show_search_input">
			<div class="settings-value-label">
				<?php esc_html_e('Search button', 'fuzfilter'); ?>
			</div>
			<?php FzflHtml::checkboxToggle('f_show_search_button', array()); ?>
		</div>
