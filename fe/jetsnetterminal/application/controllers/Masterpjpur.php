<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Masterpjpur extends CI_Controller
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
    //   $this->session->set_flashdata('msg', 'Session Expired Or No Session Existed!');
    //   redirect(base_url('Auth'));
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
        'servicer' => $this->input->post('servicer'),
        'servicer_name' => $this->input->post('servicer_name'),
        'depot' => $this->input->post('depot'),
        'depot_name' => $this->input->post('depot_name'),
        'alamat' => $this->input->post('alamat'),
      );

      $url = '/api/v1/com/master_pjpur_pusat/insert';
      $result = $this->jalinapi->postDataFromApi($url, $data);
      //var_dump($result);

      $dt = json_decode($result);

      if (is_object($dt) && property_exists($dt, 'status') && $dt->status == 'success') {
        $activities = "INSERTING DATA SUCCESS"; // ACTIVITY
        $module = "MASTER PJPUR"; // MODUL
        $id = $this->session->userdata('user_id');
        $this->jalinapi->audit($activities, $module, $id);

        // Redirect setelah insert berhasil
        redirect('masterpjpur', 'refresh');
      } else {
        $activities = "INSERTING DATA FAILED";
        $module = "MASTER PJPUR";
        $id = $this->session->userdata('user_id');
        $this->jalinapi->audit($activities, $module, $id);
        $msg = 'Insert gagal';
        if (is_object($dt) && !empty($dt->message)) {
          $msg = $dt->message;
        }
        $this->session->set_flashdata('message', '<div class="alert alert-danger">' . htmlspecialchars($msg) . '</div>');
      }
    }

    $var = array();

    $kit = $this->input->get('depot');
    if (isset($kit)) {
      $var['depot'] = $this->input->get('depot');
    }

    $url = '/api/v1/com/master_pjpur_pusat/list';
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
    $this->load->view('masterpjpur', $data);
    $this->load->view('templates/page_footer');

    $dlt = $this->input->post('delete');
    if (isset($dlt)) {
      // Decode value depot karena dikirim dalam bentuk base64
      $depot_value = base64url_decode($this->input->post('id'));

      $data = array(
        'id' => $depot_value  // Menggunakan nilai yang sudah di-decode
      );

      $url = '/api/v1/com/master_pjpur_pusat/delete';  // URL endpoint yang benar
      $result = $this->jalinapi->postDataFromApi($url, $data);

      $dt = json_decode($result);

      // Periksa apakah $dt adalah objek yang valid dan memiliki properti status
      if (is_object($dt) && property_exists($dt, 'status') && $dt->status == 'success') {
        $activities = "DELETE DATA SUCCESS";
        $module = "MASTER PJPUR";
        $id = $this->session->userdata('user_id');
        $this->jalinapi->audit($activities, $module, $id);

        redirect('masterpjpur', 'refresh');
      } else {
        $activities = "DELETE DATA FAILED";
        $module = "MASTER PJPUR";
        $id = $this->session->userdata('user_id');
        $this->jalinapi->audit($activities, $module, $id);
      }
    }
  }


  public function add()
  {

    $user_id = $this->session->userdata('user_id');
    $user_type = $this->session->userdata('user_type');

    $kit = $this->input->post('depot_id');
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

    $kit = $this->input->get('depot');
    if (isset($kit)) {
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

    $this->load->view('masterpjpur', $data);


    $this->load->view('templates/page_footer');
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
        'id' => $this->input->post('id'),
				'servicer' => $this->input->post('servicer'),
        'servicer_name' => $this->input->post('servicer_name'),
        'depot' => $this->input->post('depot'),
        'depot_name' => $this->input->post('depot_name'),
        'alamat' => $this->input->post('alamat'),
      );

      $url = '/api/v1/com/master_pjpur_pusat/update';
      $result = $this->jalinapi->postDataFromApi($url, $data);
      $dt = json_decode($result);

      redirect('Masterpjpur', 'refresh');
    }


    $kit = $this->input->post('id');
    if (isset($kit)) {
      $data['id'] = base64url_decode($this->input->post('id'));
    }

    // $url = '/api/v1/com/master_pjpur/delete';
    // $result = $this->jalinapi->getDataFromApi($url, $data);	
    // $data['depot'] = $result;

    $url = '/api/v1/com/master_pjpur_pusat/detail';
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
    $this->load->view('masterpjpur_edit', $data);
    $this->load->view('templates/page_footer');
  }

  public function view()
  {

    $data = array();


    $user_id = $this->session->userdata('user_id');
    $user_type = $this->session->userdata('user_type');

    $kit = $this->input->post('id');
    if (isset($kit)) {
      $data['id'] = base64url_decode($this->input->post('id'));
    }

    $url = '/api/v1/com/master_pjpur_pusat/detail';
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
    $this->load->view('masterpjpur_view', $data);
    $this->load->view('templates/page_footer');
  }
}
