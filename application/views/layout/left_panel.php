<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * SANJOG 2.0 - Left Navigation Tree & Citizen Services Sidebar
 * Modern 2026 aesthetics with crisp vector icons, smooth collapsible tree,
 * elevated action cards, and external portals for the authentic AG Bengal portal.
 */
?>
<div class="modern-tree-card on-site-tree">
    <div class="tree-header-badge">
        <i class="fa fa-sitemap" aria-hidden="true"></i>
        <span><?php echo $this->lang->line('tab_on_this_site'); ?></span>
    </div>
    <div id="tree">
        <ul id="menu-group-1" class="nav menu">  
            <!-- 1. Citizens' Charter -->
            <li>
                <a href="<?php echo AGAE_BASE_URL ?>page/citizens-charter">
                    <span class="tree-cat-icon"><i class="fa fa-id-card-o" aria-hidden="true"></i></span>
                    <span class="lbl"><?php echo $this->lang->line('citizen_charter'); ?></span>                      
                    <span class="tree-action-arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span>
                </a>
            </li>

            <!-- 2. Working Hours -->
            <li>
                <a href="<?php echo AGAE_BASE_URL?>page/working-hours">
                    <span class="tree-cat-icon"><i class="fa fa-clock-o" aria-hidden="true"></i></span>
                    <span class="lbl"><?php echo $this->lang->line('working_hrs_list'); ?></span>                      
                    <span class="tree-action-arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span>
                </a>
            </li>

            <!-- 3. Right to Information Act -->
            <li>
                <a href="<?php echo AGAE_BASE_URL?>page/right-to-information">
                    <span class="tree-cat-icon"><i class="fa fa-balance-scale" aria-hidden="true"></i></span>
                    <span class="lbl"><?php echo $this->lang->line('right_to_info_act'); ?></span>                      
                    <span class="tree-action-arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span>
                </a>
            </li>

            <!-- 4. Publications & Reports -->
            <li>
                <a href="<?php echo AGAE_BASE_URL.'page/annual-accounts-and-reports'?>">
                    <span class="tree-cat-icon"><i class="fa fa-book" aria-hidden="true"></i></span>
                    <span class="lbl"><?php echo $this->lang->line('publication'); ?></span>                      
                    <span class="tree-action-arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span>
                </a>
            </li>

            <!-- 5. Phone & Mail Directory -->
            <li class="deeper parent">
                <a class="tree-parent collapsed" data-toggle="collapse" data-parent="#menu-group-1" href="#sub-5" aria-expanded="false">
                    <span class="tree-cat-icon"><i class="fa fa-phone-square" aria-hidden="true"></i></span>
                    <span class="lbl"><?php echo $this->lang->line('phone_mail_directory'); ?></span>                      
                    <span class="tree-action-arrow"><i class="fa fa-chevron-down" aria-hidden="true"></i></span>
                </a>
                <ul class="children nav-child unstyled small collapse" id="sub-5">
                    <li>
                        <a href="http://cagofindia.delhi.nic.in/cagtel/" target="_blank" rel="noopener noreferrer">
                            <i class="fa fa-external-link child-marker" aria-hidden="true"></i>
                            <span class="lbl"><?php echo $this->lang->line('iaad_phone_directory'); ?></span> 
                        </a>
                    </li>
                    <li>
                        <a href="https://email.gov.in/" target="_blank" rel="noopener noreferrer">
                            <i class="fa fa-external-link child-marker" aria-hidden="true"></i>
                            <span class="lbl"><?php echo $this->lang->line('iaad_mail_srvr'); ?></span> 
                        </a>
                    </li>
                </ul>
            </li>

            <!-- 6. Circulars & Office Orders -->
            <li class="deeper parent">
                <a class="tree-parent collapsed" data-toggle="collapse" data-parent="#menu-group-1" href="#sub-6" aria-expanded="false">
                    <span class="tree-cat-icon"><i class="fa fa-file-text-o" aria-hidden="true"></i></span>
                    <span class="lbl"><?php echo $this->lang->line('crclr_ofc_ordr'); ?></span>                      
                    <span class="tree-action-arrow"><i class="fa fa-chevron-down" aria-hidden="true"></i></span>
                </a>
                <ul class="children nav-child unstyled small collapse" id="sub-6">
                    <li>
                        <a href="<?php echo AGAE_BASE_URL ?>circular_office_order">
                            <i class="fa fa-angle-right child-marker" aria-hidden="true"></i>
                            <span class="lbl"><?php echo $this->lang->line('agae'); ?></span> 
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo AGGSSA_BASE_URL ?>circular_office_order">
                            <i class="fa fa-angle-right child-marker" aria-hidden="true"></i>
                            <span class="lbl"><?php echo $this->lang->line('pr_ag_ssa'); ?></span> 
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo AGERSA_BASE_URL ?>circular_office_order">
                            <i class="fa fa-angle-right child-marker" aria-hidden="true"></i>
                            <span class="lbl"><?php echo $this->lang->line('age_rsa'); ?></span> 
                        </a>
                    </li>
                </ul>
            </li>

            <!-- 7. Media Releases -->
            <li class="deeper parent">
                <a class="tree-parent collapsed" data-toggle="collapse" data-parent="#menu-group-1" href="#sub-9" aria-expanded="false">
                    <span class="tree-cat-icon"><i class="fa fa-newspaper-o" aria-hidden="true"></i></span>
                    <span class="lbl"><?php echo $this->lang->line('mda_rles'); ?></span>                      
                    <span class="tree-action-arrow"><i class="fa fa-chevron-down" aria-hidden="true"></i></span>
                </a>
                <ul class="children nav-child unstyled small collapse" id="sub-9">
                    <li>
                        <a href="<?php echo SITE_BASE_URL ?>press_release">
                            <i class="fa fa-angle-right child-marker" aria-hidden="true"></i>
                            <span class="lbl"><?php echo $this->lang->line('prs_rles'); ?></span> 
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_BASE_URL ?>news">
                            <i class="fa fa-angle-right child-marker" aria-hidden="true"></i>
                            <span class="lbl"><?php echo $this->lang->line('nws_evnt'); ?></span> 
                        </a>
                    </li>
                </ul>
            </li>

            <!-- 8. Gallery -->
            <li class="deeper parent">
                <a class="tree-parent collapsed" data-toggle="collapse" data-parent="#menu-group-1" href="#sub-10" aria-expanded="false">
                    <span class="tree-cat-icon"><i class="fa fa-picture-o" aria-hidden="true"></i></span>
                    <span class="lbl"><?php echo $this->lang->line('pic_vdo_glry'); ?></span>                      
                    <span class="tree-action-arrow"><i class="fa fa-chevron-down" aria-hidden="true"></i></span>
                </a>
                <ul class="children nav-child unstyled small collapse" id="sub-10">
                    <li>
                        <a href="<?php echo base_url('gallery')?>">
                            <i class="fa fa-angle-right child-marker" aria-hidden="true"></i>
                            <span class="lbl"><?php echo $this->lang->line('photo_glry'); ?></span> 
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('gallery/video')?>">
                            <i class="fa fa-angle-right child-marker" aria-hidden="true"></i>
                            <span class="lbl"><?php echo $this->lang->line('vdo_glry'); ?></span> 
                        </a>
                    </li>
                </ul>
            </li>

            <!-- 9. Pension & GPF Subscriber Corner -->
            <li class="deeper parent">
                <a class="tree-parent collapsed" data-toggle="collapse" data-parent="#menu-group-1" href="#sub-7" aria-expanded="false">
                    <span class="tree-cat-icon"><i class="fa fa-users" aria-hidden="true"></i></span>
                    <span class="lbl"><?php echo $this->lang->line('pnsion_gpf_subscriber_crnr'); ?></span>              
                    <span class="tree-action-arrow"><i class="fa fa-chevron-down" aria-hidden="true"></i></span>
                </a>
                <ul class="children nav-child unstyled small collapse" id="sub-7">
                    <li>
                        <a href="<?php echo AGAE_BASE_URL.'page/pensioners-corner'?>">
                            <i class="fa fa-angle-right child-marker" aria-hidden="true"></i>
                            <span class="lbl"><?php echo $this->lang->line('pensioners'); ?></span> 
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('subs/login'); ?>">
                            <i class="fa fa-angle-right child-marker" aria-hidden="true"></i>
                            <span class="lbl"><?php echo $this->lang->line('gpf_subscriber'); ?></span> 
                        </a>
                    </li>
                </ul>
            </li>

            <!-- 10. Complaint & Grievances -->
            <li class="deeper parent">
                <a class="tree-parent collapsed" data-toggle="collapse" data-parent="#menu-group-1" href="#sub-8" aria-expanded="false">
                    <span class="tree-cat-icon"><i class="fa fa-bullhorn" aria-hidden="true"></i></span>
                    <span class="lbl"><?php echo $this->lang->line('cmpln_griev'); ?></span>                      
                    <span class="tree-action-arrow"><i class="fa fa-chevron-down" aria-hidden="true"></i></span>
                </a>
                <ul class="children nav-child unstyled small collapse" id="sub-8">
                    <li>
                        <a href="http://cagofindia.delhi.nic.in/cmis/main.asp" target="_blank" rel="noopener noreferrer">
                            <i class="fa fa-external-link child-marker" aria-hidden="true"></i>
                            <span class="lbl"><?php echo $this->lang->line('register_cmplnt'); ?></span> 
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_BASE_URL ?>survey">
                            <i class="fa fa-angle-right child-marker" aria-hidden="true"></i>
                            <span class="lbl"><?php echo $this->lang->line('pst_fdbck'); ?></span> 
                        </a>
                    </li>
                </ul>
            </li>
        </ul>          
    </div>      
