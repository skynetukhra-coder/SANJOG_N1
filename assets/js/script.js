var myIndex = 0;
$(document).ready(function() {
	var $navLinks = $(".navi li a");
	$navLinks.each(function() {
		var $sub = $(this).siblings("ul");
		if ($sub.length > 0) {
			$(this).attr("aria-haspopup", "true").attr("aria-expanded", "false");
		}
	});

	$(".toggleMenu").attr("aria-expanded", "false").click(function(e) {
		e.preventDefault();
		var isOpen = !$(this).hasClass("active");
		$(this).toggleClass("active", isOpen).attr("aria-expanded", isOpen ? "true" : "false");
		$(".navi").stop(true, true).slideToggle(250).toggleClass("active", isOpen);
	});

	// Keyboard accessibility for .navi (GIGW 3.0 / WCAG 2.1 AA)
	$(".navi").on("focusin", "li", function() {
		$(this).children("a[aria-haspopup='true']").attr("aria-expanded", "true");
	}).on("focusout", "li", function() {
		var liEl = this;
		setTimeout(function() {
			if (!liEl.contains(document.activeElement)) {
				$(liEl).removeClass("hover").children("a[aria-haspopup='true']").attr("aria-expanded", "false");
			}
		}, 10);
	}).on("keydown", "a", function(e) {
		var $link = $(this);
		var $li = $link.parent("li");
		var isTopLevel = $li.parent().hasClass("navi");
		var $siblings = $li.parent().children("li");
		var idx = $siblings.index($li);

		if (e.key === "Escape") {
			$(".navi li").removeClass("hover");
			$(".navi a[aria-haspopup='true']").attr("aria-expanded", "false");
			var $topAnchor = $link.closest(".navi > li").children("a").first();
			if ($topAnchor.length) $topAnchor.focus();
			return;
		}
		if (isTopLevel && (e.key === "ArrowRight" || e.key === "ArrowLeft")) {
			e.preventDefault();
			var nextIdx = e.key === "ArrowRight" ? (idx + 1) % $siblings.length : (idx - 1 + $siblings.length) % $siblings.length;
			$siblings.eq(nextIdx).children("a").first().focus();
		} else if (isTopLevel && (e.key === "ArrowDown" || (e.key === " " && $link.attr("href") === "javascript:void(0)"))) {
			var $firstChild = $li.children("ul").children("li").first().children("a").first();
			if ($firstChild.length) {
				e.preventDefault();
				$li.addClass("hover");
				$link.attr("aria-expanded", "true");
				$firstChild.focus();
			}
		} else if (!isTopLevel && e.key === "ArrowDown") {
			e.preventDefault();
			$siblings.eq((idx + 1) % $siblings.length).children("a").first().focus();
		} else if (!isTopLevel && e.key === "ArrowUp") {
			e.preventDefault();
			if (idx === 0) {
				var $parentAnchor = $li.parent().siblings("a").first();
				if ($parentAnchor.length) $parentAnchor.focus();
			} else {
				$siblings.eq(idx - 1).children("a").first().focus();
			}
		} else if (!isTopLevel && e.key === "ArrowRight") {
			var $subFirst = $li.children("ul").children("li").first().children("a").first();
			if ($subFirst.length) {
				e.preventDefault();
				$li.addClass("hover");
				$link.attr("aria-expanded", "true");
				$subFirst.focus();
			}
		} else if (!isTopLevel && e.key === "ArrowLeft") {
			var $parentLi = $li.parent().closest("li");
			if ($parentLi.length) {
				e.preventDefault();
				$parentLi.removeClass("hover").children("a").first().attr("aria-expanded", "false").focus();
			}
		}
	});

	adjustMenu();
})

$(window).bind('resize orientationchange', function() {
	adjustMenu();
});

