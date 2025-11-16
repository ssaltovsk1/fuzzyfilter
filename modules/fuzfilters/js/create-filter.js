(function($) {
"use strict";
	$(document).ready(function () {
		jQuery('a[href$="admin.php?page=wc-settings&tab=fzfl-filters&sec=fuzfilters#fzfladd"]').attr('href', '#fzfladd');
		window.onbeforeunload = null;
		if( jQuery('#fzflAddDialog').length ) {
			var $dialog = jQuery('#fzflAddDialog').dialog({
					width: 480,
					modal: true,
					autoOpen: false,
					open: function () {
						jQuery('#fzflAddDialog').keypress(function(e) {
							if (e.keyCode == $.ui.keyCode.ENTER) {
								e.preventDefault();
								jQuery('.fzflDialogSave').click();
							}
						});
					},
					close: function () {
						window.location.hash = '';
					},
					buttons: [{
						text: jQuery('#fzflAddDialog').attr('data-button'),
						click: function (event) {
							var $thisDialog = jQuery(this).closest(".ui-dialog"),
								$error = $thisDialog.find('#formError'),
								$input = $thisDialog.find('#addDialog_title'),
								$list = $thisDialog.find('#addDialog_list'),
								$inputDuplicateId = $thisDialog.find('#addDialog_duplicateid'),
								order = []
							$error.fadeOut();
							$thisDialog.find('.fzflDialogSave').prop('disabled',true).attr('disabled',true);
							$thisDialog.find('.fzflDialogSave').prepend('<i class="fa fa-refresh fzflIconRotate360" aria-hidden="true"></i>');
							$list.find('input:checked').each(function() {
								var $filter = jQuery(this),
									id = $filter.data('value'),
									o = {'id':id,'uniqId':$filter.data('unique-id'),'settings':{'f_enable':true}};
								if (id == 'fzflSortBy') o.settings['f_options[]'] = 'default,popularity';
								else if (id == 'fzflInStock') o.settings['f_options[]'] = 'instock,outofstock';
								order.push(o);
							});
							var settings = order.length ? {'filters':{'order':JSON.stringify(order)}} : {};
							window.onbeforeunload = null;
							jQuery.sendFormFzfl({
								data: {
									mod: 'fuzfilters',
									action: 'save',
									title: $input.val(),
									duplicateId: $inputDuplicateId.val(),
									settings: settings,
									fzflNonce: window.fzflNonce
								},
								onSuccess: function(res) {
									if (!res.error) {
										var currentUrl = window.location.href;
										if (res.data.edit_link && currentUrl !== res.data.edit_link) {
											toeRedirect(res.data.edit_link);
										}
										$thisDialog.find('.fzflDialogSave').prop('disabled',false).attr('disabled',false);
										$thisDialog.find('.fzflDialogSave').find('.fzflIconRotate360').remove();
									} else {
										$error.find('p').text(res.errors.title);
										$error.fadeIn();
									}
								}
							});
						}
					}],
					create:function () {
						var $thisDialog = jQuery(this).closest(".ui-dialog");
						$thisDialog.addClass('fuzwp-plugin').find(".ui-dialog-buttonset button").first().addClass("fzflDialogSave");
						if (FZFL_DATA.isWCLicense) $thisDialog.find('.ui-dialog-buttonset button').addClass('button button-primary');
						$thisDialog.find('#addDialog_title').on('focus', function () {
							$thisDialog.find('#formError').fadeOut();
						});
					}
				});
        }

        if( jQuery('#fzflDuplicateDialog').length ) {
			var $dialog2 = jQuery('#fzflDuplicateDialog').dialog({
					width: 480,
					modal: true,
					autoOpen: false,
					open: function () {
						jQuery('#fzflDuplicateDialog').keypress(function(e) {
							if (e.keyCode == $.ui.keyCode.ENTER) {
								e.preventDefault();
								jQuery('.fzflDialogSave').click();
							}
						});
					},
					close: function () {
						window.location.hash = '';
					},
					buttons: [{
						text: jQuery('#fzflDuplicateDialog').attr('data-button'),
						click: function (event) {
							var $thisDialog = jQuery(this).closest(".ui-dialog"),
								$error = $thisDialog.find('#formError'),
								$input = $thisDialog.find('#addDialog_title'),
								$list = $thisDialog.find('#addDialog_list'),
								$inputDuplicateId = $thisDialog.find('#addDialog_duplicateid'),
								order = [];
							$error.fadeOut();
							$thisDialog.find('.fzflDialogSave').prop('disabled',true).attr('disabled',true);
							$thisDialog.find('.fzflDialogSave').prepend('<i class="fa fa-refresh fzflIconRotate360" aria-hidden="true"></i>');
							$list.find('input:checked').each(function() {
								var $filter = jQuery(this),
									id = $filter.data('value'),
									o = {'id':id,'uniqId':$filter.data('unique-id'),'settings':{'f_enable':true}};
								if (id == 'fzflSortBy') o.settings['f_options[]'] = 'default,popularity';
								else if (id == 'fzflInStock') o.settings['f_options[]'] = 'instock,outofstock';
								order.push(o);
							});
							var settings = order.length ? {'filters':{'order':JSON.stringify(order)}} : {};
							window.onbeforeunload = null;
							jQuery.sendFormFzfl({
								data: {
									mod: 'fuzfilters',
									action: 'save',
									title: $input.val(),
									duplicateId: jQuery('#addDialog_duplicateid').val(),
									settings: settings,
									fzflNonce: window.fzflNonce
								},
								onSuccess: function(res) {
									if (!res.error) {
										var currentUrl = window.location.href;
										if (res.data.edit_link && currentUrl !== res.data.edit_link) {
											toeRedirect(res.data.edit_link);
										}
										$thisDialog.find('.fzflDialogSave').prop('disabled',false).attr('disabled',false);
										$thisDialog.find('.fzflDialogSave').find('.fzflIconRotate360').remove();
									} else {
										$error.find('p').text(res.errors.title);
										$error.fadeIn();
									}
								}
							});
						}
					}],
					create:function () {
						var $thisDialog = jQuery(this).closest(".ui-dialog");
						$thisDialog.addClass('fuzwp-plugin').find(".ui-dialog-buttonset button").first().addClass("fzflDialogSave");
						if (FZFL_DATA.isWCLicense) $thisDialog.find('.ui-dialog-buttonset button').addClass('button button-primary');
						$thisDialog.find('#addDialog_title').on('focus', function () {
							$thisDialog.find('#formError').fadeOut();
						});
					}
				});
		}

		if (window.location.hash === '#fzfladd') {
			// To prevent error if data not loaded completely
			setTimeout(function() {
				if(typeof $dialog !== 'undefined'){
					$dialog.dialog('open');
				}
			}, 500);
		}

		jQuery('[href="#fzfladd"]').click(function(){
				setTimeout(function() {
					if(typeof $dialog !== 'undefined'){
						$dialog.dialog('open');
					}
				}, 500);
		});

		/*jQuery('#toplevel_page_fzfl-filters .wp-submenu-wrap li:has(a[href$="admin.php?page=fzfl-filters"])').on('click', function(e){
			e.preventDefault();
			showAddDialog();
		});*/

		jQuery(document.body).off('click', '.fuzwp-navigation li.fuzwp-tab-fuzfilters#fzfladd');
		jQuery(document.body).on('click', '.fuzwp-navigation li.fuzwp-tab-fuzfilters#fzfladd', function(e){
			e.preventDefault();
			showAddDialog();
		});

		function showAddDialog(){
			setTimeout(function() {
				$dialog.dialog('open');
			}, 500);
        }
        function showDuplicateDialog(){
			setTimeout(function() {
				$dialog2.dialog('open');
			}, 500);
		}

		jQuery(document.body).on('click','.fzflDuplicateFilter',function(e){
			e.preventDefault();
			var duplicateFilterId = jQuery(this).attr("data-filter-id");
			jQuery('#addDialog_duplicateid').val(duplicateFilterId);
			showDuplicateDialog();
			return false;
		})

	});
})(jQuery);
