<div class="fzflHidden">
	<div id="fzflImportWnd" title="<?php echo esc_attr(__('Import filters', 'fuzfilter')); ?>">
		<p><?php esc_html_e('Upload your export sql file', 'fuzfilter'); ?></p>
		<form id="fzflImportForm">
			<label class="fzflImportReasonShell">
				<?php
				FzflHtml::input('import_file', array(
					'type' => 'file',
					'attrs' => ' id="fzflImportInput" accept=".sql"',
				));
				?>
			</label>
			<?php FzflHtml::hidden('mod', array('value' => 'fuzfilterpro')); ?>
			<?php FzflHtml::hidden('action', array('value' => 'importGroup')); ?>
			<?php FzflHtml::hidden('pl', array('value' => 'fzfl')); ?>
		</form>
	</div>
	<div id="fzflStatsEWnd" title="<?php echo esc_attr(__('Enable statistics', 'fuzfilter')); ?>">
		<p>
			<?php esc_html_e('If this option is enabled, then at each act of filtering products through this filters, information about the filtering parameters will be saved to the database. Charts and summary tables of statistics can be viewed on the tab Statistics.', 'fuzfilter'); ?>
		</p>
		<p>
			<?php esc_html_e('Please note that collecting and saving filtering statistics may slow down your site and take up a significant amount of database space.', 'fuzfilter'); ?>
		</p>
		<form id="fzflStatsEForm" data-submit="<?php echo esc_attr(__('Enable', 'fuzfilter')); ?>">
			<?php FzflHtml::hidden('mod', array('value' => 'statistics')); ?>
			<?php FzflHtml::hidden('action', array('value' => 'enableStats')); ?>
			<?php FzflHtml::hidden('pl', array('value' => 'fzfl')); ?>
			<?php FzflHtml::hidden('id', array('value' => '0')); ?>
		</form>
	</div>
	<div id="fzflStatsDWnd" title="<?php echo esc_attr(__('Disable statistics', 'fuzfilter')); ?>">
		<p><?php esc_html_e('Are you sure you want to disable the collection of filtering statistics for this filter?', 'fuzfilter'); ?></p>
		<form id="fzflStatsDForm" data-submit="<?php echo esc_attr(__('Disable', 'fuzfilter')); ?>">
			<?php FzflHtml::hidden('mod', array('value' => 'statistics')); ?>
			<?php FzflHtml::hidden('action', array('value' => 'disableStats')); ?>
			<?php FzflHtml::hidden('pl', array('value' => 'fzfl')); ?>
			<?php FzflHtml::hidden('id', array('value' => '0')); ?>
		</form>
	</div>
</div>
