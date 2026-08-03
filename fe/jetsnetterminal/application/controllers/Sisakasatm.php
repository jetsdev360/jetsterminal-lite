<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sisakasatm extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		date_default_timezone_set('Asia/Bangkok');
		$this->load->library('session');
		$this->load->library('JalinApi');
		$this->load->helper('url');

		if (!$this->session->userdata('user_id')) {
			$this->session->set_flashdata('msg', 'Session Expired Or No Session Existed!');
			redirect(base_url('Auth'));
		}
	}

	public function index()
	{
		$var = array();
		$posisi = $this->session->userdata('posisi');
		$is_jalin = strtoupper((string) $posisi) === 'JALIN';

		if ($is_jalin) {
			$var['view'] = 'jalin';
		} elseif ($posisi === 'PJPUR') {
			$var['view'] = 'pjpur';
			$depot = $this->session->userdata('depot_atm');
			if (!empty($depot)) {
				$var['pjpur'] = $depot;
			}
		} else {
			$var['view'] = 'pjpur';
		}

		if ($this->input->get('ref_order')) {
			$var['ref_order'] = $this->input->get('ref_order');
		}

		$result = $this->jalinapi->getDataFromApi(
			'/api/v1/com/sisa_kas_atm/list',
			$var,
			$this->session->userdata('access_token')
		);
		$data['list'] = $result;
		$data['today'] = date('Y-m-d');
		$data['is_jalin'] = $is_jalin;
		$data['is_pjpur'] = strtoupper((string) $posisi) === 'PJPUR';
		$status_ps = strtolower((string) $this->session->userdata('status_ps'));
		$data['status_ps'] = $status_ps;
		$data['is_operator'] = $data['is_pjpur'] && $status_ps === 'operator';
		$data['is_supervisor'] = $data['is_pjpur'] && $status_ps === 'supervisor';

		$listDt = json_decode($result);
		$listCount = (is_object($listDt) && isset($listDt->data) && is_array($listDt->data)) ? count($listDt->data) : 0;
		// #region agent log
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-c3fb06.log', json_encode(array(
			'sessionId' => 'c3fb06',
			'runId' => 'pre-fix',
			'hypothesisId' => 'H5',
			'location' => 'Sisakasatm.php:index',
			'message' => 'sisakas_list_render_count',
			'data' => array(
				'user_id' => $this->session->userdata('user_id'),
				'posisi' => $posisi,
				'status_ps' => $status_ps,
				'is_operator' => $data['is_operator'],
				'is_supervisor' => $data['is_supervisor'],
				'depot_atm' => $this->session->userdata('depot_atm'),
				'list_count' => $listCount,
				'view' => isset($var['view']) ? $var['view'] : null,
			),
			'timestamp' => round(microtime(true) * 1000),
		)) . "\n", FILE_APPEND);
		// #endregion

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('sisakasatm', $data);
		$this->load->view('templates/page_footer', $data);
	}

	public function save()
	{
		$status_ps = strtolower((string) $this->session->userdata('status_ps'));
		if (strtoupper((string) $this->session->userdata('posisi')) !== 'PJPUR' || $status_ps !== 'operator') {
			if ($this->input->is_ajax_request()) {
				$this->output
					->set_content_type('application/json')
					->set_output(json_encode(array('status' => 'failed', 'error' => 'Hanya operator PJPUR yang dapat menyimpan sisa kas')));
				return;
			}
			show_error('Akses ditolak. Save hanya untuk operator PJPUR.', 403);
		}

		$payload = array(
			'ref_order' => $this->input->post('ref_order'),
			'mesin_id' => $this->input->post('mesin_id'),
			'denom' => $this->input->post('denom'),
			'tanggal' => $this->input->post('tanggal'),
			'sisa_kas' => $this->input->post('sisa_kas'),
			'user_id' => $this->session->userdata('user_id'),
		);

		$result = $this->jalinapi->postJsonToApi(
			'/api/v1/com/sisa_kas_atm/save',
			$payload,
			$this->session->userdata('access_token')
		);

		if ($this->input->is_ajax_request()) {
			$this->output
				->set_content_type('application/json')
				->set_output($result);
			return;
		}

		$dt = json_decode($result);
		if (is_object($dt) && isset($dt->status) && $dt->status === 'success') {
			$this->session->set_flashdata(
				'message',
				'<div class="alert alert-success">Sisa kas berhasil disimpan untuk ' . htmlspecialchars($payload['ref_order'], ENT_QUOTES, 'UTF-8') . '.</div>'
			);
		} else {
			$errorMsg = 'Gagal menyimpan sisa kas.';
			if (is_object($dt) && !empty($dt->error)) {
				$errorMsg = $dt->error;
			}
			$this->session->set_flashdata(
				'message',
				'<div class="alert alert-danger">' . htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') . '</div>'
			);
		}

		redirect('Sisakasatm', 'refresh');
	}

	public function save_all()
	{
		$status_ps = strtolower((string) $this->session->userdata('status_ps'));
		if (strtoupper((string) $this->session->userdata('posisi')) !== 'PJPUR' || $status_ps !== 'operator') {
			if ($this->input->is_ajax_request()) {
				$this->output
					->set_content_type('application/json')
					->set_output(json_encode(array('status' => 'failed', 'error' => 'Hanya operator PJPUR yang dapat menyimpan sisa kas')));
				return;
			}
			show_error('Akses ditolak. Save hanya untuk operator PJPUR.', 403);
		}

		$raw = json_decode($this->input->raw_input_stream, true);
		$items = (is_array($raw) && isset($raw['items'])) ? $raw['items'] : array();

		// #region agent log
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-c3fb06.log', json_encode(array(
			'sessionId' => 'c3fb06',
			'runId' => 'sisa-format',
			'hypothesisId' => 'H2',
			'location' => 'Sisakasatm.php:save_all',
			'message' => 'sisa_kas_save_all_received',
			'data' => array(
				'item_count' => count($items),
				'items' => array_map(function ($item) {
					return array(
						'ref_order' => isset($item['ref_order']) ? $item['ref_order'] : null,
						'sisa_kas' => isset($item['sisa_kas']) ? $item['sisa_kas'] : null,
						'type' => isset($item['sisa_kas']) ? gettype($item['sisa_kas']) : null,
					);
				}, $items),
			),
			'timestamp' => round(microtime(true) * 1000),
		)) . "\n", FILE_APPEND);
		// #endregion

		$payload = array(
			'items' => $items,
			'user_id' => $this->session->userdata('user_id'),
		);

		$result = $this->jalinapi->postJsonToApi(
			'/api/v1/com/sisa_kas_atm/save_bulk',
			$payload,
			$this->session->userdata('access_token')
		);

		if ($this->input->is_ajax_request()) {
			$this->output
				->set_content_type('application/json')
				->set_output($result);
			return;
		}

		$dt = json_decode($result);
		if (is_object($dt) && isset($dt->status) && $dt->status === 'success') {
			$count = isset($dt->saved_count) ? (int) $dt->saved_count : 0;
			$this->session->set_flashdata(
				'message',
				'<div class="alert alert-success">Berhasil menyimpan ' . $count . ' data sisa kas.</div>'
			);
		} else {
			$errorMsg = 'Gagal menyimpan sisa kas.';
			if (is_object($dt) && !empty($dt->error)) {
				$errorMsg = $dt->error;
			}
			$this->session->set_flashdata(
				'message',
				'<div class="alert alert-danger">' . htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') . '</div>'
			);
		}

		redirect('Sisakasatm', 'refresh');
	}

	public function approve_all()
	{
		$status_ps = strtolower((string) $this->session->userdata('status_ps'));
		if (strtoupper((string) $this->session->userdata('posisi')) !== 'PJPUR' || $status_ps !== 'supervisor') {
			if ($this->input->is_ajax_request()) {
				$this->output
					->set_content_type('application/json')
					->set_output(json_encode(array('status' => 'failed', 'error' => 'Hanya supervisor PJPUR yang dapat approve sisa kas')));
				return;
			}
			show_error('Akses ditolak. Approve hanya untuk supervisor PJPUR.', 403);
		}

		$raw = json_decode($this->input->raw_input_stream, true);
		$items = (is_array($raw) && isset($raw['items'])) ? $raw['items'] : array();

		// #region agent log
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-c3fb06.log', json_encode(array(
			'sessionId' => 'c3fb06',
			'runId' => 'supervisor-approve',
			'hypothesisId' => 'H1',
			'location' => 'Sisakasatm.php:approve_all',
			'message' => 'sisa_kas_approve_all_received',
			'data' => array(
				'user_id' => $this->session->userdata('user_id'),
				'item_count' => count($items),
				'items' => $items,
			),
			'timestamp' => round(microtime(true) * 1000),
		)) . "\n", FILE_APPEND);
		// #endregion

		$payload = array(
			'items' => $items,
			'user_id' => $this->session->userdata('user_id'),
		);

		$result = $this->jalinapi->postJsonToApi(
			'/api/v1/com/sisa_kas_atm/approve_bulk',
			$payload,
			$this->session->userdata('access_token')
		);

		if ($this->input->is_ajax_request()) {
			$this->output
				->set_content_type('application/json')
				->set_output($result);
			return;
		}

		$dt = json_decode($result);
		if (is_object($dt) && isset($dt->status) && $dt->status === 'success') {
			$count = isset($dt->approved_count) ? (int) $dt->approved_count : 0;
			$this->session->set_flashdata(
				'message',
				'<div class="alert alert-success">Berhasil approve ' . $count . ' data sisa kas.</div>'
			);
		} else {
			$errorMsg = 'Gagal approve sisa kas.';
			if (is_object($dt) && !empty($dt->error)) {
				$errorMsg = $dt->error;
			}
			$this->session->set_flashdata(
				'message',
				'<div class="alert alert-danger">' . htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') . '</div>'
			);
		}

		redirect('Sisakasatm', 'refresh');
	}

	public function release_all()
	{
		if (strtoupper((string) $this->session->userdata('posisi')) !== 'JALIN') {
			show_error('Akses ditolak. Release hanya untuk user JALIN.', 403);
		}

		$raw = json_decode($this->input->raw_input_stream, true);
		$items = (is_array($raw) && isset($raw['items'])) ? $raw['items'] : array();

		$payload = array(
			'items' => $items,
			'user_id' => $this->session->userdata('user_id'),
		);

		$result = $this->jalinapi->postJsonToApi(
			'/api/v1/com/sisa_kas_atm/release_bulk',
			$payload,
			$this->session->userdata('access_token')
		);

		if ($this->input->is_ajax_request()) {
			$this->output
				->set_content_type('application/json')
				->set_output($result);
			return;
		}

		$dt = json_decode($result);
		if (is_object($dt) && isset($dt->status) && $dt->status === 'success') {
			$count = isset($dt->released_count) ? (int) $dt->released_count : 0;
			$this->session->set_flashdata(
				'message',
				'<div class="alert alert-success">Berhasil release ' . $count . ' data sisa kas.</div>'
			);
		} else {
			$errorMsg = 'Gagal release sisa kas.';
			if (is_object($dt) && !empty($dt->error)) {
				$errorMsg = $dt->error;
			}
			$this->session->set_flashdata(
				'message',
				'<div class="alert alert-danger">' . htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') . '</div>'
			);
		}

		redirect('Sisakasatm', 'refresh');
	}
}