</div>

<!-- Left Quick Service Action Cards -->
<div class="left-action-cards-wrap" role="navigation" aria-label="Quick Entitlement Tracking Services">
    <a href="<?php echo SITE_BASE_URL ?>pension/final_payment_cases" class="left-action-card pension-theme">
        <div class="left-action-card-icon"><i class="fa fa-id-card-o" aria-hidden="true"></i></div>
        <div class="left-action-card-content">
            <span class="left-action-tag"><?php echo $this->lang->line('left_tag_pension') ?: 'Pension Tracking'; ?></span>
            <span class="left-action-card-text"><?php echo $this->lang->line('status_for_pension_cases'); ?></span>
        </div>
        <i class="fa fa-chevron-right left-action-card-arrow" aria-hidden="true"></i>
    </a>
    <a href="<?php echo SITE_BASE_URL ?>gpf/final_payment_cases" class="left-action-card gpf-theme">
        <div class="left-action-card-icon"><i class="fa fa-calculator" aria-hidden="true"></i></div>
        <div class="left-action-card-content">
            <span class="left-action-tag"><?php echo $this->lang->line('left_tag_gpf') ?: 'GPF Entitlement'; ?></span>
            <span class="left-action-card-text"><?php echo $this->lang->line('status_for_GPF_final_payment_cases'); ?></span>
        </div>
        <i class="fa fa-chevron-right left-action-card-arrow" aria-hidden="true"></i>
    </a>
    <a href="<?php echo AGAE_BASE_URL?>page/annual-accounts-and-reports" class="left-action-card accounts-theme">
        <div class="left-action-card-icon"><i class="fa fa-bar-chart" aria-hidden="true"></i></div>
        <div class="left-action-card-content">
            <span class="left-action-tag"><?php echo $this->lang->line('left_tag_accounts') ?: 'State Accounts'; ?></span>
            <span class="left-action-card-text"><?php echo $this->lang->line('latest_annual_accounts'); ?></span>
        </div>
        <i class="fa fa-chevron-right left-action-card-arrow" aria-hidden="true"></i>
    </a>
    <a href="<?php echo AGGSSA_BASE_URL?>page/audit-reports" class="left-action-card audit1-theme">
        <div class="left-action-card-icon"><i class="fa fa-file-text-o" aria-hidden="true"></i></div>
        <div class="left-action-card-content">
            <span class="left-action-tag"><?php echo $this->lang->line('left_tag_audit1') ?: 'Audit-I Reports'; ?></span>
            <span class="left-action-card-text"><?php echo $this->lang->line('latest_audit_report'); ?></span>
        </div>
        <i class="fa fa-chevron-right left-action-card-arrow" aria-hidden="true"></i>
    </a>
    <a href="<?php echo AGERSA_BASE_URL?>page/audit-reports" class="left-action-card audit2-theme">
        <div class="left-action-card-icon"><i class="fa fa-balance-scale" aria-hidden="true"></i></div>
        <div class="left-action-card-content">
            <span class="left-action-tag"><?php echo $this->lang->line('left_tag_audit2') ?: 'Audit-II Reports'; ?></span>
            <span class="left-action-card-text"><?php echo $this->lang->line('latest_audit_report_ersa'); ?></span>
        </div>
        <i class="fa fa-chevron-right left-action-card-arrow" aria-hidden="true"></i>
    </a>