var adjustMenu = function() {
	var ww = document.body.clientWidth;
	if (ww < 1023) {
		$(".toggleMenu").css("display", "inline-block");
		if (!$(".toggleMenu").hasClass("active")) {
			$(".navi").hide();
		} else {
			$(".navi").show();
		}
		$(".navi li").unbind('mouseenter mouseleave');
		$(".navi li a.parent").unbind('click').bind('click', function(e) {
			e.preventDefault();
			var $li = $(this).parent("li");
			$li.toggleClass("hover active-open");
			$(this).attr("aria-expanded", $li.hasClass("hover") ? "true" : "false");
		});
	}
	else if (ww >= 1023) {
		$(".toggleMenu").css("display", "none");
		$(".navi").show();
		$(".navi li").removeClass("hover active-open");
		$(".navi li a").unbind('click');
		$(".navi li").unbind('mouseenter mouseleave');
		$(".navi li").bind('mouseenter', function() {
			$(this).addClass('hover').children("a[aria-haspopup='true']").attr("aria-expanded", "true");
		});
		$(".navi li").bind('mouseleave', function() {
			$(this).removeClass('hover').children("a[aria-haspopup='true']").attr("aria-expanded", "false");
		});
	}
}

/* Quantity jquery */
/*
jQuery(document).ready(function(){
								
    // This button will increment the value
    $('.qtyplus').click(function(e){
        // Stop acting like a button
        e.preventDefault();
        // Get the field name
        fieldName = $(this).attr('field');
        // Get its current value
        var currentVal = parseInt($('input[name='+fieldName+']').val());
        // If is not undefined
        if (!isNaN(currentVal)) {
            // Increment
            $('input[name='+fieldName+']').val(currentVal + 1);
        } else {
            // Otherwise put a 0 there
            $('input[name='+fieldName+']').val(0);
        }
    });
    // This button will decrement the value till 0
    $(".qtyminus").click(function(e) {
        // Stop acting like a button
        e.preventDefault();
        // Get the field name
        fieldName = $(this).attr('field');
        // Get its current value
        var currentVal = parseInt($('input[name='+fieldName+']').val());
        // If it isn't undefined or its greater than 0
        if (!isNaN(currentVal) && currentVal > 0) {
            // Decrement one
            $('input[name='+fieldName+']').val(currentVal - 1);
        } else {
            // Otherwise put a 0 there
            $('input[name='+fieldName+']').val(0);
        }
    });
});*/

jQuery(document).ready(function(){
	var header_height =  $('header').height();
	var footer_height =  $('footer').height();
	var window_height =  $(window).height();
	var document_height =  $(document).height();
	var bodysec = document_height - (header_height + footer_height);
	//console.log(header_height,footer_height,window_height,document_height);
   // $('.bodysec').css('min-height',bodysec+'px');
   var carausal = document.getElementsByClassName('banner');
   if(carausal.length > 0 && $('.home-banner-wrapper').length === 0){
  	 carousel();
   }
   $('.parent').click(function(){
		console.log($(this).text());
		$(this).parent().children('.sub').toggle();
	});
   setTimeout(hideMsg, 10000);
   var minute = $('#timer').attr('data-minute');
   var sec = $('#timer').attr('data-seconds');
   var timer = document.getElementById('timer');
   if(timer){
   	setTimer(minute,sec); // 5 minutes
	$('#resend_otp').click(function(){resendOTP();});
   }
});
$( function() {
    $( "#date_from" ).datepicker({
		changeMonth: true,
      	changeYear: true,
		yearRange: "-20:+1",
		dateFormat: 'dd-mm-yy'
	});
	$( "#date_to" ).datepicker({
		changeMonth: true,
      	changeYear: true,
		yearRange: "-20:+1",
		dateFormat: 'dd-mm-yy'
	});
	$( "#datepicker" ).datepicker({
		changeMonth: true,
      	changeYear: true,
		yearRange: "-120:+1",
		dateFormat: 'dd-mm-yy'
	});
	$( ".datepicker" ).datepicker({
		changeMonth: true,
      	changeYear: true,
		yearRange: "-120:+1",
		dateFormat: 'dd-mm-yy'
	});
	$( ".datepicker_slash" ).datepicker({
		changeMonth: true,
      	changeYear: true,
		yearRange: "-120:+1",
		dateFormat: 'dd/mm/yy'
	});
	$('.show_more').click(function(){
		$(this).hide();
		$('.show_less').show();
		$('.hide_res').css('display','block');
	 });
	$('.show_less').click(function(){
		$(this).hide();
		$('.show_more').show();
		$('.hide_res').css('display','none');
	 });
  });
