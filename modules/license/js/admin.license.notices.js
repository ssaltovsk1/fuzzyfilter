"use strict";
jQuery(document).ready(function(){
	jQuery(document).on('click', '.fuzwp-pro-notice.fzfl-notification .notice-dismiss', function(){
		jQuery.sendFormFzfl({
			msgElID: 'noMessages'
		,	data: {mod: 'license', action: 'dismissNotice'}
		});
	});
});