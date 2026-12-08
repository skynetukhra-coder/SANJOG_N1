<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/treasury_left_panel', $header); ?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; 
				<span>Treasury</span> &raquo; 
				<span>Dashboard</span> 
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

			<!-- Treasury Header Banner -->
			<div class="portal-hero-banner portal-hero-banner--treasury">
				<div class="row" style="display: flex; align-items: center; flex-wrap: wrap;">
					<div class="col-sm-8">
						<span class="portal-hero-badge">
							<i class="fa fa-university"></i> District Treasury Governance Portal
						</span>
						<h2 class="portal-hero-title">
							Welcome, <?php echo htmlspecialchars($treasury_data['user_name'] ?? 'Treasury Officer'); ?>
						</h2>
						<p class="portal-hero-meta">
							Treasury: <strong><?php echo htmlspecialchars($treasury_data['tr_nm'] ?? 'West Bengal Treasury'); ?></strong>
						</p>
					</div>
					<div class="col-sm-4 text-right" style="margin-top: 10px;">
						<a href="<?php echo base_url('treasury/all_correction_slips'); ?>" class="btn btn-default" style="background: #ffffff; color: #0f766e; border: none; font-weight: 700; padding: 9px 18px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.15);">
							<i class="fa fa-pencil-square-o"></i> Correction Memos
						</a>
					</div>
				</div>
			</div>

			<!-- Operational Governance Tiles -->
			<h4 class="portal-actions-heading">
				<i class="fa fa-university" style="color: #0f766e;"></i> Treasury Operations & Audit Paras
			</h4>
			<div class="row" style="margin-bottom: 24px;">
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('treasury/all_correction_slips'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--emerald">
							<i class="fa fa-pencil-square-o"></i>
						</div>
						<strong>Correction Memos</strong>
						<span>Voucher Reconciliation</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('treasury/ob_suspense'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--rose">
							<i class="fa fa-file-text-o"></i>
						</div>
						<strong>Missing Vouchers</strong>
						<span>Schedule Discrepancies</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('treasury/treasury_ir'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--blue">
							<i class="fa fa-search"></i>
						</div>
						<strong>Inspection Reports</strong>
						<span>Audit Findings</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('treasury/outstanding_paras'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--purple">
							<i class="fa fa-list-ol"></i>
						</div>
						<strong>Status of TI Paras</strong>
						<span>Outstanding Paras</span>
					</a>
				</div>
			</div>

			<!-- Treasury Advisory & Guidelines -->
			<div class="portal-card">
				<div class="portal-card-header">
					<h3 class="portal-card-title">
						<i class="fa fa-info-circle" style="color: #0f766e;"></i>
						Treasury Directives & Guidelines
					</h3>
				</div>
				<div class="portal-card-body" style="line-height: 1.7; color: #334155;">
					<?php if(!empty($details['page_desc'])): ?>
						<?php echo $details['page_desc']; ?>
					<?php else: ?>
						<p style="color: #475569; margin-bottom: 0;">
							Welcome to the Treasury Operations Portal. Please verify that all monthly accounts, voucher schedules, and plus-minus memos are timely submitted to the Office of the Principal Accountant General (A&E), West Bengal.
						</p>
					<?php endif; ?>
				</div>
			</div>

		</div>
	</div>
</div>
