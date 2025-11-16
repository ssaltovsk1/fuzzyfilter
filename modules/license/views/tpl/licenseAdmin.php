<section class="fuzwp-bar">
	<h4>
		<?php if ($this->isActive) {
			/* translators: %s: plugin name */
			echo sprintf(esc_html__('Congratulations! PRO version of %s plugin is activated and working fine!', 'fuzfilter'), esc_html(FZFL_WP_PLUGIN_NAME));
		} elseif ($this->isExpired) {
			/* translators: %s: plugin name */
			echo sprintf(esc_html__('Your license for PRO version of %s plugin - expired.', 'fuzfilter'), esc_html(FZFL_WP_PLUGIN_NAME));

			if (empty($this->licenseType)) {
				/* translators: %s url */
				echo ' ' . sprintf(esc_html__('You can %s to extend your license, then - click on "Re-activate" button to re-activate your PRO version.', 'fuzfilter'), '<a href="' . esc_url($this->extendUrl) . '" target="_blank">click here</a>');
			}
		} else {
			/* translators: %s: plugin name */
			echo sprintf(esc_html__('Congratulations! You have successfully installed PRO version of %s plugin.', 'fuzfilter'), esc_html(FZFL_WP_PLUGIN_NAME)) . ' ';
			if ('wc' == $this->licenseType) {
				/* translators: %s url */
				echo sprintf(esc_html__('To activate your PRO version verification of your subscription is required. Go to %s and make sure you are logged in to your WooCommerce.com account.', 'fuzfilter'), '<b>' . esc_html('WooCommerce > Extensions > WooCommerce.com Subscriptions') . '</b>');
			} else if ('cc' == $this->licenseType) {
				echo esc_html__('Final step to finish Your PRO version setup - is to enter your Username for codecanyon.net and Purchase code on this page. This will activate Your copy of software on this site.', 'fuzfilter');
			} else {
				echo esc_html__('Final step to finish Your PRO version setup - is to enter your Email and License Key on this page. This will activate Your copy of software on this site.', 'fuzfilter');
			}
		}
		?>
	</h4>
	<div class="fuzwp-clear"></div>
</section>
<section>
	<form id="fzflLicenseForm" class="">
		<div class="fuzwp-item fuzwp-panel">
			<table class="form-table">
				<tr
				<?php 
				if (!empty($this->licenseType)) {
					echo ' class="fuzwp-hidden"';
				}
				?>
					>
					<th scope="row">
						<?php esc_html_e('Email', 'fuzfilter'); ?>
					</th>
					<td class="col-w-1perc">
						<?php
						echo '<i class="fa fa-question fuzwp-tooltip" title="' . esc_attr(__('Your email address, used on checkout procedure on', 'fuzfilter') . ' <a href="' . esc_url('http://' . FZFL_WP_PLUGIN_URL) . '/" target="_blank">http://' . esc_html(FZFL_WP_PLUGIN_URL) . '/</a>') . '"></i>';
						?>
					</td>
					<td>
						<?php FzflHtml::text('email', array('value' => $this->credentials['email'], 'attrs' => 'class="fuzwp-width300"')); ?>
					</td>
				</tr>
				<tr
				<?php 
				if ('cc' != $this->licenseType) {
					echo ' class="fuzwp-hidden"';
				}
				?>
					>
					<th scope="row" class="col-w-30perc">
						<?php esc_html_e('Username', 'fuzfilter'); ?>
					</th>
					<td class="col-w-1perc">
						<?php
						echo '<i class="fa fa-question fuzwp-tooltip" title="' . esc_attr__('Username for codecanyon.net', 'fuzfilter') . '"></i>';
						?>
					</td>
					<td class="col-w-60perc">
						<?php FzflHtml::text('name', array('value' => $this->credentials['name'], 'attrs' => 'class="fuzwp-width300"')); ?>
					</td>
				</tr>
				<tr>
					<th scope="row" class="col-w-20perc">
						<?php 
						if ('cc' == $this->licenseType) {
							esc_html_e('Purchase code', 'fuzfilter'); 
						} else {
							esc_html_e('License Key', 'fuzfilter'); 
						}
						?>
					</th>
					<td class="col-w-1perc">
						<?php
						if ('wc' == $this->licenseType) {
							echo '<i class="fa fa-question fuzwp-tooltip" title="' . esc_attr__('Your License Key from your WooCommerce.com Subscriptions', 'fuzfilter') . '"></i>';
						} else if ('cc' == $this->licenseType) {
							echo '<i class="fa fa-question fuzwp-tooltip" title="' . esc_attr__('Your Purchase code from', 'fuzfilter') . '"></i>';
						} else {
							echo '<i class="fa fa-question fuzwp-tooltip" title="' . esc_attr(__('Your License Key from your account on', 'fuzfilter') . ' <a href="' . esc_url('http://' . FZFL_WP_PLUGIN_URL) . '/" target="_blank">http://' . esc_html(FZFL_WP_PLUGIN_URL) . '/</a>') . '"></i>';
						}
						?>
					</td>
					<td>
						<?php FzflHtml::password('key', array('value' => $this->credentials['key'], 'attrs' => 'class="fuzwp-width300"' . ( 'wc' == $this->licenseType ? ' disabled' : '' ))); ?>
					</td>
				</tr>
				<tr
				<?php 
				if ('wc' == $this->licenseType) {
					echo ' class="fuzwp-hidden"';
				}
				?>
					>
					<th scope="row" class="col-w-30perc">
						<?php FzflHtml::hidden('type', array('value' => $this->credentials['type'])); ?>
						<?php FzflHtml::hidden('mod', array('value' => 'license')); ?>
						<?php FzflHtml::hidden('action', array('value' => 'activate')); ?>
						<button class="button button-primary">
							<i class="fa fa-fw fa-save"></i>
							<?php
							if ($this->isExpired) {
								esc_html_e('Re-activate', 'fuzfilter');
							} else {
								esc_html_e('Activate', 'fuzfilter');
							}
							?>
						</button>
					</th>
					<td colspan="2" class="fzflHidden">
						<?php
						$checkErrors = get_option('_last_check_errors_' . FZFL_CODE);
						if (!empty($checkErrors)) {
							echo '<b>' . esc_html__('Last check error', 'fuzfilter') . ': </b>';
							if (is_array($checkErrors)) {
								foreach ($checkErrors as $err) {
									echo esc_html($err) . '<br>';
								}
							} else {
								echo esc_html($checkErrors);
							}
						}
						?>
					</td>
				</tr>
			</table>
			<div class="fuzwp-clear"></div>
		</div>
	</form>
</section>