</div>

<!-- Left External Government Portals Cards -->
<div class="left-external-cards-wrap" role="navigation" aria-label="Official External Portals">
    <a href="https://bhavishya.nic.in/Login.aspx" target="_blank" rel="noopener noreferrer" class="left-ext-portal-card saffron">
        <div class="ext-card-icon"><i class="fa fa-user-circle" aria-hidden="true"></i></div>
        <div class="ext-card-details">
            <span class="ext-card-title"><?php echo $this->lang->line('bhavishya_login'); ?></span>
            <span class="ext-card-subtitle"><?php echo $this->lang->line('ext_sub_pension') ?: 'Pension Sanction &amp; Tracking'; ?></span>
        </div>
        <i class="fa fa-external-link ext-card-arrow" aria-hidden="true"></i>
    </a>
    <a href="https://eprocure.gov.in/cppp/" target="_blank" rel="noopener noreferrer" class="left-ext-portal-card navy">
        <div class="ext-card-icon"><i class="fa fa-gavel" aria-hidden="true"></i></div>
        <div class="ext-card-details">
            <span class="ext-card-title"><?php echo $this->lang->line('cpp_prtl_lgin'); ?></span>
            <span class="ext-card-subtitle"><?php echo $this->lang->line('ext_sub_procurement') ?: 'Central Public Procurement'; ?></span>
        </div>
        <i class="fa fa-external-link ext-card-arrow" aria-hidden="true"></i>
    </a>
    <a href="https://pfms.nic.in/Users/LoginDetails/NewLayoutLogin.aspx" target="_blank" rel="noopener noreferrer" class="left-ext-portal-card blue">
        <div class="ext-card-icon"><i class="fa fa-university" aria-hidden="true"></i></div>
        <div class="ext-card-details">
            <span class="ext-card-title"><?php echo $this->lang->line('pfms_lgin'); ?></span>
            <span class="ext-card-subtitle"><?php echo $this->lang->line('ext_sub_pfms') ?: 'Public Financial Management'; ?></span>
        </div>
        <i class="fa fa-external-link ext-card-arrow" aria-hidden="true"></i>
    </a>
