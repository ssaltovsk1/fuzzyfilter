(function ($, app) {
"use strict";
	function StatisticsPage() {
		this.$obj = this;
		return this.$obj;
	}
	
	StatisticsPage.prototype.init = function () {
		var _this = this.$obj;
		_this.dateFormat = 'yy-mm-dd';
		_this.filtersBlock = $('#fzflFilter');
		_this.reportBlock = $('#fzflReport');
		_this.reportLoader = $('#fzflReportLoader');
		_this.fzflReportDiagram = $('#fzflReportDiagram');
		_this.diagramContainerId = 'fzflDiagram';
		_this.diagramContainer = $('#' + _this.diagramContainerId);
		_this.fzflReportTable = $('#fzflReportTable');
		_this.langSettings = fzflParseJSON($('#fzflLangsJson').val());
		_this.filtersBlocks = fzflParseJSON($('#fzflBlocksJson').val());
		
		_this.eventsStatisticsPage();
	}
	
	StatisticsPage.prototype.eventsStatisticsPage = function () {
		var _this = this.$obj;

		_this.filtersBlock.find('.fzfl-field-date').datepicker({
			changeMonth: true,
			changeYear: true,
			dateFormat: _this.dateFormat,
			showAnim: '',
		});

		_this.filtersBlock.find('select').on('change fzfl-change', function () {
			var elem = $(this),
				value = elem.val(),
				hidden = elem.closest('.fzfl-nosave').length > 0,
				name = elem.attr('name'),
				subOptions = _this.filtersBlock.find('[data-select="' + name + '"]');
			if (subOptions.length) {
				subOptions.addClass('fzfl-nosave');
				if (!hidden) {
					subOptions.filter('[data-select-value*="'+value+'"]').removeClass('fzfl-nosave');
					subOptions.filter('[data-select-not][data-select-not!="'+value+'"]').removeClass('fzfl-nosave');
					subOptions.find('select').trigger('fzfl-change');
				}
			}
			if (name == 'filter') {
				var block = _this.filtersBlock.find('select[name="block"]');
				if (value in _this.filtersBlocks) {
					if (_this.filtersBlock.find('select[name="report"]').val() == 'values') block.html('');
					else block.html('<option value=""></option>');
					for (var id in _this.filtersBlocks[value]) {
						$('<option value="'+id+'">'+_this.filtersBlocks[value][id]+'</option>').appendTo(block);
					}
				}
			}
		});
		
		_this.filtersBlock.find('select, input').on('change', function() {
			_this.reportBlock.find('.fzfl-report-block').addClass('fzflHidden');
			var report = _this.filtersBlock.find('select[name="report"]').val(),
				$typ = _this.filtersBlock.find('.settings-value:not(.fzfl-nosave) select[name="type"]');
			if ($typ.length && $typ.val() == 'table') {
				_this.fzflReportTable.removeClass('fzflHidden');
				_this.initReportTable();
			} else {
				_this.reportLoader.removeClass('fzflHidden');
				$.sendFormFzfl({
					data: _this.filtersBlock.serializeAnythingFzfl(),
					appendData: {mod: 'statistics', action: 'getDiagramData', fzflNonce: window.fzflNonce},
					onSuccess: function(res) {
						if (!res.error && res.values) {
							_this.reportBlock.find('.fzfl-report-block').addClass('fzflHidden');
							_this.fzflReportDiagram.removeClass('fzflHidden');
							_this.drawDiagram(res.values);
						}
					}
				});
			}
		});
		_this.filtersBlock.find('select[name="report"]').trigger('change');
	}
	
	StatisticsPage.prototype.drawDiagram = function (values) {
		var _this = this.$obj,
			data = values.data ? values.data : [],
			layout = values.layout ? values.layout : [],
			container = document.getElementById(_this.diagramContainerId),
			config = values.config ? values.config : [];
		
		_this.diagramContainer.empty();
		layout['height'] = 600;
		Plotly.newPlot(container, data, layout, config);
	}
	
	StatisticsPage.prototype.initReportTable = function () {
		if(!$.fn.jqGrid) {
			return;
		}
		var _this = this.$obj;
		
		if (_this.reportTable) {
			_this.reportTable.trigger('reloadGrid');
			return;
		}
		
		var _this = this.$obj,
			tblId = 'fzflTable';
		
		_this.reportTable = $('#'+ tblId);
		var grid = _this.reportTable.jqGrid({
				url: FZFL_DATA.ajaxurl + '?mod=statistics&action=getTableData&pl=fzfl&reqType=ajax&fzflNonce='+window.fzflNonce,
				datatype: 'json',
				autowidth: true,
				shrinkToFit: true,
				colNames:[
					fzflCheckSettings(_this.langSettings, 'col-values'),
					fzflCheckSettings(_this.langSettings, 'col-count'),
					fzflCheckSettings(_this.langSettings, 'col-not'),
				],
				colModel:[
					{name: 'value', index: 'value', searchoptions: {sopt: ['eq']}, align: 'left', sortable:false},
					{name: 'cnt_all', index: 'cnt_all', searchoptions: {sopt: ['eq']}, align: 'center', sorttype: 'number'},
					{name: 'cnt_not', index: 'cnt_not', searchoptions: {sopt: ['eq']}, align: 'center', sorttype: 'number'}
				],
				postData: {
					//params: _this.filtersBlock.serializeAnythingFzfl(),
					params: function() {
						return _this.filtersBlock.serializeAnythingFzfl();
					}
				},
				rowNum: -1,
				sortname: 'cnt_all',
				viewrecords: true,
				sortorder: 'desc',
				jsonReader: { repeatitems : false, id: '0' },
				height: '100%',
				emptyrecords: fzflCheckSettings(_this.langSettings, 'empty-table'),
				beforeRequest: function() {
					$('#fzflTableNav_center .ui-pg-table').addClass('fuzwp-hidden');
				},
				gridComplete: function(a, b, c) {
					$('#fzflTableNav_center .ui-pg-table').removeClass('fuzwp-hidden');
				},
				loadComplete: function() {
					var tblId = $(this).attr('id');
					if (this.p.reccount === 0) {
						$(this).hide();
						$('#'+ tblId+ 'EmptyMsg').removeClass('fuzwp-hidden');
					} else {
						$(this).show();
						$('#'+ tblId+ 'EmptyMsg').addClass('fuzwp-hidden');
					}
				}
			});
			
		$(window).on('load resize', _this.reportTable, function(event) {
			_this.reportTable.jqGrid('setGridWidth', jQuery('#fzflReportTable').width());
		});
	}
	function fzflParseJSON(elem) {
		try {
			var obj = JSON.parse(elem);
		} catch(e) {
			var obj = {};
		}
		return obj;
	}
	function fzflCheckSettings(settings, key, def) {
		if (typeof def == 'undefined') var def = '';
		return (settings[key]) ? settings[key] : def;
	}
	
	app.fzflStatisticsPage = new StatisticsPage();

	$(document).ready(function () {
		app.fzflStatisticsPage.init();
	});

}(window.jQuery, window));