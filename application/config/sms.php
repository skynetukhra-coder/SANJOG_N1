<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 - NIC SMS Gateway & Sandes API Configuration
 * Telecom Commercial Communications Customer Preference Regulations (TCCCPR) DLT Compliant
 * Gateway: https://smsgw.sms.gov.in/
 */

$config['sms_enabled']        = getenv('NIC_SMS_ENABLED') === 'true';
$config['sms_url']            = getenv('NIC_SMS_URL') ?: 'https://smsgw.sms.gov.in/failsafe/HttpLink';
$config['sms_username']       = getenv('NIC_SMS_USERNAME') ?: '';
$config['sms_pin']            = getenv('NIC_SMS_PIN') ?: '';
$config['sms_sender_id']      = getenv('NIC_SMS_SENDER_ID') ?: 'AGWBNG';
$config['sms_dlt_entity_id']  = getenv('NIC_SMS_DLT_ENTITY_ID') ?: '';

// Registered DLT Approved Templates & Format Strings
$config['sms_templates'] = [
    'otp' => [
        'dlt_id' => getenv('NIC_SMS_TEMPLATE_GPF_OTP') ?: '1407161500000000001',
        'text'   => 'Your SANJOG verification OTP is {#var#}. Valid for 10 minutes. Do not share with anyone. - O/o PAG (A&E) WB'
    ],
    'ppo_dispatch' => [
        'dlt_id' => getenv('NIC_SMS_TEMPLATE_PPO_DISPATCH') ?: '1407161500000000002',
        'text'   => 'Dear Pensioner, your PPO No {#var#} has been authorized and dispatched to {#var#} Treasury on {#var#}. - O/o PAG (A&E) WB'
    ],
    'gpf_missing_credit' => [
        'dlt_id' => '1407161500000000003',
        'text'   => 'Your missing credit claim for GPF A/C {#var#} for month {#var#} has been adjusted. - O/o PAG (A&E) WB'
    ],
    'leave_sanction' => [
        'dlt_id' => getenv('NIC_SMS_TEMPLATE_LEAVE_SANCTION') ?: '1407161500000000004',
        'text'   => 'Your leave application from {#var#} to {#var#} has been sanctioned. - O/o PAG (A&E) WB'
    ]
];
