<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Digilocker_api extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->load->model('gpf_model');
		$this->load->model('audit_model');
		$this->load->library('digilocker_service');
		$this->language_id = 1;
	}

	private function _verify_digilocker_request($endpointTag) {
		if (!$this->digilocker_service->is_ready()) {
			return $this->output->set_content_type('application/json')
				->set_status_header(503)
				->set_output(json_encode([
					'status'  => 503,
					'message' => 'DigiLocker service is disabled or credentials are not configured.'
				]));
		}
		$queryData = $_GET;
		ksort($queryData);
		$canonicalPayload = json_encode($queryData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
		$rawQuery = (string)($_SERVER['QUERY_STRING'] ?? '');
		$providedHex = trim((string)($this->input->get_request_header('x-digilocker-hmac', true) ?? ''));
		$providedB64 = trim((string)($this->input->get_request_header('wb-dl-hmac', true) ?? ''));
		$secretKey = (string)(getenv('DIGILOCKER_SECRET_KEY') ?: '');
		$isValid = false;
		if ($providedHex !== '') {
			$isValid = $this->digilocker_service->verify_signature($canonicalPayload, $providedHex)
				|| ($rawQuery !== '' && $this->digilocker_service->verify_signature($rawQuery, $providedHex));
		} elseif ($providedB64 !== '' && $secretKey !== '') {
			$expectedB64 = base64_encode(hash_hmac('sha256', (string)$canonicalPayload, $secretKey));
			$isValid = hash_equals($expectedB64, $providedB64);
		}
		if (!$isValid) {
			$this->audit_model->log('DIGILOCKER_AUTH_FAILED', 'digilocker', $endpointTag, 'api', null, 'BLOCKED');
			return $this->output->set_content_type('application/json')
				->set_status_header(401)
				->set_output(json_encode([
					'status'  => 401,
					'message' => 'Unauthorized access.'
				]));
		}
		return null;
	}

	public function index() {
		return $this->output->set_content_type('application/json')
			    ->set_status_header(200)
			    ->set_output(json_encode([
			        'status'  => 'READY',
			        'service' => 'SANJOG 2.0 DigiLocker Issuer Gateway',
			        'org_id'  => 'IN-AGWB',
			        'active'  => $this->digilocker_service->is_ready()
			    ]));
	}

	public function get_gpf_details() { 
		try {
			if ($this->input->method() != 'get') {
				return $this->output->set_content_type('application/json')
					    ->set_status_header(405)
					    ->set_output(json_encode([
					    	'status' => 405,
					        'message' => 'Method not allowed.'
					    ]));
			}
			
			if ($authResp = $this->_verify_digilocker_request('gpf_details')) {
				return $authResp;
			}
			$this->load->library('m_pdf');
			$data = $_GET;

			$ac_code = preg_replace('/[^0-9]/', '', (string)($data['ac_code'] ?? ''));
			$series = preg_replace('/[^A-Za-z0-9]/', '', (string)($data['series'] ?? ''));
			$data['subscribers_data']['ac_code'] = $ac_code;
			$data['subscribers_data']['series'] = $series;
			$yearTs = isset($data['year']) ? strtotime((string)$data['year']) : false;
			$year = $yearTs ? date('Y-m-d', $yearTs) : "";

			if ($ac_code === '' || $series === '' || $year === '') {
				return $this->output->set_content_type('application/json')
						->set_status_header(400)
						->set_output(json_encode(['status' => 400, 'message' => 'Invalid GPF request parameters.']));
			}

			$data['subscribers_data']['ac_code'] = $ac_code;
			$data['subscribers_data']['series'] = $series;
							
			$data['f_year'] = date('d/m/Y',strtotime($year));
			$data['part_1'] = $this->gpf_model->get_subscribers_part_1($ac_code,$series,$year);
			$data['part_2'] = $this->gpf_model->get_subscribers_part_2($ac_code,$series,$year);	
			$data['part_3'] = $this->gpf_model->get_subscribers_part_3($ac_code,$series,$year);
			$data['part_4'] = $this->gpf_model->get_subscribers_part_4($ac_code,$series,$year);

			$data['subscribers_data']['dob'] = isset($data['part_1']['dob']) ? date('d/m/Y',strtotime($data['part_1']['dob'])) : "";
			$data['subscribers_data']['fst_nme'] = isset($data['part_1']['sub_name']) ? $data['part_1']['sub_name'] : "";
			$data['subscribers_data']['mid_nme'] = '';
			$data['subscribers_data']['lst_nme'] = '';
			$data['header']['name'] = $data['subscribers_data']['fst_nme'].' '.$data['subscribers_data']['mid_nme'].' '.$data['subscribers_data']['lst_nme'];
			$data['sign'] = $this->gpf_model->get_branch_officer_sign($series,$year);
			
			if (empty($data['part_1']) && empty($data['part_2']) && empty($data['part_3']) && empty($data['part_4'])) {
				return $this->output->set_content_type('application/json')
						->set_status_header(404)
						->set_output(json_encode([
							'status' => 404,
						    'message' => 'Document not found.',
						    'data' => ['docContent' => '']
						]));
			}

			$pdfFilePath ="ac_statement_".$series."_".$ac_code.'_'.str_replace('-','_',$year).'_'.time().".pdf";
			$pdf = $this->m_pdf->generate();
			$html = $this->load->view('pages/subs/account_statement_pdf_newQR',$data, true);
			$pdf->SetWatermarkText('THIS IS FOR INFORMATION ONLY');
			$pdf->watermark_font = 'DejaVuSansCondensed';
			$pdf->WriteHTML($html,0);
			$this->audit_model->log('DIGILOCKER_GPF_PULL', 'digilocker', $series . '/' . $ac_code, 'api', null, 'SUCCESS');
		
			return $this->output->set_content_type('application/json')
					->set_status_header(200)
				    ->set_output(json_encode([
				        'status' => 200,
				        'message' => 'Successfully.',
				        'data' => [
				        	'docContent' => base64_encode($pdf->Output($pdfFilePath, 'S')),
				        	'metadata' => ['series' => $series, 'ac_code' => $ac_code, 'f_year' => $data['f_year']]
				        ] 
				    ]));

		} catch (Exception $e) {
			return $this->output->set_content_type('application/json')
					->set_status_header(500)
					->set_output(json_encode([
						'status' => 500,
					    'message' => 'Something went wrong, please try again.'
					]));
        }
	}

	public function get_ppo_gpo_cpo_details() { 
		try {
			if ($this->input->method() != 'get') {
				return $this->output->set_content_type('application/json')
					    ->set_status_header(405)
					    ->set_output(json_encode([
					    	'status' => 405,
					        'message' => 'Method not allowed.'
					    ]));
			}
			if ($authResp = $this->_verify_digilocker_request('ppo_gpo_cpo')) {
				return $authResp;
			}
			$data = $_GET;

			$safeAppNo = preg_replace('/[^A-Za-z0-9_\-]/', '', (string)($data['application_no'] ?? ''));
			$document_type = isset($data['document_type']) ? $data['document_type'] : "";
			
			$doc_type = '';
			if ($document_type == 'PCPYO') {
				$doc_type = 'CPO';
			} else if ($document_type == 'GRPYO') {
				$doc_type = 'GPO';
			} else if ($document_type == 'PECER') {
				$doc_type = 'PPO';
			} else {
				return $this->output->set_content_type('application/json')
						->set_status_header(400)
						->set_output(json_encode([
							'status' => 400,
						    'message' => 'Invalid Document type.'
						]));
			}

			if ($safeAppNo === '') {
				return $this->output->set_content_type('application/json')
						->set_status_header(400)
						->set_output(json_encode(['status' => 400, 'message' => 'Invalid application number.']));
			}

			$certificateFile = $doc_type . '_' . $safeAppNo . '.pdf';
			$baseDir = realpath(FCPATH . 'pension/ppo');
			$resolvedFile = $baseDir ? realpath($baseDir . DIRECTORY_SEPARATOR . $certificateFile) : false;
			$certRecord = $this->gpf_model->get_ppo_gpo_cpo_certificate($safeAppNo);

			if (!empty($certRecord) && $baseDir && $resolvedFile && strpos($resolvedFile, $baseDir . DIRECTORY_SEPARATOR) === 0 && is_file($resolvedFile)) {
				$this->audit_model->log('DIGILOCKER_PPO_PULL', 'digilocker', $safeAppNo, 'api', null, 'SUCCESS');
				return $this->output->set_content_type('application/json')
						->set_status_header(200)
					    ->set_output(json_encode([
					        'status' => 200,
					        'message' => 'Successfully.',
					        'data' => [
					        	'docContent' => base64_encode((string)file_get_contents($resolvedFile)),
					        	'metadata' => ['application_no' => $safeAppNo, 'doc_type' => $doc_type]
					        ] 
					    ]));
			} else {
				return $this->output->set_content_type('application/json')
						->set_status_header(404)
						->set_output(json_encode([
							'status' => 404,
						    'message' => 'Document not found.',
						    'data' => ['docContent' => '']
						]));
			}
		} catch (Exception $e) {
			return $this->output->set_content_type('application/json')
					->set_status_header(500)
					->set_output(json_encode([
						'status' => 500,
					    'message' => 'Something went wrong, please try again.'
					]));
        }
	}

}