function hideMsg(){
	$('.success').remove();
	
}
var timeoutHandle = null;
var timeoutHandle2 = null;
function setTimer(minutes, sec, reset_tick) {
	if (timeoutHandle) clearTimeout(timeoutHandle);
	if (timeoutHandle2) clearTimeout(timeoutHandle2);

	var minsNum = parseInt(minutes, 10);
	if (isNaN(minsNum) || minsNum < 0) minsNum = 0;

	var totalSeconds;
	if (sec !== undefined && sec !== null && sec !== '') {
		var secNum = parseInt(sec, 10);
		if (isNaN(secNum) || secNum < 0) secNum = 0;
		totalSeconds = (minsNum > 0 && secNum === 60) ? (minsNum * 60) : (minsNum * 60 + secNum);
	} else {
		totalSeconds = minsNum * 60;
	}

	function renderAndTick() {
		var m = Math.floor(totalSeconds / 60);
		var s = totalSeconds % 60;
		var formatted = (m < 10 ? "0" : "") + String(m) + ":" + (s < 10 ? "0" : "") + String(s);
		$('#timer').text(formatted);

		if (totalSeconds > 0) {
			totalSeconds--;
			timeoutHandle = setTimeout(renderAndTick, 1000);
		} else {
			$('#timer').text('00:00');
			$('#resend_otp').prop('disabled', false).removeClass('disabled');
		}
	}
	renderAndTick();
}
/*
               // countdown(mins-1);   never reach �00? issue solved:Contributed by Victor Streithorst
*/
function resendOTP() {
	$.get(BASEPATH + 'ajax/resend_otp', '', function(res) {
		var res_obj = null;
		try {
			res_obj = (typeof res === 'string') ? JSON.parse(res) : res;
		} catch (err) {
			res_obj = null;
		}
		if (res_obj && res_obj.success) {
			var r_min = res_obj.mint;
			var r_sec = res_obj.sec;
			$('#timer').attr('data-minute', r_min).attr('data-seconds', r_sec);
			setTimer(r_min, r_sec, true);
			$('.err').remove();
		} else {
			var $errHost = $('#timer').parent();
			if ($errHost.length && !$errHost.find('.err-otp-live').length) {
				$errHost.append('<span class="err err-otp-live" role="alert" style="display:block;color:#b91c1c;margin-top:4px;">Unable to resend OTP right now. Please try again.</span>');
			}
		}
	}).fail(function() {
		var $errHost = $('#timer').parent();
		if ($errHost.length && !$errHost.find('.err-otp-live').length) {
			$errHost.append('<span class="err err-otp-live" role="alert" style="display:block;color:#b91c1c;margin-top:4px;">Network error while resending OTP.</span>');
		}
	});
}
function change_site_lang(lang){
	$.get(BASEPATH+'LanguageSwitcher/switchLang/'+lang,'',function(res){
		location.reload();
	});	
}
function carousel() {
	if ($('.home-banner-wrapper').length > 0 && typeof showBannerSlide === 'function') {
		return;
	}
	var x = $('.banner img');
	if (!x.length) return;
	myIndex++;
	if (myIndex > x.length) { myIndex = 1; }
	x.stop(true, true).fadeOut(600);
	x.eq(myIndex - 1).stop(true, true).fadeIn(800);
	setTimeout(carousel, 4500);
}
function increseFont(){
	$('body').css('font-size','17px');
	$('.navi a').css('font-size','14px');
	$.get(BASEPATH + 'ajax/increase_font');
}
var increaseFont = increseFont;

function defaultFont(){
	$('body').css('font-size','15px');
	$('.navi a').css('font-size','12px');
	$.get(BASEPATH + 'ajax/default_font');
}

