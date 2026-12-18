<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| SANJOG 2.0 Role & Nodal Officer Access Configuration
|--------------------------------------------------------------------------
| Centralizes section/officer IDs instead of scattering hardcoded employee
| identifiers across controllers and views. Can be overridden via env vars.
*/

$parsePanEnv = function ($envKey, $defaults = array()) {
    $raw = getenv($envKey);
    if ($raw === false || trim((string)$raw) === '') {
        return $defaults;
    }
    return array_values(array_filter(array_map('trim', explode(',', (string)$raw))));
};

$config['sanjog_rbac'] = array(
    'special_approvers' => $parsePanEnv('SANJOG_SPECIAL_APPROVER_IDS', array(
        'ACIPN6392E', 'BVOPB8179D', 'AUMPB6168Q',
        'ABMPN8092N', 'AEJPM4439C', 'ABVPC6794M', 'AFGPP1627K',
    )),
    'grievance_monitors' => $parsePanEnv('SANJOG_GRIEVANCE_MONITOR_IDS', array(
        'ABMPN8092N', 'AEJPM4439C', 'ABVPC6794M', 'AFGPP1627K', 'AUMPB6168Q',
    )),
    'doc_verifiers' => $parsePanEnv('SANJOG_DOC_VERIFIER_IDS', array(
        'ACIPN6392E', 'BVOPB8179D', 'AUMPB6168Q',
    )),
    'exam_verifier_primary'     => trim((string)(getenv('SANJOG_EXAM_VERIFIER_ID') ?: 'ACIPN6392E')),
    'passport_verifier_primary' => trim((string)(getenv('SANJOG_PASSPORT_VERIFIER_ID') ?: 'BVOPB8179D')),
);
