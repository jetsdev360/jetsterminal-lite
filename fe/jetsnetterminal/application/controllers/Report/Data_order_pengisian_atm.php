<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'controllers/Report/Order_pengisian_atm.php';

class data_order_pengisian_atm extends order_pengisian_atm
{
	private function _require_jalin()
	{
		if (strtoupper((string) $this->session->userdata('posisi')) !== 'JALIN') {
			show_404();
		}
	}

	public function index()
	{
		$this->_require_jalin();
		$this->_report_index('Report/data_order_pengisian_atm', 'Report/data_order_pengisian_atm_select2');
	}

	public function filter_options()
	{
		$this->_require_jalin();
		parent::filter_options();
	}

	public function debug_client_log()
	{
		$this->_require_jalin();

		$raw = file_get_contents('php://input');
		$payload = json_decode($raw, true);
		if (!is_array($payload)) {
			$payload = array();
		}

		// #region agent log
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', json_encode(array(
			'sessionId' => 'fb0872',
			'runId' => isset($payload['runId']) ? $payload['runId'] : 'edit-modal-debug',
			'hypothesisId' => isset($payload['hypothesisId']) ? $payload['hypothesisId'] : '',
			'location' => 'Data_order_pengisian_atm.php:debug_client_log',
			'message' => isset($payload['message']) ? $payload['message'] : '',
			'data' => isset($payload['data']) ? $payload['data'] : array(),
			'timestamp' => round(microtime(true) * 1000),
		)) . "\n", FILE_APPEND);
		// #endregion

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(array('status' => 'ok')));
	}

	public function update_status_order()
	{
		$this->_require_jalin();

		$ref_order = trim((string) $this->input->post('ref_order'));
		$status_order = trim((string) $this->input->post('status_order'));
		$allowed_statuses = array('Ordered', 'Approved', 'Received', 'Confirmed', 'Rejected', 'Cancel');

		if ($ref_order === '' || $status_order === '') {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(array(
					'status' => 'failed',
					'message' => 'Ref Order dan Status Order wajib diisi',
				)));
			return;
		}

		if (!in_array($status_order, $allowed_statuses, true)) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(array(
					'status' => 'failed',
					'message' => 'Status Order tidak valid',
				)));
			return;
		}

		$result = $this->jalinapi->postDataFromApi(
			'/api/v1/report/order_pengisian_atm/update_status_order',
			array(
				'ref_order' => $ref_order,
				'status_order' => $status_order,
			)
		);

		$this->output
			->set_content_type('application/json')
			->set_output($result);
	}
}
