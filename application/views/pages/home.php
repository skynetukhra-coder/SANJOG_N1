<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * SANJOG 2.0 - 2026 Sovereign Institutional Homepage
 * Offices of the Principal Accountant General (A&E), West Bengal
 * Comptroller and Auditor General of India
 * Clean, accessible, WCAG 2.1 AA & GIGW 3.0 compliant.
 */
?>

<div class="row" id="main-content">
	<!-- RIGHT MAIN CONTENT PANEL (9 Columns) -->
	<div class="col-md-9 col-sm-8 col-md-push-3 col-sm-push-4">
		<div class="right-panel">

			<!-- 1. Hero Institutional Banner Carousel (Treasury Buildings / AG Bengal) -->
			<div class="home-banner-wrapper" role="region" aria-roledescription="carousel" aria-label="Institutional Heritage Banner">
				<div class="banner">
					<img src="<?php echo SITE_BASE_URL?>assets/images/banner_1.jpg" alt="Treasury Buildings, Kolkata - Principal Accountant General (A&amp;E), West Bengal" id="bannerImg1" class="banner-slide active" />
					<img src="<?php echo SITE_BASE_URL?>assets/images/banner_2.jpg" alt="Office of the Principal Accountant General (A&amp;E), West Bengal" id="bannerImg2" class="banner-slide" />
					<img src="<?php echo SITE_BASE_URL?>assets/images/banner_3.jpg" alt="Institutional Heritage - Comptroller &amp; Auditor General of India" id="bannerImg3" class="banner-slide" />
					<img src="<?php echo SITE_BASE_URL?>assets/images/banner_4.jpg" alt="Public Entitlements and Accounting Services" id="bannerImg4" class="banner-slide" />
					<img src="<?php echo SITE_BASE_URL?>assets/images/banner_5.jpg" alt="Transparent Digital Governance - SANJOG Portal" id="bannerImg5" class="banner-slide" />
					
					<!-- Rhythmic Animated Progress Track -->
					<div class="banner-progress-track">
						<div class="banner-progress-bar" id="bannerProgressBar"></div>
					</div>
				</div>

				<!-- Prev / Pause / Next Carousel Controls -->
				<button type="button" class="banner-nav-btn banner-nav-prev" onclick="manualBanner(-1)" aria-label="<?php echo htmlspecialchars($this->lang->line('carousel_previous') ?: 'Previous Slide', ENT_QUOTES, 'UTF-8'); ?>">
					<i class="fa fa-chevron-left" aria-hidden="true"></i>
				</button>
				<button type="button" class="banner-nav-btn banner-nav-toggle" id="bannerToggleBtn" onclick="toggleBannerPlayback()" aria-pressed="false" aria-label="<?php echo htmlspecialchars($this->lang->line('carousel_pause') ?: 'Pause banner slideshow', ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($this->lang->line('carousel_pause') ?: 'Pause banner slideshow', ENT_QUOTES, 'UTF-8'); ?>" style="right: 58px; top: 14px; left: auto; transform: none; width: 34px; height: 34px; font-size: 13px;">
					<i class="fa fa-pause" aria-hidden="true"></i>
				</button>
				<button type="button" class="banner-nav-btn banner-nav-next" onclick="manualBanner(1)" aria-label="<?php echo htmlspecialchars($this->lang->line('carousel_next') ?: 'Next Slide', ENT_QUOTES, 'UTF-8'); ?>">
					<i class="fa fa-chevron-right" aria-hidden="true"></i>
				</button>

				<!-- Slide Indicators -->
				<div class="banner-indicators" role="tablist" aria-label="Slide pagination">
					<button type="button" class="banner-dot active" onclick="jumpBanner(1)" aria-label="Slide 1" aria-pressed="true"></button>
					<button type="button" class="banner-dot" onclick="jumpBanner(2)" aria-label="Slide 2" aria-pressed="false"></button>
					<button type="button" class="banner-dot" onclick="jumpBanner(3)" aria-label="Slide 3" aria-pressed="false"></button>
					<button type="button" class="banner-dot" onclick="jumpBanner(4)" aria-label="Slide 4" aria-pressed="false"></button>
					<button type="button" class="banner-dot" onclick="jumpBanner(5)" aria-label="Slide 5" aria-pressed="false"></button>
				</div>

				<!-- Caption Ribbon -->
				<div class="banner-caption-ribbon">
					<div>
						<h3><?php echo $this->lang->line('office_name_header') ?: 'O/o the Principal Accountant General (A&amp;E), West Bengal'; ?></h3>
						<p><?php echo $this->lang->line('iaad_cag_sub') ?: 'Indian Audit &amp; Accounts Department | Comptroller and Auditor General of India'; ?></p>
					</div>
					<span class="badge-official-portal hidden-xs">
						<i class="fa fa-shield"></i> <?php echo $this->lang->line('home_badge_official') ?: 'Official Portal'; ?>
					</span>
				</div>
			</div>

			<!-- 2. Official Office-Wise Sub-Sites Directory (Modern Card Grid) -->
			<div class="cag-office-directory-box">
				<div class="cag-dir-header">
					<i class="fa fa-institution"></i>
					<span><?php echo $this->lang->line('home_subsites_title') ?: 'Office-Wise Sub-Sites Directory'; ?></span>
				</div>
				<p class="cag-directory-intro">
					<?php echo $this->lang->line('home_subsites_desc') ?: 'The composite website <strong>‘www.agwb.cag.gov.in’</strong> features dedicated official sub-sites for each institutional office:'; ?>
				</p>
				<div class="cag-subsites-grid">
					<!-- Sub-site 1: AG (A&E) -->
					<div class="cag-subsite-card">
						<div>
							<div class="cag-subsite-title"><?php echo $this->lang->line('nav_dag_accounts') ?: 'Pr. Accountant General (A&amp;E)'; ?></div>
							<div class="cag-subsite-loc"><i class="fa fa-map-marker text-primary"></i> <?php echo $this->lang->line('loc_treasury_buildings') ?: 'Treasury Buildings, Kolkata'; ?></div>
						</div>
						<a href="https://cag.gov.in/ae/west-bengal/en" target="_blank" rel="noopener noreferrer" class="cag-subsite-link-pill">
							<span>cag.gov.in/ae/west-bengal</span>
							<i class="fa fa-external-link"></i>
						</a>
					</div>

					<!-- Sub-site 2: Audit-I -->
					<div class="cag-subsite-card">
						<div>
							<div class="cag-subsite-title"><?php echo $this->lang->line('pr_ag_audit1') ?: 'Pr. Accountant General (Audit-I)'; ?></div>
							<div class="cag-subsite-loc"><i class="fa fa-map-marker text-primary"></i> <?php echo $this->lang->line('loc_treasury_buildings') ?: 'Treasury Buildings, Kolkata'; ?></div>
						</div>
						<a href="https://cag.gov.in/ag1/west-bengal/en" target="_blank" rel="noopener noreferrer" class="cag-subsite-link-pill">
							<span>cag.gov.in/ag1/west-bengal</span>
							<i class="fa fa-external-link"></i>
						</a>
					</div>

					<!-- Sub-site 3: Audit-II -->
					<div class="cag-subsite-card">
						<div>
							<div class="cag-subsite-title"><?php echo $this->lang->line('pr_ag_audit2') ?: 'Pr. Accountant General (Audit-II)'; ?></div>
							<div class="cag-subsite-loc"><i class="fa fa-map-marker text-primary"></i> <?php echo $this->lang->line('loc_cgo_complex') ?: 'CGO Complex, Salt Lake'; ?></div>
						</div>
						<a href="https://cag.gov.in/ag2/west-bengal/en" target="_blank" rel="noopener noreferrer" class="cag-subsite-link-pill">
							<span>cag.gov.in/ag2/west-bengal</span>
							<i class="fa fa-external-link"></i>
						</a>
					</div>
				</div>
				<p class="cag-dir-footer-note">
					<i class="fa fa-info-circle text-primary"></i>
					<span><?php echo $this->lang->line('home_visit_respective_subsite') ?: 'Visit the respective office website for Online Applications, Audit Reports, and official notifications.'; ?></span>
				</p>
			</div>

			<!-- Centered Section Heading with Saffron Accents -->
			<div class="cag-section-heading">
				<span class="cag-heading-line"></span>
				<h2 class="cag-heading-text"><?php echo $this->lang->line('home_portals_heading') ?: 'Key Citizen & Stakeholder Portals'; ?></h2>
				<span class="cag-heading-line"></span>
			</div>

			<!-- 3. Primary Quick Service Cards (Elevated 1-Click Portals) -->
			<div class="quick-service-deck">
				<!-- Card 1: GPF Subscribers -->
				<div class="service-feature-card card-gpf">
					<div class="s-card-header">
						<div class="s-card-icon"><i class="fa fa-calculator" aria-hidden="true"></i></div>
						<span class="s-card-badge"><?php echo $this->lang->line('home_card_badge_gpf') ?: 'GPF Portal'; ?></span>
					</div>
					<div class="s-card-content">
						<h4 class="s-card-title"><?php echo $this->lang->line('subscriber_portal') ?: 'GPF Subscriber'; ?></h4>
						<p class="s-card-desc"><?php echo $this->lang->line('home_gpf_desc') ?: 'Download annual statements, view past financial year ledgers, and claim missing credits.'; ?></p>
					</div>
					<a href="<?php echo base_url('subs/login'); ?>" class="s-card-btn">
						<span><?php echo $this->lang->line('login') ?: 'Login'; ?> &raquo;</span> <i class="fa fa-arrow-circle-right"></i>
					</a>
				</div>

				<!-- Card 2: Pensioners -->
				<div class="service-feature-card card-pension">
					<div class="s-card-header">
						<div class="s-card-icon"><i class="fa fa-id-card-o" aria-hidden="true"></i></div>
						<span class="s-card-badge"><?php echo $this->lang->line('home_card_badge_pension') ?: 'Pension Desk'; ?></span>
					</div>
					<div class="s-card-content">
						<h4 class="s-card-title"><?php echo $this->lang->line('pension_portal') ?: 'Pension Status'; ?></h4>
						<p class="s-card-desc"><?php echo $this->lang->line('home_pension_desc') ?: 'Track final payment cases, check PPO dispatch status, and download pensioner copy.'; ?></p>
					</div>
					<a href="<?php echo base_url('pension/final_payment_cases'); ?>" class="s-card-btn">
						<span><?php echo $this->lang->line('home_track_status') ?: 'Track Status'; ?> &raquo;</span> <i class="fa fa-arrow-circle-right"></i>
					</a>
				</div>

				<!-- Card 3: Employee Self Service -->
				<div class="service-feature-card card-emp">
					<div class="s-card-header">
						<div class="s-card-icon"><i class="fa fa-user-circle-o" aria-hidden="true"></i></div>
						<span class="s-card-badge"><?php echo $this->lang->line('home_card_badge_emp') ?: 'Staff ESS'; ?></span>
					</div>
					<div class="s-card-content">
						<h4 class="s-card-title"><?php echo $this->lang->line('employee_portal') ?: 'Employee Self-Service'; ?></h4>
						<p class="s-card-desc"><?php echo $this->lang->line('home_emp_desc') ?: 'Employee self-service suite for monthly payslips, leave applications, and Form-16 certificates.'; ?></p>
					</div>
					<a href="<?php echo base_url('emp/login_page'); ?>" class="s-card-btn">
						<span><?php echo $this->lang->line('home_employee_login') ?: 'Employee Login'; ?> &raquo;</span> <i class="fa fa-arrow-circle-right"></i>
					</a>
				</div>

				<!-- Card 4: DDO & Department -->
				<div class="service-feature-card card-ddo">
					<div class="s-card-header">
						<div class="s-card-icon"><i class="fa fa-building-o" aria-hidden="true"></i></div>
						<span class="s-card-badge"><?php echo $this->lang->line('home_card_badge_treasury') ?: 'Treasury Gateway'; ?></span>
					</div>
					<div class="s-card-content">
						<h4 class="s-card-title"><?php echo $this->lang->line('ddo_portal') ?: 'DDO / Department'; ?></h4>
						<p class="s-card-desc"><?php echo $this->lang->line('home_ddo_desc') ?: 'DDO schedule upload, departmental reconciliation, treasury inspection, and AC/DC bills.'; ?></p>
					</div>
					<a href="<?php echo base_url('ddo/login'); ?>" class="s-card-btn">
						<span><?php echo $this->lang->line('home_portal_login') ?: 'Portal Login'; ?> &raquo;</span> <i class="fa fa-arrow-circle-right"></i>
					</a>
				</div>
			</div>

			<!-- 4. Institutional Content & What's New Split Section -->
			<div class="missionsec">
				<div class="row">
					<!-- Left Content Column (About Us & Mission Blocks) -->
					<div class="home col-md-7 col-sm-12">
						<div class="portal-card" style="padding: 24px; margin-bottom: 24px;">
							<?php if(!empty($about_us)){ ?>
								<div class="about-us">
									<h2 class="title" style="margin-top: 0;"><?php echo htmlspecialchars($about_us['page_title']); ?></h2>
									<?php 
									$page_array = explode("\r\n", $about_us['page_desc']);
									foreach($page_array as $page){
										if(trim($page) != ''){
											echo '<p style="line-height: 1.7; color: #334155;">'.strip_tags($page).' ';
											if(trim($about_us['page_office_code']) == 'AGAE'){
												$href = trim($about_us['page_url']) != '' ? AGAE_BASE_URL.'page/'.trim($about_us['page_url']) : 'javascript:void(0)';
											}else{
												$href = AGAE_BASE_URL.'page/'.trim($about_us['page_url']);
											}
											echo '<a href="'.$href.'" class="read-more" style="color: #2563eb; font-weight: 700;">...'.$this->lang->line('read_more').' &raquo;</a>';
											echo '</p>';
											break;
										}
									}
									?>
								</div>
							<?php } ?>

							<?php
							// Institutional Mission & Vision Blocks
							if(!empty($blocks)){
								foreach($blocks as $block){
									$clean_title = strip_tags(trim($block['page_title']));
									if (empty($clean_title) || stripos($clean_title, 'alert(') !== false) continue;
									$title = explode(" ", $clean_title);
									$block_data = $block['page_desc'];
							?>
								<div class="our-mission" style="margin-top: 20px; border-top: 1px solid #f1f5f9; pt-3;">
									<h3 class="title" style="font-size: 18px; margin-bottom: 10px;">
										<?php 
										if(count($title) == 1){
											echo htmlspecialchars($title[0]);
										}else if(count($title) == 2){
											echo htmlspecialchars($title[0]).'<span style="color: #b45309;"> '.htmlspecialchars($title[1]).'</span>';
										}else if(count($title) > 2){
											$t_first = array_shift($title);
											echo htmlspecialchars($t_first).'<span style="color: #b45309;"> '.htmlspecialchars(join(' ',$title)).'</span>';
										}
										?>
									</h3>
									<div class="add-paddi" style="line-height: 1.7; color: #475569;"><?php echo $block_data; ?></div>
								</div>
							<?php
								}
							}
							?>
						</div>
					</div>

					<!-- Right Updates Column (What's New Tabbed Updates & External Portals) -->
					<div class="col-md-5 col-sm-12">
						<div class="whats-new-card">
							<div class="whats-new-header">
								<h4><i class="fa fa-bullhorn text-warning"></i> <?php echo $this->lang->line('whats_new') ?: "What's New"; ?></h4>
								<div class="whats-new-live-badge">
									<span class="pulse-dot"></span> <?php echo $this->lang->line('home_badge_live_notices') ?: 'Live Notices'; ?>
								</div>
							</div>

							<div class="whats-new-nav">
								<ul class="nav nav-tabs">
									<li class="active"><a data-toggle="tab" href="#ag"><?php echo $this->lang->line('whats_new_agae') ?: 'AG (A&E)'; ?></a></li>
									<li><a data-toggle="tab" href="#tab2"><?php echo $this->lang->line('whats_new_pr_ag_ssa') ?: 'Audit-I'; ?></a></li>
									<li><a data-toggle="tab" href="#tab3"><?php echo $this->lang->line('whats_new_age_rsa') ?: 'Audit-II'; ?></a></li>
								</ul>
							</div>

							<div class="whats-new-body">
								<div class="tab-content">
									<!-- Tab 1: AG (A&E) Updates (Accessible List, Zero Marquee) -->
									<div id="ag" class="tab-pane fade in active">
										<ul class="whats-new-feed-list">
											<?php
											if(!empty($whats_new)){
												foreach($whats_new as $feed){
													$target_url = '';
													if(trim($feed['url_link'] ?? '') != ''){
														$target_url = $feed['url_link'];
													}else if(trim($feed['link_file'] ?? '') != ''){
														$target_url = base_url().'files/agae/tender_whatsnew/'.$feed['link_file'];
													}

													$feed_title = ($language_id == 2) ? $feed['title_hindi'] : (($language_id == 3) ? $feed['title_bengali'] : $feed['title']);
													$is_new = (date('Y-m-d', strtotime($feed['create_dt'])) > date('Y-m-d', strtotime('-30 days')));
											?>
												<li class="whats-new-feed-item">
													<a <?php echo ($target_url != '') ? 'href="'.$target_url.'" target="_blank" rel="noopener noreferrer"' : 'href="javascript:void(0)"'; ?>>
														<?php echo htmlspecialchars($feed_title); ?>
													</a>
													<div class="notice-meta-row">
														<span><i class="fa fa-calendar-o"></i> <?php echo date('d M Y', strtotime($feed['create_dt'])); ?></span>
														<?php if($is_new): ?>
															<span class="badge-new-pulse">NEW</span>
														<?php endif; ?>
													</div>
												</li>
											<?php
												}
											}else{
												echo '<li class="whats-new-feed-item"><span style="color:#64748b; font-style:italic;">No recent notices available.</span></li>';
											}
											?>
										</ul>
									</div>

									<!-- Tab 2: Pr. AG (Audit-I) Updates -->
									<div id="tab2" class="tab-pane fade">
										<ul class="whats-new-feed-list">
											<?php
											if(!empty($gssa_whats_new)){
												foreach($gssa_whats_new as $feed){
													$target_url = '';
													if(trim($feed['url_link'] ?? '') != ''){
														$target_url = $feed['url_link'];
													}else if(trim($feed['link_file'] ?? '') != ''){
														$target_url = base_url().'files/'.$feed['link_file'];
													}

													$feed_title = ($language_id == 2) ? $feed['title_hindi'] : (($language_id == 3) ? $feed['title_bengali'] : $feed['title']);
													$is_new = (date('Y-m-d', strtotime($feed['create_dt'])) > date('Y-m-d', strtotime('-30 days')));
											?>
												<li class="whats-new-feed-item">
													<a <?php echo ($target_url != '') ? 'href="'.$target_url.'" target="_blank" rel="noopener noreferrer"' : 'href="javascript:void(0)"'; ?>>
														<?php echo htmlspecialchars($feed_title); ?>
													</a>
													<div class="notice-meta-row">
														<span><i class="fa fa-calendar-o"></i> <?php echo date('d M Y', strtotime($feed['create_dt'])); ?></span>
														<?php if($is_new): ?>
															<span class="badge-new-pulse">NEW</span>
														<?php endif; ?>
													</div>
												</li>
											<?php
												}
											}else{
												echo '<li class="whats-new-feed-item"><span style="color:#64748b; font-style:italic;">No recent notices available.</span></li>';
											}
											?>
										</ul>
									</div>

									<!-- Tab 3: AG (Audit-II) Updates -->
									<div id="tab3" class="tab-pane fade">
										<ul class="whats-new-feed-list">
											<?php
											if(!empty($esra_whats_new)){
												foreach($esra_whats_new as $feed){
													$target_url = '';
													if(trim($feed['url_link'] ?? '') != ''){
														$target_url = $feed['url_link'];
													}else if(trim($feed['link_file'] ?? '') != ''){
														$target_url = base_url().'files/'.$feed['link_file'];
													}

													$feed_title = ($language_id == 2) ? $feed['title_hindi'] : (($language_id == 3) ? $feed['title_bengali'] : $feed['title']);
													$is_new = (date('Y-m-d', strtotime($feed['create_dt'])) > date('Y-m-d', strtotime('-30 days')));
											?>
												<li class="whats-new-feed-item">
													<a <?php echo ($target_url != '') ? 'href="'.$target_url.'" target="_blank" rel="noopener noreferrer"' : 'href="javascript:void(0)"'; ?>>
														<?php echo htmlspecialchars($feed_title); ?>
													</a>
													<div class="notice-meta-row">
														<span><i class="fa fa-calendar-o"></i> <?php echo date('d M Y', strtotime($feed['create_dt'])); ?></span>
														<?php if($is_new): ?>
															<span class="badge-new-pulse">NEW</span>
														<?php endif; ?>
													</div>
												</li>
											<?php
												}
											}else{
												echo '<li class="whats-new-feed-item"><span style="color:#64748b; font-style:italic;">No recent notices available.</span></li>';
											}
											?>
										</ul>
									</div>
								</div>
							</div>
						</div>

						<!-- Official External Government Portals (Bhavishya, CPPP, PFMS) -->
						<div class="hidden-xs external-portals-deck">
							<a href="https://bhavishya.nic.in/Login.aspx" target="_blank" rel="noopener noreferrer" class="gov-portal-banner gov-portal-bhavishya">
								<div class="gov-portal-left">
									<div class="gov-portal-icon"><i class="fa fa-user-circle"></i></div>
									<div>
										<span><?php echo $this->lang->line('bhavishya_login') ?: 'Bhavishya Portal'; ?></span>
										<small><?php echo $this->lang->line('bhavishya_desc') ?: 'Pension Sanction &amp; Tracking Portal'; ?></small>
									</div>
								</div>
								<i class="fa fa-chevron-right"></i>
							</a>
							<a href="https://eprocure.gov.in/epublish/app" target="_blank" rel="noopener noreferrer" class="gov-portal-banner gov-portal-cppp">
								<div class="gov-portal-left">
									<div class="gov-portal-icon"><i class="fa fa-gavel"></i></div>
									<div>
										<span><?php echo $this->lang->line('cpp_prtl_lgin') ?: 'CPPP Portal'; ?></span>
										<small><?php echo $this->lang->line('cppp_desc') ?: 'Central Public Procurement Portal'; ?></small>
									</div>
								</div>
								<i class="fa fa-chevron-right"></i>
							</a>
							<a href="https://pfms.nic.in/Users/LoginDetails/NewLayoutLogin.aspx" target="_blank" rel="noopener noreferrer" class="gov-portal-banner gov-portal-pfms">
								<div class="gov-portal-left">
									<div class="gov-portal-icon"><i class="fa fa-university"></i></div>
									<div>
										<span><?php echo $this->lang->line('pfms_lgin') ?: 'PFMS Portal'; ?></span>
										<small><?php echo $this->lang->line('pfms_desc') ?: 'Public Financial Management System'; ?></small>
									</div>
								</div>
								<i class="fa fa-chevron-right"></i>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- LEFT SIDEBAR PANEL (3 Columns on Desktop, Floats below on Mobile) -->
	<div class="col-md-3 col-sm-4 col-md-pull-9 col-sm-pull-8">
		<div class="left-panel">
			<?php $this->load->view('layout/left_panel'); ?>
		</div>
	</div>
</div>

<script>
var bannerIdx = 1;
var bannerTimer = null;
var slideDuration = 6000;
var bannerPaused = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
var carouselPauseLabel = '<?php echo addslashes($this->lang->line('carousel_pause') ?: 'Pause banner slideshow'); ?>';
var carouselPlayLabel = '<?php echo addslashes($this->lang->line('carousel_play') ?: 'Play banner slideshow'); ?>';

function updateBannerDots(idx) {
	var dots = document.querySelectorAll('.banner-dot');
	if (!dots || !dots.length) return;
	for (var i = 0; i < dots.length; i++) {
		dots[i].classList.remove('active');
		dots[i].setAttribute('aria-pressed', 'false');
	}
	if (dots[idx - 1]) {
		dots[idx - 1].classList.add('active');
		dots[idx - 1].setAttribute('aria-pressed', 'true');
	}
}

function updateBannerToggleUi() {
	var btn = document.getElementById('bannerToggleBtn');
	if (!btn) return;
	btn.setAttribute('aria-pressed', bannerPaused ? 'true' : 'false');
	btn.setAttribute('aria-label', bannerPaused ? carouselPlayLabel : carouselPauseLabel);
	btn.setAttribute('title', bannerPaused ? carouselPlayLabel : carouselPauseLabel);
	var icon = btn.querySelector('i');
	if (icon) {
		icon.className = bannerPaused ? 'fa fa-play' : 'fa fa-pause';
	}
}

function triggerProgressBar() {
	var bar = document.getElementById('bannerProgressBar');
	if (!bar) return;
	bar.classList.remove('animate');
	bar.style.transition = 'none';
	bar.style.width = '0%';
	if (bannerPaused) return;
	void bar.offsetWidth;
	bar.style.transition = 'width ' + (slideDuration / 1000) + 's linear';
	bar.classList.add('animate');
	bar.style.width = '100%';
}

function showBannerSlide(idx) {
	var slides = document.querySelectorAll('.home-banner-wrapper .banner .banner-slide');
	if (!slides || !slides.length) return;
	
	if (idx > slides.length) { bannerIdx = 1; }
	else if (idx < 1) { bannerIdx = slides.length; }
	else { bannerIdx = idx; }

	for (var i = 0; i < slides.length; i++) {
		slides[i].classList.remove('active');
	}
	slides[bannerIdx - 1].classList.add('active');
	updateBannerDots(bannerIdx);
	triggerProgressBar();
}

function manualBanner(n) {
	showBannerSlide(bannerIdx + n);
	resetBannerTimer();
}

function jumpBanner(n) {
	showBannerSlide(n);
	resetBannerTimer();
}

function autoAdvanceBanner() {
	if (!bannerPaused) {
		showBannerSlide(bannerIdx + 1);
	}
}

function resetBannerTimer() {
	if (bannerTimer) clearInterval(bannerTimer);
	if (!bannerPaused) {
		bannerTimer = setInterval(autoAdvanceBanner, slideDuration);
	}
}

function toggleBannerPlayback() {
	bannerPaused = !bannerPaused;
	updateBannerToggleUi();
	triggerProgressBar();
	resetBannerTimer();
}

document.addEventListener('DOMContentLoaded', function() {
	updateBannerToggleUi();
	showBannerSlide(1);
	resetBannerTimer();
});
</script>
