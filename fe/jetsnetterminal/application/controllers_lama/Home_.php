<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Home extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library('session');
		$this->load->helper('url');
		$this->load->library('curl');
		$this->load->library('JalinApi');
		// if (!$this->session->userdata('user_id')) {
		// 	$this->session->set_flashdata('msg', 'Session Expired Or No Session Existed!');
		// 	redirect(base_url('Auth'));
		//  }
		//header("Refresh: 15");
		//var_dump("Home");

		// //------------------------------------------------------------//
		// $last_activity = $this->session->userdata('last_activity');
    	// if ($last_activity) {
		// 	$current_time = time();
		// 	$time_elapsed = $current_time - $last_activity;
		// 	$timeout_duration = 10; 
		// 		if ($time_elapsed > $timeout_duration) {
		// 			redirect('Auth/Logout','refresh');
					
		// 		}
    	// }
		// $this->session->set_userdata('last_activity', time()); 
		// header("Refresh: 15");
		// //------------------------------------------------------------//

	}
	public function index()
	{

		$user_id = $this->session->userdata('user_id');
		$pjpur = $this->session->userdata('depot_atm');
	
		// Data query yang ingin dikirim (sesuaikan dengan kebutuhan)
		$data = array(
			'fs_depot_id' => $this->session->userdata('depot_atm'),
			'posisi' => $this->session->userdata('posisi'),
			'kd_depo' => $this->session->userdata('kd_depo'),
			'kd_rcc' => $this->session->userdata('kd_rcc'),
			'kode_bank' => $this->session->userdata('kode_bank'),
			// Tambahkan parameter lain jika diperlukan
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);
		// $url = '/api/v1/dashboard2';
		$url = '/api/v1/com/dashboardData';
		$result = $this->jalinapi->getDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$data['dashboard'] = $result;


		//$data['userPermission'] = $userPermission;
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('home', $data);
		$this->load->view('templates/page_footer');


    

	}
}
