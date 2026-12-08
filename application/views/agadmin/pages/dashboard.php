<link href="<?php echo SITE_BASE_URL ?>assets/admin/vendors/fullcalendar/fullcalendar.css" rel="stylesheet" media="screen">
<div class="row-fluid" style="margin-bottom: 20px;">
	<div class="alert alert-info" style="background:#EFF6FF; border:1px solid #BFDBFE; color:#1E3A8A; border-radius:8px; padding:16px 20px; margin-bottom:0; box-shadow:0 2px 6px rgba(30,58,138,0.06);">
		<div style="display:flex; align-items:flex-start; gap:12px;">
			<i class="fa fa-info-circle fa-lg" style="color:#2563EB; margin-top:3px;"></i>
			<div style="flex:1;">
				<strong style="color:#1E3A8A; font-size:14px;">Official Portal Administration Notice:</strong>
				<ul style="margin:6px 0 0 18px; padding:0; color:#334155; font-size:13px; line-height:1.6;">
					<li>Sub-sites of all three field offices under CAG's Website are live now. Content / All Circulars / Office Orders / Tender Notices / What's New etc. should be uploaded to sub-sites for Public View.</li>
					<li>For Pr. AG (A&amp;E) Office, mail the content to I.T Support Cell for uploading to sub-site as per Office Order dated 19-11-2020.</li>
					<li>All Circulars / Office Orders etc. for internal logins (Employee Login, etc.) are to be uploaded as per existing procedure.</li>
				</ul>
			</div>
		</div>
	</div>
