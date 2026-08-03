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
		$user_id = $this->session->userdata('user_id');
		$pjpur = $this->session->userdata('depot_atm');
		//check_session();
		// Data query yang ingin dikirim (sesuaikan dengan kebutuhan)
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
		$result = $this->jalinapi->getDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$data['dashboard'] = $result;
		if (!empty($data['dashboard'])) {
				$this->load->view('templates/page_header');
				$this->load->view('templates/page_sidebar', $data);
				$this->load->view('home', $data);
				$this->load->view('templates/page_footer');
		} else {
			// Tampilkan pesan error atau default value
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
		$var['depot_id'] = $this->session->userdata('depot_atm');
		$var['posisi'] = $this->session->userdata('posisi');
		$type_order = $var['status_order'];
		//check_session();
		// Data query yang ingin dikirim (sesuaikan dengan kebutuhan)
		$data = array(
			'status_order' => $var['status_order'],
			'type_order' => $var['type_order'],
			'depot_id' => $var['depot_id'],
			'posisi' => $var['posisi'],
			// Tambahkan parameter lain jika diperlukan
		);

		
		// Membuat query string dari array data	
		// $queryString = http_build_query($data);
		// $url = '/api/v1/dashboard2';
		$url = '/api/v1/com/dashboardData/detail';
		$result = $this->jalinapi->getDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		// var_dump($result);
		// exit;
		// if ($dt->status != "success") {
		// 	$this->session->sess_destroy();
		// 	$this->session->set_flashdata('msg', 'API Session Expired Or No Session Existed!');
		// 	redirect('Auth');
		// }
		// $result = $this->jalinapi->getDataFromApi($url, $data);
		$dt = json_decode($result);
		$data['table_data'] = $dt->data;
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
