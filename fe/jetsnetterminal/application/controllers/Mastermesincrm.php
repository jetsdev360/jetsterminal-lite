<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Mastermesincrm extends CI_Controller {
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
		if(isset($adds))
        {
          
        // Data yang akan dikirimkan dalam bentuk array
        $data = array(
            'cashpoint_id'=>$this->input->post('cashpoint_id'), 
			'cashpoint_name'=>$this->input->post('cashpoint_name'), 
            'bank'=>$this->input->post('bank'),
            'merk'=>$this->input->post('merk'),
            'jenis'=>$this->input->post('jenis'),
            'denom1'=>$this->input->post('denom1'),
			'denom2'=>$this->input->post('denom2'),
			'denom3'=>$this->input->post('denom3'),
			'denom4'=>$this->input->post('denom4'),
            'lembar1'=>str_replace('.','', $this->input->post('lembar1')),
			'lembar2'=>str_replace('.','', $this->input->post('lembar2')),
			'lembar3'=>str_replace('.','', $this->input->post('lembar3')),
			'lembar4'=>str_replace('.','', $this->input->post('lembar4')),
            'max_nominal1'=>str_replace('.','', $this->input->post('max_nominal1')),
			'max_nominal2'=>str_replace('.','', $this->input->post('max_nominal2')),
			'max_nominal3'=>str_replace('.','', $this->input->post('max_nominal3')),
			'max_nominal4'=>str_replace('.','', $this->input->post('max_nominal4')),
			'total'=>str_replace('.','', $this->input->post('total')),
            'alamat1'=>$this->input->post('alamat1'),   
            'alamat2'=>$this->input->post('alamat2'),
            'alamat3'=>$this->input->post('alamat3'),
			'kode_pos'=>$this->input->post('kode_pos'),
			'depot_id'=>$this->input->post('depot_id'),
			'date_status'=>$this->input->post('date_status'),
			'status'=>$this->input->post('status'),
			'id_atm_lama'=>$this->input->post('id_atm_lama'),
			'info1'=>$this->input->post('info1'),
			'info2'=>$this->input->post('info2'),
			'info3'=>$this->input->post('info3'),
			'info4'=>$this->input->post('info4'),
			'info5'=>$this->input->post('info5'),
			'servicer'=>$this->input->post('servicer'),
			'sentra_kas'=>$this->input->post('sentra_kas'),
			'tipe_merk'=>$this->input->post('tipe_merk'),
			'depot'=>$this->input->post('depot'),
        );
		
		$url = '/api/v1/com/master_mesin_crmnew/insert';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		//var_dump($result);
		$dt = json_decode($result);

		 if (is_object($dt) && property_exists($dt, 'status') && $dt->status == 'success') {
        $activities = "INSERTING DATA SUCCESS"; // ACTIVITY
        $module = "MASTER MESIN"; // MODUL
        $id = $this->session->userdata('user_id');
        $this->jalinapi->audit($activities, $module, $id);

        // Redirect setelah insert berhasil
        redirect('Mastermesincrm', 'refresh');
      } else {
        $activities = "INSERTING DATA FAILED";
        $module = "MASTER MESIN";
        $id = $this->session->userdata('user_id');
        $this->jalinapi->audit($activities, $module, $id);
      }
        }
		

		$var = array();
		$url = '/api/v1/com/master_pjpur_pusat/listServicer';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['servicer'] = $result;
		$dt = json_decode($result);
		$serv = $dt->data;
       
	
		$varser['servicer'] = $this->session->userdata('kd_depo');
		$url = '/api/v1/com/master_pjpur_pusat/listLock';
		$result = $this->jalinapi->postDataFromApi($url, $varser, $this->session->userdata('access_token'));
		$data['depot'] = $result;

		$kode_bank = $this->session->userdata('kode_bank');
		$kb = substr($kode_bank, -2); // Mengambil 2 angka terakhir
		$data['kd_bank'] = "T" .$kb;

		$url = '/api/v1/com/master_bank/listBank';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['bank'] = $result;

		$varba['kode_bank'] = $this->session->userdata('kode_bank');
		$url = '/api/v1/com/master_bank/listLock';
		$result = $this->jalinapi->postDataFromApi($url, $varba);
		$data['sentrakas'] = $result;

		$url = '/api/v1/com/master_mesin/tipe_merk';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['tipemerk'] = $result;
		 
		$url = '/api/v1/com/master_mesin_crmnew/list';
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
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('mastermesincrm',$data);	
        $this->load->view('templates/page_footer');	

		$dlt= $this->input->post('delete');
		if(isset($dlt))
        {
			$data = array(
				'cashpoint_id'=>$this->input->post('cashpoint_id')
			);
			
			$url = '/api/v1/com/master_mesin_crmnew/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);	
			
			//var_dump($result);
			$dt = json_decode($result);
			// if($dt->status=='success')
			// {
			    redirect('Mastermesincrm', 'refresh');
			   
		//	}
        }

    }

	public function getDepotByServicer() {

   $varser['servicer'] = $_SESSION['servicer'];
		$url = '/api/v1/com/master_pjpur_pusat/listLock';
		$result = $this->jalinapi->postDataFromApi($url, $varser, $this->session->userdata('access_token'));
		$data['depot'] = $result;

		$this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('mastermesincrm',$data);	
        $this->load->view('templates/page_footer');	
}


    public function add()
	{

        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');
        
        $kit= $this->input->post('cashpoint_id');
if(isset($kit))
        {
    
            /* Endpoint */
            $url = 'http://203.194.113.231:8000/api/v1/user';
            /* eCurl */
            $curl = curl_init($url);
            /* Data */
            $data = [
                'alokasi'=>$this->input->post('alokasi'), 
                'funding_source'=>$this->input->post('funding_source'),
                'pemenuhan'=>$this->input->post('pemenuhan'),
                'uang_diangkut'=>$this->input->post('uang_diangkut'),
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

        $cis= $this->input->get('cashpoint_id');
if(isset($cis))
        {
            $var = $var.'&cashpoint_id='.$this->input->get('cashpoint_id');
        }

        // GET DEPOT LIST

        
        $result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?'.$var);
        $data['list']= $result;
        //var_dump($result);

        //$data['userPermission'] = $userPermission;
       // $data['list'] = $this->Model_device->List();
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);

        $this->load->view('mastermesincrm',$data);	


        $this->load->view('templates/page_footer');	

    }

	 public function edit()
	{
		
		$data = array();
		
		
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

        $upd = $this->input->post('update');
if(isset($upd))
        {
			// echo "<BR><BR><BR><BR>RESULT:";
            //$url = 'http://203.194.113.231:8000/api/v1/atm/pemeliharaan_kaset_update';

			// Data yang akan dikirimkan dalam bentuk array
			$data = array(
			'cashpoint_id'=>$this->input->post('cashpoint_id'), 
			'cashpoint_name'=>$this->input->post('cashpoint_name'), 
            'bank'=>$this->input->post('bank'),
            'merk'=>$this->input->post('merk'),
            'jenis'=>$this->input->post('jenis'),
            'denom1'=>$this->input->post('denom1'),
			'denom2'=>$this->input->post('denom2'),
			'denom3'=>$this->input->post('denom3'),
			'denom4'=>$this->input->post('denom4'),
            'lembar1'=>str_replace('.','', $this->input->post('lembar1')),
			'lembar2'=>str_replace('.','', $this->input->post('lembar2')),
			'lembar3'=>str_replace('.','', $this->input->post('lembar3')),
			'lembar4'=>str_replace('.','', $this->input->post('lembar4')),
            'max_nominal1'=>str_replace('.','', $this->input->post('max_nominal1')),
			'max_nominal2'=>str_replace('.','', $this->input->post('max_nominal2')),
			'max_nominal3'=>str_replace('.','', $this->input->post('max_nominal3')),
			'max_nominal4'=>str_replace('.','', $this->input->post('max_nominal4')),
			'total'=>str_replace('.','', $this->input->post('total')),
            'alamat1'=>$this->input->post('alamat1'),   
            'alamat2'=>$this->input->post('alamat2'),
            'alamat3'=>$this->input->post('alamat3'),
			'kode_pos'=>$this->input->post('kode_pos'),
			'depot_id'=>$this->input->post('depot_id'),
			'date_status'=>$this->input->post('date_status'),
			'status'=>$this->input->post('status'),
			'id_atm_lama'=>$this->input->post('id_atm_lama'),
			'info1'=>$this->input->post('info1'),
			'info2'=>$this->input->post('info2'),
			'info3'=>$this->input->post('info3'),
			'info4'=>$this->input->post('info4'),
			'info5'=>$this->input->post('info5'),
			'servicer'=>$this->input->post('servicer'),
			'sentra_kas'=>$this->input->post('sentra_kas'),
			'tipe_merk'=>$this->input->post('tipe_merk'),
			'depot'=>$this->input->post('depot'),
				
			);
			
			$url = '/api/v1/com/master_mesin_crmnew/update';
			$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));	

			//var_dump($result);
			$dt = json_decode($result);
			// if($dt->status=='success')
			// {
			    redirect('Mastermesincrm', 'refresh');
			// }

        }

		
		$cis= $this->input->get('cashpoint_id');