function decreseFont(){
	$('body').css('font-size','12px');
	$('.navi a').css('font-size','11px');
	$.get(BASEPATH + 'ajax/decrese_font');
}
var decreaseFont = decreseFont;

function linkTOPage(page_url){
	if(page_url != undefined && page_url != '#'){
		// 
		location.href = page_url;
	}
	console.log(page_url);
}
function selectTheam(theam){
	$.get(BASEPATH + 'ajax/change_theam/'+theam,function(){
		window.location.reload();
	});
}
var selectTheme = selectTheam;

 $(document).on("click","#tree ul.nav li.parent > a.tree-parent", function(){          
        $(this).find('i:first').toggleClass("fa-caret-right");  
		$(this).find('i:first').toggleClass("fa-caret-down");    
    }); 
 $(window).scroll(function(){
	if ($(this).scrollTop() > 100) {
		$('#myBtn').fadeIn();
	} else {
		$('#myBtn').fadeOut();
	}
});

function topFunction() {
	$("html, body").animate({ scrollTop: 0 }, 600);
    return false;
}
function reload_captcha(){
 	$.get(BASEPATH+'ajax/regenerate_captcha',function(data){
		var res = (typeof data === 'string') ? JSON.parse(data) : data;
		if (res && res.image) {
			var image = BASEPATH+res.image;
			$('#capId').attr('src',image);
		}
	});
 }
window.togglePasswordVisibility = function(inputId, iconOrBtn) {
	var input = document.getElementById(inputId);
	if (!input) return;
	var icon = null;
	if (typeof iconOrBtn === 'string') {
		icon = document.getElementById(iconOrBtn);
	} else if (iconOrBtn && iconOrBtn.nodeType === 1) {
		icon = (iconOrBtn.tagName === 'I') ? iconOrBtn : iconOrBtn.querySelector('i');
	}
	var show = (input.type === 'password');
	input.type = show ? 'text' : 'password';
	if (icon) {
		icon.classList.remove(show ? 'fa-eye' : 'fa-eye-slash');
		icon.classList.add(show ? 'fa-eye-slash' : 'fa-eye');
	}
};

window.sanjogConfirm = function(message, onConfirm) {
	var modal = document.getElementById('sanjogConfirmModal');
	if (modal && typeof jQuery !== 'undefined' && typeof jQuery.fn.modal === 'function') {
		jQuery('#sanjogConfirmMessage').text(message);
		jQuery('#sanjogConfirmOkBtn').off('click.sanjog').on('click.sanjog', function() {
			jQuery(modal).modal('hide');
			if (typeof onConfirm === 'function') onConfirm();
		});
		jQuery(modal).modal('show');
		return;
	}
	if (window.confirm(message) && typeof onConfirm === 'function') {
		onConfirm();
	}
};

window.sanjogNotify = function(message, variant) {
	var box = document.getElementById('sanjogLiveToast');
	if (!box) {
		box = document.createElement('div');
		box.id = 'sanjogLiveToast';
		box.setAttribute('role', 'status');
		box.setAttribute('aria-live', 'polite');
		box.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:10050;max-width:360px;padding:12px 16px;border-radius:8px;box-shadow:0 12px 30px rgba(15,23,42,0.2);font-weight:600;font-size:13.5px;display:none;';
		document.body.appendChild(box);
	}
	var styles = {
		success: 'background:#ecfdf5;color:#065f46;border:1px solid #6ee7b7;',
		warning: 'background:#fffbeb;color:#92400e;border:1px solid #fcd34d;',
		danger: 'background:#fef2f2;color:#991b1b;border:1px solid #fca5a5;'
	};
	box.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:10050;max-width:360px;padding:12px 16px;border-radius:8px;box-shadow:0 12px 30px rgba(15,23,42,0.2);font-weight:600;font-size:13.5px;' + (styles[variant] || styles.danger);
	box.textContent = message;
	box.style.display = 'block';
	clearTimeout(window._sanjogToastTimer);
	window._sanjogToastTimer = setTimeout(function() { box.style.display = 'none'; }, 5000);
};
 function toggleIcon(e) {
    $(e.target)
        .prev('.panel-heading')
        .find(".more-less")
        .toggleClass('glyphicon-plus glyphicon-minus');
}
$('.panel-group').on('hidden.bs.collapse', toggleIcon);
$('.panel-group').on('shown.bs.collapse', toggleIcon);

