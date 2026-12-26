function Acl_show_Image() {
	var img_src = document.getElementById("top_image").value;
	jQuery("#top_img_prev").attr('src', img_src || '');
}

function Acl_top_img_clear() {
	document.getElementById("top_image").value = "";
}

function getBgAjaxObject() {
	return (typeof frontend_ajax_object !== 'undefined' && frontend_ajax_object) ? frontend_ajax_object : {};
}

// Set Value of Drop Down
jQuery(document).ready(function () {
	var bgObj = getBgAjaxObject();

	if (bgObj.top_bg_type) {
		jQuery("#select-background").val(bgObj.top_bg_type);
	}

	getComboid();
	setTimeout(getComboid, 100);
	setTimeout(getComboid, 500);

	// Top Background Stretch
	var top_cover = bgObj.top_cover;
	if (top_cover === "yes") {
		jQuery("#bg-strech").prop("checked", true);
		jQuery("#div-on-strech").hide();
	} else {
		jQuery("#bg-strech").prop("checked", false);
		jQuery("#div-on-strech").show();
	}

	// Top Background Repeat
	if (bgObj.top_repeat) {
		jQuery("#top_bg_repeat").val(bgObj.top_repeat);
	}

	// Top Background Position
	if (bgObj.top_position) {
		jQuery("#top_bg_position").val(bgObj.top_position);
	}

	// Top Background Attachment
	if (bgObj.top_attachment) {
		jQuery("#top_bg_attachment").val(bgObj.top_attachment);
	}

	// Top SlideShow No
	if (bgObj.top_slideshow_no) {
		jQuery("#top_slideshow_no").val(bgObj.top_slideshow_no);
	}
	set_slideshow(false);

	// Top Slide Animation
	if (bgObj.top_bg_slider_animation) {
		jQuery("#top_bg_slider_animation").val(bgObj.top_bg_slider_animation);
	}

	// Save / Reset Message box Close On Mouse Hover
	var saveCloseBtn = document.getElementById('dialog-close-button1');
	if (saveCloseBtn) {
		saveCloseBtn.disabled = false;
		jQuery('#dialog-close-button1').on('mouseenter', function () {
			jQuery("#dialog-close-button1").click();
			saveCloseBtn.disabled = true;
		});
	}

	var resetCloseBtn = document.getElementById('dialog-close-button11');
	if (resetCloseBtn) {
		resetCloseBtn.disabled = false;
		jQuery('#dialog-close-button11').on('mouseenter', function () {
			jQuery("#dialog-close-button11").click();
			resetCloseBtn.disabled = true;
		});
	}
});

function OnChangeCheckbox(checkbox) {
	if (checkbox.checked) {
		jQuery("#div-on-strech").hide();
	} else {
		jQuery("#div-on-strech").show();
	}
}

function updateBgPreviews() {
	var val = jQuery("#select-background").val();
	jQuery("#preview-bg-color, #preview-bg-image, #preview-bg-slideshow").hide();
	if (val === "static-background-color") {
		jQuery("#preview-bg-color").show();
	} else if (val === "static-background-image") {
		jQuery("#preview-bg-image").show();
	} else if (val === "slider-background") {
		jQuery("#preview-bg-slideshow").show();
	}
}

function getComboid() {
	var optionvalue = jQuery("#select-background option:selected").val();
	jQuery(".no-background").hide();

	if (optionvalue === "static-background-color") {
		jQuery("#div-bakground-color").show();
		jQuery("#no-bg-save-btn").addClass("d-none").hide();
	} else if (optionvalue === "static-background-image") {
		jQuery("#div-bakground-image").show();
		jQuery("#no-bg-save-btn").addClass("d-none").hide();
	} else if (optionvalue === "slider-background") {
		jQuery("#div-bakground-Slideshow").show();
		jQuery("#no-bg-save-btn").addClass("d-none").hide();
	} else {
		jQuery("#no-bg-save-btn").removeClass("d-none").show();
	}
	updateBgPreviews();
}

function set_slideshow(animate) {
	var number = parseInt(jQuery("#top_slideshow_no").val(), 10) || 0;
	var duration = (animate === false) ? 0 : 500;
	for (var i = 1; i <= 6; i++) {
		var slideEl = jQuery("#slideshow_settings_" + i);
		if (i <= number) {
			slideEl.removeClass("d-none");
			if (duration > 0) {
				slideEl.show(duration);
			} else {
				slideEl.show();
			}
		} else {
			if (duration > 0) {
				slideEl.hide(duration, function () {
					jQuery(this).addClass("d-none");
				});
			} else {
				slideEl.addClass("d-none").hide();
			}
		}
	}
}

