<?php
class FzflOptionsController extends FzflController {
	public function saveGroup() {
		check_ajax_referer('fzfl-save-nonce', 'fzflNonce');
		if (!current_user_can('manage_options')) {
			wp_die();
		}
		
		$res = new FzflResponse();
		if ($this->getModel()->saveGroup(FzflReq::get('post'))) {
			$res->addMessage(esc_html__('Done', 'fuzfilter'));
		} else {
			$res->pushError ($this->getModel('options')->getErrors());
		}
		return $res->ajaxExec();
	}
}
