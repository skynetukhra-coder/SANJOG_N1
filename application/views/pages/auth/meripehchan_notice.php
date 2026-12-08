<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="container" style="margin-top: 35px; margin-bottom: 50px;">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default" style="border-radius: 16px; border: 2px solid #cbd5e1; box-shadow: 0 15px 35px rgba(15,23,42,0.08); overflow: hidden;">
                <div class="panel-heading" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); color: #fff; padding: 22px 26px;">
                    <h3 class="panel-title" style="font-size: 20px; font-weight: 700;">
                        <i class="fa fa-shield" aria-hidden="true" style="margin-right: 8px;"></i>
                        MeriPehchan / e-Pramaan National SSO Gateway
                    </h3>
                    <div style="font-size: 13px; opacity: 0.9; margin-top: 5px;">
                        National Single Sign-On Platform • Government of India
                    </div>
                </div>
                <div class="panel-body" style="padding: 30px 28px; line-height: 1.7; font-size: 14.5px; color: #334155;">
                    <div class="alert alert-info" style="border-radius: 10px; border-left: 5px solid #2563eb; background: #eff6ff; color: #1e40af;">
                        <i class="fa fa-info-circle fa-lg" style="margin-right: 8px;"></i>
                        <strong>Integration Architecture Ready:</strong>
                        The architectural adapters, token exchange engines, and identity mapping tables for <em>MeriPehchan (e-Pramaan)</em> have been fully established in SANJOG 2.0.
                    </div>

                    <p>
                        Once the official Department <strong>Client ID</strong> and <strong>Client Secret</strong> are registered and provided from the 
                        <a href="https://epramaan.meripehchan.gov.in/" target="_blank" rel="noopener noreferrer" style="font-weight: 700; color: #2563eb;">e-Pramaan Onboarding Portal</a>, 
                        federated authentication will activate immediately for all AG West Bengal personnel and subscribers.
                    </p>

                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 18px 20px; margin: 20px 0;">
                        <strong style="color: #0f172a; display: block; margin-bottom: 8px;">Active Structural Configuration:</strong>
                        <ul style="margin: 0; padding-left: 20px; font-size: 13.5px; color: #475569;">
                            <li><strong>Target Portal:</strong> <?php echo strtoupper($portal); ?> Portal Gateway</li>
                            <li><strong>Authorized Redirect URI:</strong> <code><?php echo base_url('auth/meripehchan_callback'); ?></code></li>
                            <li><strong>Scopes Configured:</strong> <code>openid, profile, email</code></li>
                            <li><strong>Session &amp; Token Engine:</strong> OIDC JWT with SHA-256 State Guard</li>
                        </ul>
                    </div>

                    <div style="margin-top: 25px; display: flex; gap: 12px;">
                        <a href="<?php echo base_url('emp/login_page'); ?>" class="btn btn-primary" style="padding: 10px 22px; font-weight: 600; border-radius: 8px; background: #2563eb;">
                            <i class="fa fa-arrow-left"></i> Return to Standard Login
                        </a>
                        <a href="<?php echo base_url(); ?>" class="btn btn-default" style="padding: 10px 22px; font-weight: 600; border-radius: 8px;">
                            Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