(function initSanjogNotifications() {
	if (typeof jQuery === 'undefined') return;
	jQuery(function($) {
		var $bell = $('#notificationBellBtn');
		var $badge = $('#notificationBadge');
		var $box = $('#notificationPopoverBox');
		var $list = $('#notificationPopoverList');
		var $hdrCount = $('#notificationHeaderCount');
		if (!$bell.length || !$box.length) return;

		function renderItems(payload) {
			var unread = parseInt(payload && payload.unread_count ? payload.unread_count : 0, 10) || 0;
			var items = (payload && Array.isArray(payload.items)) ? payload.items : [];
			if (unread > 0) {
				$badge.text(unread > 99 ? '99+' : unread).show();
				$hdrCount.text(unread + ' Unread');
			} else {
				$badge.hide();
				$hdrCount.text(items.length ? items.length + ' Recent' : 'Recent');
			}
			$list.empty();
			if (!items.length) {
				$list.append('<div style="padding:14px; text-align:center; color:#64748B;">No new notifications.</div>');
				return;
			}
			items.forEach(function(item) {
				var $row = $('<a class="notification-item" style="display:block; padding:10px 12px; border-bottom:1px solid #f1f5f9; text-decoration:none; color:#0f172a;"></a>');
				$row.attr('href', item.link || '#');
				if (item.is_unread) {
					$row.css('background', '#f8fafc');
				}
				var $title = $('<div style="font-weight:600; font-size:12.5px; color:#1e293b;"></div>');
				$title.append($('<i>').addClass('fa ' + (item.icon || 'fa-bell-o')).css('margin-right', '6px'));
				$title.append(document.createTextNode($('<textarea/>').html(item.title || '').text()));
				var $summary = $('<div style="font-size:12px; color:#475569; margin-top:2px;"></div>');
				$summary.text($('<textarea/>').html(item.summary || '').text());
				var $time = $('<div style="font-size:11px; color:#94a3b8; margin-top:3px;"></div>').text(item.time || '');
				$row.append($title, $summary, $time);
				$row.on('click', function() {
					if (item.type === 'message' && typeof item.id === 'string' && item.id.indexOf('msg_') === 0) {
						var msgId = parseInt(item.id.slice(4), 10);
						if (msgId > 0) {
							var postData = { msg_id: msgId };
							if (window.SANJOG_CSRF_NAME) {
								postData[window.SANJOG_CSRF_NAME] = (window.sanjogGetCookie && window.SANJOG_CSRF_COOKIE)
									? (window.sanjogGetCookie(window.SANJOG_CSRF_COOKIE) || window.SANJOG_CSRF_HASH || '')
									: (window.SANJOG_CSRF_HASH || '');
							}
							$.post(BASEPATH + 'ajax/mark_notification_read', postData);
						}
					}
				});
				$list.append($row);
			});
		}

		function loadNotifications() {
			$.getJSON(BASEPATH + 'ajax/get_notifications', function(res) {
				if (res && res.success && res.data) {
					renderItems(res.data);
				}
			});
		}

		loadNotifications();

		$bell.on('click', function(e) {
			e.stopPropagation();
			var isOpen = $box.is(':visible');
			if (isOpen) {
				$box.hide();
				$bell.attr('aria-expanded', 'false');
			} else {
				$box.show();
				$bell.attr('aria-expanded', 'true');
				loadNotifications();
			}
		});

		$(document).on('click', function(e) {
			if (!$(e.target).closest('#notificationDropdownWrapper').length && $box.is(':visible')) {
				$box.hide();
				$bell.attr('aria-expanded', 'false');
			}
		});
	});
})();