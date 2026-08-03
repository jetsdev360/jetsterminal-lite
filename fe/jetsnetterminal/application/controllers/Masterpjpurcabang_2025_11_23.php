<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Masterpjpurcabang extends CI_Controller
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
		// 	redirect(base_url('Auth'));
		// }
	}

	public function index()
	{

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$add = $this->input->post('add');
		if (isset($add)) {

			// Data yang akan dikirimkan dalam bentuk array
			$data = array(
				'depot_id' => $this->input->post('depot_id'),
				'nama_pjpur' => $this->input->post('nama_pjpur'),
				'pjpur' => $this->input->post('pjpur'),
				'alamat1' => $this->input->post('alamat1'),
				'alamat2' => $this->input->post('alamat2'),
				'alamat3' => $this->input->post('alamat3'),
				'telepon' => $this->input->post('telepon'),
				'email' => $this->input->post('email'),
				'depot' => $this->input->post('depot'),
				'bank' => $this->input->post('bank'),
				'sentra_kas' => $this->input->post('sentra_kas'),
				'pengelola_atm' => $this->input->post('pengelola_atm'),
			);

			$url = '/api/v1/com/master_pjpur/insert';
			$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
			//var_dump($result);






			$dt = json_decode($result);

			if($dt->status=='success')
			{
			    redirect('masterpjpurcabang', 'refresh');
			   
			}
			// if ($dt->status == 'success') {
			// 	//var_dump($data); // AUDITRAIL
			// 	$activities = "INSERTING DATA SUCCESS"; // ACTIVITY
			// 	$module = "MASTER PJPUR"; // MODUL
			// 	$id = $this->session->userdata('user_id');
			// 	$this->jalinapi->audit($activities, $module, $id);
			// 	//redirect('Home');

			// } else {
			// 	$activities = "INSERTING DATA FAILED";
			// 	$module = "MASTER PJPUR";
			// 	$id = $this->session->userdata('user_id');
			// 	$this->jalinapi->audit($activities, $module, $id);
			// 	//redirect('Auth');

			// }







		}

		$var = array();

		$kit = $this->input->get('depot_id');
		if (isset($kit)) {
			$var['depot_id'] = $this->input->get('depot_id');
		}

		$url = '/api/v1/com/master_pjpur_pusat/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$dt = json_decode($result);
		$data['depot'] = $result;

		$url = '/api/v1/com/master_pjpur_pusat/listServicer';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$dt = json_decode($result);
		$data['servicer'] = $result;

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

	//	$var['group by'] = "'kode_bank'";
		$url = '/api/v1/com/master_bank/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['bank'] = $result;

		$varba['kode_bank'] = $this->session->userdata('kode_bank');
		$url = '/api/v1/com/master_bank/listLock';
		$result = $this->jalinapi->postDataFromApi($url, $varba);
		$data['sentrakas'] = $result;
		// var_dump($result);
		// exit;

		$url = '/api/v1/com/master_pjpur/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('masterpjpurcabang', $data);
		$this->load->view('templates/page_footer');

		$dlt = $this->input->post('delete');
		if (isset($dlt)) {
			$data = array(
				'depot_id' => $this->input->post('depot_id')
			);

			$url = '/api/v1/com/master_pjpur/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);







			$dt = json_decode($result);


			if ($dt->status == 'success') {
				//var_dump($data); // AUDITRAIL
				$activities = "DELETE DATA SUCCESS"; // ACTIVITY
				$module = "MASTER PJPUR"; // MODUL
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);

				redirect('masterpjpurcabang', 'refresh');
				//redirect('Home');

			} else {
				$activities = "DELETE DATA FAILED";
				$module = "MASTER PJPUR";
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);
				//redirect('Auth');

			}






		}

	}


	// public function add()
	// {

	// 	$user_id = $this->session->userdata('user_id');
	// 	$user_type = $this->session->userdata('user_type');

	// 	$kit = $this->input->post('depot_id');
	// 	if (isset($kit)) {

	// 		/* Endpoint */
	// 		$url = 'http://203.194.113.231:8000/api/v1/user';
	// 		/* eCurl */
	// 		$curl = curl_init($url);
	// 		/* Data */
	// 		$data = [
	// 			'alokasi' => $this->input->post('alokasi'),
	// 			'funding_source' => $this->input->post('funding_source'),
	// 			'pemenuhan' => $this->input->post('pemenuhan'),
	// 			'uang_diangkut' => $this->input->post('uang_diangkut'),
	// 		];

	// 		//**curl_setopt($curl,CURLOPT_CUSTOMREQUEST,"PUT")**;

	// 		/* Set JSON data to POST */
	// 		curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

	// 		/* Define content type */
	// 		curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));

	// 		/* Return json */
	// 		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

	// 		/* make request */
	// 		$result = curl_exec($curl);

	// 		/* close curl */
	// 		curl_close($curl);


	// 	}


	// 	$var = '';

	// 	$kit = $this->input->get('depot_id');
	// 	if (isset($kit)) {
	// 		$var = $var . '&depot_id=' . $this->input->get('depot_id');
	// 	}

	// 	// GET DEPOT LIST


	// 	$result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?' . $var);
	// 	$data['list'] = $result;
	// 	//var_dump($result);

	// 	//$data['userPermission'] = $userPermission;
	// 	// $data['list'] = $this->Model_device->List();
	// 	$this->load->view('templates/page_header');
	// 	$this->load->view('templates/page_sidebar', $data);

	// 	$this->load->view('masterpjpurcabang', $data);


	// 	$this->load->view('templates/page_footer');

	// }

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
				'depot_id' => $this->input->post('depot_id'),
				'nama_pjpur' => $this->input->post('nama_pjpur'),
				'pjpur' => $this->input->post('pjpur'),
				'alamat1' => $this->input->post('alamat1'),
				'alamat2' => $this->input->post('alamat2'),
				'alamat3' => $this->input->post('alamat3'),
				'telepon' => $this->input->post('telepon'),
				'email' => $this->input->post('email'),

			);

			$url = '/api/v1/com/master_pjpur/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);




			$dt = json_decode($result);


			if ($dt->status == 'success') {
				//var_dump($data); // AUDITRAIL
				$activities = "EDIT DATA SUCCESS"; // ACTIVITY
				$module = "MASTER PJPUR"; // MODUL
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);

				redirect('masterpjpurcabang', 'refresh');
				//redirect('Home');

			} else {
				$activities = "EDIT DATA FAILED";
				$module = "MASTER PJPUR";
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);
				//redirect('Auth');

			}






		}


		$kit = $this->input->post('depot_id');
		if (isset($kit)) {
			$data['depot_id'] = base64url_decode($this->input->post('depot_id'));
		}

		// $url = '/api/v1/com/master_pjpur/delete';
		// $result = $this->jalinapi->getDataFromApi($url, $data);	
		// $data['depot'] = $result;

		$url = '/api/v1/com/master_pjpur/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$dt = json_decode($result);
		$data['detail'] = $result;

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

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('masterpjpurcabang_edit', $data);
		$this->load->view('templates/page_footer');

	}

	public function view()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$kit = $this->input->post('depot_id');
		if (isset($kit)) {
			$data['depot_id'] = base64url_decode($this->input->post('depot_id'));
		}

		$url = '/api/v1/com/master_pjpur/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$dt = json_decode($result);
		$data['detail'] = $result;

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

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('masterpjpurcabang_view', $data);
		$this->load->view('templates/page_footer');

	}
}
