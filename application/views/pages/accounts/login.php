<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="row">
	<div class="col-xs-12">
		<div class="right-panel">
			<div class="breadcrumb" role="navigation" aria-label="Breadcrumb">
				<a href="<?php echo base_url()?>"><i class="fa fa-home" aria-hidden="true"></i> <?php echo $this->lang->line('home') ?: 'Home'; ?></a>
				<i class="fa fa-angle-right breadcrumb-separator" aria-hidden="true"></i>
				<a href="<?php echo base_url()?>"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a>
				<i class="fa fa-angle-right breadcrumb-separator" aria-hidden="true"></i>
				<span class="breadcrumb-active"><?php echo $this->lang->line('user_login') ?: 'Department &amp; Treasury Gateway'; ?></span>
			</div>

			<div class="sanjog-gateway-wrapper">
				<div class="gateway-main-card">
					<div class="gateway-header">
						<div class="gateway-brand-badge">
							<i class="fa fa-university" aria-hidden="true"></i>
							<span><?php echo $this->lang->line('gateway_trust_gigw') ?: 'GIGW 3.0 Certified'; ?></span>
						</div>
						<h1 class="gateway-title"><?php echo $this->lang->line('accounts_entitlement') ?: 'Accounts &amp; Entitlement'; ?> &mdash; <?php echo $this->lang->line('user_login') ?: 'Stakeholder Portals'; ?></h1>
						<p class="gateway-subtitle"><?php echo $this->lang->line('gateway_sub_integrated') ?: 'Integrated State Department, Treasury &amp; Drawing Disbursing Officer (DDO) Gateway'; ?></p>
					</div>

					<div class="gateway-cards-grid">
					<div class="gateway-portal-card portal-card--ae">
						<div class="portal-card-body">
							<div>
								<div class="portal-badge-row">
									<div class="portal-icon-chip portal-icon--blue"><i class="fa fa-building" aria-hidden="true"></i></div>
									<span class="portal-status-pill pill-blue"><?php echo $this->lang->line('for_dept') ?: 'State Departments'; ?></span>
								</div>
								<h3 class="portal-card-title"><?php echo $this->lang->line('department_login') ?: 'Department Login'; ?></h3>
								<p class="portal-card-audience">Submit &amp; verify AC/DC bills, Grant-in-Aid, Monthly Civil Accounts, Reconciliation &amp; Warning Slips.</p>
							</div>
							<a href="<?php echo base_url('department/login'); ?>" class="s-card-btn">
								<span><?php echo $this->lang->line('department_login') ?: 'Department Login'; ?> &raquo;</span>
								<i class="fa fa-arrow-circle-right" aria-hidden="true"></i>
							</a>
						</div>
					</div>

					<div class="gateway-portal-card portal-card--da">
						<div class="portal-card-body">
							<div>
								<div class="portal-badge-row">
									<div class="portal-icon-chip portal-icon--amber"><i class="fa fa-university" aria-hidden="true"></i></div>
									<span class="portal-status-pill pill-amber"><?php echo $this->lang->line('footer_ddo_treasury') ?: 'Treasuries &amp; DDOs'; ?></span>
								</div>
								<h3 class="portal-card-title"><?php echo $this->lang->line('treasury_login') ?: 'Treasury Login'; ?></h3>
								<p class="portal-card-audience">Access Treasury Inspection Reports, Correction Slips, OB Suspense, and Account Audit Compliance.</p>
								<p style="margin-top:10px;"><a href="<?php echo base_url('ddo/login'); ?>" class="small-anchor"><i class="fa fa-users" aria-hidden="true"></i> DDO Portal Login &raquo;</a></p>
							</div>
							<a href="<?php echo base_url('treasury/login'); ?>" class="s-card-btn">
								<span><?php echo $this->lang->line('treasury_login') ?: 'Treasury Login'; ?> &raquo;</span>
								<i class="fa fa-arrow-circle-right" aria-hidden="true"></i>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>