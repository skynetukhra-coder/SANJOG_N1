<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/ddo_left_panel', $header); ?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; 
				<span>DDO Portal</span> &raquo;  
				<span><?php echo $this->lang->line('dashboard') ?: 'Dashboard'; ?></span>												
			</div>

			<div class="msg_cont">
				<?php if(isset($success) && !empty($success)): ?>
					<div class="alert alert-success"><i class="fa fa-check-circle"></i> <?php echo $success; ?></div>
				<?php elseif($this->session->flashdata('success')): ?>
					<div class="alert alert-success"><i class="fa fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?></div>
				<?php endif; ?>

				<?php if(isset($error) && !empty($error)): ?>
					<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?php echo $error; ?></div>
				<?php elseif($this->session->flashdata('error')): ?>
					<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?></div>
				<?php endif; ?>
			</div>

			<!-- DDO Office Header Banner -->
			<div class="portal-hero-banner portal-hero-banner--ddo">
				<div class="row" style="display: flex; align-items: center; flex-wrap: wrap;">
					<div class="col-sm-8">
						<span class="portal-hero-badge">
							<i class="fa fa-briefcase"></i> Drawing & Disbursing Officer Portal
						</span>
						<h2 class="portal-hero-title">
							<?php echo htmlspecialchars($ddo_data['ddo_desc'] ?? 'DDO Office'); ?>
						</h2>
						<p class="portal-hero-meta">
							DDO Code: <strong><?php echo htmlspecialchars($ddo_data['ddo_cd'] ?? ($this->session->userdata('ddo_user_id') ?: 'N/A')); ?></strong> | 
							Total Mapped Subscribers: <strong><?php echo count($subscribers); ?></strong>
						</p>
					</div>
					<div class="col-sm-4 text-right" style="margin-top: 10px;">
						<a href="<?php echo base_url('ddo/subscriber_ddo'); ?>" class="btn btn-primary" style="background: #2563eb; border: none; font-weight: 700; padding: 9px 18px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.15);">
							<i class="fa fa-user-plus"></i> Map Subscriber
						</a>
					</div>
				</div>
			</div>

			<!-- Advisory Tip -->
			<div class="advisory-notice advisory-notice--success">
				<i class="fa fa-info-circle fa-lg"></i>
				<div>
					<strong>Subscriber Statements & Records:</strong> 
					To view GPF Annual Statements, ensure the subscriber is correctly mapped under your DDO code. Search or map new subscribers using the "Map Subscriber" action above.
				</div>
			</div>

			<!-- Subscribers Management Panel with Live Search Filter -->
			<div class="portal-card">
				<div class="portal-card-header">
					<h3 class="portal-card-title">
						<i class="fa fa-users"></i>
						Subscribers List (<?php echo count($subscribers); ?> Records)
					</h3>
					<div class="search-wrap" style="max-width: 280px; width: 100%;">
						<div class="input-group input-group-sm">
							<span class="input-group-addon" style="background: #ffffff; border-right: none; color: #64748b;"><i class="fa fa-search"></i></span>
							<input type="text" id="subsLiveSearch" class="form-control" placeholder="Search by A/C or Name..." style="border-left: none;" onkeyup="filterSubscribersTable()">
						</div>
					</div>
				</div>
				<div class="portal-card-body portal-card-body--flush">
					<div class="table-responsive">
						<table class="table modern-datatable" id="subscribersTable" style="margin-bottom: 0;">
							<thead>
								<tr>
									<th style="text-align: center; width: 60px;">#</th>
									<th>GPF A/c No.</th>
									<th>Subscriber Name</th>
									<th style="text-align: center;">Final Payment Authority</th>
									<th style="text-align: center; width: 160px;">Annual Statement</th>
								</tr>
							</thead>
							<tbody>
								<?php if(!empty($subscribers)): ?>
									<?php $sl = 1; foreach($subscribers as $subs): ?>
										<tr>
											<td style="text-align: center; font-weight: 600; color: #64748b;"><?php echo $sl++; ?></td>
											<td>
												<span class="badge" style="background: #eff6ff; color: #1d4ed8; font-size: 12.5px; padding: 5px 10px; border: 1px solid #bfdbfe;">
													<?php echo htmlspecialchars($subs['series'].'/WB/'.$subs['ac_code']); ?>
												</span>
											</td>
											<td style="font-weight: 600; color: #0f172a;">
												<?php echo htmlspecialchars($subs['fst_nme']); ?>
											</td>
											<td style="text-align: center;">
												<?php $fp = get_fp_authority($subs['series'], $subs['ac_code']); ?>
												<?php if(!empty($fp) && $fp != 'No' && $fp != '-'): ?>
													<span class="status-pill status-pill--success">
														<i class="fa fa-check-circle"></i> Available
													</span>
												<?php else: ?>
													<span class="status-pill status-pill--neutral">N/A</span>
												<?php endif; ?>
											</td>
											<td style="text-align: center;">
												<a href="<?php echo SITE_BASE_URL.'ddo/acnt_stat?ac_code='.$subs['ac_code'].'&series='.$subs['series'].'&fyear='.date('Y-m-d', strtotime($subs['fyear'])); ?>" target="_blank" class="btn btn-default btn-xs" style="border: 1.5px solid #cbd5e1; border-radius: 6px; padding: 5px 12px; font-weight: 700; color: #b91c1c;" title="Download Annual GPF Statement (PDF)">
													<i class="fa fa-file-pdf-o"></i> Download PDF
												</a>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<tr>
										<td colspan="5" style="text-align: center; padding: 40px; color: #64748b;">
											<i class="fa fa-folder-open-o fa-2x" style="display: block; margin-bottom: 10px; color: #94a3b8;"></i>
											No subscribers currently mapped under this DDO code.
										</td>
									</tr>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>

		</div>
	</div>
</div>

<script>
function filterSubscribersTable() {
    var input = document.getElementById("subsLiveSearch");
    var filter = input.value.toLowerCase();
    var table = document.getElementById("subscribersTable");
    var tr = table.getElementsByTagName("tr");

    for (var i = 1; i < tr.length; i++) {
        var tdAc = tr[i].getElementsByTagName("td")[1];
        var tdName = tr[i].getElementsByTagName("td")[2];
        if (tdAc || tdName) {
            var txtAc = tdAc ? (tdAc.textContent || tdAc.innerText) : "";
            var txtName = tdName ? (tdName.textContent || tdName.innerText) : "";
            if (txtAc.toLowerCase().indexOf(filter) > -1 || txtName.toLowerCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}
</script>
