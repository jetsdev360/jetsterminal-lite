<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Masterbank extends CI_Controller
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


		$url = '/api/v1/com/master_bank/list';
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
		$this->load->view('masterbank', $data);
		$this->load->view('templates/page_footer');

		$dlt = $this->input->post('delete');
		if (isset($dlt)) {

			
			 $id = $this->input->post('id');

			$data = array(
				'id' => $id  // Menggunakan nilai yang sudah di-decode
			);

			$url = '/api/v1/com/master_bank/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);


			$dt = json_decode($result);


			if ($dt->status == 'success') {
				//var_dump($data); // AUDITRAIL
				$activities = "DELETE DATA SUCCESS"; // ACTIVITY
				$module = "MASTER BANK"; // MODUL
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);

				redirect('Masterbank', 'refresh');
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
			'kode_cabang' => $this->input->post('kode_cabang'),
			'singkatan' => $this->input->post('singkatan'),
			'tipe' => $this->input->post('tipe'),
			'nama_cabang' => $this->input->post('nama_cabang'),
			'alamat1' => $this->input->post('alamat1'),
			'alamat2' => $this->input->post('alamat2'),
			'alamat3' => $this->input->post('alamat3'),
			'kode_pos' => $this->input->post('kode_pos'),
			'telepon' => $this->input->post('telepon'),
			'email' => $this->input->post('email'),
		);

		$url = '/api/v1/com/master_bank/insert';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		redirect('Masterbank', 'refresh');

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
				'kode_cabang' => $this->input->post('kode_cabang'),
				'singkatan' => $this->input->post('singkatan'),
				'tipe' => $this->input->post('tipe'),
				'nama_cabang' => $this->input->post('nama_cabang'),
				'alamat1' => $this->input->post('alamat1'),
				'alamat2' => $this->input->post('alamat2'),
				'alamat3' => $this->input->post('alamat3'),
				'kode_pos' => $this->input->post('kode_pos'),
				'telepon' => $this->input->post('telepon'),
				'email' => $this->input->post('email'),
				'id' => $this->input->post('id'),

			);

			$url = '/api/v1/com/master_bank/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			$dt = json_decode($result);

			if ($dt->status == 'success') {
				//var_dump($data); // AUDITRAIL
				$activities = "EDIT DATA SUCCESS"; // ACTIVITY
				$module = "MASTER BANK"; // MODUL
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);

				redirect('Masterbank', 'refresh');
				//redirect('Home');

			} else {
				$activities = "EDIT DATA FAILED";
				$module = "MASTER BANK";
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);
				redirect('Masterbank', 'refresh');
			}


		}


		
		$id = $this->input->post('id');
		if (!empty($id)) {
			$data['id'] = $id;

			$url = '/api/v1/com/master_bank/detail';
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
		$this->load->view('masterbank_edit', $data);
		$this->load->view('templates/page_footer');

	}



	public function view()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');


	
		$id = $this->input->post('id');
		if (!empty($id)) {
			$data['id'] = $id;

			$url = '/api/v1/com/master_bank/detail';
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
		$this->load->view('masterbank_view', $data);
		$this->load->view('templates/page_footer');

	}




}
