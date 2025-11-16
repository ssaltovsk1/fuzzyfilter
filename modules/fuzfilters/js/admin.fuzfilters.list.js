"use strict";
jQuery(document).ready(function(){
	// Fallback for case if library was not loaded
	if(!jQuery.fn.jqGrid) {
		return;
	}
	var tblId = 'fzflTableTbl',
		tableObj = jQuery('#'+ tblId),
		grid = tableObj.jqGrid({
		url: fzflTblDataUrl,
		datatype: 'json',
		autowidth: true,
		shrinkToFit: true,
		colNames:tableObj.data('columns').split(';'),
		colModel:[
			{name: 'id', index: 'id', searchoptions: {sopt: ['eq']}, width: '50', align: 'center'},
			{name: 'title', index: 'title', searchoptions: {sopt: ['eq']}, align: 'center'},
			{name: 'shortcode', index: 'shortcode', searchoptions: {sopt: ['eq']}, align: 'center', sortable:false}
		],
		postData: {
			search: {
				text_like: jQuery('#'+ tblId+ 'SearchTxt').val()
			},
			fzflNonce: window.fzflNonce
		},
		rowNum: 10,
		rowList: [10, 20, 30, 1000],
		pager: '#'+ tblId+ 'Nav',
		sortname: 'id',
		viewrecords: true,
		sortorder: 'desc',
		jsonReader: { repeatitems : false, id: '0' },
		caption: toeLangFzfl('Current PopUp'),
		height: '100%',
		emptyrecords: '',
		multiselect: true,
		onSelectRow: function(rowid, e) {
			var tblId = jQuery(this).attr('id'),
				selectedRowIds = jQuery('#'+ tblId).jqGrid ('getGridParam', 'selarrrow'),
				totalRows = jQuery('#'+ tblId).getGridParam('reccount'),
				totalRowsSelected = selectedRowIds.length;
			if(totalRowsSelected) {
				jQuery('#fzflTableRemoveGroupBtn,#fzflTableExportBtn').removeAttr('disabled');
				if(totalRowsSelected == totalRows) {
					jQuery('#cb_'+ tblId).prop('indeterminate', false);
					jQuery('#cb_'+ tblId).prop('checked', true);
				} else {
					jQuery('#cb_'+ tblId).prop('indeterminate', true);
					jQuery('#cb_'+ tblId).prop('checked', false);
				}
			} else {
				jQuery('#fzflTableRemoveGroupBtn,#fzflTableExportBtn').attr('disabled', 'disabled');
				jQuery('#cb_'+ tblId).prop('indeterminate', false);
				jQuery('#cb_'+ tblId).prop('checked', false);
			}
			fzflCheckUpdate(jQuery(this).find('tr:eq('+rowid+')').find('input[type=checkbox].cbox'));
			fzflCheckUpdate('#cb_'+ tblId);
		}
	,	beforeRequest: function() {
			jQuery('#fzflTableTblNav_center .ui-pg-table').addClass('fuzwp-hidden');
			window.onbeforeunload = null;
		}
	,	gridComplete: function(a, b, c) {
			var tblId = jQuery(this).attr('id');
			jQuery('#fzflTableRemoveGroupBtn,#fzflTableExportBtn').attr('disabled', 'disabled');
			jQuery('#cb_'+ tblId).prop('indeterminate', false);
			jQuery('#cb_'+ tblId).prop('checked', false);
			// Custom checkbox manipulation
			fzflInitCustomCheckRadio('#'+ jQuery(this).attr('id') );
			fzflCheckUpdate('#cb_'+ jQuery(this).attr('id'));
			jQuery('#fzflTableTblNav_center .ui-pg-table').removeClass('fuzwp-hidden');
		}
	,	loadComplete: function() {
			var tblId = jQuery(this).attr('id');
			if (this.p.reccount === 0) {
				jQuery(this).hide();
				jQuery('#'+ tblId+ 'EmptyMsg').removeClass('fuzwp-hidden');
			} else {
				jQuery(this).show();
				jQuery('#'+ tblId+ 'EmptyMsg').addClass('fuzwp-hidden');
			}
		}
	});
	jQuery(window).on('load resize', tableObj, function(event) {
		tableObj.jqGrid('setGridWidth', jQuery('#containerWrapper').width());
	});
	jQuery('#'+ tblId).on('change', '.cbox', function() {
		if(!jQuery('#'+ tblId+ ' .cbox:checked').length){
			jQuery('#fzflTableRemoveGroupBtn,#fzflTableExportBtn').attr('disabled', 'disabled');
			grid.jqGrid('resetSelection');
			fzflCheckUpdate(tableObj.find('input[type=checkbox].cbox')); // what it does?
		}
	});
	jQuery('#'+ tblId+ 'NavShell').append( jQuery('#'+ tblId+ 'Nav') );
	jQuery('#'+ tblId+ 'Nav').find('.ui-pg-selbox').insertAfter( jQuery('#'+ tblId+ 'Nav').find('.ui-paging-info') );
	jQuery('#'+ tblId+ 'Nav').find('.ui-pg-table td:first').remove();
	// Make navigation tabs to be with our additional buttons - in one row
	jQuery('#'+ tblId+ 'Nav_center').prepend( jQuery('#'+ tblId+ 'NavBtnsShell') ).css({
		'width': '80%'
	,	'white-space': 'normal'
	,	'padding-top': '8px'
	});
	jQuery('#'+ tblId+ 'SearchTxt').keyup(function(){
		var searchVal = jQuery.trim( jQuery(this).val() );
		if( true ) {
			fzflGridDoListSearch({
				text_like: searchVal
			}, tblId);
		}
	});

	jQuery('#'+ tblId+ 'EmptyMsg').insertAfter(jQuery('#'+ tblId+ '').parent());
	jQuery('#'+ tblId+ '').jqGrid('navGrid', '#'+ tblId+ 'Nav', {edit: false, add: false, del: false});
	jQuery('#cb_'+ tblId+ '').change(function(){ // check all
		if (jQuery(this).is(':checked')) {
			jQuery('#fzflTableRemoveGroupBtn,#fzflTableExportBtn').removeAttr('disabled');
			grid.jqGrid('resetSelection');
    		var ids = grid.getDataIDs();
    		for (var i=0, il=ids.length; i < il; i++) {
        		grid.jqGrid('setSelection',ids[i], true);
    		}
		} else {
			jQuery('#fzflTableRemoveGroupBtn,#fzflTableExportBtn').attr('disabled', 'disabled');
			grid.jqGrid('resetSelection');
			fzflCheckUpdate(tableObj.find('input[type=checkbox].cbox'));
		}
	});
	tableObj.on('change', 'td input[type=checkbox].cbox', function(){
		var cbox = jQuery(this);
		grid.jqGrid('setSelection',cbox.closest('tr').index(), cbox.is(':checked'));
	});

	jQuery('#fzflTableRemoveGroupBtn').click(function(){
		var selectedRowIds = jQuery('#fzflTableTbl').jqGrid ('getGridParam', 'selarrrow'),
			listIds = [];
		for(var i in selectedRowIds) {
			var rowData = jQuery('#fzflTableTbl').jqGrid('getRowData', selectedRowIds[ i ]);
			listIds.push( rowData.id );
		}
		var popupLabel = '';
		if(listIds.length == 1) {	// In table label cell there can be some additional links
			var labelCellData = fzflGetGridColDataById(listIds[0], 'title', 'fzflTableTbl');
			popupLabel = jQuery(labelCellData).text();
		}
		var confirmMsg = listIds.length > 1
			? toeLangFzfl('Are you sur want to remove '+ listIds.length+ ' Filters?')
			: toeLangFzfl('Are you sure want to remove "'+ popupLabel+ '" Filter?');
		if(confirm(confirmMsg)) {
			jQuery.sendFormFzfl({
				btn: this,
				data: {mod: 'fuzfilters', action: 'removeGroup', listIds: listIds, fzflNonce: window.fzflNonce},
				onSuccess: function(res) {
					if(!res.error) {
						jQuery('#fzflTableTbl').trigger( 'reloadGrid' );
					}
				}
			});
		}
		return false;
	});
	jQuery('#fzflTableExportBtn').on('click', function(e){
		e.preventDefault();
		
		var selectedRowIds = jQuery('#fzflTableTbl').jqGrid('getGridParam', 'selarrrow'),
			listIds = [];
		for(var i in selectedRowIds) {
			var rowData = jQuery('#fzflTableTbl').jqGrid('getRowData', selectedRowIds[i]);
			listIds.push( rowData.id );
		}

		if (listIds.length) {
			jQuery.sendFormFzfl({
				btn: this,
				data: {mod: 'fuzfilterpro', action: 'exportGroup', listIds: listIds, fzflNonce: window.fzflNonce},
				onSuccess: function(res) {
					if(!res.error) {
						var blob = new Blob(
							[ res.data.tables ],
							{ type: 'text/sql' }
						);
						var fileName = 'fzfl_export.sql';
						var link = document.createElement('a');
						link.href = window.URL.createObjectURL(blob);
						link.download = fileName;
						link.click();
						
						jQuery('#fzflTableTbl').trigger( 'reloadGrid' );
						link.remove();
					}
				}
			});
		}
		return false;
	});
	// *******  import filters START  *******
	var $importForm = jQuery('#fzflImportForm');
	jQuery('<input type="hidden" name="fzflNonce" value="'+window.fzflNonce+'">').appendTo($importForm);
	var $importWnd = jQuery('#fzflImportWnd').dialog({
		modal:    true,
		autoOpen: false,
		width: 500,
		height: 250,
		buttons:  {
			'Import': function() {
				$importForm.submit();
			}
		},
		create:function () {
			jQuery(this).closest('.ui-dialog').addClass('fuzwp-plugin');
			if (FZFL_DATA.isWCLicense) jQuery(this).closest('.ui-dialog').find('.ui-dialog-buttonset button').addClass('button button-primary');
		}
	});
	var $importSubmitBtn = $importWnd.parents('.ui-dialog:first')
			.find('.ui-dialog-buttonpane .ui-dialog-buttonset')
			.find('button:first');

	$importForm.submit(function(){
		$importSubmitBtn.width( $importSubmitBtn.width() );
		$importSubmitBtn.showLoaderFzfl();
		var url = '';
		if(typeof(ajaxurl) == 'undefined' || typeof(ajaxurl) !== 'string'){
			url = FZFL_DATA.ajaxurl;
		}else{
			url = ajaxurl;
		}

		var formData = new FormData($importForm.get(0));

		jQuery.ajax({
			url: url,
			data: formData,
			type: 'POST',
			processData: false,
			contentType: false,
			success: function(res) {
				if(!res.error) {
					$importWnd.dialog('close');
					jQuery('#fzflImportInput').val('');
					jQuery('#fzflTableTbl').trigger( 'reloadGrid' );
					$importSubmitBtn.html('Import')
				}
			}
		});
		return false;
	});
	jQuery('#fzflTableImportBtn').on('click', function(e){
		e.preventDefault();
		$importWnd.dialog('open');
		return false;
	});
	// *******  import filters END  *******
	fzflInitCustomCheckRadio('#'+ tblId+ '_cb');
	
	// *******  enable/disable statistics  *******
	var $statEForm = jQuery('#fzflStatsEForm'),
		$statDForm = jQuery('#fzflStatsDForm'),
		$statEWnd = jQuery('#fzflStatsEWnd').dialog({
		modal:    true,
		autoOpen: false,
		width: 500,
		height: 300,
		buttons: [
			{
				text: $statEForm.attr('data-submit'),
				click: function() {
					$statEForm.submit();
				}
			}
		],
		create:function () {
			jQuery(this).closest('.ui-dialog').addClass('fuzwp-plugin');
			if (FZFL_DATA.isWCLicense) jQuery(this).closest('.ui-dialog').find('.ui-dialog-buttonset button').addClass('button button-primary');
		}
	}), $statDWnd = jQuery('#fzflStatsDWnd').dialog({
		modal:    true,
		autoOpen: false,
		width: 500,
		height: 250,
		buttons:  [
			{
				text: $statDForm.attr('data-submit'),
				click: function() {
					$statDForm.submit();
				}
			}
		],
		create:function () {
			jQuery(this).closest('.ui-dialog').addClass('fuzwp-plugin');
			if (FZFL_DATA.isWCLicense) jQuery(this).closest('.ui-dialog').find('.ui-dialog-buttonset button').addClass('button button-primary');
		}
	});
				
	tableObj.on('click', '.fzfl-statistics', function(e){
		e.preventDefault();
		var $this = jQuery(this),
			id = $this.attr('data-id');
		if ($this.hasClass('fzfl-action-on')) {
			$statDWnd.dialog('open');
			$statDWnd.find('input[name="id"]').val(id);
		} else {
			$statEWnd.dialog('open');
			$statEWnd.find('input[name="id"]').val(id);
		}
		return false;
	});
	jQuery('#fzflStatsEForm, #fzflStatsDForm').on('submit', function (e) {
		e.preventDefault();
		var $form = jQuery(this),
		$submitButton = $form.parents('.ui-dialog:first').find('.ui-dialog-buttonpane .ui-dialog-buttonset').find('button:first');
		$submitButton.width($submitButton.width());
		$submitButton.showLoaderFzfl();
		$form.sendFormFzfl({
			btn: $submitButton,
			data: {mod: 'statistics', action: $form.find('[name="action"]').val(), id: $form.find('[name="id"]').val(), fzflNonce: window.fzflNonce},
			onSuccess: function(res) {
				if(!res.error) {
					var $icon = tableObj.find('.fzfl-statistics[data-id="'+$form.find('input[name="id"]').val()+'"]');
					if ($form.is('#fzflStatsEForm')) {
						$statEWnd.dialog('close');
						$icon.addClass('fzfl-action-on').removeClass('fzfl-action-off');
					} else {
						$statDWnd.dialog('close');
						$icon.addClass('fzfl-action-off').removeClass('fzfl-action-on');
					}
					$submitButton.html($form.attr('data-submit'));
					$icon.blur();
				}
			}
		});
		return false;
	});
});