</div>

<!-- Modern Quick External Links Directory -->
<div class="modern-quicklinks-card" role="navigation" aria-label="Important External Quick Links">
    <div class="tree-header-badge quicklinks">
        <i class="fa fa-external-link-square" aria-hidden="true"></i>
        <span><?php echo $this->lang->line('quick_links'); ?></span>
    </div>
    <ul>
        <li><a href="https://www.cag.gov.in/" target="_blank" rel="noopener noreferrer"><span><?php echo $this->lang->line('c_ag_of_india'); ?></span> <i class="fa fa-external-link" aria-hidden="true"></i></a></li>
        <li><a href="https://www.cag.gov.in/content/AG%27s-offices" target="_blank" rel="noopener noreferrer"><span><?php echo $this->lang->line('accountanta_general_website'); ?></span> <i class="fa fa-external-link" aria-hidden="true"></i></a></li>
        <li><a href="https://www.india.gov.in/" target="_blank" rel="noopener noreferrer"><span><?php echo $this->lang->line('national_portal_of_india'); ?></span> <i class="fa fa-external-link" aria-hidden="true"></i></a></li>
        <li><a href="http://www.intosai.org/" target="_blank" rel="noopener noreferrer"><span><?php echo $this->lang->line('intosai'); ?></span> <i class="fa fa-external-link" aria-hidden="true"></i></a></li>
        <li><a href="http://asosai.org/asosai/" target="_blank" rel="noopener noreferrer"><span><?php echo $this->lang->line('asosai'); ?></span> <i class="fa fa-external-link" aria-hidden="true"></i></a></li>
        <li><a href="https://www.finmin.nic.in/" target="_blank" rel="noopener noreferrer"><span><?php echo $this->lang->line('ministry_of_finance').', '.$this->lang->line('govt_of_india'); ?></span> <i class="fa fa-external-link" aria-hidden="true"></i></a></li>
        <li><a href="http://www.wbfin.nic.in/" target="_blank" rel="noopener noreferrer"><span><?php echo $this->lang->line('finance_department').', '.$this->lang->line('govt_of_wb'); ?></span> <i class="fa fa-external-link" aria-hidden="true"></i></a></li>
        <li><a href="https://www.rbi.org.in/" target="_blank" rel="noopener noreferrer"><span><?php echo $this->lang->line('RBI'); ?></span> <i class="fa fa-external-link" aria-hidden="true"></i></a></li>
        <li><a href="http://dopt.gov.in/" target="_blank" rel="noopener noreferrer"><span><?php echo $this->lang->line('personal_and_training').', '.$this->lang->line('govt_of_india'); ?></span> <i class="fa fa-external-link" aria-hidden="true"></i></a></li>
    </ul>
</div>
