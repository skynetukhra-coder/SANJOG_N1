<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 - MeriPehchan / e-Pramaan National SSO Configuration
 * National Single Sign-On Platform (MeitY / NIC)
 * https://epramaan.meripehchan.gov.in/
 */

$config['meripehchan_enabled']       = getenv('MERIPEHCHAN_ENABLED') === 'true';
$config['meripehchan_client_id']     = getenv('MERIPEHCHAN_CLIENT_ID') ?: '';
$config['meripehchan_client_secret'] = getenv('MERIPEHCHAN_CLIENT_SECRET') ?: '';
$config['meripehchan_redirect_uri']  = getenv('MERIPEHCHAN_REDIRECT_URI') ?: base_url('auth/meripehchan_callback');

$config['meripehchan_auth_url']      = 'https://epramaan.meripehchan.gov.in/openid/jwt/v1/auth';
$config['meripehchan_token_url']     = getenv('MERIPEHCHAN_ISSUER_URL') ?: 'https://epramaan.meripehchan.gov.in/openid/jwt/v1/token';
$config['meripehchan_userinfo_url']  = getenv('MERIPEHCHAN_USERINFO_URL') ?: 'https://epramaan.meripehchan.gov.in/openid/jwt/v1/userinfo';
$config['meripehchan_scopes']        = 'openid profile email';
