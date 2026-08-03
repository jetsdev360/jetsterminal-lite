<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cron extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		date_default_timezone_set('Asia/Bangkok');
		$this->load->library('session');
		$this->load->library('JalinApi');
		$this->load->helper('url');
	}

	private function _require_jalin()
	{
		if ($this->session->userdata('posisi') !== 'JALIN') {
			show_error('Akses ditolak. Menu ini hanya untuk user JALIN.', 403);
		}
	}

	public function index()
	{
		$this->_require_jalin();

		// #region agent log
		try {
			file_put_contents(
				'/home/ubuntu/jetsterminal/mdr/.cursor/debug-4b53eb.log',
				json_encode(array(
					'sessionId' => '4b53eb',
					'runId' => 'jalin-cron-sidebar',
					'hypothesisId' => 'H3',
					'location' => 'Setting/Cron.php:index',
					'message' => 'cron_page_loaded',
					'data' => array(
						'user_id' => $this->session->userdata('user_id'),
						'posisi' => $this->session->userdata('posisi'),
					),
					'timestamp' => round(microtime(true) * 1000),
				)) . "\n",
				FILE_APPEND
			);
		} catch (Exception $e) {
		}
		// #endregion

		$data = array();
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('Setting/Cron', $data);
		$this->load->view('templates/page_footer', $data);
	}

	public function run_autoreceived()
	{
		$this->_require_jalin();
		return $this->_run_cron_api('/api/v1/autoreceived', 'AUTO_RECEIVED');
	}

	public function run_autoexpired()
	{
		$this->_require_jalin();
		return $this->_run_cron_api('/api/v1/autoexpired', 'AUTO_EXPIRED');
	}

	private function _run_cron_api($url, $module)
	{
		$result = $this->jalinapi->getDataFromApi($url, array());
		$decoded = json_decode($result, true);

		if (!is_array($decoded)) {
			$response = array(
				'status' => 'failed',
				'error' => is_string($result) && trim($result) !== '' ? trim($result) : 'Respon API tidak valid',
			);
		} else {
			$response = $decoded;
		}

		$user_id = $this->session->userdata('user_id');
		$auditStatus = isset($response['status']) ? strtoupper($response['status']) : 'UNKNOWN';
		$this->jalinapi->audit("RUN {$module} {$auditStatus}", $module, $user_id);

		// #region agent log
		try {
			file_put_contents(
				'/home/ubuntu/jetsterminal/mdr/.cursor/debug-70fab4.log',
				json_encode(array(
					'sessionId' => '70fab4',
					'runId' => 'setting-cron-ui',
					'hypothesisId' => 'H1',
					'location' => 'Setting/Cron.php:_run_cron_api',
					'message' => 'cron_api_called',
					'data' => array(
						'url' => $url,
						'module' => $module,
						'user_id' => $user_id,
						'response_status' => isset($response['status']) ? $response['status'] : null,
					),
					'timestamp' => round(microtime(true) * 1000),
				)) . "\n",
				FILE_APPEND
			);
		} catch (Exception $e) {
		}
		// #endregion

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($response));
	}
}