function initAclTopDialogTrigger(selector, attrName) {
	var dlgtrigger = document.querySelector(selector);
	if (!dlgtrigger || dlgtrigger.dataset.aclDialogBound === '1') {
		return;
	}
	dlgtrigger.dataset.aclDialogBound = '1';
	var somedialog = document.getElementById(dlgtrigger.getAttribute(attrName));
	if (!somedialog) {
		return;
	}
	var morphEl = somedialog.querySelector('.morph-shape'),
		s = Snap(morphEl.querySelector('svg')),
		path = s.select('path'),
		steps = {
			open: morphEl.getAttribute('data-morph-open1'),
			close: morphEl.getAttribute('data-morph-close1')
		},
		dlg = new DialogFx(somedialog, {
			onOpenDialog: function () {
				path.stop().animate({ 'path': steps.open }, 300, mina.easeout);
			},
			onCloseDialog: function () {
				path.stop().animate({ 'path': steps.close }, 200, mina.easeout);
			}
		});
	dlgtrigger.addEventListener('click', dlg.toggle.bind(dlg));
}

function Custom_login_top(Action, id) {
	var bgObj = getBgAjaxObject();

	if (Action === "topbgSave") {
		initAclTopDialogTrigger('[data-dialog1]', 'data-dialog1');

		var select_bg_value = jQuery("#select-background option:selected").val();
		var top_background_color = jQuery("#top-background-color").val();
		var top_bg_image = jQuery("#top_image").val();
		var top_cover = jQuery('#bg-strech').is(":checked") ? "yes" : "no";
		var top_bg_repeat = jQuery("#top_bg_repeat option:selected").val();
		var top_bg_position = jQuery("#top_bg_position option:selected").val();
		var top_bg_attachment = jQuery("#top_bg_attachment option:selected").val();
		var top_slideshow_no = jQuery("#top_slideshow_no option:selected").val();
		var top_bg_slider_animation = jQuery("#top_bg_slider_animation option:selected").val();

		var number = parseInt(jQuery("#top_slideshow_no").val(), 10) || 0;
		var a = [];
		var b = [];
		for (var i = 1; i <= 6; i++) {
			if (i <= number) {
				var imgEl = document.getElementById("simages-" + i);
				a[i] = imgEl ? imgEl.src : '';
				b[i] = jQuery("#image_label-" + i).val() || "";
			} else {
				a[i] = '';
				b[i] = "";
			}
		}

		jQuery.ajax({
			dataType: 'html',
			type: 'POST',
			url: location.href,
			cache: false,
			data: {
				nonce_ajax: WEBLIZARADMINNONCE.adminsecurity,
				Action: Action,
				select_bg_value: select_bg_value,
				top_background_color: top_background_color,
				top_bg_image: top_bg_image,
				top_cover: top_cover,
				top_bg_repeat: top_bg_repeat,
				top_bg_position: top_bg_position,
				top_bg_attachment: top_bg_attachment,
				top_slideshow_no: top_slideshow_no,
				top_bg_slider_animation: top_bg_slider_animation,
				Slidshow_image_1: a[1],
				Slidshow_image_2: a[2],
				Slidshow_image_3: a[3],
				Slidshow_image_4: a[4],
				Slidshow_image_5: a[5],
				Slidshow_image_6: a[6],
				image_label_1: b[1],
				image_label_2: b[2],
				image_label_3: b[3],
				image_label_4: b[4],
				image_label_5: b[5],
				image_label_6: b[6]
			},
			success: function (data) {
				if (data && data.indexOf('Not authorized') !== -1) {
					return;
				}
				var saveCloseBtn = document.getElementById('dialog-close-button1');
				if (saveCloseBtn) {
					saveCloseBtn.disabled = false;
				}
				jQuery(".dialog-button1").click();
				setTimeout(function () {
					jQuery("#dialog-close-button1").click();
				}, 1000);
			}
		});
	}

	if (Action === "topbgReset") {
		initAclTopDialogTrigger('[data-dialog11]', 'data-dialog11');

		jQuery.ajax({
			dataType: 'html',
			type: 'POST',
			url: location.href,
			cache: false,
			data: {
				nonce_ajax: WEBLIZARADMINNONCE.adminsecurity,
				Action: Action
			},
			success: function (data) {
				if (data && data.indexOf('Not authorized') !== -1) {
					return;
				}

				jQuery("#select-background").val('static-background-image');
				getComboid();

				jQuery("#bg-strech").prop("checked", true);
				jQuery("#div-on-strech").hide();

				jQuery("#top_bg_repeat").val('repeat');
				jQuery("#top_bg_position").val('left top');
				jQuery("#top_bg_attachment").val('fixed');
				jQuery("#top_slideshow_no").val('6');
				jQuery("#top_bg_slider_animation").val('slider-style1');

				var defaultTopImage = bgObj.default_top_image || '';
				var defaultSlideImage = bgObj.default_slideshow_image || '';

				document.getElementById("top_image").value = defaultTopImage;
				jQuery("#top-background-color").wpColorPicker("color", "#f9fad2");

				for (var i = 1; i <= 6; i++) {
					jQuery("#simages-" + i).attr('src', defaultSlideImage);
				}
				set_slideshow(false);

				var resetCloseBtn = document.getElementById('dialog-close-button11');
				if (resetCloseBtn) {
					resetCloseBtn.disabled = false;
				}
				jQuery(".dialog-button11").click();
				setTimeout(function () {
					jQuery("#dialog-close-button11").click();
				}, 1000);
			}
		});
	}
}
