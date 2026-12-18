<?php
$caseRow     = (!empty($case) && is_array($case[0] ?? null)) ? $case[0] : (is_array($case ?? null) ? $case : array());
$pensionRow  = (!empty($pension) && is_array($pension[0] ?? null)) ? $pension[0] : array();
$appNo       = (string)($application_no ?? ($caseRow['application_no'] ?? 'N/A'));
$pName       = (string)($caseRow['pnsr_name'] ?? 'Pensioner');
$ppoNo       = (string)($caseRow['ppo_no'] ?? ($pensionRow['ppo_no'] ?? ''));
$desig       = (string)($caseRow['designation'] ?? '');
$psaName     = (string)($caseRow['psa_name'] ?? '');
$statusDes   = (string)($caseRow['status_des'] ?? 'Verified Session');
$treasPen    = (string)($caseRow['treasury_pension'] ?? '');
$treasGrat   = (string)($caseRow['treasury_gratuity'] ?? '');
$dispatchCnt = is_array($dispatched ?? null) ? count($dispatched) : 0;
?>
<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/pension_left_panel', array('case' => $case ?? array())); ?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo;
				Pension Portal &raquo;
				<span>Dashboard</span>
			</div>

			<div class="msg_cont">
				<?php if($this->session->flashdata('success')): ?>
					<div class="alert alert-success"><i class="fa fa-check-circle"></i> <?php echo html_escape($this->session->flashdata('success')); ?></div>
				<?php endif; ?>
				<?php if($this->session->flashdata('error')): ?>
					<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?php echo html_escape($this->session->flashdata('error')); ?></div>
				<?php endif; ?>
			</div>

			<!-- Pensioner Personal Hero Banner -->
			<div class="portal-hero-banner portal-hero-banner--unified">
				<div class="row" style="display: flex; align-items: center; flex-wrap: wrap;">
					<div class="col-sm-8">
						<span class="portal-hero-badge">
							<i class="fa fa-university"></i> Pensioner Self-Service Portal
						</span>
						<h2 class="portal-hero-title">
							Welcome, <?php echo html_escape($pName); ?>
						</h2>
						<p class="portal-hero-meta">
							Application No: <strong><?php echo html_escape($appNo); ?></strong>
							<?php if($ppoNo !== ''): ?> | PPO No: <strong><?php echo html_escape($ppoNo); ?></strong><?php endif; ?>
							<?php if($desig !== ''): ?> | <strong><?php echo html_escape($desig); ?></strong><?php endif; ?>
						</p>
					</div>
					<div class="col-sm-4 text-right" style="margin-top: 10px;">
						<span class="status-pill status-pill--success" style="background: rgba(255,255,255,0.2); color: #fff; padding: 6px 14px; border-radius: 999px; font-weight: 700;">
							<i class="fa fa-check-circle"></i> <?php echo html_escape($statusDes); ?>
						</span>
					</div>
				</div>
			</div>

			<!-- Quick Pension Downloads & Services -->
			<h4 class="portal-actions-heading">
				<i class="fa fa-th-large" style="color: #047857;"></i> My Pension Orders &amp; Downloads
			</h4>
			<div class="row" style="margin-bottom: 24px;">
				<div class="col-sm-4 col-xs-12" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('pension/pensioners_copy_download'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--emerald">
							<i class="fa fa-file-pdf-o"></i>
						</div>
						<strong>Intimation Letters</strong>
						<span>Download PPO / FPPO Copy</span>
					</a>
				</div>
				<div class="col-sm-4 col-xs-12" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('pension/ppogpocpo_view'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--blue">
							<i class="fa fa-certificate"></i>
						</div>
						<strong>Payment Orders</strong>
						<span>View PPO / GPO / CPO Details</span>
					</a>
				</div>
				<div class="col-sm-4 col-xs-12" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('pension/final_payment_cases'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--purple">
							<i class="fa fa-search"></i>
						</div>
						<strong>Track Case Stages</strong>
						<span>5-Stage Processing Status</span>
					</a>
				</div>
			</div>

			<!-- Pensioner Personal Case Summary -->
			<div class="portal-card">
				<div class="portal-card-header" style="display: flex; justify-content: space-between; align-items: center;">
					<h3 class="portal-card-title" style="margin: 0;"><i class="fa fa-list-alt"></i> My Pension Case Details</h3>
					<a href="<?php echo base_url('pension/logout'); ?>" class="btn btn-default btn-xs"><i class="fa fa-sign-out"></i> Sign Out</a>
				</div>
				<div class="portal-card-body">
					<table class="table table-bordered table-striped" style="margin-bottom: 0;">
						<tbody>
							<tr><td style="width: 35%; font-weight: 600;">Application Number</td><td><?php echo html_escape($appNo); ?></td></tr>
							<tr><td style="font-weight: 600;">Pensioner Name</td><td><?php echo html_escape($pName); ?></td></tr>
							<tr><td style="font-weight: 600;">PPO Number</td><td><?php echo html_escape($ppoNo !== '' ? $ppoNo : 'Pending / See Intimation'); ?></td></tr>
							<tr><td style="font-weight: 600;">Office Where Last Worked</td><td><?php echo html_escape($psaName !== '' ? $psaName : 'N/A'); ?></td></tr>
							<tr><td style="font-weight: 600;">Treasury (Pension / Gratuity)</td><td><?php echo html_escape(($treasPen ?: 'N/A') . ' / ' . ($treasGrat ?: 'N/A')); ?></td></tr>
							<tr><td style="font-weight: 600;">Dispatch Records Logged</td><td><?php echo $dispatchCnt; ?> dispatch entry(s)</td></tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
