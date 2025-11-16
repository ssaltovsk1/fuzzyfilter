<?php
class FzflTableFilters extends FzflTable {
	public function __construct() {
		$this->_table = '@__filters';
		$this->_id = 'id';
		$this->_alias = 'fzfl_filters';
		$this->_addField('id', 'text', 'int')
			 ->_addField('title', 'text', 'varchar')
			 ->_addField('setting_data', 'text', 'text')
			 ->_addField('is_stats', 'text', 'int')
			 ->_addField('meta_keys', 'text', 'text');
	}
}
