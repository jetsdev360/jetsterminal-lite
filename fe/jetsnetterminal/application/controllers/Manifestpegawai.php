<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Manifestpegawai extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		date_default_timezone_set("Asia/Bangkok");
		$this->load->library('curl');
		$this->load->library('JalinApi');
		$this->load->library('session');
		$this->load->helper('url');
		$this->load->helper(array('form', 'url'));
		$this->load->library('upload');
		// if (!$this->session->userdata('user_id')) {
		// 	$this->session->set_flashdata('msg', 'Session Expired Or No Session Existed!');
		// 	redirect(base_url('Auth'));
		// }
		// if($this->session->userdata('posisi') == "NASABAH" || $this->session->userdata('posisi') == "KANCAKO"){
		// 	show_404();
		// }
	}

	public function index()
	{

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');


		// $config['encrypt_name'] = TRUE; // Encrypt the uploaded file name



		$adds = $this->input->post('add');
		if (isset($adds)) {
			$image_path = './upload/pegawai/' . $this->input->post('no_kartu_identitas');  // Path folder relative to project root

			// Upload configuration
			$config['upload_path'] = $image_path; // Path folder
			$config['allowed_types'] = 'gif|jpg|png|jpeg|bmp|pdf|doc|docx'; // Allowed file types
			$config['overwrite'] = TRUE;
			$this->load->library('upload');
			$this->upload->initialize($config);
			if (!is_dir($image_path)) {
				mkdir($image_path, 0777, true); // Create the directory with full permissions if it doesn't exist
			}
			// Attempt to upload the file
			if (!$this->upload->do_upload('image_data')) {  // 'file_input_name' should match the form's input name
				$error = array('error' => $this->upload->display_errors());
			} else {
				// File upload was successful
				$image_data = $this->upload->data(); // Get file data
			}
			// Attempt to upload the file
			if (!$this->upload->do_upload('image_iden')) {  // 'file_input_name' should match the form's input name
				// Upload failed, handle the error
				$error = array('error' => $this->upload->display_errors());
			} else {
				// File upload was successful
				$image_iden = $this->upload->data(); // Get file data
			}
			$data = array(
				'depot' => $this->input->post('depot'),
				'nama' => $this->input->post('nama'),
				'nip' => $this->input->post('nip'),
				'handphone' => $this->input->post('handphone'),
				'jabatan' => $this->input->post('jabatan'),
				'identitas' => $this->input->post('identitas'),
				'no_kartu_identitas' => $this->input->post('no_kartu_identitas'),
				'image_data' => $image_data['file_name'], // Use uploaded file's name
				'image_iden' => $image_iden['file_name'],
				'status_petugas' => $this->input->post('status_petugas'),
				'email' => $this->input->post('email'),
				'pass' => $this->input->post('pass'),
				'last_login' => $this->input->post('last_login'),
				'ip' => $this->input->post('ip'),
				'role' => $this->input->post('role'),
				'xpassword' => $this->input->post('XPassword'),
			);

			$url = '/api/v1/com/pegawai/insert';
			$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
			$dt = json_decode($result);

			if (is_object($dt) && property_exists($dt, 'status') && $dt->status == 'success') {
				$activities = "INSERTING DATA SUCCESS"; // ACTIVITY
				$module = "MANIFEST PEGAWAI"; // MODUL
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);

				// Redirect setelah insert berhasil
				redirect('Manifestpegawai', 'refresh');
			} else {
				$activities = "INSERTING DATA FAILED";
				$module = "MANIFEST PEGAWAI";
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);
			}
		}

		$var = array();

		$kit = $this->input->get('no_kartu_identitas');
		if (isset($kit)) {
			$var['no_kartu_identitas'] = $this->input->get('no_kartu_identitas');
		}

		$url = '/api/v1/com/pegawai/list';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$data['list'] = $result;

		// if ($dt->status != "success") {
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

		$url = '/api/v1/com/cif/list';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));
		$data['cif'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('manifestpegawai', $data);
		$this->load->view('templates/page_footer');

		$dlt = $this->input->post('delete');
		if (isset($dlt)) {

			$pegData = $this->input->post("no_kartu_identitas");
			$peg = explode("__JETS__", base64url_decode($pegData));
			$data['no_kartu_identitas'] = $peg[0];


			$url = '/api/v1/com/pegawai/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
			$dt = json_decode($result);
		//	if ($dt->status == 'success') {
				redirect('Manifestpegawai', 'refresh');

		//	}
		}

	}








	public function add()
	{

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$kit = $this->input->post('no_kartu_identitas');
		if (isset($kit)) {

			/* Endpoint */
			$url = 'http://203.194.113.231:8000/api/v1/user';
			/* eCurl */
			$curl = curl_init($url);
			/* Data */
			$data = [
				'alokasi' => $this->input->post('alokasi'),
				'funding_source' => $this->input->post('funding_source'),
				'pemenuhan' => $this->input->post('pemenuhan'),
				'uang_diangkut' => $this->input->post('uang_diangkut'),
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

		$kit = $this->input->get('no_kartu_identitas');
		if (isset($kit)) {
			$var = $var . '&no_kartu_identitas=' . $this->input->get('no_kartu_identitas');
		}

		// GET DEPOT LIST


		$result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?' . $var);
		$data['list'] = $result;
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('manifestpegawai', $data);


		$this->load->view('templates/page_footer');

	}

	public function edit()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$upd = $this->input->post('update');
		if (isset($upd)) {
			$image_path = './upload/pegawai/' . $this->input->post('no_kartu_identitas');
			if (!is_dir($image_path)) {
				mkdir($image_path, 0777, true); // Create the directory with full permissions if it doesn't exist
			}
			$config['upload_path'] = $image_path; // Path folder
			$config['allowed_types'] = 'gif|jpg|png|jpeg|bmp|pdf|doc|docx'; // Allowed file types
			// $config['overwrite']= TRUE;
			// $config['encrypt_name'] = TRUE; // Encrypt the uploaded file name
			$this->load->library('upload');
			$this->upload->initialize($config);
			// echo "<BR><BR><BR><BR>RESULT:";
			//$url = 'http://203.194.113.231:8000/api/v1/atm/pemeliharaan_kaset_update'; // Attempt to upload the file
			if (!$this->upload->do_upload('image_data_edit')) {  // 'file_input_name' should match the form's input name
				$error = array('error' => $this->upload->display_errors());
			} else {
				// File upload was successful
				$image_data_edit = $this->upload->data(); // Get file data
			}
			// Attempt to upload the file
			if (!$this->upload->do_upload('image_iden_edit')) {  // 'file_input_name' should match the form's input name
				// Upload failed, handle the error
				$error = array('error' => $this->upload->display_errors());
			} else {
				// File upload was successful
				$image_iden_edit = $this->upload->data(); // Get file data
			}

			// Data yang akan dikirimkan dalam bentuk array
			$imbdata = $this->input->post('image_data_before');
			$mgbefdata = isset($imbdata) ? $imbdata : "";

			$imbiden = $this->input->post('image_iden_before');
			$mgbefiden = isset($imbiden) ? $imbiden : "";
			$data = array(

				// 'corporate_id'=>$this->input->post('corporate_id'), 

				'depot' => $this->input->post('depot'),
				'nama' => $this->input->post('nama'),
				'nip' => $this->input->post('nip'),
				'handphone' => $this->input->post('handphone'),
				'jabatan' => $this->input->post('jabatan'),
				'identitas' => $this->input->post('identitas'),
				'no_kartu_identitas' => $this->input->post('no_kartu_identitas'),
				'image_data' => isset($image_data_edit['file_name']) ? $image_data_edit['file_name'] : $mgbefdata,
				'image_iden' => isset($image_iden_edit['file_name']) ? $image_iden_edit['file_name'] : $mgbefiden,
				// 'image_data' => isset($image_data_edit['file_name']) ? $image_data_edit['file_name'] : "",
				// 'image_iden' => isset($image_iden_edit['file_name']) ? $image_iden_edit['file_name'] : "",
				'status_petugas' => $this->input->post('status_petugas'),
				'email' => $this->input->post('email'),
				'pass' => $this->input->post('pass'),
				'last_login' => $this->input->post('last_login'),
				'ip' => $this->input->post('ip'),
				'role' => $this->input->post('role'),
				'xpassword' => $this->input->post('xpassword'),

			);
			$url = '/api/v1/com/pegawai/update';
			$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
			$dt = json_decode($result);
				redirect('Manifestpegawai', 'refresh');
			

		}


		$pegData = $this->input->post("no_kartu_identitas");
		$peg = explode("__JETS__", base64url_decode($pegData));
		$data['no_kartu_identitas'] = $peg[0];

		$url = '/api/v1/com/pegawai/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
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
		$this->load->view('manifestpegawai_edit', $data);
		$this->load->view('templates/page_footer');

	}

	public function view()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$pegData = $this->input->post("no_kartu_identitas");
		$peg = explode("__JETS__", base64url_decode($pegData));
		$data['no_kartu_identitas'] = $peg[0];

		$url = '/api/v1/com/pegawai/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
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
		$this->load->view('manifestpegawai_view', $data);
		$this->load->view('templates/page_footer');

	}




}
