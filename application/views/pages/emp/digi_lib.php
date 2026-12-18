<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_left_panel', isset($header) ? $header : array()); ?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url(); ?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo;
				<a href="<?php echo SITE_BASE_URL; ?>emp/dashboard">Employee Portal</a> &raquo;
				Digital Library (eDastavez)
			</div>
			<?php echo sanjog_portal_backbar(base_url('emp/dashboard'), 'Employee Dashboard', 'Digital Library (eDastavez)'); ?>
			<h1 class="title">Digital Library &amp; Archives (eDastavez)</h1>
			<div class="page-details">
				<div class="alert alert-info" role="status">
					<i class="fa fa-book" aria-hidden="true"></i>
					<strong>Inauguration of Digital Library (eDastavez):</strong> Access digitized historical records, CAG West Bengal archives, and the internal e-Dastavez intranet repository.
				</div>
				<div class="row" style="margin-top:20px;">
					<div class="col-md-6 col-sm-12" style="margin-bottom:20px;">
						<div class="panel panel-primary">
							<div class="panel-heading"><strong><i class="fa fa-archive" aria-hidden="true"></i>&nbsp; Official Web Archives</strong></div>
							<div class="panel-body">
								<p>Browse historical notifications, legacy circulars, and archived publications of O/o Pr. AG (A&amp;E), West Bengal.</p>
								<a href="https://cag.gov.in/ae/west-bengal/en/page-ae-west-bengal-archives" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
									<i class="fa fa-external-link" aria-hidden="true"></i> Open CAG Archives
								</a>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-sm-12" style="margin-bottom:20px;">
						<div class="panel panel-success">
							<div class="panel-heading"><strong><i class="fa fa-database" aria-hidden="true"></i>&nbsp; eDastavez Digital Repository</strong></div>
							<div class="panel-body">
								<p>Connect to the internal eDastavez document repository (available on official office LAN / NIC VPN).</p>
								<a href="http://10.53.233.63" target="_blank" rel="noopener noreferrer" class="btn btn-success">
									<i class="fa fa-desktop" aria-hidden="true"></i> Launch eDastavez Intranet
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
