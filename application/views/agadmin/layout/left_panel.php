<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$admin_details = array();
$admin_type = '';
$uri_seg_1 = $this->uri->segment(2);

if($this->session->userdata('admin_details')){
	$admin_details = $this->session->userdata('admin_details');
	$admin_type = strtolower((string)($admin_details['admin_type_name'] ?? ''));
}else{
	redirect(ADMIN_BASE_URL);
}
?>
<div class="span3" id="sidebar" style="margin: 1em 0em;">
	<ul class="nav nav-list bs-docs-sidenav nav-collapse collapse">
		<li class="<?php echo $uri_seg_1 == 'dashboard' ? 'active' : ''; ?>">
			<a href="<?php echo ADMIN_BASE_URL; ?>dashboard"><i class="icon-chevron-right"></i> Admin Dashboard</a>
		</li>
		<li class="<?php echo $uri_seg_1 == 'pages' ? 'active' : ''; ?>">
			<a href="<?php echo ADMIN_BASE_URL; ?>pages"><i class="icon-chevron-right"></i> CMS Pages</a>
		</li>
		<li class="<?php echo $uri_seg_1 == 'administration' ? 'active' : ''; ?>">
			<a href="<?php echo ADMIN_BASE_URL; ?>administration/circular_office_order"><i class="icon-chevron-right"></i> Circulars &amp; Orders</a>
		</li>
		<li class="<?php echo $uri_seg_1 == 'gpf' ? 'active' : ''; ?>">
			<a href="<?php echo ADMIN_BASE_URL; ?>gpf/missingcract"><i class="icon-chevron-right"></i> GPF Missing Credits</a>
		</li>
		<li class="<?php echo $uri_seg_1 == 'feedback' ? 'active' : ''; ?>">
			<a href="<?php echo ADMIN_BASE_URL; ?>feedback"><i class="icon-chevron-right"></i> Grievance &amp; Feedback</a>
		</li>
		<li class="<?php echo $uri_seg_1 == 'profile' ? 'active' : ''; ?>">
			<a href="<?php echo ADMIN_BASE_URL; ?>profile"><i class="icon-chevron-right"></i> Profile &amp; 2FA MFA</a>
		</li>
		<li>
			<a href="<?php echo ehrms_portal_url(); ?>" target="_blank" rel="noopener noreferrer"><i class="icon-chevron-right"></i> e-HRMS 2.0 Portal &nearr;</a>
		</li>
	</ul>
</div>
