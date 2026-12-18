<?php 
$empid = isset($emp_data['empid']) ? $emp_data['empid']: '1';
$level_pay = isset($emp_data['level_pay']) ? $emp_data['level_pay']: '1';
$desig = isset($emp_data['desig']) ? $emp_data['desig']: '1';
$section = isset($emp_data['section']) ? $emp_data['section']: '1';
$rol_st = isset($emp_data['rol_st']) ? $emp_data['rol_st']: 'N';
?>
<div class="portal-sidebar-tree on-site-tree">
	<h3 class="sidebar-header">
		<i class="fa fa-user"></i>
		<span><?php echo isset($name) && !empty($name) ? htmlspecialchars($name) : "Employee Services"; ?></span>
	</h3>
	<div id="tree" class="span3">
		<ul id="menu-group-1" class="nav menu">  
			
			<li class="item-direct">
				<a class="tree-link" href="<?php echo SITE_BASE_URL?>emp/dashboard" style="font-weight:600;">
					<span class="sign"><i class="fa fa-lg fa-tachometer"></i></span>
					<span class="lbl"><?php echo $this->lang->line('my_dash') ?: 'My Dashboard'; ?></span>
				</a>
			</li>
			<li class="item-direct">
				<a class="tree-link" href="<?php echo SITE_BASE_URL?>emp/information">
					<span class="sign"><i class="fa fa-lg fa-user"></i></span>
					<span class="lbl"><?php echo $this->lang->line('my_information') ?: 'My Information'; ?></span>                      
				</a>
			</li>
			<li class="item-direct">
				<a class="tree-link ehrms-nav-highlight" href="<?php echo ehrms_portal_url(); ?>" target="_blank" rel="noopener noreferrer">
					<span class="sign"><i class="fa fa-lg fa-external-link"></i></span>
					<span class="lbl">e-HRMS 2.0 Portal (New HR)</span>
				</a>
			</li>
			<li class="item-direct">
				<a class="tree-link" href="<?php echo SITE_BASE_URL?>emp/administrative_order">
					<span class="sign"><i class="fa fa-lg fa-file-text-o"></i></span>
					<span class="lbl"><?php echo $this->lang->line('kms_document') ?: 'KMS Documents'; ?></span>                      
				</a>
			</li>
			<li class="deeper parent">
                    <a class="tree-parent" data-toggle="collapse" data-parent="#menu-group-1" href="#sub-2">
                        <span class="sign"><i class="fa fa-lg fa-caret-right"></i></span>
                        <span class="lbl"><?php echo $this->lang->line('office_document') ?: 'Office Documents'; ?></span>                      
                    </a>
                <ul class="children nav-child unstyled small collapse" id="sub-2">
                        <li>
                            <a href="<?php echo SITE_BASE_URL?>emp/notice_board">
								<span class="lbl">Notice Board</span>              
							</a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/circular">
								<span class="lbl"><?php echo $this->lang->line('circular_office_order') ?: 'Circular / Office Order'; ?></span>              
							</a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_BASE_URL?>emp/gradation">
								<span class="lbl"><?php echo $this->lang->line('gradation_list') ?: 'Gradation List'; ?></span>                      
							</a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/epabx">
								<span class="lbl"><?php echo $this->lang->line('epabx_extension') ?: 'EPABX Extensions'; ?></span>                   
							</a>
						</li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/employee_search">
								<span class="lbl">Search Employee</span>                   
							</a>
						</li>
						
						<?php if($desig == 'SR. ACCOUNTS OFFICER' ){ ?>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/hierarchy_bo">
								<span class="lbl">Hierarchy</span>                      
							</a>
						</li>
						<?php }else{ ?>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/hierarchy">
								<span class="lbl">Hierarchy</span>                      
							</a>
						</li>
						<?php } ?>
						
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/employee_charge_sec">
								<span class="lbl">Charge Allotment</span>                   
							</a>
						</li>
				</ul>
			</li>
			<li class="deeper parent">
                    <a class="tree-parent" data-toggle="collapse" data-parent="#menu-group-1" href="#sub-3">
                        <span class="sign"><i class="fa fa-lg fa-caret-right"></i></span>
                        <span class="lbl"><?php echo $this->lang->line('my_document') ?: 'My Documents'; ?></span>                      
                    </a>
                <ul class="children nav-child unstyled small collapse" id="sub-3">
                    <?php if($level_pay >= 8 ){ ?>
					   <li>
                            <a href="<?php echo SITE_BASE_URL?>emp/pending_works">
								<span class="lbl">Pending Works</span>                      
							</a>
                        </li>
					<?php } ?>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/message_box">
								<span class="lbl">Messages</span>                      
							</a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/documents">
								<span class="lbl">Orders</span>                      
							</a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/service_book">
								<span class="lbl">Service Book (Archive)</span>                      
							</a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/apar_booklet">
								<span class="lbl">APAR Booklet (Archive)</span>                      
							</a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/gpf_statement">
								<span class="lbl">GPF Statement</span>                      
							</a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/emp_form_sixteen">
								<span class="lbl">Form-16 Certificates</span>                      
							</a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/application_exam_info">
								<span class="lbl">Exam Application Status</span>                      
							</a>
						</li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/family">
								<span class="lbl">Family Members (Archive)</span>                      
							</a>
						</li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/loan_details">
								<span class="lbl">Loans &amp; Advances (Archive)</span>                      
							</a>
						</li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/bill_details">
								<span class="lbl">HR / LTC Bills (Archive)</span>                      
							</a>
						</li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/transfer_order">
								<span class="lbl">Transfer Orders (Archive)</span>                      
							</a>
						</li>
				</ul>
			</li>
			<?php if($section == 'IT SUPPORT CELL' && $rol_st == 'Y'){ ?>	
			<li class="deeper parent">
                    <a class="tree-parent" data-toggle="collapse" data-parent="#menu-group-1" href="#sub-4">
                        <span class="sign"><i class="fa fa-lg fa-caret-right"></i></span>
                        <span class="lbl">IT Support Cell</span>                      
                    </a>
                    <ul class="children nav-child unstyled small collapse" id="sub-4">					
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/emdbg_proc_bill">
                                <span class="lbl">Procurement Bills</span> 
                            </a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/emdbg_cons">
                                <span class="lbl">Consumables / Software</span> 
                            </a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/emdbg_all">
                                <span class="lbl">EMD and BG</span> 
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_BASE_URL?>emp/hardware_ser">
                                <span class="lbl">Hardware</span> 
                            </a>
                        </li>
					</ul>
			  </li>
			<?php } ?>
			
			
			<li class="deeper parent">
                    <a class="tree-parent" data-toggle="collapse" data-parent="#menu-group-1" href="#sub-5">
                        <span class="sign"><i class="fa fa-lg fa-caret-right"></i></span>
                        <span class="lbl"><?php echo $this->lang->line('my_leave') ?: 'My Leave'; ?></span>                      
                    </a>
                    <ul class="children nav-child unstyled small collapse" id="sub-5">
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/leave_improper">
                                <span class="lbl">Leave For Re-submission</span> 
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_BASE_URL?>emp/leave_credit_clrh">
                                <span class="lbl">CL / RH Balance</span> 
                            </a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/leave_credit_others">
                                <span class="lbl">Other Leave Balance</span> 
                            </a>
                        </li>
					</ul>
				</li>	
				<li class="deeper parent">
						<a class="tree-parent" data-toggle="collapse" data-parent="#menu-group-1" href="#sub-6">
							<span class="sign"><i class="fa fa-lg fa-caret-right"></i></span>
							<span class="lbl">Local Exam / NOC &amp; Archived HR</span>                      
						</a>
						<ul class="children nav-child unstyled small collapse" id="sub-6">
							<li>
								<a href="<?php echo ehrms_portal_url(); ?>" target="_blank" rel="noopener noreferrer">
									<span class="lbl">Apply CL / RH &amp; Leave (e-HRMS 2.0) &nearr;</span>
								</a>
							</li>
							<li>
								<a href="<?php echo SITE_BASE_URL?>emp/leave_application_clrh">
									<span class="lbl">CL / RH Forms (Archive)</span>                         
								</a>
							</li>
							<li>
								<a href="<?php echo SITE_BASE_URL?>emp/leave_application">
									<span class="lbl">Other Leave Forms (Archive)</span>                      
								</a>
							</li>
							<li>
								<a href="<?php echo SITE_BASE_URL?>emp/application">     
									<span class="lbl">Departmental Examination</span>                      
								</a>
							</li>	
							<li>
								<a href="<?php echo SITE_BASE_URL?>emp/application_exam_other">     
									<span class="lbl">Permission for Examination (Non-Deptl)</span>                      
								</a>
							</li>
							<li>
								<a href="<?php echo SITE_BASE_URL?>emp/foreign_visits">     
									<span class="lbl">NOC for VISA / Passport</span>                      
								</a>
							</li>
							<li>
								<a href="<?php echo SITE_BASE_URL?>emp/property_statement">
									<span class="lbl">Asset Declaration (Archive)</span>                      
								</a>
							</li>
						</ul>
				</li>
			<?php if(sanjog_has_special_role($empid, 'doc_verifiers')){ ?>				
				<li class="deeper parent">
						<a class="tree-parent" data-toggle="collapse" data-parent="#menu-group-1" href="#sub-7">
							<span class="sign"><i class="fa fa-lg fa-caret-right"></i></span>
							<span class="lbl">Document Verification</span>                      
						</a>
						<ul class="children nav-child unstyled small collapse" id="sub-7">
							<li>
								<a href="<?php echo SITE_BASE_URL?>emp/application_pending_permission_all">     
									<span class="lbl">Permission for Examination (Non-Deptl)</span>                      
								</a>
							</li>
							<li>
								<a href="<?php echo SITE_BASE_URL?>emp/application_pending_passport_all">     
									<span class="lbl">N.O.C. for Passport / VISA</span>                      
								</a>
							</li>
						</ul>
				</li>	
			<?php } ?>
			<?php if($level_pay >= 8 || $desig == 'PR. ACCOUNTANT GENERAL' || $desig == 'DY. ACCOUNTANT GENERAL' || $desig == 'SR.DY. ACCOUNTANT GENERAL' || $desig == 'SR. ACCOUNTS OFFICER' || $desig == 'ASSTT. ACCOUNTS OFFICER' || $desig == 'SUPERVISOR' ){ ?>
				<li class="deeper parent">
                    <a class="tree-parent" data-toggle="collapse" data-parent="#menu-group-1" href="#sub-8">
                        <span class="sign"><i class="fa fa-lg fa-caret-right"></i></span>
                        <span class="lbl">Leave Recommendation / Sanction</span>                      
                    </a>
                    <ul class="children nav-child unstyled small collapse" id="sub-8">
                        <li>
                            <a href="<?php echo SITE_BASE_URL?>emp/leave_pending_clrh">
                                <span class="lbl">CL / RH for Sanction</span>    
                            </a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/leave_pending_recommendation_all">
                                <span class="lbl">Other Leave for Recommendation</span>         
                            </a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/leave_sanctioned_all">
                                <span class="lbl">View Sanctioned Leave</span>      
                            </a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/application_pending_recommendation">
                                <span class="lbl">Recommendation Process</span>      
                            </a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/application_pending_permission">
                                <span class="lbl">Approval Process (Admin Sec)</span>      
                            </a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/transfer_release">
                                <span class="lbl">Transfer Process</span>      
                            </a>
                        </li>
					</ul>
				</li>
			
			<li class="item-direct">
					<a class="tree-link" href="<?php echo SITE_BASE_URL?>emp/leave_report">
						<span class="sign"><i class="fa fa-lg fa-bar-chart"></i></span>
						<span class="lbl">Leave Report (CL / RH)</span>                      
					</a>
			</li>
			<?php } ?>	
				<li class="deeper parent">
						<a class="tree-parent" data-toggle="collapse" data-parent="#menu-group-1" href="#sub-9">
							<span class="sign"><i class="fa fa-lg fa-caret-right"></i></span>
							<span class="lbl">Grievance / Feedback</span>                      
						</a>
						<ul class="children nav-child unstyled small collapse" id="sub-9">
							<?php if(($desig == 'ASSTT. ACCOUNTS OFFICER') && ($section == 'ADMINISTRATION-I' || $section == 'ACCOUNTS MISCELLANEOUS' || $section == 'FUND MISCELLANEOUS' || $section == 'PENSION COORDINATION' ||$section == 'IT SUPPORT CELL')){ ?>
							<li>
								<a href="<?php echo SITE_BASE_URL?>emp/feedback_filter">     
									<span class="lbl">All Grievance / Feedback</span>                      
								</a>
							</li>
							<?php } ?>
							<?php if($desig == 'DY. ACCOUNTANT GENERAL' || $desig == 'SR.DY. ACCOUNTANT GENERAL' || sanjog_has_special_role($empid, 'grievance_monitors') || !empty($this->session->userdata('is_grievance_admin'))){ ?>
							<li>
								<a href="<?php echo SITE_BASE_URL?>emp/grievance_all">     
									<span class="lbl">Grievance Process</span>                      
								</a>
							</li>
							<li>
								<a href="<?php echo SITE_BASE_URL?>emp/feedback_all">     
									<span class="lbl">Feedback Process</span>                      
								</a>
							</li>
							<?php } ?>
						</ul>
				</li>	
			
			<li class="deeper parent">
                    <a class="tree-parent" data-toggle="collapse" data-parent="#menu-group-1" href="#sub-10">
                        <span class="sign"><i class="fa fa-lg fa-caret-right"></i></span>
                        <span class="lbl">Utilities & Calculators</span>                      
                    </a>
                <ul class="children nav-child unstyled small collapse" id="sub-10">
                        <li>
                            <a href="<?php echo SITE_BASE_URL?>emp/retirement_pension">
								<span class="lbl">Retirement Benefits Calculator</span>                      
							</a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/encashment_leave">
								<span class="lbl">Leave Encashment Calculator</span>                      
							</a>
                        </li>
						<li>
                            <a href="<?php echo SITE_BASE_URL?>emp/apar_calculator">
								<span class="lbl">APAR Grade Calculator</span>                      
							</a>
                        </li>
				</ul>
			</li>
			<li class="item-direct">
				<a class="tree-link" href="<?php echo SITE_BASE_URL?>emp/logout">
					<span class="sign"><i class="fa fa-lg fa-sign-out"></i></span>
					<span class="lbl"><?php echo $this->lang->line('logout') ?: 'Logout'; ?></span>                      
				</a>
			</li>
		</ul>          
	</div>      
</div>