if(isset($cis))
        {
            $data['cashpoint_id'] = $this->input->get('cashpoint_id');
        }

		$url = '/api/v1/com/master_mesin_crmnew/delete';
		$result = $this->jalinapi->getDataFromApi($url, $data, $this->session->userdata('access_token'));	
		$data['depot'] = $result;

		$url = '/api/v1/com/master_mesin_crmnew/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));	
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

		$varser['servicer'] = $this->session->userdata('kd_depo');
		$url = '/api/v1/com/master_pjpur_pusat/listLock';
		$result = $this->jalinapi->postDataFromApi($url, $varser, $this->session->userdata('access_token'));
		$data['depot'] = $result;

		$varba['kode_bank'] = $this->session->userdata('kode_bank');
		$url = '/api/v1/com/master_bank/listLock';
		$result = $this->jalinapi->postDataFromApi($url, $varba);
		$data['sentrakas'] = $result;

		$url = '/api/v1/com/master_mesin/tipe_merk';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['tipemerk'] = $result;

		$url = '/api/v1/com/master_pjpur_pusat/listServicer';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['servicer'] = $result;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('mastermesincrm_edit',$data);	
        $this->load->view('templates/page_footer');	

    }

	public function view()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$cis= $this->input->get('cashpoint_id');
if(isset($cis))
        {
            $data['cashpoint_id'] = $this->input->get('cashpoint_id');
        }

		$url = '/api/v1/com/master_mesin_crmnew/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$data['detail'] = $result;
		// var_dump($result);
		// exit;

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

		$varser['servicer'] = $this->session->userdata('kd_depo');
		$url = '/api/v1/com/master_pjpur_pusat/listLock';
		$result = $this->jalinapi->postDataFromApi($url, $varser, $this->session->userdata('access_token'));
		$data['depot'] = $result;

		$varba['kode_bank'] = $this->session->userdata('kode_bank');
		$url = '/api/v1/com/master_bank/listLock';
		$result = $this->jalinapi->postDataFromApi($url, $varba);
		$data['sentrakas'] = $result;

		$url = '/api/v1/com/master_mesin/tipe_merk';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['tipemerk'] = $result;

		$url = '/api/v1/com/master_pjpur_pusat/listServicer';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['servicer'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('mastermesincrm_view', $data);
		$this->load->view('templates/page_footer');

	}



    
}
