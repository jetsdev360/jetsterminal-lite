<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Route extends CI_Controller {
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

        if(isset($_POST['add']))
        {
          
        // Data yang akan dikirimkan dalam bentuk array
        $data = array(
           'servicer'=>$_POST['servicer'], 
            'depot_id'=>$_POST['depot_id'],
            'route_name'=>$_POST['route_name'],
            'custody'=>$_POST['custody'],
			'custody2'=>$_POST['custody2'],
            'driver'=>$_POST['driver'],
            'kendaraan'=>$_POST['kendaraan'],
            'security'=>$_POST['security'],   
            'nip_security'=>$_POST['nip_security'],
        );
		
		$url = '/api/v1/com/manifest_order_atm/insert';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		//var_dump($result);
        }

		$var = array();

		if(isset($_GET['mesin_id']))
        {
            $var['mesin_id'] = $_GET['mesin_id'];
        }
		 
		// $url = '/api/v1/com/master_order_atm/list';
		// $result = $this->jalinapi->getDataFromApi($url, $var);
		// $data['list'] = $result;
		$url = '/api/v1/com/master_order_atm/listRoute';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$dt = json_decode($result);
		$data['list'] = $result;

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

		$url = '/api/v1/com/master_order_atm/listManifest';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['listmanifest'] = $result;

		$url = '/api/v1/com/pegawai/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['listpegawai'] = $result;


		

		// $url = '/api/v1/com/master_mesin/list';
		// $result = $this->jalinapi->getDataFromApi($url, $var);
		// //var_dump($result);
		// $data['mesin'] = $result;

		// $url = '/api/v1/com/pegawai/list';
		// $result = $this->jalinapi->getDataFromApi($url, $data);
		// $data['pegawai'] = json_decode($result);


		// $url = '/api/v1/com/manifest_kendaraan/list';
		// $result = $this->jalinapi->getDataFromApi($url, $data);
		// $data['kendaraan'] = json_decode($result);
		
		// if ($this->session->userdata('posisi') != "PJPUR") {
		// 	show_404();
		// 	exit;
		// }
	//	$data = [];
		$table = 'tbl_manifest_order_atm';
		$field = 'Ref_Mnf_Order';
		$lastref = $this->jalinapi->getLastRef($table, $field);
		$lr = preg_replace('/[^0-9]/', '', $lastref);

		$lt = (intval($lr) + 1);
		$lr = str_pad($lt, 5, "0", STR_PAD_LEFT);
		$data['lastref'] = "JND-MNF-" . $lr;


		$var['where'] = "depot ='" . $this->getSess('depot_atm') . "' AND status_kendaraan = 'AKTIF'";
		$url = '/api/v1/com/manifest_kendaraan/list';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$results = $dt->data;
 	//	$data['kendaraan'] =  json_decode($result);
	    foreach ($results as $key => $value) {
			if ($value->status_kendaraan == "AKTIF") {
				$data['kendaraan'][] = $value;
			} 
		}
		//  var_dump($data);
		//  exit;
		$var['where'] = "depot ='" . $this->getSess('depot_atm') . "' AND status_petugas = 'AKTIF' AND jabatan != 'SUPERVISOR'";
		$url = '/api/v1/com/pegawai/list';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$results = $dt->data;
		foreach ($results as $key => $value) {
			if ($value->jabatan == "DRIVER") {
				$data['driver'][] = $value;
			} else {
				$data['pegawai'][] = $value;
			}
		}
// 		return $data;




		
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('route',$data);	
        $this->load->view('templates/page_footer');	

		if(isset($_POST['delete']))
        {
			$data = array(
				'id'=>$_POST['id']
			);
			
			$url = '/api/v1/com/master_order_atm/deleteRoute';
			$result = $this->jalinapi->postDataFromApi($url, $data);	
			
			//var_dump($result);
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			    redirect('route', 'refresh');
			   
			}
        }

    }

	function getSess($var)
	{
		return $this->session->userdata($var);
	}

  public function add()
	{
		// Data yang akan dikirimkan dalam bentuk array
		 $pegawai = json_decode($this->input->post('pegawai'));
		 $driver = json_decode($this->input->post('driver'));
		 $kendaraan = json_decode($this->input->post('jenis_kendaraan'));
		 $custody2 = json_decode($this->input->post('custody2'));
		 $data = array(
            'servicer'=>$this->input->post('servicer'), 
            'depot_id'=>$this->input->post('depot_id'),
			'route_name'=>$this->input->post('route_name'),
			'custody'=>$pegawai->nama,
			'custody2'=>$custody2->nama,
			// 'custody2'=>$this->input->post('custody2'),
			'driver'=>$driver->nama,
			'kendaraan'=>$kendaraan->jenis_kendaraan,
            'security'=>$this->input->post('security'),
            'nip_security'=>$this->input->post('nip_security'),   
          
        );
		// var_dump($data);
		//  exit;
		$url = '/api/v1/com/master_order_atm/insertRoute';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		 
		redirect('Route');
        }


		 public function edit()
	{
		
		$data = array();
		
		
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

        if(isset($_POST['update']))
        {
			// echo "<BR><BR><BR><BR>RESULT:";
            //$url = 'http://203.194.113.231:8000/api/v1/atm/pemeliharaan_kaset_update';

			// Data yang akan dikirimkan dalam bentuk array
			$data = array(
			'id'=>$_POST['id'], 
			'servicer'=>$_POST['servicer'], 
            'depot_id'=>$_POST['depot_id'],
            'route_name'=>$_POST['route_name'],
            'custody'=>$_POST['custody'],
			'custody2'=>$_POST['custody2'],
            'driver'=>$_POST['driver'],
            'kendaraan'=>$_POST['kendaraan'],
            'security'=>$_POST['security'],   
            'nip_security'=>$_POST['nip_security'],
				
			);
			
			$url = '/api/v1/com/master_order_atm/updateRoute';
			$result = $this->jalinapi->postDataFromApi($url, $data);	

			//var_dump($result);
			// $dt = json_decode($result);
			// if($dt->status=='success')
			// {
			    redirect('Route');
			//}

        }

		
		if(isset($_GET['id']))
        {
            $data['id'] = $_GET['id'];
        }

		$url = '/api/v1/com/master_order_atm/delete';
		$result = $this->jalinapi->getDataFromApi($url, $data);	
		$data['depot'] = $result;

		$url = '/api/v1/com/master_order_atm/detailRoute';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$dt = json_decode($result);	
		$data['detail']= $result;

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

		$varpeg['where'] = "depot ='" . $this->getSess('depot_atm') . "' AND status_petugas = 'AKTIF' AND jabatan = 'PEGAWAI'";
		$url = '/api/v1/com/pegawai/list';
		$result = $this->jalinapi->getDataFromApi($url, $varpeg);
		$data['listpegawai'] = $result;

		$vardri['where'] = "depot ='" . $this->getSess('depot_atm') . "' AND status_petugas = 'AKTIF' AND jabatan = 'DRIVER'";
		$url = '/api/v1/com/pegawai/list';
		$result = $this->jalinapi->getDataFromApi($url, $vardri);
		$data['listdriver'] = $result;

		$varken['where'] = "depot ='" . $this->getSess('depot_atm') . "' AND status_kendaraan = 'AKTIF'";
		$url = '/api/v1/com/manifest_kendaraan/list';
		$result = $this->jalinapi->getDataFromApi($url, $varken);
		$data['listkendaraan'] = $result;
		// var_dump($result);
		// exit;
		$var['where'] = "depot ='" . $this->getSess('depot_atm') . "' AND status_kendaraan = 'AKTIF'";
		$url = '/api/v1/com/manifest_kendaraan/list';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$results = $dt->data;
 	//	$data['kendaraan'] =  json_decode($result);
	    foreach ($results as $key => $value) {
			if ($value->status_kendaraan == "AKTIF") {
				$data['kendaraan'][] = $value;
			} 
		}
		//  var_dump($data);
		//  exit;
		$var['where'] = "depot ='" . $this->getSess('depot_atm') . "' AND status_petugas = 'AKTIF' AND jabatan != 'SUPERVISOR'";
		$url = '/api/v1/com/pegawai/list';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$results = $dt->data;
		foreach ($results as $key => $value) {
			if ($value->jabatan == "DRIVER") {
				$data['driver'][] = $value;
			} else {
				$data['pegawai'][] = $value;
			}
		}

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('route_edit',$data);	
        $this->load->view('templates/page_footer');	

    }
	public function view()
	{
		
		$data = array();
		
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');
		$ref_order = $this->input->post("ref_order");

		// if(isset($_GET['ref_order']))
        // {
            $data['id'] =  $this->input->post("id");
      //  }

		$url = '/api/v1/com/master_order_atm/detailRoute';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$dt = json_decode($result);
		$data['detail']= $result;
		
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
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('route_view',$data);	
        $this->load->view('templates/page_footer');	

    }
}