</div>
<div class="row-fluid">
	<div class="span8">
		<div class="row-fluid" style="margin-bottom: 15px;">
			<div class="span4">
				<div class="kpi-card" style="margin-bottom:12px; background:#fff; border:1px solid #e2e8f0; border-radius:8px; padding:16px; box-shadow:0 2px 6px rgba(0,0,0,0.04); display:flex; align-items:center; gap:14px;">
					<div style="width:48px; height:48px; border-radius:8px; background:#E0E7FF; color:#1E3A8A; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
						<i class="fa fa-users"></i>
					</div>
					<div>
						<div style="font-size:22px; font-weight:700; color:#0A2540; line-height:1.2;"><?php echo is_numeric($total_visitors) ? number_format($total_visitors) : $total_visitors; ?></div>
						<div style="font-size:12px; color:#64748B; font-weight:600; margin-top:2px;">Total Visitors</div>
					</div>
				</div>
			</div>
			<div class="span4">
				<div class="kpi-card" style="margin-bottom:12px; background:#fff; border:1px solid #e2e8f0; border-radius:8px; padding:16px; box-shadow:0 2px 6px rgba(0,0,0,0.04); display:flex; align-items:center; gap:14px;">
					<div style="width:48px; height:48px; border-radius:8px; background:#FFEDD5; color:#EA580C; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
						<i class="fa fa-calendar-check-o"></i>
					</div>
					<div>
						<div style="font-size:22px; font-weight:700; color:#0A2540; line-height:1.2;"><?php echo is_numeric($visitors_current_month) ? number_format($visitors_current_month) : $visitors_current_month; ?></div>
						<div style="font-size:12px; color:#64748B; font-weight:600; margin-top:2px;">This Month</div>
					</div>
				</div>
			</div>
			<div class="span4">
				<div class="kpi-card" style="margin-bottom:12px; background:#fff; border:1px solid #e2e8f0; border-radius:8px; padding:16px; box-shadow:0 2px 6px rgba(0,0,0,0.04); display:flex; align-items:center; gap:14px;">
					<div style="width:48px; height:48px; border-radius:8px; background:#D1FAE5; color:#059669; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
						<i class="fa fa-line-chart"></i>
					</div>
					<div>
						<div style="font-size:22px; font-weight:700; color:#0A2540; line-height:1.2;"><?php echo is_numeric($visitors_last_7_day) ? number_format($visitors_last_7_day) : $visitors_last_7_day; ?></div>
						<div style="font-size:12px; color:#64748B; font-weight:600; margin-top:2px;">Last 7 Days</div>
					</div>
				</div>
			</div>
		</div>

		<!-- 6-Month Portal Visitor Trend Visualizer -->
		<div class="row-fluid" style="margin-bottom: 20px;">
			<div class="block" style="border:1px solid #E2E8F0; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.04); background:#fff; overflow:hidden;">
				<div class="navbar navbar-inner block-header" style="background:#0A2540; color:#fff; border-bottom:1px solid #081B30; padding:10px 16px;">
					<div class="muted pull-left" style="color:#F8FAFC !important; font-weight:700; font-size:14px;">
						<i class="fa fa-bar-chart"></i> Portal Traffic &amp; Citizen Influx Trends (Last 6 Months)
					</div>
					<div class="pull-right">
						<span class="badge badge-success" style="background:#059669; font-weight:normal;">Live Aggregation</span>
					</div>
				</div>
				<div class="block-content collapse in" style="padding:20px;">
					<?php if(!empty($visitor_trend)): 
						$max_visits = 1;
						foreach($visitor_trend as $vt) {
							if((int)$vt['visit_count'] > $max_visits) $max_visits = (int)$vt['visit_count'];
						}
					?>
					<div class="visitor-trend-chart-wrapper">
						<div style="display:flex; align-items:flex-end; justify-content:space-around; height:180px; padding:10px 0; border-bottom:2px solid #E2E8F0;">
							<?php foreach($visitor_trend as $vt): 
								$v_count = (int)$vt['visit_count'];
								$bar_height = max(15, round(($v_count / $max_visits) * 140));
							?>
							<div class="trend-bar-col" style="display:flex; flex-direction:column; align-items:center; flex:1; max-width:80px;">
								<span style="font-size:11px; font-weight:700; color:#0A2540; margin-bottom:6px;"><?php echo number_format($v_count); ?></span>
								<div class="trend-bar" style="width:36px; height:<?php echo $bar_height; ?>px; background:linear-gradient(180deg, #2563EB 0%, #0A2540 100%); border-radius:4px 4px 0 0; transition:height 0.4s ease; box-shadow:0 2px 4px rgba(10,37,64,0.15);" title="<?php echo htmlspecialchars($vt['month_label']) . ': ' . number_format($v_count) . ' visits'; ?>"></div>
								<span style="font-size:11px; color:#64748B; font-weight:600; margin-top:8px;"><?php echo htmlspecialchars($vt['month_label']); ?></span>
							</div>
							<?php endforeach; ?>
						</div>
						<div style="display:flex; justify-content:space-between; align-items:center; margin-top:12px; font-size:12px; color:#64748B;">
							<span><i class="fa fa-info-circle"></i> Metrics tracked via O/o PAG (A&amp;E) West Bengal Visitor Counter Engine</span>
							<span>Peak: <strong><?php echo number_format($max_visits); ?> hits</strong></span>
						</div>
					</div>
					<?php else: ?>
						<p class="text-muted" style="margin:0; text-align:center;">Traffic metrics aggregating...</p>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<?php
		if($admin_type == 'superadmin'){?>
		<div class="row-fluid">
			<div class="block">
				<div class="navbar navbar-inner block-header">
					<div class="muted pull-left">Members Activity</div>
				</div>
				<div class="block-content collapse in">
					<div class="span12 table-responsive">
						<table class="table">
							<thead>
								<tr>
									<th>#</th>
									<th>Name</th>
									<th>Wing</th>
									<th>Last Login</th>
									<th>Login IP</th>
								</tr>
							</thead>
							<tbody>
								<?php 
						$sl = 1;
						foreach($all_members_activity as $row){
							echo '
								<tr>
									<td>'.$sl++.'</td>
									<td>'.html_escape($row['name']).'</td>
									<td>'.html_escape(ucfirst((string)$row['wing'])).'</td>
									<td>'.($row['login_time'] != '0000-00-00 00:00:00' ? html_escape($row['login_time']) : '') .'</td>
									<td>'.html_escape($row['login_ip']).'</td>
								</tr>
							';
						}
					  ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		<?php
		}?>
		<div class="row-fluid">
			<div class="block">
				<div class="navbar navbar-inner block-header">
					<div class="muted pull-left">Latest Feedback</div>
				</div>
				<div class="block-content collapse in">
					<div class="span12 table-responsive">
						<table class="table">
							<thead>
								<tr>
									<th>#</th>
									<th>Name</th>
									<th>Comments</th>
									<th>Date</th>
								</tr>
							</thead>
							<tbody>
								<?php 
						$sl = 1;
						foreach($latest_feedback as $row){
							echo '
								<tr>
									<td>'.$sl++.'</td>
									<td>'.html_escape($row['name']).'</td>
									<td>'.html_escape($row['details']).'</td>
									<td>'.html_escape(get_date($row['feed_date'])).'</td>
								</tr>
							';
						}
					  ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="span4">
		<div class="row-fluid">
			<!-- block -->
			<div class="block">
				<div class="navbar navbar-inner block-header">
					<div class="muted pull-left">My Activity</div>
				</div>
				<div style="padding:10px;">
					<strong>Last Login : <?php echo html_escape($my_activity['login_time']) ?></strong><br />
					<strong>Login IP : <?php echo html_escape($my_activity['login_ip']) ?></strong>
				</div>
			</div>
		</div>	
		<div class="row-fluid">
			<div class="block">
				<div class="navbar navbar-inner block-header">
					<div class="muted pull-left">Digital Clock</div>
				</div>
				<div class="clock-area">
					<div id="siteClockArea"></div>
					<div id="siteDateArea"></div>
				</div>
			</div>
		</div>	
		<div class="row-fluid">
			<div class="block">
				<div class="navbar navbar-inner block-header">
					<div class="muted pull-left">Calendar</div>
				</div>
				<div class="clendar-area">
					<div id="calendar"></div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal -->
