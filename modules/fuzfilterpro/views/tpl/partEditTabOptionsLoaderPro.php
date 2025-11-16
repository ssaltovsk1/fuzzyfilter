				<div class="clear"></div>
				<div class="settings-value fzflSelectFile settings-w100">
					<?php
						FzflHtml::hidden('settings[filter_loader_custom_icon]', array(
							'value' => ( isset($this->settings['settings']['filter_loader_custom_icon']) ? $this->settings['settings']['filter_loader_custom_icon'] : '' ),
							'attrs' => ' data-loader-settings="1"',
						));
						FzflHtml::buttonA(array(
							'value' => esc_attr__('Select icon', 'fuzfilter'),
							'attrs' => 'id="fzflSelectLoaderButton" data-type="image"',
						));
						?>
				</div>
				<div class="settings-value">
					<div class="settings-value-label">
						<?php esc_html_e('animation', 'fuzfilter'); ?>
					</div>
					<?php
						FzflHtml::selectbox('settings[filter_loader_custom_animation]', array(
							'options' => array(
								'' => esc_attr__('none', 'fuzfilter'),
								'flip' => esc_attr__('flip', 'fuzfilter'),
								'jump' => esc_attr__('jump', 'fuzfilter'),
								'rotate' => esc_attr__('rotate', 'fuzfilter'),
							),
							'value' => ( isset($this->settings['settings']['filter_loader_custom_animation']) ? $this->settings['settings']['filter_loader_custom_animation'] : '' ),
							'attrs' => 'class="fuzwp-flat-input"',
						));
						?>
				</div>
