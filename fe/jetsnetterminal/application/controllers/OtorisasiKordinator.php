<?php
defined('BASEPATH') or exit('No direct script access allowed');
class OtorisasiKordinator extends CI_Controller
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

	public function index()
	{

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$adds = $this->input->post('add');
		if (isset($adds)) {

			// Data yang akan dikirimkan dalam bentuk array
			$data = array(
				'role' => $this->input->post('role'),
				'kordinator_id' => $this->input->post('kordinator_id'),
				'anggota_id' => $this->input->post('anggota_id'),
			);

			$url = '/api/v1/com/otorisasi_kordinator/insert';
			$result = $this->jalinapi->postDataFromApi($url, $data);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				redirect('OtorisasiKordinator', 'refresh');

			} else {
				$this->session->set_flashdata('message', '<div class="alert alert-danger" 
				role="alert">Duplicate Data</div>');
				redirect('OtorisasiKordinator', 'refresh');
			}
			
		}
		$var = array();

		// if(isset($this->input->get('id')))
		// {
		//     $var['id'] = $this->input->get('id');
		// }

		$url = '/api/v1/com/otorisasi_kordinator/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$dt = json_decode($result);
		//var_dump($result);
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

		 //	$this->session->sess_destroy();
		 	$this->session->set_flashdata('msg', 'API Session Expired Or No Session Existed!');

		 	redirect('Auth');
		 } 

		// $url = '/api/v1/com/master_bank/list';
		// $result = $this->jalinapi->getDataFromApi($url, $var);
		// $data['bank'] = $result;

		$url = '/api/v1/com/master_pjpur/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['pjpur'] = $result;

		$url = '/api/v1/com/master_pjpur_pusat/listServicer';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['servicer'] = $result;

		
		$url = '/api/v1/com/master_pjpur_pusat/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['pjpur_pusat'] = $result;
		
		$varba['kode_bank'] = $this->session->userdata('kode_bank');
		$url = '/api/v1/com/master_bank/listLock';
		$result = $this->jalinapi->postDataFromApi($url, $varba);
		$data['sentrakas'] = $result;


		// $url = '/api/v1/com/master_mesin/list';
		// $result = $this->jalinapi->getDataFromApi($url, $var);
		// $data['mesin'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('otorisasikordinator', $data);
		$this->load->view('templates/page_footer');

		$dlt = $this->input->post('delete');
		if (isset($dlt)) {
			$data = array(
				'id' => $this->input->post('id')
			);

			$url = '/api/v1/com/otorisasi/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			//var_dump($result);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				redirect('OtorisasiKordinator', 'refresh');

			}
		}

	}


	public function add()
	{

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$kit = $this->input->post('cashpoint_id');
		if (isset($kit)) {

			/* Endpoint */
			$url = 'http://203.194.113.231:8000/api/v1/user';
			/* eCurl */
			$curl = curl_init($url);
			/* Data */
			$data = [
				// 'alokasi'=>$this->input->post('alokasi'), 
				// 'funding_source'=>$this->input->post('funding_source'),
				// 'pemenuhan'=>$this->input->post('pemenuhan'),
				// 'uang_diangkut'=>$this->input->post('uang_diangkut'),
			];

			//**curl_setopt($curl,CURLOPT_CUSTOMREQUEST,"PUT")**;

			/* Set JSON data to POST */
			curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

			/* Define content type */
			curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));

			/* Return json */
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

			/* make request */
			$result = curl_exec($curl);

			/* close curl */
			curl_close($curl);


		}


		$var = '';

		$cis = $this->input->get('cashpoint_id');
		if (isset($cis)) {
			$var = $var . '&cashpoint_id=' . $this->input->get('cashpoint_id');
		}

		// GET DEPOT LIST


		$result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?' . $var);
		$data['list'] = $result;
		//var_dump($result);

		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('otorisasikordinator', $data);


		$this->load->view('templates/page_footer');

	}

	public function edit()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$data = array(
			'id' => base64url_decode($this->input->post('id'))
		);

		$upd = $this->input->post('update');
		if (isset($upd)) {
			// echo "<BR><BR><BR><BR>RESULT:";
			//$url = 'http://203.194.113.231:8000/api/v1/atm/pemeliharaan_kaset_update';
			// echo  $this->input->post('id');
			// Data yang akan dikirimkan dalam bentuk array
			$data = array(
				'id' => $this->input->post('id'),
				'role' => $this->input->post('role'),
				'kordinator_id' => $this->input->post('kordinator_id'),
				'anggota_id' => $this->input->post('anggota_id'),

			);

			$url = '/api/v1/com/otorisasi_kordinator/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			//var_dump($result);
			// $dt = json_decode($result);
			// if ($dt->status == 'success') {
				redirect('OtorisasiKordinator', 'refresh');
			//}

		}


		$url = '/api/v1/com/otorisasi_kordinator/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$dt = json_decode($result);

		//if ($dt->status != "success") {
		//	if (isset($_COOKIE["user_id"]) && isset($_COOKIE["xpassword"]) && isset($_COOKIE["access_token"])) {
		//		$id = $_COOKIE["user_id"];
		//		$pass = $_COOKIE["xpassword"];
		//		$tok = $_COOKIE["access_token"];
		//		$data = array('user_id' => $id,'password' => $pass);
				
				// Call logout API
		//		$url = '/api/v3/logout';
		//		$result = $this->jalinapi->postDataFromApi($url, $data, $tok);
				
				// Clear cookies
		//		setcookie("user_id", "", time() - 3600, "/");
		//		setcookie("xpassword", "", time() - 3600, "/");
		//		setcookie("access_token", "", time() - 3600, "/");
		//	}
		//$this->session->sess_destroy();
		//$this->session->set_flashdata('msg', 'API Session Expired Or No Session Existed!');
		//redirect('Auth');
		//} 

		if ($dt->status = 'success') {
			$data['detail'] = $result;

			// $url = '/api/v1/com/master_bank/list';
			// $result = $this->jalinapi->getDataFromApi($url, $data);
			// $data['bank'] = $result;

			$url = '/api/v1/com/master_pjpur/list';
			$result = $this->jalinapi->getDataFromApi($url, $data);
			$data['pjpur'] = $result;

			$url = '/api/v1/com/master_pjpur_pusat/listServicer';
			$result = $this->jalinapi->getDataFromApi($url, $data);
			$data['servicer'] = $result;

			$url = '/api/v1/com/master_pjpur_pusat/list';
			$result = $this->jalinapi->getDataFromApi($url, $data);
			$data['pjpur_pusat'] = $result;

			// $url = '/api/v1/com/master_mesin/list';
			// $result = $this->jalinapi->getDataFromApi($url, $data);
			// $data['mesin'] = $result;


			$this->load->view('templates/page_header');
			$this->load->view('templates/page_sidebar', $data);
			$this->load->view('otorisasikordinator_edit', $data);
			$this->load->view('templates/page_footer');
		} else {
			echo "LOH LOH LOH";
		}
		



	}
	public function delete()
	{
		$data = array(
			'id' => base64_decode($this->input->post('id'))
		);

		$url = '/api/v1/com/otorisasi_kordinator/delete';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		// $data['depot'] = $result;
		$dt = json_decode($result);
		if ($dt->status = 'success')
			redirect("OtorisasiKordinator");
	}
	public function view()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$data = array(
			'id' => base64_decode($this->input->post('id'))
		);

		$url = '/api/v1/com/otorisasi_kordinator/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$dt = json_decode($result);
		//var_dump($result);
		//exit;

		//if ($dt->status != "success") {
		//	if (isset($_COOKIE["user_id"]) && isset($_COOKIE["xpassword"]) && isset($_COOKIE["access_token"])) {
		//		$id = $_COOKIE["user_id"];
		//		$pass = $_COOKIE["xpassword"];
		//		$tok = $_COOKIE["access_token"];
		//		$data = array('user_id' => $id,'password' => $pass);
				
				// Call logout API
		//		$url = '/api/v3/logout';
		//		$result = $this->jalinapi->postDataFromApi($url, $data, $tok);
				
				// Clear cookies
		//		setcookie("user_id", "", time() - 3600, "/");
		//		setcookie("xpassword", "", time() - 3600, "/");
		//		setcookie("access_token", "", time() - 3600, "/");
		//	}
		//$this->session->sess_destroy();
		//$this->session->set_flashdata('msg', 'API Session Expired Or No Session Existed!');
		//redirect('Auth');
		//} 
		
		if ($dt->status = 'success') {
			$data['detail'] = $result;

			$this->load->view('templates/page_header');
			$this->load->view('templates/page_sidebar', $data);
			$this->load->view('otorisasikordinator_view', $data);
			$this->load->view('templates/page_footer');


		} else {
			echo "LOH LOH LOH";
		}


	}





}
