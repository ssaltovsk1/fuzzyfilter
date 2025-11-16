<?php
class FzflLicenseController extends FzflController {
	public function activate() {
		$res = new FzflResponse();
		if ($this->getModel()->activate(FzflReq::get('post'))) {
			$res->addMessage(esc_html__('Done', 'fuzfilter'));
		} else {
			$res->pushError ($this->getModel()->getErrors());
		}
		$res->ajaxExec();
	}
	public function dismissNotice() {
		$res = new FzflResponse();
		FzflFrame::_()->getModule('options')->getModel()->save('dismiss_pro_opt', 1);
		$res->ajaxExec();
	}
	public function getPermissions() {
		return array(
			FZFL_USERLEVELS => array(
				FZFL_ADMIN => array('activate', 'dismissNotice'),
			),
		);
	}
}