<div id="myModal" class="modal fade" tabindex="-1" role="dialog" style="width: 35%; height: 50%;">
	<div class="modal-dialog" >
		<div class="modal-content" style="width: 100%;">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">x</span>
				</button>
				<h5 class="modal-title" id="UpdateModal">NOTICE</h5>
			</div>
			<div class="modal-body">
				<div class="control-form" id="updmiss">
						<div >
							<div class="form-group">
								<table class="table table-striped table-bordered table-hover">
									<thead>
										<tr>
											<th>Attention !!!</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td><p>1. All web-admin users are requested not to upload data <b>between 2.00 p.m. & 2.10 p.m. </b></p>
												<p>2. While uploading pdf, it is resquested to upload the pdf once and use link wherever necessary </p>
												<p>3. Wing-wise contact details should be checked at interval and modification required on webpage may be intimated to I. T. Support Cell </p>
												<p>4. Wing-wise EPABX list must be updated as and when there is a change. </p>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
    $(window).load(function()
    {
    $('#myModal').modal('show');});

    $(window).load(function()
    {
    setTimeout(function(){
    $('#myModal').modal('hide')
    }, 30000);});
</script>

<script src="<?php echo SITE_BASE_URL ?>assets/admin/vendors/fullcalendar/fullcalendar.js"></script>
<script>
        $(function() {
            // Easy pie charts
            var calendar = $('#calendar').fullCalendar({
			header: {
				left: '',
				center: 'title',
				right: 'prev,next'
			},
            selectable: true,
            selectHelper: true,
           /* select: function(start, end, allDay) {
                var title = prompt('Event Title:');
                if (title) {
                    calendar.fullCalendar('renderEvent',
                        {
                            title: title,
                            start: start,
                            end: end,
                            allDay: allDay
                        },
                        true // make the event "stick"
                    );
                }
                calendar.fullCalendar('unselect');
            },*/
            droppable: true, // this allows things to be dropped onto the calendar !!!
            drop: function(date, allDay) { // this function is called when something is dropped
            
                // retrieve the dropped element's stored Event Object
                var originalEventObject = $(this).data('eventObject');
                
                // we need to copy it, so that multiple events don't have a reference to the same object
                var copiedEventObject = $.extend({}, originalEventObject);
                
                // assign it the date that was reported
                copiedEventObject.start = date;
                copiedEventObject.allDay = allDay;
                
                // render the event on the calendar
                // the last `true` argument determines if the event "sticks" (http://arshaw.com/fullcalendar/docs/event_rendering/renderEvent/)
                $('#calendar').fullCalendar('renderEvent', copiedEventObject, true);
                
                // is the "remove after drop" checkbox checked?
                if ($('#drop-remove').is(':checked')) {
                    // if so, remove the element from the "Draggable Events" list
                    $(this).remove();
                }
                
            },
			editable: true,
			// US Holidays
			events: 'http://www.google.com/calendar/feeds/usa__en%40holiday.calendar.google.com/public/basic'
			
			});
        });

        $('#external-events div.external-event').each(function() {
        
            // create an Event Object (http://arshaw.com/fullcalendar/docs/event_data/Event_Object/)
            // it doesn't need to have a start or end
            var eventObject = {
                title: $.trim($(this).text()) // use the element's text as the event title
            };
            
            // store the Event Object in the DOM element so we can get to it later
            $(this).data('eventObject', eventObject);
            
            // make the event draggable using jQuery UI
            $(this).draggable({
                zIndex: 999999999,
                revert: true,      // will cause the event to go back to its
                revertDuration: 0  //  original position after the drag
            });
            
        });
</script>
<script type="text/javascript">
	function showTime(){
		var date = new Date();
		var h = date.getHours(); // 0 - 23
		var m = date.getMinutes(); // 0 - 59
		var s = date.getSeconds(); // 0 - 59
		var session = "AM";
		
		if(h == 0){
			h = 12;
		}
		
		if(h > 12){
			h = h - 12;
			session = "PM";
		}
		
		h = (h < 10) ? "0" + h : h;
		m = (m < 10) ? "0" + m : m;
		s = (s < 10) ? "0" + s : s;
		
		var time = h + ":" + m + ":" + s + " " + session;
		document.getElementById("siteClockArea").innerText = time;
		//document.getElementById("MyClockDisplay").textContent = time;
		 var months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
		var days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
		var curWeekDay = days[date.getDay()];
		var curDay = date.getDate();
		var curMonth = months[date.getMonth()];
		var curYear = date.getFullYear();
		var dt = curWeekDay+", "+curDay+" "+curMonth+" "+curYear;
		document.getElementById("siteDateArea").innerHTML = dt;
		setTimeout(showTime, 1000);
		
	}
	
	showTime();
</script>
