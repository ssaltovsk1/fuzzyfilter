<?php
class FzflDate {
	public static function _( $time = null ) {
		if (is_null($time)) {
			$time = time();
		}
		return gmdate(FZFL_DATE_FORMAT_HIS, $time);
	}
}
