<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Home extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library('session');
		$this->load->helper('url');
		$this->load->library('curl');
		$this->load->library('JalinApi');

	}
	public function index()
	{
		// #region agent log
		$__dbgStart = microtime(true);
		$__dbgLog = function ($message, $data = array(), $hypothesisId = 'A') {
			file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-e38fe2.log', json_encode(array(
				'sessionId' => 'e38fe2',
				'runId' => 'pre-fix',
				'hypothesisId' => $hypothesisId,
				'location' => 'Home.php:index',
				'message' => $message,
				'data' => $data,
				'timestamp' => round(microtime(true) * 1000),
			)) . "\n", FILE_APPEND);
		};
		$__dbgLog('home_index_start', array(
			'hasSession' => !empty($this->session->userdata('user_id')),
			'hasFilter' => $this->input->get('filter') !== null,
		), 'E');
		// #endregion
		$user_id = $this->session->userdata('user_id');
		$pjpur = $this->session->userdata('depot_atm');
		$ssr = $this->input->get('filter');
		$session_posisi = $this->session->userdata('posisi');
		$has_filter_params = (
			$this->input->get('cabang_pooling') !== null && $this->input->get('cabang_pooling') !== ''
		) || (
			$this->input->get('cabang') !== null && $this->input->get('cabang') !== ''
		) || (
			$this->input->get('depot_id') !== null && $this->input->get('depot_id') !== ''
		);
        if(isset($ssr) || ($session_posisi === 'JALIN' && $has_filter_params))
        {
            $data = array(

			   'cabang_pooling' =>$this->input->get('cabang_pooling'),
			   'cabang' =>$this->input->get('cabang'),
			   'depot_id' =>$this->input->get('depot_id'),
			   'posisi' =>$this->input->get('posisi') ?: $session_posisi,
			);

		$queryString = http_build_query($data);
		$url = '/api/v1/com/dashboardDataFilter';
		$__dbgT0 = microtime(true);
		$result = $this->jalinapi->getDataFromApi($url, $data, $this->session->userdata('access_token'));
		$__dbgLog('api_dashboard_filter_done', array(
			'ms' => round((microtime(true) - $__dbgT0) * 1000, 2),
			'bytes' => strlen((string) $result),
			'posisi' => $data['posisi'],
			'cabang_pooling' => $data['cabang_pooling'],
			'cabang' => $data['cabang'],
			'depot_id' => $data['depot_id'],
		), 'H6');
		$dt = json_decode($result);
            
        }else{
		
		$data = array(
			'fs_depot_id' => $this->session->userdata('depot_atm'),
			'posisi' => $this->session->userdata('posisi'),
			'kd_depo' => $this->session->userdata('kd_depo'),
			'kd_rcc' => $this->session->userdata('kd_rcc'),
			'kode_bank' => $this->session->userdata('kode_bank'),
			'depot_id' => $this->session->userdata('depot_atm'),
			// Tambahkan parameter lain jika diperlukan
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);
		// $url = '/api/v1/dashboard2';

		$url = '/api/v1/com/dashboardData';
		$__dbgT0 = microtime(true);
		$result = $this->jalinapi->getDataFromApi($url, $data, $this->session->userdata('access_token'));
		$__dbgLog('api_dashboard_done', array('ms' => round((microtime(true) - $__dbgT0) * 1000, 2), 'bytes' => strlen((string) $result)), 'A');
		$dt = json_decode($result);
	   }

		$data['dashboard'] = $result;
		
		$url = '/api/v1/com/master_pjpur/list';
		$__dbgT0 = microtime(true);
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$__dbgLog('api_master_pjpur_done', array('ms' => round((microtime(true) - $__dbgT0) * 1000, 2), 'bytes' => strlen((string) $result)), 'A');
		$dt = json_decode($result);
		$data['depot'] = $result;

		$url = '/api/v1/com/master_bank/list';
		$__dbgT0 = microtime(true);
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$__dbgLog('api_master_bank_done', array('ms' => round((microtime(true) - $__dbgT0) * 1000, 2), 'bytes' => strlen((string) $result)), 'A');
		$data['bank'] = $result;

		$varba['kode_bank'] = $this->session->userdata('kode_bank');
		$url = '/api/v1/com/master_bank/listLock';
		$__dbgT0 = microtime(true);
		$result = $this->jalinapi->postDataFromApi($url, $varba);
		$__dbgLog('api_master_bank_listlock_done', array('ms' => round((microtime(true) - $__dbgT0) * 1000, 2), 'bytes' => strlen((string) $result)), 'A');
		$data['sentrakas'] = $result;

		$__dbgLog('home_index_before_render', array(
			'totalMs' => round((microtime(true) - $__dbgStart) * 1000, 2),
			'hasDashboard' => !empty($data['dashboard']),
		), 'B');

		if (!empty($data['dashboard'])) {
				$this->load->view('templates/page_header');
				$this->load->view('templates/page_sidebar', $data);
				$this->load->view('home', $data);
				$this->load->view('templates/page_footer');
		} else {
			// Tampilkan pesan error atau default value
			$__dbgLog('home_index_redirect_auth', array('reason' => 'empty_dashboard', 'totalMs' => round((microtime(true) - $__dbgStart) * 1000, 2)), 'E');
			redirect('Auth');
		}

		if ($dt->status != "success") {
			if (isset($_COOKIE["user_id"]) && isset($_COOKIE["xpassword"]) && isset($_COOKIE["access_token"])) {
			$id = $_COOKIE["user_id"];
			$pass = $_COOKIE["xpassword"];
			$tok = $_COOKIE["access_token"];
			$data = array('user_id' => $id,'password' => $pass);

			// Call logout API
			$url = '/api/v3/logout';
			$result = $this->jalinapi->postDataFromApi($url, $data, $tok);

			// Clear cookies
			setcookie("user_id", "", time() - 3600, "/");
			setcookie("xpassword", "", time() - 3600, "/");
			setcookie("access_token", "", time() - 3600, "/");
			}

		//$this->session->sess_destroy();
		$this->session->set_flashdata('msg', 'API Session Expired Or No Session Existed!');
		redirect('Auth');
		} 
	


	}

	public function detail()
	{

		$user_id = $this->session->userdata('user_id');
		$pjpur = $this->session->userdata('depot_atm');
		$var['status_order'] = $this->input->post("status_order");
		$var['type_order'] = $this->input->post("type_order");
		$var['depot_id'] = $this->input->post("depot_id");
		if ($var['depot_id'] === null || $var['depot_id'] === '') {
			$var['depot_id'] = $this->input->get('depot_id');
		}
		$var['posisi'] = $this->input->post('posisi');
		if ($var['posisi'] === null || $var['posisi'] === '') {
			$var['posisi'] = $this->input->get('posisi');
		}
		if ($var['posisi'] === null || $var['posisi'] === '') {
			$var['posisi'] = $this->session->userdata('posisi');
		}
		$var['kd_rcc'] = $this->session->userdata('kd_rcc');
		$var['cabang'] = $this->input->post('cabang');
		if ($var['cabang'] === null || $var['cabang'] === '') {
			$var['cabang'] = $this->input->get('cabang');
		}
		$var['cabang_pooling'] = $this->input->post('cabang_pooling');
		if ($var['cabang_pooling'] === null || $var['cabang_pooling'] === '') {
			$var['cabang_pooling'] = $this->input->get('cabang_pooling');
		}
		$type_order = $var['status_order'];
		//check_session();
		// Data query yang ingin dikirim (sesuaikan dengan kebutuhan)
		$data = array(
			'status_order' => $var['status_order'],
			'type_order' => $var['type_order'],
			'depot_id' => $var['depot_id'],
			'posisi' => $var['posisi'],
			'kd_rcc' => $var['kd_rcc'],
			'cabang' => $var['cabang'],
			'cabang_pooling' => $var['cabang_pooling'],
			// Tambahkan parameter lain jika diperlukan
		);

		// #region agent log
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-549cc7.log', json_encode([
			'sessionId' => '549cc7',
			'timestamp' => round(microtime(true) * 1000),
			'location' => 'Home.php:detail',
			'message' => 'dashboard detail scope',
			'data' => $data,
			'hypothesisId' => 'H-MAP',
			'runId' => 'cabang-filter',
		]) . "\n", FILE_APPEND);
		// #endregion

		
		// Membuat query string dari array data	
		// $queryString = http_build_query($data);
		// $url = '/api/v1/dashboard2';
		$url = '/api/v1/com/dashboardData/detail';
		$result = $this->jalinapi->getDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);

		// #region agent log
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-549cc7.log', json_encode([
			'sessionId' => '549cc7',
			'timestamp' => round(microtime(true) * 1000),
			'location' => 'Home.php:detail:api_response',
			'message' => 'dashboard detail API result',
			'data' => [
				'api_status' => ($dt && isset($dt->status)) ? $dt->status : null,
				'row_count' => ($dt && isset($dt->data) && is_array($dt->data)) ? count($dt->data) : 0,
				'request' => $data,
			],
			'hypothesisId' => 'H-PBK',
			'runId' => 'post-fix',
		]) . "\n", FILE_APPEND);
		// #endregion

		$data['table_data'] = ($dt && isset($dt->data)) ? $dt->data : [];
		// $data['list'] = $result;

		//$data['userPermission'] = $userPermission;
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		// if($var['type_order'] == "PENGISIAN_ATM"){
		// 	$this->load->view('home_detail', $data);
		// }
		// else{
		// 	$this->load->view('home_detail_2', $data);
		// }
		
		if ($var['type_order'] == "PENGISIAN_ATM") {
			$this->load->view('home_detail', $data);
		}
		elseif ($var['type_order'] == "ALOKASI_UANG_TUNAI") {
			$this->load->view('home_detail_2', $data);
		}
		else {
			$this->load->view('home_detail_3', $data);
		} 
		$this->load->view('templates/page_footer');
	}

}
