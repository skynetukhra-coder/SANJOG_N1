<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 - DigiLocker Document Issuer Configuration
 * National e-Governance Division (NeGD / MeitY)
 * https://digilocker.gov.in/
 */

$config['digilocker_enabled']          = getenv('DIGILOCKER_ENABLED') === 'true';
$config['digilocker_org_id']           = getenv('DIGILOCKER_ORG_ID') ?: 'IN-AGWB';
$config['digilocker_api_key']          = getenv('DIGILOCKER_API_KEY') ?: '';
$config['digilocker_secret_key']       = getenv('DIGILOCKER_SECRET_KEY') ?: '';
$config['digilocker_endpoint']         = getenv('DIGILOCKER_ENDPOINT') ?: 'https://digilocker.meripehchan.gov.in/public/oauth2/1/xml';
$config['digilocker_private_key_path'] = getenv('DIGILOCKER_RSA_PRIVATE_KEY_PATH') ?: 'application/config/keys/digilocker_private.pem';
$config['digilocker_public_key_path']  = getenv('DIGILOCKER_RSA_PUBLIC_KEY_PATH') ?: 'application/config/keys/digilocker_public.pem';

// Supported document type taxonomy for AG West Bengal
$config['digilocker_doctypes'] = [
    'GPFST' => 'General Provident Fund Annual Statement',
    'PENPO' => 'Pension Payment Order (PPO)',
    'FRM16' => 'Income Tax Form-16 Certificate'
];
