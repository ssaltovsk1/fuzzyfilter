<?php
/**
 * Maps widget class
 */
class FzflFuzfiltersWidget extends WP_Widget {
	public function __construct() {
		$widgetOps = array(
			'classname' => 'FzflFuzfiltersWidget',
			'description' => 'Displays Filters'
		);
		parent::__construct( 'FzflFuzfiltersWidget', FZFL_WP_PLUGIN_NAME, $widgetOps );
	}
	public function widget( $args, $instance ) {
		if ( is_array( $args ) ) {
			extract( $args );
		}
		extract($instance);
		FzflFrame::_()->getModule('fuzfilters_widget')->getView()->displayWidget($instance, $args);
	}
	public function form( $instance ) {
		extract($instance);
		FzflFrame::_()->getModule('fuzfilters_widget')->getView()->displayForm($instance, $this);
	}
	public function update( $new_instance, $old_instance ) {
		return $new_instance;
	}
}
