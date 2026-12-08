<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * SANJOG 2.0 - Sovereign Employee & Cadre Gateway Suite (2026)
 * Replaces dated clipart and raw block buttons with an executive dual-card
 * personnel single-sign-on gateway adhering to GIGW 3.0 & WCAG 2.1 AA.
 */
?>
<div class="sanjog-gateway-wrapper">
    <!-- Breadcrumb Ribbon -->
    <div class="breadcrumb" role="navigation" aria-label="Breadcrumb">
        <a href="<?php echo base_url(); ?>"><i class="fa fa-home"></i> <?php echo $this->lang->line('home') ?: 'Home'; ?></a>
        <i class="fa fa-angle-right breadcrumb-separator" aria-hidden="true"></i>
        <a href="<?php echo base_url(); ?>"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a>
        <i class="fa fa-angle-right breadcrumb-separator" aria-hidden="true"></i>
        <span class="breadcrumb-active"><?php echo $this->lang->line('employee') ?: 'Employee'; ?> &raquo; <?php echo $this->lang->line('sanjog') ?: 'Sanjog'; ?></span>
    </div>

    <!-- Main Gateway Container -->
    <div class="gateway-main-card">
        <!-- Top Institutional Crest & Title Header -->
        <div class="gateway-header">
            <div class="gateway-brand-badge">
                <i class="fa fa-shield" aria-hidden="true"></i> <?php echo $this->lang->line('gateway_badge') ?: 'Official Personnel Gateway'; ?>
            </div>
            <h1 class="gateway-title"><?php echo $this->lang->line('gateway_title') ?: 'SANJOG Employee &amp; Cadre Portal'; ?></h1>
            <div class="gateway-trilingual-sub">
                <span>संयोग &bull; সংযোগ</span> &bull; <span><?php echo $this->lang->line('gateway_sub_integrated') ?: 'Integrated Personnel &amp; Cadre Administration Suite'; ?></span>
            </div>
            <p class="gateway-desc">
                <?php echo $this->lang->line('gateway_desc') ?: 'Authorized digital gateway for regular officers, departmental staff, and Divisional Accountants under the Indian Audit &amp; Accounts Department, West Bengal.'; ?>
            </p>
            <div class="gateway-trust-strip">
                <span class="trust-chip"><i class="fa fa-check-circle text-success" aria-hidden="true"></i> <?php echo $this->lang->line('gateway_trust_gigw') ?: 'GIGW 3.0 Certified'; ?></span>
                <span class="trust-chip"><i class="fa fa-lock text-primary" aria-hidden="true"></i> <?php echo $this->lang->line('gateway_trust_encryption') ?: '256-Bit TLS Encryption'; ?></span>
                <span class="trust-chip"><i class="fa fa-key text-warning" aria-hidden="true"></i> <?php echo $this->lang->line('gateway_trust_sso') ?: 'Secure Staff SSO'; ?></span>
            </div>
        </div>

        <!-- Executive Operations & Intelligence Ribbon -->
        <div class="gateway-intelligence-strip">
            <div class="intel-col intel-col--status">
                <span class="intel-pulse-indicator"></span>
                <span class="intel-label">Portal Status:</span>
                <strong class="intel-val text-success"><?php echo $this->lang->line('gateway_status_operational') ?: 'All Systems Operational'; ?></strong>
            </div>
            <div class="intel-divider hidden-xs"></div>
            <div class="intel-col intel-col--notice">
                <i class="fa fa-bullhorn text-warning" aria-hidden="true"></i>
                <span class="intel-label"><?php echo $this->lang->line('gateway_notice_label') ?: 'Notice:'; ?></span>
                <span class="intel-ticker-text"><?php echo $this->lang->line('gateway_notice_text') ?: 'Monthly Salary Payslips, GPF Ledgers &amp; Form-16 are available for download.'; ?></span>
            </div>
            <div class="intel-divider hidden-xs"></div>
            <div class="intel-col intel-col--help">
                <i class="fa fa-envelope text-primary" aria-hidden="true"></i>
                <span class="intel-label"><?php echo $this->lang->line('gateway_admin_support') ?: 'Admin Support:'; ?></span>
                <a href="mailto:sao1admn.wbl.ae@cag.gov.in" class="intel-link">sao1admn.wbl.ae@cag.gov.in</a>
            </div>
        </div>

        <!-- 2-Column Split Portal Selection Deck -->
        <div class="gateway-cards-grid">
            <!-- Portal 1: A&E Employee Portal (ESS) -->
            <div class="gateway-portal-card portal-card--ae">
                <div class="portal-card-body">
                    <div>
                        <div class="portal-badge-row">
                            <div class="portal-icon-chip portal-icon--blue">
                                <i class="fa fa-id-card" aria-hidden="true"></i>
                            </div>
                            <span class="portal-status-pill pill-blue">A&amp;E Main &amp; Branch</span>
                        </div>

                        <h3 class="portal-card-title"><?php echo $this->lang->line('gateway_ae_login') ?: 'A &amp; E Employee Login'; ?></h3>
                        <p class="portal-card-audience">
                            <?php echo $this->lang->line('gateway_ae_audience') ?: 'For officers and staff of <strong>O/o Principal Accountant General (A&amp;E), West Bengal</strong> (Treasury Buildings, Kolkata &amp; Branch Offices).'; ?>
                        </p>

                        <!-- 2x2 Feature Matrix Grid -->
                        <div class="portal-features-grid">
                            <div class="feature-box feature-box-blue">
                                <i class="fa fa-file-text-o" aria-hidden="true"></i>
                                <div class="feature-box-text">
                                    <strong><?php echo $this->lang->line('feature_payslips') ?: 'Payslips &amp; Salary'; ?></strong>
                                    <?php echo $this->lang->line('feature_payslips_sub') ?: 'Monthly slips &amp; annual statement'; ?>
                                </div>
                            </div>
                            <div class="feature-box feature-box-blue">
                                <i class="fa fa-calculator" aria-hidden="true"></i>
                                <div class="feature-box-text">
                                    <strong><?php echo $this->lang->line('feature_gpf') ?: 'GPF Ledger &amp; Claims'; ?></strong>
                                    <?php echo $this->lang->line('feature_gpf_sub') ?: 'Subscriptions &amp; missing credits'; ?>
                                </div>
                            </div>
                            <div class="feature-box feature-box-blue">
                                <i class="fa fa-calendar-check-o" aria-hidden="true"></i>
                                <div class="feature-box-text">
                                    <strong><?php echo $this->lang->line('feature_leave') ?: 'Leave Management'; ?></strong>
                                    <?php echo $this->lang->line('feature_leave_sub') ?: 'Apply, track &amp; view balances'; ?>
                                </div>
                            </div>
                            <div class="feature-box feature-box-blue">
                                <i class="fa fa-download" aria-hidden="true"></i>
                                <div class="feature-box-text">
                                    <strong><?php echo $this->lang->line('feature_form16') ?: 'Form-16 &amp; Service'; ?></strong>
                                    <?php echo $this->lang->line('feature_form16_sub') ?: 'Tax certs &amp; e-service records'; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Service Chips -->
                        <div class="portal-quick-chips">
                            <span class="quick-chip quick-chip--blue"><i class="fa fa-check"></i> <?php echo $this->lang->line('chip_monthly_slips') ?: 'Monthly Slips'; ?></span>
                            <span class="quick-chip quick-chip--blue"><i class="fa fa-check"></i> <?php echo $this->lang->line('chip_gpf_ledger') ?: 'GPF Ledger'; ?></span>
                            <span class="quick-chip quick-chip--blue"><i class="fa fa-check"></i> <?php echo $this->lang->line('chip_form16') ?: 'Form-16'; ?></span>
                            <span class="quick-chip quick-chip--blue"><i class="fa fa-check"></i> <?php echo $this->lang->line('chip_leave_desk') ?: 'Leave Desk'; ?></span>
                        </div>
                    </div>

                    <div class="portal-action-box">
                        <a href="<?php echo base_url('emp/login'); ?>" class="btn-gateway-action btn-gateway--blue">
                            <span><?php echo $this->lang->line('btn_access_ae') ?: 'Access A&amp;E Employee Portal'; ?></span>
                            <i class="fa fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Portal 2: DA Cadre Employee Portal -->
            <div class="gateway-portal-card portal-card--da">
                <div class="portal-card-body">
                    <div>
                        <div class="portal-badge-row">
                            <div class="portal-icon-chip portal-icon--amber">
                                <i class="fa fa-balance-scale" aria-hidden="true"></i>
                            </div>
                            <span class="portal-status-pill pill-amber">Works &amp; Divisions Cadre</span>
                        </div>

                        <h3 class="portal-card-title"><?php echo $this->lang->line('gateway_da_login') ?: 'DA Cadre Employee Login'; ?></h3>
                        <p class="portal-card-audience">
                            <?php echo $this->lang->line('gateway_da_audience') ?: 'For <strong>Divisional Accountants, DAEs &amp; Sr. DAs</strong> deployed across Public Works, Irrigation, and Rural Divisions.'; ?>
                        </p>

                        <!-- 2x2 Feature Matrix Grid -->
                        <div class="portal-features-grid">
                            <div class="feature-box feature-box-amber">
                                <i class="fa fa-briefcase" aria-hidden="true"></i>
                                <div class="feature-box-text">
                                    <strong><?php echo $this->lang->line('feature_cadre_profile') ?: 'Cadre Profile'; ?></strong>
                                    <?php echo $this->lang->line('feature_cadre_profile_sub') ?: 'Divisional posting &amp; service history'; ?>
                                </div>
                            </div>
                            <div class="feature-box feature-box-amber">
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <div class="feature-box-text">
                                    <strong><?php echo $this->lang->line('feature_apar') ?: 'APAR Submission'; ?></strong>
                                    <?php echo $this->lang->line('feature_apar_sub') ?: 'Annual performance assessment'; ?>
                                </div>
                            </div>
                            <div class="feature-box feature-box-amber">
                                <i class="fa fa-exchange" aria-hidden="true"></i>
                                <div class="feature-box-text">
                                    <strong><?php echo $this->lang->line('feature_transfers') ?: 'Transfers &amp; Seniority'; ?></strong>
                                    <?php echo $this->lang->line('feature_transfers_sub') ?: 'Gradation list &amp; mutual transfer'; ?>
                                </div>
                            </div>
                            <div class="feature-box feature-box-amber">
                                <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                <div class="feature-box-text">
                                    <strong><?php echo $this->lang->line('feature_cadre_exams') ?: 'Cadre Exams'; ?></strong>
                                    <?php echo $this->lang->line('feature_cadre_exams_sub') ?: 'Departmental exam schedules'; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Service Chips -->
                        <div class="portal-quick-chips">
                            <span class="quick-chip quick-chip--amber"><i class="fa fa-check"></i> <?php echo $this->lang->line('chip_cadre_profile') ?: 'Cadre Profile'; ?></span>
                            <span class="quick-chip quick-chip--amber"><i class="fa fa-check"></i> <?php echo $this->lang->line('chip_apar_desk') ?: 'APAR Desk'; ?></span>
                            <span class="quick-chip quick-chip--amber"><i class="fa fa-check"></i> <?php echo $this->lang->line('chip_gradation_list') ?: 'Gradation List'; ?></span>
                            <span class="quick-chip quick-chip--amber"><i class="fa fa-check"></i> <?php echo $this->lang->line('chip_exams_portal') ?: 'Exams Portal'; ?></span>
                        </div>
                    </div>

                    <div class="portal-action-box">
                        <a href="<?php echo base_url('emp_dacadre/login'); ?>" class="btn-gateway-action btn-gateway--amber">
                            <span><?php echo $this->lang->line('btn_access_da') ?: 'Access DA Cadre Portal'; ?></span>
                            <i class="fa fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Security & Administration Advisory Footer Strip -->
        <div class="gateway-footer-advisory">
            <div class="advisory-icon">
                <i class="fa fa-info-circle text-primary" aria-hidden="true"></i>
            </div>
            <div class="advisory-text">
                <strong><?php echo $this->lang->line('gateway_first_time_help') ?: 'First Time User or Need Assistance?'; ?></strong>
                <span><?php echo $this->lang->line('gateway_first_time_desc') ?: 'New employees must complete registration via the respective portal login page. Please ensure your registered mobile number and email ID are updated with the Administration section'; ?> (<a href="mailto:sao1admn.wbl.ae@cag.gov.in">sao1admn.wbl.ae@cag.gov.in</a>).</span>
            </div>
        </div>
    </div>
</div>
