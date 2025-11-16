<div class="fzflWidgetRow fzflMapRow">
	<div class="fzflWidgetRowCell fzflFirstCell">
		<label for="<?php echo esc_attr($this->widget->get_field_id('id')); ?>"><?php esc_html_e('Select filter', 'fuzfilter'); ?>:</label>
	</div>
	<div class="fzflWidgetRowCell fzflLastCell">
		<?php 
			FzflHtml::selectbox($this->widget->get_field_name('id'), array(
				'attrs' => 'id="' . $this->widget->get_field_id('id') . '"',
				'value' => isset($this->data['id']) ? $this->data['id'] : 0,
				'options' => $this->filtersOpts,
			));
			?>
	</div>
</div>
<script type="text/javascript">
	jQuery(document).ready(function(){
		jQuery('.fzflWidgetRowCell select option[value="0"]').prop('disabled',true);
	});
</script>
