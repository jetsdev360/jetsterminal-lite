<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Manifestkendaraan extends CI_Controller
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
		// if ($this->session->userdata('posisi') == "NASABAH" || $this->session->userdata('posisi') == "KANCAKO") {
		// 	show_404();
		// }
	}

	public function index()
	{

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$adds = $this->input->post('add');
		if (isset($adds)) {

			//	$image_path = './upload/kendaraan/'.$this->input->post('id');  // Path folder relative to project root
			$image_path = './upload/kendaraan/';  // Path folder relative to project root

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
			if (!$this->upload->do_upload('image_kendaraan')) {  // 'file_input_name' should match the form's input name
				$error = array('error' => $this->upload->display_errors());
			} else {
				// File upload was successful
				$image_kendaraan = $this->upload->data(); // Get file data
			}

			// Data yang akan dikirimkan dalam bentuk array
			$data = array(
				'depot' => $this->input->post('depot'),
				'no_polisi' => $this->input->post('no_polisi'),
				'tahun_kendaraan' => $this->input->post('tahun_kendaraan'),
				'jenis_kendaraan' => $this->input->post('jenis_kendaraan'),
				'tgl_akhir_stnk' => $this->input->post('tgl_akhir_stnk'),
				'image_kendaraan' => $image_kendaraan['file_name'],
				'status_kendaraan' => $this->input->post('status_kendaraan'),
			);

			$url = '/api/v1/com/manifest_kendaraan/insert';
			$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
			//var_dump($result);
			$dt = json_decode($result);

			if (is_object($dt) && property_exists($dt, 'status') && $dt->status == 'success') {
				$activities = "INSERTING DATA SUCCESS"; // ACTIVITY
				$module = "MANIFEST KENDARAAN"; // MODUL
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);

				// Redirect setelah insert berhasil
				redirect('Manifestkendaraan', 'refresh');
			} else {
				$activities = "INSERTING DATA FAILED";
				$module = "MANIFEST KENDARAAN";
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);
			}
			
		}

		$var = array();

		$npo = $this->input->get('no_polisi');
		if (isset($npo)) {
			$var['no_polisi'] = $this->input->get('no_polisi');
		}

		$url = '/api/v1/com/manifest_kendaraan/list';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$data['list'] = $result;

		

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('manifestkendaraan', $data);
		$this->load->view('templates/page_footer');

		$dlt = $this->input->post('delete');
		if (isset($dlt)) {
			$data = array(
				'id' => base64url_decode($this->input->post('id'))
			);

			$url = '/api/v1/com/manifest_kendaraan/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));

			//var_dump($result);
			//$dt = json_decode($result);
			//if ($dt->status == 'success') {
				redirect('Manifestkendaraan', 'refresh');

		//	}
		}

		// if ($dt->status != "success") {

		// 	if (isset($_COOKIE["user_id"]) && isset($_COOKIE["xpassword"]) && isset($_COOKIE["access_token"])) {
		// 		$id = $_COOKIE["user_id"];
		// 		$pass = $_COOKIE["xpassword"];
		// 		$tok = $_COOKIE["access_token"];
		// 		$data = array('user_id' => $id,'password' => $pass);
				
		// 		// Call logout API
		// 		$url = '/api/v3/logout';
		// 		$result = $this->jalinapi->postDataFromApi($url, $data, $tok);
				
		// 		// Clear cookies
		// 		setcookie("user_id", "", time() - 3600, "/");
		// 		setcookie("xpassword", "", time() - 3600, "/");
		// 		setcookie("access_token", "", time() - 3600, "/");
		// 	}

		// //$this->session->sess_destroy();
		// $this->session->set_flashdata('msg', 'API Session Expired Or No Session Existed!');
		// redirect('Auth');
		// }

	}


	public function add()
	{

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$dpt = $this->input->post('depot');
		if (isset($dpt)) {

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

		$dpt = $this->input->get('depot');
		if (isset($dpt)) {
			$var = $var . '&depot=' . $this->input->get('depot');
		}

		// GET DEPOT LIST


		$result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?' . $var);
		$data['list'] = $result;
		//var_dump($result);

		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('manifestkendaraan', $data);


		$this->load->view('templates/page_footer');

	}

	public function edit()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$upd = $this->input->post('update');
		if (isset($upd)) {
			//	$image_path = './upload/kendaraan/'.$this->input->post('no_polisi');
			$image_path = './upload/kendaraan/';
			// if (!is_dir($image_path)) {
			// mkdir($image_path, 0777, true); // Create the directory with full permissions if it doesn't exist
			// }
			$config['upload_path'] = $image_path; // Path folder
			$config['allowed_types'] = 'gif|jpg|png|jpeg|bmp|pdf|doc|docx'; // Allowed file types
			$config['overwrite'] = TRUE;
			// $config['encrypt_name'] = TRUE; // Encrypt the uploaded file name
			$this->load->library('upload');
			$this->upload->initialize($config);
			// echo "<BR><BR><BR><BR>RESULT:";
			//$url = 'http://203.194.113.231:8000/api/v1/atm/pemeliharaan_kaset_update'; // Attempt to upload the file
			if (!$this->upload->do_upload('image_kendaraan_edit')) {  // 'file_input_name' should match the form's input name
				$error = array('error' => $this->upload->display_errors());
				//	var_dump($error);
				//	exit;
			} else {
				// File upload was successful
				$image_kendaraan_edit = $this->upload->data(); // Get file data

				// exit;
			}

			// Data yang akan dikirimkan dalam bentuk array
			$imb = $this->input->post('img_before');
			$mgbef = isset($imb) ? $imb : "";
			$data = array(
				'id' => $this->input->post('id'),
				'depot' => $this->input->post('depot'),
				'no_polisi' => $this->input->post('no_polisi'),
				'tahun_kendaraan' => $this->input->post('tahun_kendaraan'),
				'jenis_kendaraan' => $this->input->post('jenis_kendaraan'),
				'tgl_akhir_stnk' => $this->input->post('tgl_akhir_stnk'),
				'image_kendaraan' => isset($image_kendaraan_edit['file_name']) ? $image_kendaraan_edit['file_name'] : $mgbef,
				'status_kendaraan' => $this->input->post('status_kendaraan'),

			);

			$url = '/api/v1/com/manifest_kendaraan/update';
			$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
			// var_dump($result);
			// exit;

			$dt = json_decode($result);
			
				redirect('Manifestkendaraan', 'refresh');
			

		}


		// if(isset($this->input->get('id')))
		// {
		//     $data['id'] = $this->input->get('id');

		// }

		$kenData = $this->input->post("id");
		$ken = base64url_decode($kenData);
		// var_dump($deliv);
		// exit;
		$data['id'] = $ken;

		$url = '/api/v1/com/manifest_kendaraan/delete';
		$result = $this->jalinapi->getDataFromApi($url, $data, $this->session->userdata('access_token'));
		$data['depot'] = $result;

		$url = '/api/v1/com/manifest_kendaraan/detail';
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
		$this->load->view('manifestkendaraan_edit', $data);
		$this->load->view('templates/page_footer');

	}



	public function view()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$kenData = $this->input->post("id");
		$ken = base64url_decode($kenData);
		// var_dump($deliv);
		// exit;
		$data['id'] = $ken;

		$url = '/api/v1/com/manifest_kendaraan/detail';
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
		$this->load->view('manifestkendaraan_view', $data);
		$this->load->view('templates/page_footer');

	}




}
