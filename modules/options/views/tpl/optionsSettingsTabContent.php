<section>
	<div id="fzflSettingsForm" class="fzflInputsWithDescrForm">
		<div class="fuzwp-item fuzwp-panel">
			<div id="containerWrapper">
				<table class="form-table">
					<?php foreach ($this->options as $optCatKey => $optCatData) { ?>
						<?php if (isset($optCatData['opts']) && !empty($optCatData['opts'])) { ?>
							<?php foreach ($optCatData['opts'] as $optKey => $opt) { ?>
								<?php
								$htmlType = isset($opt['html']) ? $opt['html'] : false;
								if (empty($htmlType)) {
									continue;
								}
								$htmlOpts = array('value' => $opt['value'], 'attrs' => 'data-optkey="' . $optKey . '"');
								if (in_array($htmlType, array('selectbox', 'selectlist')) && isset($opt['options'])) {
									if (is_callable($opt['options'])) {
										$htmlOpts['options'] = call_user_func( $opt['options'] );
									} elseif (is_array($opt['options'])) {
										$htmlOpts['options'] = $opt['options'];
									}
								}
								if (isset($opt['pro']) && !empty($opt['pro'])) {
									$htmlOpts['attrs'] .= ' class="fzflProOpt"';
								}
								?>
								<tr
									<?php if (isset($opt['connect']) && $opt['connect']) { ?>
										data-connect="<?php echo esc_attr($opt['connect']); ?>" class="fuzwp-hidden"
									<?php } ?>
								>
									<th scope="row" class="col-w-30perc">
									<?php echo esc_html($opt['label']); ?>
									<?php if (!empty($opt['changed_on'])) { ?>
										<br />
										<span class="description">
											<?php 
											if ($opt['value']) {
												/* translators: %s: label */
												echo esc_html(sprintf(__('Turned On %s', 'fuzfilter'), FzflDate::_($opt['changed_on'])));
											} else {
												/* translators: %s: label */
												echo esc_html(sprintf(__('Turned Off %s', 'fuzfilter'), FzflDate::_($opt['changed_on'])));
											}
											?>
										</span>
									<?php } ?>
									<?php if (isset($opt['pro']) && !empty($opt['pro'])) { ?>
										<span class="fzflProOptMiniLabel">
											<a href="<?php echo esc_url($opt['pro']); ?>" target="_blank">
												<a href="<?php echo esc_url($this->proLink); ?>" target="_blank"><?php esc_html_e('PRO Option', 'fuzfilter'); ?></a>
											</a>
										</span>
									<?php } ?>
									</th>
									<td class="col-w-1perc">
										<i class="fa fa-question fuzwp-tooltip" title="<?php echo esc_attr($opt['desc']); ?>"></i>
									</td>
									<td class="col-w-1perc">
										<?php FzflHtml::$htmlType('opt_values[' . $optKey . ']', $htmlOpts); ?>
									</td>
									<td class="col-w-60perc">
										<div id="fzflFormOptDetails_<?php echo esc_attr($optKey); ?>" class="fzflOptDetailsShell">
										<?php
										if (isset($opt['add_sub_opts']) && !empty($opt['add_sub_opts'])) {
											if (is_string($opt['add_sub_opts'])) {
												FzflHtml::echoEscapedHtml($opt['add_sub_opts']);
											} elseif (is_callable($opt['add_sub_opts'])) {
												FzflHtml::echoEscapedHtml(call_user_func_array($opt['add_sub_opts'], array($this->options)));
											}
										}
										?>
										</div>
									</td>
								</tr>
							<?php } ?>
						<?php } ?>
					<?php } ?>
				</table>
				<div class="fuzwp-clear"></div>
			</div>
		</div>
		<?php FzflHtml::hidden('mod', array('value' => 'options')); ?>
		<?php FzflHtml::hidden('action', array('value' => 'saveGroup')); ?>
	</div>
</section>
