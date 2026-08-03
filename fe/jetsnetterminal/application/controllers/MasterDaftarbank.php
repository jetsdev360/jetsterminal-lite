<?php
defined('BASEPATH') or exit('No direct script access allowed');
class MasterDaftarbank extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		date_default_timezone_set("Asia/Bangkok");
		$this->load->library('curl');
		$this->load->library('JalinApi');
		$this->load->library('session');
		$this->load->helper('url');
		// if (!$this->session->userdata('user_id')) {
		// 	$this->session->set_flashdata('msg', 'Session Expired Or No Session Existed!');
		// 	//redirect(base_url('Auth'));
		// }
	}

	public function index()
	{

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');


		$var = array();
		$kcb = $this->input->get('kode_cabang');
		if (isset($kcb)) {
			$var['kode_cabang'] = $this->input->get('kode_cabang');
		}


		$url = '/api/v1/com/master_bank/daftar_bank';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$dt = json_decode($result);
		$data['list'] = $result;

		//if ($dt->status != "success") {
		if (!$this->session->userdata('user_id')) {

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

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('masterdaftarbank', $data);
		$this->load->view('templates/page_footer');

		$dlt = $this->input->post('delete');
		if (isset($dlt)) {

			
			 $kode_bank = $this->input->post('kode_bank');

			$data = array(
				'kode_bank' => $kode_bank  // Menggunakan nilai yang sudah di-decode
			);

			$url = '/api/v1/com/master_bank/deletedaftarbank';
			$result = $this->jalinapi->postDataFromApi($url, $data);


			$dt = json_decode($result);


			if ($dt->status == 'success') {
				//var_dump($data); // AUDITRAIL
				$activities = "DELETE DATA SUCCESS"; // ACTIVITY
				$module = "MASTER BANK"; // MODUL
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);

				redirect('masterdaftarbank', 'refresh');
				//redirect('Home');

			} else {
				$activities = "DELETE DATA FAILED";
				$module = "MASTER BANK";
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);
				//redirect('Auth');

			}

		}

	}


	public function add()
	{
		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'kode_bank' => $this->input->post('kode_bank'),
			'nama_bank' => $this->input->post('nama_bank'),
			'kode_kliring' => $this->input->post('kode_kliring')
		);

		$url = '/api/v1/com/master_bank/insertdaftarbank';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		var_dump($result);
		redirect('masterdaftarbank');

	}

	public function edit()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$upd = $this->input->post('update');
		if (isset($upd)) {
			// echo "<BR><BR><BR><BR>RESULT:";
			//$url = 'http://203.194.113.231:8000/api/v1/atm/pemeliharaan_kaset_update';

			// Data yang akan dikirimkan dalam bentuk array
			$data = array(
				'kode_bank' => $this->input->post('kode_bank'),
				'nama_bank' => $this->input->post('nama_bank'),
				'kode_kliring' => $this->input->post('kode_kliring')

			);

			$url = '/api/v1/com/master_bank/updatedaftarbank';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			$dt = json_decode($result);

			if ($dt->status == 'success') {
				//var_dump($data); // AUDITRAIL
				$activities = "EDIT DATA SUCCESS"; // ACTIVITY
				$module = "MASTER BANK"; // MODUL
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);

				redirect('masterdaftarbank', 'refresh');
				//redirect('Home');

			} else {
				$activities = "EDIT DATA FAILED";
				$module = "MASTER BANK";
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);
				//redirect('Auth');

			}


		}


		
		$kode_bank = $this->input->post('kode_bank');
		if (!empty($kode_bank)) {
			$data['kode_bank'] = $kode_bank;

			$url = '/api/v1/com/master_bank/detaildaftarbank';
			$result = $this->jalinapi->postDataFromApi($url, $data);
			$dt = json_decode($result);

			$data['detail'] = $result; // sebaiknya simpan hasil decode, bukan string mentah
		}

			if ($dt->status != "success") {
			//if (!$this->session->userdata('user_id')) {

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

			
			$this->session->set_flashdata('msg', 'API Session Expired Or No Session Existed!');
			//$this->session->sess_destroy();
			redirect('Auth');
			}


		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('masterdaftarbank_edit', $data);
		$this->load->view('templates/page_footer');

	}



	public function view()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');


	
		$kode_bank = $this->input->post('kode_bank');
		if (!empty($kode_bank)) {
			$data['kode_bank'] = $kode_bank;

			$url = '/api/v1/com/master_bank/detaildaftarbank';
			$result = $this->jalinapi->postDataFromApi($url, $data);
			$dt = json_decode($result);

			$data['detail'] = $result; // sebaiknya simpan hasil decode, bukan string mentah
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

			
			$this->session->set_flashdata('msg', 'API Session Expired Or No Session Existed!');
			//$this->session->sess_destroy();
			redirect('Auth');
			}


		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('masterdaftarbank_view', $data);
		$this->load->view('templates/page_footer');

	}




}
