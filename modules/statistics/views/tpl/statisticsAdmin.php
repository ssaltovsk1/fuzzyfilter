<?php FzflHtml::hidden('blocks', array('value' => FzflUtils::jsonEncode($this->filters['blocks']), 'attrs' => 'id="fzflBlocksJson"')); ?>
<section class="fuzwp-bar">
	<div id="fzflFilter" class="fzfl-list-filter">
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-2">
				<?php esc_html_e('Report', 'fuzfilter'); ?>
			</div>
			<div class="settings-block-values settings-w100 col-xs-10">
				<div class="settings-value">
					<?php FzflHtml::selectbox('report', array('options' => $this->reports, 'attrs' => 'class="fuzwp-flat-input"')); ?>
				</div>
				<div class="settings-value fzfl-nosave" data-select="report" data-select-value="blocks">
					<div class="settings-value-label"><?php esc_html_e('Type', 'fuzfilter'); ?></div>
					<?php FzflHtml::selectbox('type', array('options' => $this->typesBlocks, 'value' => 'pie', 'attrs' => 'class="fuzwp-flat-input"')); ?>
				</div>
				<div class="settings-value fzfl-nosave" data-select="report" data-select-value="values">
					<div class="settings-value-label"><?php esc_html_e('Type', 'fuzfilter'); ?></div>
					<?php FzflHtml::selectbox('type', array('options' => $this->typesValues, 'value' => 'pie', 'attrs' => 'class="fuzwp-flat-input"')); ?>
				</div>
				<div class="settings-value fzfl-nosave" data-select="report" data-select-value="blocks values">
					<div class="settings-value-label"><?php esc_html_e('Top', 'fuzfilter'); ?></div>
					<?php FzflHtml::selectbox('top', array('options' => $this->tops, 'value' => '5', 'attrs' => 'class="fuzwp-flat-input"')); ?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block">
			<div class="settings-block-label col-xs-2">
				<?php esc_html_e('Period', 'fuzfilter'); ?>
				<i class="fa fa-question fuzwp-tooltip" title="<?php esc_attr_e('Note that statistics for the current day are accumulated, but will appear in the report only tomorrow.', 'fuzfilter'); ?>"></i>
			</div>
			<div class="settings-block-values settings-w100 col-xs-10">
				<div class="settings-value">
					<?php FzflHtml::selectbox('period', array('options' => $this->periods, 'value' => 'month', 'attrs' => 'class="fuzwp-flat-input"')); ?>
				</div>
				<div class="settings-value fzfl-nosave" data-select="period" data-select-value="custom">
					<div class="settings-value-label"><?php esc_html_e('from', 'fuzfilter'); ?></div>
					<?php FzflHtml::text('from', array('attrs' => 'class="fzfl-field-date fuzwp-width100 fuzwp-flat-input" data-default=""', 'value' => $this->from)); ?>
				</div>
				<div class="settings-value fzfl-nosave" data-select="period" data-select-value="custom">
					<div class="settings-value-label"><?php esc_html_e('to', 'fuzfilter'); ?></div>
					<?php FzflHtml::text('to', array('attrs' => 'class="fzfl-field-date fuzwp-width100 fuzwp-flat-input" data-default=""', 'value' => $this->to)); ?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block" data-select="report" data-select-value="requests users no_result">
			<div class="settings-block-label col-xs-2">
				<?php esc_html_e('Filter', 'fuzfilter'); ?>
			</div>
			<div class="settings-block-values settings-w100 col-xs-10">
				<div class="settings-value">
					<select name="filter" class="fuzwp-flat-input">
						<option value="0"></option>
						<?php foreach ($this->filters['filters'] as $fId => $filter) { ?>
							<option value="<?php echo esc_attr($fId); ?>">
								<?php echo esc_html($filter); ?>
							</option>
						<?php } ?>
					</select>
				</div>
			</div>
		</div>
		<div class="row row-settings-block fzfl-nosave" data-select="report" data-select-value="blocks values">
			<div class="settings-block-label col-xs-2">
				<?php esc_html_e('Filter', 'fuzfilter'); ?>
			</div>
			<div class="settings-block-values settings-w100 col-xs-10">
				<div class="settings-value">
					<select name="filter" class="fuzwp-flat-input">
						<?php foreach ($this->filters['filters'] as $fId => $filter) { ?>
							<option value="<?php echo esc_attr($fId); ?>">
								<?php echo esc_html($filter); ?>
							</option>
						<?php } ?>
					</select>
				</div>
			</div>
		</div>
		<div class="row row-settings-block fzfl-nosave" data-select="filter" data-select-not="0">
			<div class="settings-block-label col-xs-2">
				<?php esc_html_e('Page', 'fuzfilter'); ?>
			</div>
			<div class="settings-block-values settings-w100 col-xs-10">
				<div class="settings-value">
					<?php FzflHtml::selectbox('page', array('options' => $this->pages, 'attrs' => 'class="fuzwp-flat-input"')); ?>
				</div>
			</div>
		</div>
		<div class="row row-settings-block fzfl-nosave" data-select="report" data-select-not="blocks">
			<div class="settings-block-label col-xs-2" data-select="filter" data-select-not="0">
				<?php esc_html_e('Block', 'fuzfilter'); ?>
			</div>
			<div class="settings-block-values settings-w100 col-xs-10" data-select="filter" data-select-not="0">
				<div class="settings-value">
					<?php FzflHtml::selectbox('block', array('options' => array(), 'attrs' => 'class="fuzwp-flat-input"')); ?>
				</div>
			</div>
		</div>
	</div>
	<div class="fuzwp-clear"></div>
</section>
<section>
	<div class="fuzwp-item fuzwp-panel">
		<div class="fzfl-main-tab-content" id="fzflStatisticsWrapper">
			<?php 
				FzflHtml::hidden('', array('value' => FzflUtils::jsonEncode($this->langs), 'attrs' => 'id="fzflLangsJson"'));
			?>
			<div id="fzflReport">
				<div id="fzflReportLoader" class="fzfl-report-block fzfl-report-loader">
					<div><?php esc_html_e('Loading', 'fuzfilter'); ?>...<i class="fa fa-spinner fa-spin"></i></div>
				</div>
				<div id="fzflReportDiagram" class="fzfl-report-block fzflHidden">
					<div id="fzflDiagram"></div>
				</div>
				<div id="fzflReportTable" class="fzfl-report-block fuzwp-table-list fzflHidden">
					<table id="fzflTable"></table>
				</div>
			</div>
		</div>
	</div>
</section>
