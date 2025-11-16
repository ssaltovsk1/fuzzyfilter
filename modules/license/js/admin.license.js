"use strict";
jQuery(document).ready(function(){
	jQuery('#fzflLicenseForm').submit(function(){
		jQuery(this).sendFormFzfl({
			btn: jQuery(this).find('button.button-primary')
		,	onSuccess: function(res) {
				if(!res.error) {
					toeReload();
				}
			}
		});
		return false;
	});
});
