<?php
class FzflFuzfilters_WidgetView extends FzflView {
	public function displayWidget( $instance, $args ) {
		if ( isset($instance['id']) && $instance['id'] ) {
			// now disabled rule: if is_shop() or is_product_category() or is_product_tag() or is_customize_preview()
			$widget = do_shortcode( '[' . FZFL_SHORTCODE . ' id=' . $instance['id'] . ' mode="widget"]' );
			if ( '' !== $widget ) {
				if ( isset( $args['before_widget'] ) && isset( $args['after_widget'] ) ) {
					$widget = $args['before_widget'] . $widget . $args['after_widget'];
				}
				FzflHtml::echoEscapedHtml( $widget );
			}
		}
	}
	public function displayForm( $data, $widget ) {
		FzflFrame::_()->addStyle('fuzfilters_widget', $this->getModule()->getModPath() . 'css/gmap_widget.css');
		$filters = FzflFrame::_()->getModule('fuzfilters')->getModel()->getFromTbl();
		$filtersOpts = array();
		if (empty($filters)) {
			$filtersOpts[0] = esc_html__('You have no filters', 'fuzfilter');
		} else {
			$filtersOpts[0] = 'Select';
			foreach ($filters as $filter) {
				$filtersOpts[ $filter['id'] ] = $filter['title'];
			}
		}
		$this->assign('filtersOpts', $filtersOpts);
		$this->displayWidgetForm($data, $widget);
	}
}
