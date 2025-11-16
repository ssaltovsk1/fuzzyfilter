"use strict";
jQuery(document).ready(function(){
	var $fzflForm = jQuery('form#fzflSettingsForm');
	if ($fzflForm.length == 0) $fzflForm = jQuery('form#mainform');
	jQuery('#fzflMainSaveBtn').removeClass('.fzflHidden').click(function(){
		$fzflForm.submit();
		return false;
	});
	window.onbeforeunload = null;

	$fzflForm.submit(function() {
		window.onbeforeunload = null;
		jQuery(this).sendFormFzfl({
			btn: jQuery('#fzflMainSaveBtn'),
			appendData: {fzflNonce: window.fzflNonce},

			onSuccess: function(res) {
				if(res['messages'][0]) {
					jQuery.sNotify({
						'icon': 'fa fa-check',
						'content': ' <span> '+res['messages'][0]+'</span>',
						'delay' : 2500
					});
				}
			}
		});
		return false;
	});
	/*Connected options: some options need to be visible  only if in other options selected special value (e.g. if send engine SMTP - show SMTP options)*/
	var $connectOpts = jQuery('#fzflSettingsForm').find('[data-connect]');
	if($connectOpts && $connectOpts.length) {
		var $connectedTo = {};
		$connectOpts.each(function(){
			var connectToData = jQuery(this).data('connect').split(':')
			,	$connectTo = jQuery('#fzflSettingsForm').find('[name="opt_values['+ connectToData[ 0 ]+ ']"]')
			,	connected = $connectTo.data('connected');
			if(!connected) connected = {};
			if(!connected[ connectToData[1] ]) connected[ connectToData[1] ] = [];
			connected[ connectToData[1] ].push( this );
			$connectTo.data('connected', connected);
			if(!$connectTo.data('binded')) {
				$connectTo.change(function(){
					var connected = jQuery(this).data('connected')
					,	value = jQuery(this).val();
					if(connected) {
						for(var connectVal in connected) {
							if(connected[ connectVal ] && connected[ connectVal ].length) {
								var show = connectVal == value;
								for(var i = 0; i < connected[ connectVal ].length; i++) {
									show 
									? jQuery(connected[ connectVal ][ i ]).removeClass('fuzwp-hidden')
									: jQuery(connected[ connectVal ][ i ]).addClass('fuzwp-hidden');
								}
							}
						}
					}
				});
				$connectTo.data('binded', 1);
			}
			$connectedTo[ connectToData[ 0 ] ] = $connectTo;
		});
		for(var connectedName in $connectedTo) {
			$connectedTo[ connectedName ].change();
		}
	}

	jQuery('.chooseLoaderIcon').on('click', function(e){
		e.preventDefault();
		fzflChooseIconPopup();
	});
	jQuery('#fzflFormOptDetails_loader_icon').removeClass('fzflOptDetailsShell');

	jQuery('.fuzwp-panel .fuzwp-color-result').wpColorPicker({
		hide: true,
		defaultColor: false,
		width: 200,
		border: false,
		change: function(event, ui) {
			var color = ui.color.toString(),
				wrapper = jQuery(event.target).closest('.fuzwp-color-picker'),
				result = wrapper.find('.fuzwp-color-result-text');

				result.val(color);
				wrapper.find('.button').css('color', color);
				jQuery('.fuzwp-filter-loader').css({color:color});
			}
	});
	jQuery('.fuzwp-color-result-text').on('change', function() {
		var $this = jQuery(this);
		$this.closest('.fuzwp-color-picker').find('.fuzwp-color-result').wpColorPicker('color', $this.val());		
	}).trigger('change');

	function fzflChooseIconPopup() {
		var colorInput = jQuery('input[name="opt_values[loader_icon_color]"]');
		jQuery('body').on('click', '#chooseIconPopup .item-inner', function (e) {
			e.preventDefault();
			var el = jQuery(this)
			,	name = el.find('.preicon_img').attr('data-name')
			,	color = colorInput.val()
			,	countDiv = el.find('.preicon_img').attr('data-items');

			jQuery('input[name="opt_values[loader_icon]"]').val(name+'|'+countDiv);
			jQuery('.fzflIconPreview').html('');
			if (name === 'default') {
				jQuery('.fzflIconPreview').html('<div class="fuzwp-filter-loader" style="color: ' + color + ';"><i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i></div>');
			} else {
				var htmlIcon = ' <div class="fuzwp-filter-loader la-' + name + ' la-2x" style="color: ' + color + ';">';
				for (var i = 0; i < countDiv; i++) {
					htmlIcon += '<div></div>';
				}
				htmlIcon += '</div>';
				jQuery('.fzflIconPreview').html(htmlIcon);
			}
			$container.empty();
			$container.dialog('close');
		});
		var $container = jQuery('<div id="chooseIconPopup" style="display: none;" title="" /></div>').dialog({
			modal: true
			, autoOpen: false
			, width: 900
			, height: 750
			, buttons: {
				OK: function () {
					$container.empty();
					$container.dialog('close');
				}
				, Cancel: function () {
					$container.empty();
					$container.dialog('close');
				}
			},
			create:function () {
				jQuery(this).closest(".ui-dialog").addClass('fuzwp-plugin');
				if (FZFL_DATA.isWCLicense) jQuery(this).closest('.ui-dialog').find('.ui-dialog-buttonset button').addClass('button');
			}
		});

		var contentHtml = jQuery('.fzflLoaderIconTemplate').clone().removeClass('fzflHidden');
		contentHtml.find('div.preicon_img').css({'color':colorInput.val()});
		$container.append(contentHtml);

		var title = jQuery('.chooseLoaderIcon').text();
		$container.dialog("option", "title", title);
		$container.dialog('open');
		return false;
	}
	jQuery('#fzflFormOptDetails_start_indexing').show();

	jQuery('#fzflStartMetaIndexing').click(function(){
		jQuery.sendFormFzfl({
			data: {
			mod: 'meta',
			action: 'doMetaIndexing',
			},
			btn: jQuery('#fzflStartMetaIndexing'),
			appendData: {fzflNonce: window.fzflNonce, inCron: jQuery('#fzflStartIndexingCron').is(':checked') ? 1 : 0},
			onSuccess: function(res) {
				if (!res.error && res['messages'] && res['messages'].length) {
					jQuery.sNotify({
						'icon': 'fa fa-check',
						'content': ' <span> '+res['messages'][0]+'</span>',
						'delay' : 2500
					});
				}
			}
		});
		return false;
	});
	jQuery('#fzflStartOptimizing').click(function(){
		jQuery.sendFormFzfl({
			data: {
			mod: 'meta',
			action: 'doMetaOptimizing',
			},
			btn: jQuery('#fzflStartOptimizing'),
			appendData: {fzflNonce: window.fzflNonce},
			onSuccess: function(res) {
				if (!res.error && res['messages'] && res['messages'].length) {
					jQuery.sNotify({
						'icon': 'fa fa-check',
						'content': ' <span> '+res['messages'][0]+'</span>',
						'delay' : 2500
					});
				}
			}
		});
		return false;
	});
	jQuery('.fzfl-gopro-switch input').on('change', function() {
		var $this = jQuery(this),
			$parent = $this.closest('.fzfl-gopro-wrapper'),
			num = $this.is(':checked') ? 1 : 0;
		$parent.find('.fzfl-gopro-text').removeClass('active').eq(num).addClass('active');
		$parent.find('.fzfl-gopro-block-row').addClass('fzfl-gopro-hidden').eq(num).removeClass('fzfl-gopro-hidden');
	});
});
