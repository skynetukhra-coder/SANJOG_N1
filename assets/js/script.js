var myIndex = 0;
$(document).ready(function() {
	var ww = document.body.clientWidth;
	$(".navi li a").each(function() {
		if ($(this).next().length > 0) {
			//$(this).addClass("parent");
		};
	})
	
	$(".toggleMenu").click(function(e) {
		e.preventDefault();
		$(this).toggleClass("active");
		//$(".navi").toggle(5000);
		$(".navi").slideToggle(500);
	});
	adjustMenu();
})


$(window).bind('resize orientationchange', function() {
	ww = document.body.clientWidth;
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
			// must be attached to anchor element to prevent bubbling
			e.preventDefault();
			$(this).parent("li").toggleClass("hover");
		});
	} 
	else if (ww >= 1023) {
		$(".toggleMenu").css("display", "none");
		$(".navi").show();
		$(".navi li").removeClass("hover");
		$(".navi li a").unbind('click');
		$(".navi li").unbind('mouseenter mouseleave');
		$(".navi li").bind('mouseenter', function() {
		 	// must be attached to li so that mouseleave is not triggered when hover over submenu
		 	$(this).addClass('hover');
		});
		$(".navi li").bind('mouseleave', function() {
		 	// must be attached to li so that mouseleave is not triggered when hover over submenu
		 	$(this).removeClass('hover');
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
var timeoutHandle,timeoutHandle2;
function setTimer(minutes,sec,reset_tick){
	var mins = minutes;
	var seconds = (sec == undefined) ? 60 : sec;
	
    function tick() {
        var counter = document.getElementById("timer");
        var current_minutes = mins-1
        seconds--;
       $('#timer').text(current_minutes.toString() + ":" + (seconds < 10 ? "0" : "") + String(seconds));
        if( seconds > 0 ) {
            timeoutHandle=setTimeout(tick, 1000);
        } else {
            if(mins > 1){
               // countdown(mins-1);   never reach �00? issue solved:Contributed by Victor Streithorst
              timeoutHandle2 =  setTimeout(function () { setTimer(mins - 1); }, 1000);
            }
        }
    }
	if(reset_tick != undefined){
		clearTimeout(timeoutHandle);	
		clearTimeout(timeoutHandle2);
		tick();
	}else{
   	 	tick();
	}
}
function resendOTP(){
	$.get(BASEPATH+'ajax/resend_otp','',function(res){
		var res_obj = $.parseJSON(res);
		if(res_obj.success){
			var r_min = res_obj.mint;
			var r_sec = res_obj.sec;
			$('#timer').attr('data-minute',r_min);
			$('#timer').attr('data-seconds',r_sec);
			setTimer(r_min,r_sec,true);
			$('.err').remove();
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
		var res = $.parseJSON(data);
		var image = BASEPATH+res.image;
		$('#capId').attr('src',image);
	});
 }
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