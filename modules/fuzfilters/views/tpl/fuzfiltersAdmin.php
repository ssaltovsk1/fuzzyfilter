<section>
	<div class="fuzwp-item fuzwp-panel">
		<div id="containerWrapper">
			<ul id="fzflTableTblNavBtnsShell" class="fuzwp-bar-controls">
				<li title="<?php echo esc_attr__('Delete selected', 'fuzfilter'); ?>">
					<button class="button" id="fzflTableRemoveGroupBtn" disabled data-toolbar-button>
						<i class="fa fa-fw fa-trash-o"></i>
						<?php esc_html_e('Delete selected', 'fuzfilter'); ?>
					</button>
				</li>
				<?php
				if (FzflFrame::_()->isPro()) {
					FzflDispatcher::doAction('addAdminButtonsPro');
				} else {
					?>
				<li title="<?php echo esc_attr(__('Import tables', 'fuzfilter')); ?>">
					<button class="button fzfl-admin-btn-get-pro" disabled >
						<a href="<?php echo esc_url( $this->proLink ); ?>" target="_blank">
							<i class="fa fa-fw fa-download"></i>
							<?php esc_html_e('Import tables', 'fuzfilter'); ?>
						</a>
					</button>
				</li>
				<li title="<?php echo esc_attr(__('Export selected', 'fuzfilter')); ?>">
					<button class="button fzfl-admin-btn-get-pro" disabled>
						<a href="<?php echo esc_url( $this->proLink ); ?>" target="_blank">
							<i class="fa fa-fw fa-upload"></i>
							<?php esc_html_e('Export selected', 'fuzfilter'); ?>
						</a>
					</button>
				</li>
				<?php }	?>
				<li title="<?php echo esc_attr__('Search', 'fuzfilter'); ?>">
					<input id="fzflTableTblSearchTxt" type="text" name="tbl_search" placeholder="<?php echo esc_attr__('Search', 'fuzfilter'); ?>">
				</li>
			</ul>
			<div id="fzflTableTblNavShell" class="fuzwp-tbl-pagination-shell"></div>
			<div class="fuzwp-clear"></div>
			<table id="fzflTableTbl" data-columns="<?php echo esc_attr__('ID', 'fuzfilter') . ';' . esc_attr__('Title', 'fuzfilter') . ';' . esc_attr__('Shortcode', 'fuzfilter'); ?>"></table>
			<div id="fzflTableTblNav"></div>
			<div id="fzflTableTblEmptyMsg" class="fuzwp-hidden">
				<h3><?php echo esc_html__('You have no Filters for now.', 'fuzfilter') . ' <a href="#fzfladd">' . esc_html__('Create', 'fuzfilter') . '</a> ' . esc_html__('your Filter', 'fuzfilter') . '!'; ?></h3>
			</div>
		</div>
		<div class="fuzwp-clear"></div>
	</div>
</section>
