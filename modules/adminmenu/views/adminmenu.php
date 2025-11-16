<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class FzflAdminmenuView extends FzflView {
	public function getAdminPage() {
		$sections = $this->getModule()->getSections();
		$activeSection = $this->getModule()->getActiveSection();
		$content = 'No section content found - ERROR';

		if (isset($sections[$activeSection]) && isset($sections[$activeSection]['callback'])) {
			$content = call_user_func($sections[ $activeSection ]['callback']);
		}
		$dataSection = array();
		//$activeParentTabs = array();
		foreach ($sections as $key => $sec) {
			if ($key == $activeSection) {
				$dataSection = $sec;
				if (isset($sec['child_of'])) {
					$activeSection = $sec['child_of'];
				}
				break;
			}
		}

		//FzflFrame::_()->addJSVar('adminOptionsFzfl', 'fzflActiveTab', $activeTab);
		$this->assign('sections', $sections);
		$this->assign('activeSection', $activeSection);
		$this->assign('dataSection', $dataSection);
		$this->assign('content', $content);
		$this->assign('mainUrl', $this->getModule()->getSectionUrl());
		//$this->assign('activeParentTabs', $activeParentTabs);
		//$this->assign('breadcrumbs', FzflFrame::_()->getModule('admin_nav')->getView()->getBreadcrumbs());

		FzflFrame::_()->addScript('adminCreateTableFzfl', FzflFrame::_()->getModule('fuzfilters')->getModPath() . 'js/create-filter.js', array(), false, true);
		FzflFrame::_()->addJSVar('adminCreateTableFzfl', 'url', admin_url('admin-ajax.php'));
		FzflFrame::_()->addJSVar('adminCreateTableFzfl', 'fzflNonce', wp_create_nonce('fzfl-save-nonce'));

		return parent::display('adminPage');
	}

	public function displayAdminFooter() {
		parent::display('adminFooter');
	}
}
