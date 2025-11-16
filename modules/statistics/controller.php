<?php
class FzflStatisticsController extends FzflController {
	public function enableStats() {
		$res      = new FzflResponse();
		$id   = FzflReq::getVar('id');
		if ($this->getModel()->enableStatistics($id, 1)) {
			$res->addMessage(esc_html__('Done', 'fuzfilter'));
		} else {
			$res->pushError($this->getModel()->getErrors());
		}
		$res->ajaxExec(true);
	}
	public function disableStats() {
		$res      = new FzflResponse();
		$id   = FzflReq::getVar('id');
		if ($this->getModel()->enableStatistics($id, 0)) {
			$res->addMessage(esc_html__('Done', 'fuzfilter'));
		} else {
			$res->pushError($this->getModel()->getErrors());
		}
		$res->ajaxExec(true);
	}
	public function saveStatistics() {
		$res      = new FzflResponse();
		$statistics = FzflReq::getVar('statistics');
		$statistics = FzflUtils::jsonDecode(stripslashes($statistics));
		
		if ($this->getModel()->saveStatistics($statistics)) {
			$res->addMessage(esc_html__('Done', 'fuzfilter'));
		} else {
			$res->pushError($this->getModel()->getErrors());
		}
		$res->ajaxExec(true);
	}
	public function getDiagramData() {
		$res = new FzflResponse();
		$res->ignoreShellData();

		$params = FzflReq::get('post');
		$result = $this->getModel()->getDiagramData($params);

		if ($result) {
			$res->values = $result;
		} else {
			$res->pushError($this->getModel()->getErrors());
		}
		return $res->ajaxExec();
	}
	public function getTableData() {
		$res = new FzflResponse();
		$res->ignoreShellData();

		$params = array();
		parse_str(FzflReq::getVar('params'), $params);
		if (!is_array($params)) {
			$params = array();
		}
		$params['order'] = FzflReq::getVar('sidx');
		$params['dir'] = FzflReq::getVar('sord');
		//$params = FzflReq::get('post');
		$result = $this->getModel()->getTableData($params);

		if ($result) {
			$res->addData('page', 1);
			$res->addData('total', $result['total']);
			$res->addData('rows', $result['rows']);
			$res->addData('records', $result['total']);
		} else {
			$res->pushError($this->getModel()->getErrors());
		}
		return $res->ajaxExec();
	}
}
