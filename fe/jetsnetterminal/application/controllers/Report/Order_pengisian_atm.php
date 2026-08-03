<?php

defined('BASEPATH') or exit('No direct script access allowed');

class order_pengisian_atm extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		date_default_timezone_set("Asia/Bangkok");
		$this->load->library('curl');
		$this->load->library('JalinApi');
		$this->load->library('session');
		$this->load->helper('url');
	}

	private function _normalize_filter_value($value)
	{
		if ($value === null || $value === '' || $value === 'all') {
			return '';
		}
		return (string) $value;
	}

	private function _get_pooling_kode_bank($cabang_pooling, $table_databank)
	{
		if ($cabang_pooling === '' || empty($table_databank)) {
			return '';
		}
		foreach ($table_databank as $bank_item) {
			if (isset($bank_item->tipe) && strtolower($bank_item->tipe) === 'cabang_pooling'
				&& (string) $bank_item->kode_cabang === (string) $cabang_pooling) {
				return (string) $bank_item->kode_bank;
			}
		}
		return '';
	}

	private function _match_pooling($item, $cabang_pooling, $pooling_kode_bank, $table_databank, $jalin_view_all_filters, $kd_rcc)
	{
		if ($cabang_pooling !== '') {
			$matchPooling = (string) $item->sentra_kas === (string) $cabang_pooling;
			if (!$matchPooling && $pooling_kode_bank !== '' && !empty($table_databank)) {
				foreach ($table_databank as $bank_item) {
					if (isset($bank_item->tipe) && strtolower($bank_item->tipe) === 'cabang'
						&& (string) $bank_item->kode_bank === $pooling_kode_bank
						&& (string) $item->sentra_kas === (string) $bank_item->kode_cabang) {
						return true;
					}
				}
			}
			return $matchPooling;
		}
		if (!$jalin_view_all_filters) {
			return (string) $item->sentra_kas === (string) $kd_rcc;
		}
		return true;
	}

	private function _build_cascade_filter_options($cabang_pooling, $servicer, $table_datadepot, $table_databank, $posisi, $kd_rcc)
	{
		$jalin_view_all_filters = ($posisi === 'JALIN');
		$pooling_kode_bank = $this->_get_pooling_kode_bank($cabang_pooling, $table_databank);

		$servicer_options = array();
		$depot_options = array();

		if (!empty($table_datadepot)) {
			foreach ($table_datadepot as $item) {
				if (!$this->_match_pooling($item, $cabang_pooling, $pooling_kode_bank, $table_databank, $jalin_view_all_filters, $kd_rcc)) {
					continue;
				}

				if (isset($item->pjpur) && $item->pjpur !== '') {
					$servicer_options[(string) $item->pjpur] = array(
						'value' => (string) $item->pjpur,
						'label' => (string) $item->pjpur,
					);
				}

				$matchServicer = ($servicer === '')
					|| (isset($item->pjpur) && (string) $item->pjpur === (string) $servicer);
				if ($matchServicer) {
					$depot_options[(string) $item->depot_id] = array(
						'value' => (string) $item->depot_id,
						'label' => (string) $item->depot_id . ' - ' . (string) $item->nama_pjpur,
					);
				}
			}
		}

		$servicers = array_values($servicer_options);
		$depots = array_values($depot_options);
		usort($servicers, function ($a, $b) {
			return strcmp($a['label'], $b['label']);
		});
		usort($depots, function ($a, $b) {
			return strcmp($a['label'], $b['label']);
		});

		return array(
			'servicers' => $servicers,
			'depots' => $depots,
		);
	}

	public function filter_options()
	{
		$posisi = $this->session->userdata('posisi');
		$kd_rcc = $this->session->userdata('kd_rcc');
		$cabang_pooling = $this->_normalize_filter_value($this->input->get_post('cabang_pooling'));
		$servicer = $this->_normalize_filter_value($this->input->get_post('servicer'));

		if ($posisi === 'PJPUR') {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(array(
					'status' => 'success',
					'servicers' => array(),
					'depots' => array(),
				)));
			return;
		}

		$depotResult = $this->jalinapi->getDataFromApi('/api/v1/com/master_pjpur/list', array());
		$bankResult = $this->jalinapi->getDataFromApi('/api/v1/com/master_bank/list', array());

		$dtdepot = json_decode($depotResult);
		$dtbank = json_decode($bankResult);
		$table_datadepot = (isset($dtdepot->data) && $dtdepot->data !== null) ? $dtdepot->data : array();
		$table_databank = (isset($dtbank->data) && $dtbank->data !== null) ? $dtbank->data : array();

		$options = $this->_build_cascade_filter_options(
			$cabang_pooling,
			$servicer,
			$table_datadepot,
			$table_databank,
			$posisi,
			$kd_rcc
		);

		// #region agent log
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', json_encode(array(
			'sessionId' => 'fb0872',
			'runId' => 'cascade-filter',
			'hypothesisId' => 'H-CASCADE',
			'location' => 'Order_pengisian_atm.php:filter_options',
			'message' => 'ajax_filter_options',
			'data' => array(
				'cabang_pooling' => $cabang_pooling,
				'servicer' => $servicer,
				'servicer_count' => count($options['servicers']),
				'depot_count' => count($options['depots']),
				'posisi' => $posisi,
			),
			'timestamp' => round(microtime(true) * 1000),
		)) . "\n", FILE_APPEND);
		// #endregion

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(array(
				'status' => 'success',
				'servicers' => $options['servicers'],
				'depots' => $options['depots'],
			)));
	}

	public function index()
	{
		$this->_report_index('Report/order_pengisian_atm', 'Report/order_pengisian_atm_select2');
	}

	protected function _get_report_api_url()
	{
		return '/api/v1/report/order_pengisian_atm';
	}

	protected function _report_index($view_name, $select2_view = null)
	{
        // #region agent log
        $__pageT0 = microtime(true);
        $__filterT0 = microtime(true);
        // #endregion
        $posisi = $this->session->userdata('posisi');
        $ssr = $this->input->post('Search');

        $cabang_pooling = '';
        $depot_id_filter = '';
        $servicer = '';

        if ($posisi != "PJPUR") {
            $cabang_pooling = $this->_normalize_filter_value($this->input->post('cabang_pooling'));
            $depot_id_filter = $this->_normalize_filter_value($this->input->post('depot_id'));
            $servicer = $this->_normalize_filter_value($this->input->post('servicer'));
        }

        $var = array(
            'kd_rcc' => $this->session->userdata('kd_rcc'),
            'kode_bank' => $this->session->userdata('kode_bank'),
            'pjpur' => $this->session->userdata('depot_atm'),
            'posisi' => $posisi,
        );

        if (isset($ssr)) {
            $var['from_date'] = $this->input->post('from_date');
            $var['to_date'] = $this->input->post('to_date');
            $var['due_date_from'] = $this->input->post('due_date_from');
            $var['due_date_to'] = $this->input->post('due_date_to');
            $var['cabang_pooling'] = $cabang_pooling;
            $var['depot_id'] = $depot_id_filter;
            $var['servicer'] = $servicer;
        }

		// #region agent log
		$__reportT0 = microtime(true);
		// #endregion

		$parallelRequests = array();
		if ($posisi != "PJPUR") {
			$parallelRequests['depot'] = array(
				'url' => '/api/v1/com/master_pjpur/list',
				'data' => array(),
			);
			$parallelRequests['bank'] = array(
				'url' => '/api/v1/com/master_bank/list',
				'data' => array(),
			);
		}
		$parallelRequests['report'] = array(
			'url' => $this->_get_report_api_url(),
			'data' => $var,
		);
		$parallelResults = $this->jalinapi->multiRequest($parallelRequests);

		if ($posisi != "PJPUR") {
			$data['depot'] = $parallelResults['depot'] ?? '[]';
			$data['bank'] = $parallelResults['bank'] ?? '[]';
			// #region agent log
			file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', json_encode([
				'sessionId' => 'fb0872',
				'runId' => 'report-filter',
				'hypothesisId' => 'H1',
				'location' => 'Order_pengisian_atm.php:index',
				'message' => 'filter_apis_parallel_complete',
				'data' => [
					'ms' => round((microtime(true) - $__filterT0) * 1000, 2),
					'posisi' => $posisi,
				],
				'timestamp' => round(microtime(true) * 1000),
			]) . "\n", FILE_APPEND);
			// #endregion
		}

		$result = $parallelResults['report'] ?? '[]';
		$data['list'] = $result;
		// #region agent log
		$__listDecoded = json_decode($result);
		$__rowCount = (is_object($__listDecoded) && isset($__listDecoded->data) && is_array($__listDecoded->data)) ? count($__listDecoded->data) : null;
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', json_encode([
			'sessionId' => 'fb0872',
			'runId' => 'report-filter',
			'hypothesisId' => 'H2',
			'location' => 'Order_pengisian_atm.php:index',
			'message' => 'report_api_complete',
			'data' => [
				'ms' => round((microtime(true) - $__reportT0) * 1000, 2),
				'bytes' => is_string($result) ? strlen($result) : 0,
				'rowCount' => $__rowCount,
				'hasSearch' => isset($ssr),
				'from_date' => isset($var['from_date']) ? $var['from_date'] : null,
				'to_date' => isset($var['to_date']) ? $var['to_date'] : null,
				'cabang_pooling' => $cabang_pooling,
				'depot_id' => $depot_id_filter,
				'servicer' => $servicer,
				'posisi' => $posisi,
			],
			'timestamp' => round(microtime(true) * 1000),
		]) . "\n", FILE_APPEND);
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', json_encode([
			'sessionId' => 'fb0872',
			'runId' => 'report-filter',
			'hypothesisId' => 'H5',
			'location' => 'Order_pengisian_atm.php:index',
			'message' => 'controller_total_complete',
			'data' => [
				'ms' => round((microtime(true) - $__pageT0) * 1000, 2),
				'posisi' => $posisi,
			],
			'timestamp' => round(microtime(true) * 1000),
		]) . "\n", FILE_APPEND);
		// #endregion

		if ($posisi != "PJPUR") {
			$data['footer_scripts'] = $select2_view ?: 'Report/order_pengisian_atm_select2';
		}

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view($view_name, $data);
		$this->load->view('templates/page_footer', $data);
	}
}
