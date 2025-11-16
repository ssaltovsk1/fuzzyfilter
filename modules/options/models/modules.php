<?php
class FzflModulesModel extends FzflModel {
	public function __construct() {
		$this->_setTbl('modules');
	}
	public function get( $d = array() ) {
		if (!empty($d)) {
			$data = FzflFrame::_()->getTable('modules')->get('*', $d);
			return $data;
		} else {
			return FzflFrame::_()->getTable('modules')->getAll(FzflFrame::_()->getTable('modules')->alias() . '.*');
		}
	}
	public function put( $d = array() ) {
		$res = new FzflResponse();
		$id = $this->_getIDFromReq($d);
		$d = prepareParamsFzfl($d);
		if (is_numeric($id) && $id) {
			if (isset($d['active'])) {
				$d['active'] = ( ( is_string($d['active']) && 'true' == $d['active'] ) || 1 == $d['active'] ) ? 1 : 0;           //mmm.... govnokod?....)))
			}		
			if (FzflFrame::_()->getTable('modules')->update($d, array('id' => $id))) {
				$res->messages[] = esc_html__('Module Updated', 'fuzfilter');
				$mod = FzflFrame::_()->getTable('modules')->getById($id);
				$newType = FzflFrame::_()->getTable('modules_type')->getById($mod['type_id'], 'label');
				$newType = $newType['label'];
				$res->data = array(
					'id' => $id, 
					'label' => $mod['label'], 
					'code' => $mod['code'], 
					'type' => $newType,
					'active' => $mod['active'], 
				);
			} else {
				$tableErrors = FzflFrame::_()->getTable('modules')->getErrors();
				if ($tableErrors) {
					$res->errors = array_merge($res->errors, $tableErrors);
				} else {
					$res->errors[] = esc_html__('Module Update Failed', 'fuzfilter');
				}
			}
		} else {
			$res->errors[] = esc_html__('Error module ID', 'fuzfilter');
		}
		return $res;
	}
	protected function _getIDFromReq( $d = array() ) {
		$id = 0;
		if (isset($d['id'])) {
			$id = $d['id'];
		} elseif (isset($d['code'])) {
			$fromDB = $this->get(array('code' => $d['code']));
			if (isset($fromDB[0]) && $fromDB[0]['id']) {
				$id = $fromDB[0]['id'];
			}
		}
		return $id;
	}
}
