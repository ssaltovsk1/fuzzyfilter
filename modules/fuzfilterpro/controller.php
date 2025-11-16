<?php
class FzflFuzfilterProController extends FzflController {
	public function autocompliteSearchText() {
		$res = new FzflResponse();
		$keyword = FzflReq::getVar('keyword');
		$filterId = FzflReq::getVar('filterId');

		$autocomplete =
			FzflFrame::_()->
			getModule('fuzfilterpro')->
			getModel('autocomplete')->
			init($keyword, $filterId);

		$autocompleteData = $autocomplete->getData();

		$res->addData('autocompleteData', $autocompleteData);
		return $res->ajaxExec();
	}

	public function applyLoader() {
		$res = new FzflResponse();
		$id = FzflReq::getVar('id');
		$settings = FzflReq::getVar('settings');

		$model = FzflFrame::_()->getModule('fuzfilters')->getModel('fuzfilters');
		$filters = $model->getFromTbl();
		$cnt = 0;
		foreach ($filters as $filter) {
			$current = unserialize($filter['setting_data']);
			if ( $filter['id'] != $id && isset($current['settings']) ) {
				$filter['settings'] = array_merge($current['settings'], $settings);
				unset($filter['setting_data']);
				$model->save($filter);
				$cnt++;
			}
		}
		$res->addData('message', $cnt . esc_html__(' filters have been changed', 'fuzfilter'));
		return $res->ajaxExec();
	}

	public function exportGroup() {
		check_ajax_referer('fzfl-save-nonce', 'fzflNonce');
		if (!current_user_can('manage_options')) {
			wp_die();
		}
		$res  = new FzflResponse();
		$data = FzflFrame::_()->getModule('fuzfilterpro')->exportGroup(FzflReq::getVar('listIds', 'post'));
		if ($data) {
			$res->addData('tables', $data);
			$res->addMessage(esc_html__('Done', 'fuzfilter'));
		} else {
			$res->pushError($this->getModel('fuzfilters')->getErrors());
		}
		$res->ajaxExec();
	}

	public function importGroup() {
		if (!function_exists('check_ajax_referer')) {
			FzflFrame::_()->loadPlugins();
		}
		check_ajax_referer('fzfl-save-nonce', 'fzflNonce');
		if (!current_user_can('manage_options')) {
			wp_die();
		}
		$res      = new FzflResponse();
		$tables   = FzflReq::getVar('import_file', 'files');
		$tables   = isset($tables['tmp_name']) ? file_get_contents($tables['tmp_name']) : '';
		$imported = false;
		if ($tables) {
			$imported = FzflDb::query($tables);
		}
		if ($imported) {
			$res->addData('tables', $tables);
			$res->addMessage(esc_html__('Done', 'fuzfilter'));
		} else {
			$res->pushError($this->getModel()->getErrors());
		}

		$res->ajaxExec(true);
	}
}
