<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class ManifestOrderpengisianatm extends CI_Controller {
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
            'mesin_id'=>$_POST['mesin_id'], 
            'order_date'=>$_POST['order_date'],
            'due_date'=>$_POST['due_date'],
            'ref_order'=>$_POST['ref_order'],
            'nama_bank'=>$_POST['nama_bank'],
            'jenis'=>$_POST['jenis'],
            'alamat1'=>$_POST['alamat1'],   
            'alamat2'=>$_POST['alamat2'],
            'alamat3'=>$_POST['alamat3'],
			'kode_pos'=>$_POST['kode_pos'],
			'mata_uang'=>$_POST['mata_uang'],
			'denom'=>$_POST['denom'],
			'depot_id'=>$_POST['depot_id'],
			'nama_pjpur'=>$_POST['nama_pjpur'],
			'rekomendasi'=>$_POST['rekomendasi'],
			'alasan'=>$_POST['alasan'],
			'nominal_order'=>$_POST['nominal_order'],
			'nominal_setuju'=>$_POST['nominal_setuju'],
			'kode_rcc'=>$_POST['kode_rcc'],
			'kode_depo'=>$_POST['kode_depo'],
			'status_order'=>$_POST['status_order'],
			'status'=>$_POST['status'],
			'userid'=>$_POST['userid'],
			'bank_approved'=>$_POST['bank_approved'],
			'pjpur_approved'=>$_POST['pjpur_approved'],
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
		$url = '/api/v1/com/master_order_atm/listIsiATM';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;

		$url = '/api/v1/com/master_order_atm/listManifest';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['listmanifest'] = $result;

		$varroute['where'] = "depot_id ='" . $this->getSess('depot_atm') . "'";
		$url = '/api/v1/com/master_order_atm/listRoute';
		$result = $this->jalinapi->getDataFromApi($url, $varroute);
		$data['listroute'] = $result;
		
		$url = '/api/v1/com/master_order_atm/listNumberSurat';
		$result = $this->jalinapi->getDataFromApi($url, $varroute);
		$data['listnumbersurat'] = $result;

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
		
		if ($this->session->userdata('posisi') != "PJPUR") {
			show_404();
			exit;
		}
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
        $this->load->view('manifestorderpengisianatm',$data);	
        $this->load->view('templates/page_footer');	

		if(isset($_POST['delete']))
        {
			$data = array(
				'mesin_id'=>$_POST['mesin_id']
			);
			
			$url = '/api/v1/com/master_order_atm/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);	
			
			//var_dump($result);
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			    redirect('manifestorderpengisianatm', 'refresh');
			   
			}
        }

    }

	function getSess($var)
	{
		return $this->session->userdata($var);
	}


    public function add()
	{

        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');
        
        if(isset($_POST['mesin_id']))
        {
    
            /* Endpoint */
            $url = 'http://203.194.113.231:8000/api/v1/user';
            /* eCurl */
            $curl = curl_init($url);
            /* Data */
            $data = [
                'alokasi'=>$_POST['alokasi'], 
                'funding_source'=>$_POST['funding_source'],
                'pemenuhan'=>$_POST['pemenuhan'],
                'uang_diangkut'=>$_POST['uang_diangkut'],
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

        if(isset($_GET['mesin_id']))
        {
            $var = $var.'&mesin_id='.$_GET['mesin_id'];
        }

        // GET DEPOT LIST

        
        $result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?'.$var);
        $data['list']= $result;
        //var_dump($result);

        //$data['userPermission'] = $userPermission;
       // $data['list'] = $this->Model_device->List();
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);

        $this->load->view('manifestorderpengisianatm',$data);	


        $this->load->view('templates/page_footer');	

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
			'mesin_id'=>$_POST['mesin_id'], 
            'order_date'=>$_POST['order_date'],
            'due_date'=>$_POST['due_date'],
            'ref_order'=>$_POST['ref_order'],
            'nama_bank'=>$_POST['nama_bank'],
            'jenis'=>$_POST['jenis'],
            'alamat1'=>$_POST['alamat1'],   
            'alamat2'=>$_POST['alamat2'],
            'alamat3'=>$_POST['alamat3'],
			'kode_pos'=>$_POST['kode_pos'],
			'mata_uang'=>$_POST['mata_uang'],
			'denom'=>$_POST['denom'],
			'depot_id'=>$_POST['depot_id'],
			'nama_pjpur'=>$_POST['nama_pjpur'],
			'rekomendasi'=>$_POST['rekomendasi'],
			'alasan'=>$_POST['alasan'],
			'nominal_order'=>$_POST['nominal_order'],
			'nominal_setuju'=>$_POST['nominal_setuju'],
			'kode_rcc'=>$_POST['kode_rcc'],
			'kode_depo'=>$_POST['kode_depo'],
			'status_order'=>$_POST['status_order'],
			'status'=>$_POST['status'],
			'userid'=>$_POST['userid'],
			'bank_approved'=>$_POST['bank_approved'],
			'pjpur_approved'=>$_POST['pjpur_approved'],
				
			);
			
			$url = '/api/v1/com/master_order_atm/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);	

			//var_dump($result);
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			    redirect('manifestorderpengisianatm', 'refresh');
			}

        }

		
		if(isset($_GET['mesin_id']))
        {
            $data['mesin_id'] = $_GET['mesin_id'];
        }

		$url = '/api/v1/com/master_order_atm/delete';
		$result = $this->jalinapi->getDataFromApi($url, $data);	
		$data['depot'] = $result;

		$url = '/api/v1/com/master_order_atm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;

		$url = '/api/v1/com/pegawai/list';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		// var_dump($result);
		// exit;
		$data['pegawai'] = json_decode($result);

		// $url = '/api/v1/com/manifest_kendaraan/list';
		// $result = $this->jalinapi->getDataFromApi($url, $data);
		// var_dump($result);
		// exit;
		// $data['kendaraan'] = json_decode($result);
		

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('manifestorderpengisianatm_edit',$data);	
        $this->load->view('templates/page_footer');	

    }

	public function manifest()
	{
		$var = [];
		$varManifest['rcc'] = $this->input->post('rcc');
		$varManifest['due_date'] = $this->input->post('due_date');
		$varManifest['fs_depot_id'] = $this->input->post('fs_depot_id');

		$var['tanggal'] = $this->input->post('tanggal');
		$var['due_date'] = $this->input->post('due_date');
		$var['ref_order'] = $this->input->post('ref_order');
		$var['fs_depot_id'] = $this->input->post('fs_depot_id');
		$pegawai = explode("-", $this->input->post('pegawai'));
		$var['nip_pegawai'] = $pegawai[0];
		$var['pegawai'] = $pegawai[1];
		$drivers = $this->input->post('driver');
		$driver = explode("-", $this->input->post('driver'));
		$var['sim_driver'] = $driver[0];
		$var['driver'] = $driver[1];
		$kendaraan = explode("-", $this->input->post('kendaraan'));
		$var['jenis_kendaraan'] = $kendaraan[0];
		$var['no_polisi'] = $kendaraan[1];
		$var['security'] = $this->input->post('security');
		$var['no_kta'] = $this->input->post('no_kta');
		$var['ref_mnf_order'] = strtoupper("Ref-Mnf-" . rand(100, 10000));
		$var['status_order'] = "Confirmed";
		$var['jenis_order'] = "PENGISIAN ATM";
		$var['sts_manifest'] = "OPEN";
		$url = '/api/v1/com/alokasi_data_manifest/detail';
		$result = $this->jalinapi->postDataFromApi($url, $varManifest);
		$manifestData = json_decode($result);
		$mesinData = $manifestData->data->mesin;
		$depotData = $manifestData->data->depot;
		$resultAPI = true;
		$url = '/api/v1/com/mnf_alokasi/insert';
		if (isset($depotData)){
			$var['alamat1'] = $depotData[0]->alamat1;
			$var['alamat2'] = $depotData[0]->alamat2;
			$var['alamat3'] = $depotData[0]->alamat3;
			$var['nama'] = $depotData[0]->nama_cabang;
		}
		$result = $this->jalinapi->postDataFromApi($url, $var);
		$dt = json_decode($result);


		if ($dt->status != 'success') {
			$resultAPI = false;
		}

		// echo "<pre>";
		// var_dump($var);
		// echo "</pre>";
		// exit;
		if ($resultAPI) {
			$varDone['ref_atm'] = $var['ref_order'];
			$varDone['fs_depot_id'] = $var['fs_depot_id'];
			$varDone['status'] = 4;
			$url = '/api/v1/com/alokasi_jetsnet/done';
			$result = $this->jalinapi->postDataFromApi($url, $varDone);
			$dt = json_decode($result);
			if ($dt->status != 'success') {
				echo "ERROR Updatting status - Please Contact ADM";
			} else {
				redirect('manifestaut', 'refresh');
			}
		} else {
			echo "ERROR Insert Manifest - Please Contact ADM";
		}
		exit;
	}

	public function cancel()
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
			'mesin_id'=>$_POST['mesin_id'], 
            'order_date'=>$_POST['order_date'],
            'due_date'=>$_POST['due_date'],
            'ref_order'=>$_POST['ref_order'],
            'nama_bank'=>$_POST['nama_bank'],
            'jenis'=>$_POST['jenis'],
            'alamat1'=>$_POST['alamat1'],   
            'alamat2'=>$_POST['alamat2'],
            'alamat3'=>$_POST['alamat3'],
			'kode_pos'=>$_POST['kode_pos'],
			'mata_uang'=>$_POST['mata_uang'],
			'denom'=>$_POST['denom'],
			'depot_id'=>$_POST['depot_id'],
			'nama_pjpur'=>$_POST['nama_pjpur'],
			'rekomendasi'=>$_POST['rekomendasi'],
			'alasan'=>$_POST['alasan'],
			'nominal_order'=>$_POST['nominal_order'],
			'nominal_setuju'=>$_POST['nominal_setuju'],
			'kode_rcc'=>$_POST['kode_rcc'],
			'kode_depo'=>$_POST['kode_depo'],
			'status_order'=>$_POST['status_order'],
			'status'=>$_POST['status'],
			'userid'=>$_POST['userid'],
			'bank_approved'=>$_POST['bank_approved'],
			'pjpur_approved'=>$_POST['pjpur_approved'],
				
			);
			
			$url = '/api/v1/com/master_order_atm/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);	

			//var_dump($result);
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			    redirect('manifestorderpengisianatm', 'refresh');
			}

        }

		
		if(isset($_GET['mesin_id']))
        {
            $data['mesin_id'] = $_GET['mesin_id'];
        }

		$url = '/api/v1/com/master_order_atm/delete';
		$result = $this->jalinapi->getDataFromApi($url, $data);	
		$data['depot'] = $result;

		$url = '/api/v1/com/master_order_atm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;

		$url = '/api/v1/com/pegawai/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['pegawai'] = json_decode($result);

		// $url = '/api/v1/com/manifest_kendaraan/list';
		// $result = $this->jalinapi->getDataFromApi($url, $data);
		// $data['kendaraan'] = json_decode($result);

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('manifestorderpengisianatm_cancel',$data);	
        $this->load->view('templates/page_footer');	

    }

	public function view()
	{
		
		$data = array();
		
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

		if(isset($_GET['mesin_id']))
        {
            $data['mesin_id'] = $_GET['mesin_id'];
        }

		$url = '/api/v1/com/master_order_atm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('manifestorderpengisianatm_view',$data);	
        $this->load->view('templates/page_footer');	

    }

	public function viewManifest()
	{
		if ($this->session->userdata('posisi') != "PJPUR") {
			show_404();
			exit;
		}
		$data = $this->getallField();
		$var['ref_order'] = base64url_decode($this->input->post("ref_order"));
		$var['jenis_order'] = "Cash Delivery";
		$url = '/api/v1/com/order_delivery/detail';
		$result = $this->jalinapi->postDataFromApi($url, $var, $this->session->userdata('access_token'));

		$dt = json_decode($result);
		if ($dt->status == "success") {
			$data['orders'] = $dt->data;
		}

		$url = '/api/v1/com/manifest_cash_delivery/detail';
		$result = $this->jalinapi->postDataFromApi($url, $var, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		if ($dt->status == "success") {
			$data['manifest'] = $dt->data;
		}
		$data['edit'] = 0;
		$cpid = $data['orders'][0]->cashp_id;
		$cpp = array_filter($data['cp'], function ($var) use ($cpid) {
			return ($var->cashp_id == $cpid);
		});
		$data['cp'] = $cpp;

		// echo "<pre>";
		// var_dump($data);
		// echo "</pre>"; exit;
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('ordermanagementdelivery_editManifest', $data);


		$this->load->view('templates/page_footer');

	}

	function addManifestBU()
	{
		if ($this->session->userdata('posisi') != "PJPUR") {
			show_404();
			exit;
		}
		$data['mesin_id'] = $this->input->post('mesin_id');
		$url = '/api/v1/com/master_order_atm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$orders = $dt->data;
		// var_dump($orders);
		// exit;

		$data['ref_mnf_order'] = $this->input->post('ref_mnf_order');
		$data['tanggal'] = $this->input->post('tanggal');
		$data['jenis_order'] = $this->input->post('jenis_order');
		$pegawai = json_decode($this->input->post('pegawai'));
		$driver = json_decode($this->input->post('driver'));
		$data['security'] = $this->input->post('security');
		$data['no_kta'] = $this->input->post('no_kta');
		$kendaraan = json_decode($this->input->post('jenis_kendaraan'));
		$data['pegawai'] = $pegawai->nama;
		$data['driver'] = $driver->nama;
		$data['nip_pegawai'] = $pegawai->nip;
		$data['sim_driver'] = $driver->no_kartu_identitas;
		$data['jenis_kendaraan'] = $kendaraan->jenis_kendaraan;
		$data['no_polisi'] = $kendaraan->no_polisi;
		$data['sts_confirmed'] = "Y";
		$date = date('Y-m-d h:i:s');
		$data['jam_confirmed'] = $date;
		$data['sts_manifest'] = "Open";
		$data['status_order'] = "Confirmed";
		$data['due_date'] = ($orders[0]->due_date != "None" && $orders[0]->due_date != null) ? $orders[0]->due_date : $this->input->post('tanggal');
		$data['nama'] = $cp[0]->cashpoint_name;
		$data['alamat1'] = $orders[0]->address1;
		$data['alamat2'] = $orders[0]->address2;
		$data['alamat3'] = $orders[0]->address3;
		
		// echo "<pre>";
		// var_dump($data);
		// echo "</pre>"; exit;
		$url = '/api/v1/com/manifest_order_atm/insert';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		if ($dt->status == "success") {
			$this->approve(5, $this->input->post('ref_atm'));
		} else {
			echo "FAIL";
		}
	}

	// function addManifest()
	// {
	// 	if ($this->session->userdata('posisi') != "PJPUR") {
	// 		show_404();
	// 		exit;
	// 	}

    // 	$data['depot_id'] = $this->input->post('depot_id');
	// 	$url = '/api/v1/com/master_order_atm/sentrakas';
	// 	$result = $this->jalinapi->postDataFromApi($url, $data);
	// 	$dt = json_decode($result);
	// 	$orders = $dt->data;

	// 	$data['ref_order'] = $this->input->post('ref_order');
	// 	$url = '/api/v1/com/master_order_atm/cashpoint';
	// 	$result = $this->jalinapi->postDataFromApi($url, $data);
	// 	$dt = json_decode($result);
	// 	$cp = $dt->data;
		
	// 	$data['tanggal'] = $this->input->post('tanggal');	$data['due_date'] = date('Y-m-d h:i:s');
	// 	$data['jenis_order'] = $this->input->post('jenis_order');
	// 	$pegawai = json_decode($this->input->post('pegawai'));
	// 	$data['pegawai'] = $pegawai->nama;

	// 	$driver = json_decode($this->input->post('driver'));
	// 	if ($driver === null) {
	// 		$data['driver'] = $this->input->post('driver2');
	// 		$data['sim_driver'] = $this->input->post('sim_driver');
	// 	} else {
	// 		$data['driver'] = $driver->nama;
	// 		$data['sim_driver'] = $driver->no_kartu_identitas;
	// 	}
	// 	// $data['driver'] = $driver->nama;

	// 	$data['security'] = $this->input->post('security');
	// 	$data['nip_pegawai'] = $pegawai->nip;
    //   //  $data['sim_driver'] = $driver->no_kartu_identitas;
	// 	$data['no_kta'] = $this->input->post('no_kta');

	// 	$kendaraan = json_decode($this->input->post('jenis_kendaraan'));
	// 	if ($kendaraan === null) {
	// 		$data['jenis_kendaraan'] = $this->input->post('jenis_kendaraan2');
	// 	} else {
	// 		$data['jenis_kendaraan'] = $kendaraan->jenis_kendaraan;
	// 		$data['no_polisi'] = $kendaraan->no_polisi;
	// 	}
	// 	//$data['jenis_kendaraan'] = $kendaraan->jenis_kendaraan;

	// 	$data['ref_order'] = $this->input->post('ref_order');
	// 	$data['ref_mnf_order'] = $this->input->post('ref_mnf_order');
	// 	$data['cashp_id'] = $this->input->post('mesin_id');
	// 	$data['sts_confirmed'] = "Y";
	// 	$data['sts_check_in_base'] = "Y";
	// 	$data['sts_check in client'] = "Y";
	// 	$data['sts_check out base'] = "Y";
	// 	$data['sts_check_in_bank'] = "Y";
	// 	$data['sts_check_out_bank'] = "Y";
	// 	$date = date('Y-m-d h:i:s');
	// 	$data['jam_confirmed'] = $date;
	// 	$data['jam_check_in_base'] = $date;
	// 	$data['jam_check_in_client'] = $date;
	// 	$data['jam_check_out_base'] = $date;
	// 	$data['jam_check_in_bank'] = $date;
	// 	$data['jam_check_out_bank'] = $date;
    //     $data['nama'] = $cp[0]->Cashpoint_Name;
	// 	$data['alamat1'] = $cp[0]->Alamat1;
	// 	$data['alamat2'] = $cp[0]->Alamat2;
	// 	$data['alamat3'] = $cp[0]->Alamat3;
	// 	$data['sts_manifest'] = "OPEN";
	// 	$data['status_order'] = "Confirmed";
	// 	$data['kode_rcc'] = $cp[0]->Sentra_kas;
	// 	$data['servicer'] = $cp[0]->Servicer;
	
	// 	// echo "<pre>";
	// 	// var_dump($data);
	// 	// echo "</pre>"; exit;
	// 	$url = '/api/v1/com/manifest_order_atm/insertpengisianatm';
	// 	$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
	// 	$dt = json_decode($result);
	// 	if ($dt->status == "success") {
	// 		$this->approve(5, $this->input->post('ref_atm'));
	// 	} else {
	// 		echo "FAIL";
	// 	}
	// }

/*function addManifest() <- 13 Januari 2026
{
    if ($this->session->userdata('posisi') != "PJPUR") {
        show_404();
        exit;
    }

    // Ambil ref_order dari input POST
    $ref_orders = $this->input->post('ref_order'); // Misalnya: array('ref_order_1', 'ref_order_2')
    $ref_orders_array = explode(",", $ref_orders);
    $count = count($ref_orders_array);

    // Jika ref_orders kosong, hentikan proses
    if (empty($ref_orders_array)) {
        echo "Tidak ada ref_order yang diberikan.";
        exit;
    }

    $ref_mnf_orders = []; // Array untuk menyimpan ref_mnf_order yang digenerate

    // Generate ref_mnf_order sesuai dengan jumlah ref_orders
    // for ($i = 0; $i < $count; $i++) {
    //     $ref_mnf_orders[] = $this->generateRefMnfOrder(); // Fungsi untuk generate ref_mnf_order
    // }

    // Data yang akan diinsert berkali-kali
	$data['depot_id'] = $this->input->post('depot_id');
    $data['pjpur'] = $this->input->post('pjpur');
    $data['tanggal'] = $this->input->post('tanggal');
    $data['due_date'] = date('Y-m-d h:i:s');
    $data['jenis_order'] = $this->input->post('jenis_order');
    $data['pegawai'] = $this->input->post('pegawai');
    $data['driver'] = $this->input->post('driver');
    $data['security'] = $this->input->post('security');
    $data['no_kta'] = $this->input->post('no_kta');
    $data['jenis_kendaraan'] = $this->input->post('jenis_kendaraan');
    $data['cashp_id'] = $this->input->post('mesin_id');
    $data['sts_confirmed'] = "Y";
    $data['sts_check_in_base'] = "Y";
    $data['sts_check_in_client'] = "Y";
    $data['sts_check_out_base'] = "Y";
    $data['sts_check_in_bank'] = "Y";
    $data['sts_check_out_bank'] = "Y";
    $date = date('Y-m-d h:i:s');
    $data['jam_confirmed'] = $date;
    $data['jam_check_in_base'] = $date;
    $data['jam_check_in_client'] = $date;
    $data['jam_check_out_base'] = $date;
    $data['jam_check_in_bank'] = $date;
    $data['jam_check_out_bank'] = $date;
    $data['sts_manifest'] = "OPEN";
    $data['status_order'] = "Confirmed";
	$data['route'] = $this->input->post('route');
	$data['nomor_surat'] = $this->input->post('nomor_surat');

    // Mendapatkan data dari API
    $url = '/api/v1/com/master_order_atm/sentrakas';
    $result = $this->jalinapi->postDataFromApi($url, $data);
    $dt = json_decode($result);
    $orders = $dt->data;

    // Validasi data orders tersedia (jika diperlukan)
    if (!empty($orders) && isset($orders[0])) {
        // Data tersedia, bisa digunakan jika diperlukan
        // $data['nama'] = $orders[0]->nama_cabang ?? '';
        // $data['alamat1'] = $orders[0]->alamat1 ?? '';
        // $data['alamat2'] = $orders[0]->alamat2 ?? '';
        // $data['alamat3'] = $orders[0]->alamat3 ?? '';
    } else {
        log_message('warning', 'Sentrakas data tidak tersedia untuk depot_id: ' . $data['depot_id']);
    }

//	$data['ref_order'] = $this->input->post('ref_order');
	$url = '/api/v1/com/master_order_atm/cashpoint';
	$result = $this->jalinapi->postDataFromApi($url, $data);
	$dt = json_decode($result);
	
	// Validasi response dari API
	if ($dt && isset($dt->data)) {
		$cp = $dt->data;
	} else {
		$cp = [];
		log_message('error', 'API cashpoint mengembalikan response tidak valid: ' . $result);
	}

	// Validasi data cashpoint tersedia
	if (!empty($cp) && isset($cp[0])) {
		$data['kode_rcc'] = $cp[0]->Sentra_kas ?? '';
		$data['servicer'] = $cp[0]->Servicer ?? '';
		$data['nama'] = $cp[0]->Cashpoint_Name ?? '';
		$data['alamat1'] = $cp[0]->Alamat1 ?? '';
		$data['alamat2'] = $cp[0]->Alamat2 ?? '';
		$data['alamat3'] = $cp[0]->Alamat3 ?? '';
	} else {
		// Set default values jika data tidak tersedia
		$data['kode_rcc'] = '';
		$data['servicer'] = '';
		$data['nama'] = '';
		$data['alamat1'] = '';
		$data['alamat2'] = '';
		$data['alamat3'] = '';
		
		// Log warning
		log_message('warning', 'Cashpoint data tidak tersedia untuk depot_id: ' . $data['depot_id']);
	}

	// Pegawai
    $url = '/api/v1/com/master_order_atm/infoPegawai';
    $result = $this->jalinapi->postDataFromApi($url, $data);
    $dt = json_decode($result);
    
    // Validasi response dari API
    if ($dt && isset($dt->data)) {
        $pegs = $dt->data;
    } else {
        $pegs = [];
        log_message('error', 'API infoPegawai mengembalikan response tidak valid: ' . $result);
    }
	
	// Validasi data pegawai tersedia
	if (!empty($pegs) && isset($pegs[0])) {
		$data['nip_pegawai'] = $pegs[0]->nip ?? '';
	} else {
		$data['nip_pegawai'] = '';
		log_message('warning', 'Pegawai data tidak tersedia untuk depot_id: ' . $data['depot_id']);
	}
	
	// Driver
    $url = '/api/v1/com/master_order_atm/infoDriver';
    $result = $this->jalinapi->postDataFromApi($url, $data);
    $dt = json_decode($result);
    
    // Validasi response dari API
    if ($dt && isset($dt->data)) {
        $pegs = $dt->data;
    } else {
        $pegs = [];
        log_message('error', 'API infoDriver mengembalikan response tidak valid: ' . $result);
    }
    
    // Validasi data driver tersedia
    if (!empty($pegs) && isset($pegs[0])) {
		$data['sim_driver'] = $pegs[0]->no_kartu_identitas ?? '';
	} else {
		$data['sim_driver'] = '';
		log_message('warning', 'Driver data tidak tersedia untuk depot_id: ' . $data['depot_id']);
	}

	// Kendaraan
    $url = '/api/v1/com/master_order_atm/infoKendaraan';
    $result = $this->jalinapi->postDataFromApi($url, $data);
    $dt = json_decode($result);
    
    // Validasi response dari API
    if ($dt && isset($dt->data)) {
        $kends = $dt->data;
    } else {
        $kends = [];
        log_message('error', 'API infoKendaraan mengembalikan response tidak valid: ' . $result);
    }
    
    // Validasi data kendaraan tersedia
    if (!empty($kends) && isset($kends[0])) {
		$data['no_polisi'] = $kends[0]->no_polisi ?? '';
	} else {
		$data['no_polisi'] = '';
		log_message('warning', 'Kendaraan data tidak tersedia untuk depot_id: ' . $data['depot_id']);
	}

    $insert_results = []; // Array untuk menyimpan hasil insert
    $admin_online_results = []; // Array untuk menyimpan hasil admin_online_insert

    // Loop untuk setiap ref_order dan ref_mnf_order
    for ($i = 0; $i < $count; $i++) {
        $data['ref_order'] = $ref_orders_array[$i]; // Ambil ref_order ke-i
        $data['ref_mnf_order'] = $this->generateRefMnfOrder(); // Ambil ref_mnf_order ke-i
	//	$data['nomor_surat'] = $this->generateNomorSurat(); // Ambil nomor_surat ke-i

        // Insert data ke API
        $url = '/api/v1/com/manifest_order_atm/insertpengisianatm';
        $result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
        $dt = json_decode($result);

        if ($dt->status == "success") {
            $insert_results[] = "SUCCESS: " . $data['ref_order'];
		//	for ($i = 0; $i < $count; $i++) {
			$this->approve(5,  $data['ref_order'] = $ref_orders_array[$i]);
		//	}
			
			// Panggil admin_online_insert setelah manifest berhasil dibuat
			$admin_result = $this->admin_online_insert_internal($ref_orders_array[$i]);
			$admin_online_results[] = $admin_result;
        } else {
            $insert_results[] = "FAIL: " . $data['ref_order'];
        }
    }

    // Setelah semua insert selesai, buat summary flash message
    $success_count = 0;
    $failed_count = 0;
    $error_count = 0;
    
    foreach ($admin_online_results as $result) {
        if ($result['status'] == 'success') {
            $success_count++;
        } elseif ($result['status'] == 'failed') {
            $failed_count++;
        } else {
            $error_count++;
        }
    }
    
    // Buat summary message
    if ($success_count > 0 && $failed_count == 0 && $error_count == 0) {
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">✅ Semua admin online insert berhasil! ' . $success_count . ' ref_order telah diproses ke sistem EFTS.</div>');
    } elseif ($success_count > 0) {
        $this->session->set_flashdata('message', '<div class="alert alert-warning" role="alert">⚠️ Admin online insert: ' . $success_count . ' berhasil, ' . $failed_count . ' gagal, ' . $error_count . ' error.</div>');
    } elseif ($failed_count > 0 || $error_count > 0) {
        $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">✅ Admin online insert berhasil: ' . $failed_count . ' error, ' . $error_count . ' berhasil.</div>');
    }

    // Redirect ke halaman lain
    redirect('ManifestOrderpengisianatm', 'refresh');
}*/


function addManifest()
{
    if ($this->session->userdata('posisi') != "PJPUR") {
        show_404();
        exit;
    }

    // Ambil ref_order dari input POST
    $ref_orders = $this->input->post('ref_order'); // Misalnya: array('ref_order_1', 'ref_order_2')
    $ref_orders_array = explode(",", $ref_orders);
    $count = count($ref_orders_array);

    // Jika ref_orders kosong, hentikan proses
    if (empty($ref_orders_array)) {
        echo "Tidak ada ref_order yang diberikan.";
        exit;
    }

    $ref_mnf_orders = []; // Array untuk menyimpan ref_mnf_order yang digenerate

    // Generate ref_mnf_order sesuai dengan jumlah ref_orders
    // for ($i = 0; $i < $count; $i++) {
    //     $ref_mnf_orders[] = $this->generateRefMnfOrder(); // Fungsi untuk generate ref_mnf_order
    // }

    // Data yang akan diinsert berkali-kali
	$data['depot_id'] = $this->input->post('depot_id');
    $data['pjpur'] = $this->input->post('pjpur');
    $data['tanggal'] = $this->input->post('tanggal');
    $data['due_date'] = date('Y-m-d h:i:s');
    $data['jenis_order'] = $this->input->post('jenis_order');
    $data['pegawai'] = $this->input->post('pegawai');
	$data['pegawai2'] = $this->input->post('pegawai2'); // 13-01-2026
    $data['driver'] = $this->input->post('driver');
    $data['security'] = $this->input->post('security');
    $data['no_kta'] = $this->input->post('no_kta');
    $data['jenis_kendaraan'] = $this->input->post('jenis_kendaraan');
    $data['cashp_id'] = $this->input->post('mesin_id');
    $data['sts_confirmed'] = "Y";
    $data['sts_check_in_base'] = "Y";
    $data['sts_check_in_client'] = "Y";
    $data['sts_check_out_base'] = "Y";
    $data['sts_check_in_bank'] = "Y";
    $data['sts_check_out_bank'] = "Y";
    $date = date('Y-m-d h:i:s');
    $data['jam_confirmed'] = $date;
    $data['jam_check_in_base'] = $date;
    $data['jam_check_in_client'] = $date;
    $data['jam_check_out_base'] = $date;
    $data['jam_check_in_bank'] = $date;
    $data['jam_check_out_bank'] = $date;
    $data['sts_manifest'] = "OPEN";
    $data['status_order'] = "Confirmed";
	$data['route'] = $this->input->post('route');
	$data['nomor_surat'] = $this->input->post('nomor_surat');

    // Mendapatkan data dari API
    $url = '/api/v1/com/master_order_atm/sentrakas';
    $result = $this->jalinapi->postDataFromApi($url, $data);
    $dt = json_decode($result);
    $orders = $dt->data;

    // Validasi data orders tersedia (jika diperlukan)
    //if (!empty($orders) && isset($orders[0])) {
        // Data tersedia, bisa digunakan jika diperlukan
        // $data['nama'] = $orders[0]->nama_cabang ?? '';
        // $data['alamat1'] = $orders[0]->alamat1 ?? '';
        // $data['alamat2'] = $orders[0]->alamat2 ?? '';
        // $data['alamat3'] = $orders[0]->alamat3 ?? '';
    //} else {
    //    log_message('warning', 'Sentrakas data tidak tersedia untuk depot_id: ' . $data['depot_id']);
    //}

//	$data['ref_order'] = $this->input->post('ref_order');
	//$url = '/api/v1/com/master_order_atm/cashpoint';
	//$result = $this->jalinapi->postDataFromApi($url, $data);
	//$dt = json_decode($result);
	
	// Validasi response dari API
	//if ($dt && isset($dt->data)) {
	//	$cp = $dt->data;
	//} else {
	//	$cp = [];
	//	log_message('error', 'API cashpoint mengembalikan response tidak valid: ' . $result);
	//}

	// Validasi data cashpoint tersedia
	//if (!empty($cp) && isset($cp[0])) {
	//	$data['kode_rcc'] = $cp[0]->Sentra_kas ?? '';
	//	$data['servicer'] = $cp[0]->Servicer ?? '';
	//	$data['nama'] = $cp[0]->Cashpoint_Name ?? '';
	//	$data['alamat1'] = $cp[0]->Alamat1 ?? '';
	//	$data['alamat2'] = $cp[0]->Alamat2 ?? '';
	//	$data['alamat3'] = $cp[0]->Alamat3 ?? '';
	//} else {
		// Set default values jika data tidak tersedia
	//	$data['kode_rcc'] = '';
	//	$data['servicer'] = '';
	//	$data['nama'] = '';
	//	$data['alamat1'] = '';
	//	$data['alamat2'] = '';
	//	$data['alamat3'] = '';
		
		// Log warning
	//	log_message('warning', 'Cashpoint data tidak tersedia untuk depot_id: ' . $data['depot_id']);
	//}

	// Pegawai
    $url = '/api/v1/com/master_order_atm/infoPegawai';
    $result = $this->jalinapi->postDataFromApi($url, $data);
    $dt = json_decode($result);
    
    // Validasi response dari API
    if ($dt && isset($dt->data)) {
        $pegs = $dt->data;
    } else {
        $pegs = [];
        log_message('error', 'API infoPegawai mengembalikan response tidak valid: ' . $result);
    }
	
	// Validasi data pegawai tersedia
	if (!empty($pegs) && isset($pegs[0])) {
		$data['nip_pegawai'] = $pegs[0]->nip ?? '';
	} else {
		$data['nip_pegawai'] = '';
		log_message('warning', 'Pegawai data tidak tersedia untuk depot_id: ' . $data['depot_id']);
	}
	
	// Pegawai2
    $url = '/api/v1/com/master_order_atm/infoPegawai2';
    $result = $this->jalinapi->postDataFromApi($url, $data);
    $dt = json_decode($result);
    
    // Validasi response dari API
    if ($dt && isset($dt->data)) {
        $pegs = $dt->data;
    } else {
        $pegs = [];
        log_message('error', 'API infoPegawai mengembalikan response tidak valid: ' . $result);
    }
	
	// Validasi data pegawai2 tersedia
	if (!empty($pegs) && isset($pegs[0])) {
		$data['nip_pegawai2'] = $pegs[0]->nip ?? '';
	} else {
		$data['nip_pegawai2'] = '';
		log_message('warning', 'Pegawai data tidak tersedia untuk depot_id: ' . $data['depot_id']);
	}

	
	// Driver
    $url = '/api/v1/com/master_order_atm/infoDriver';
    $result = $this->jalinapi->postDataFromApi($url, $data);
    $dt = json_decode($result);
    
    // Validasi response dari API
    if ($dt && isset($dt->data)) {
        $pegs = $dt->data;
    } else {
        $pegs = [];
        log_message('error', 'API infoDriver mengembalikan response tidak valid: ' . $result);
    }
    
    // Validasi data driver tersedia
    if (!empty($pegs) && isset($pegs[0])) {
		$data['sim_driver'] = $pegs[0]->no_kartu_identitas ?? '';
	} else {
		$data['sim_driver'] = '';
		log_message('warning', 'Driver data tidak tersedia untuk depot_id: ' . $data['depot_id']);
	}

	// Kendaraan
    $url = '/api/v1/com/master_order_atm/infoKendaraan';
    $result = $this->jalinapi->postDataFromApi($url, $data);
    $dt = json_decode($result);
    
    // Validasi response dari API
    if ($dt && isset($dt->data)) {
        $kends = $dt->data;
    } else {
        $kends = [];
        log_message('error', 'API infoKendaraan mengembalikan response tidak valid: ' . $result);
    }
    
    // Validasi data kendaraan tersedia
    if (!empty($kends) && isset($kends[0])) {
		$data['no_polisi'] = $kends[0]->no_polisi ?? '';
	} else {
		$data['no_polisi'] = '';
		log_message('warning', 'Kendaraan data tidak tersedia untuk depot_id: ' . $data['depot_id']);
	}

    $insert_results = []; // Array untuk menyimpan hasil insert

    // Loop untuk setiap ref_order dan ref_mnf_order
    for ($i = 0; $i < $count; $i++) {
        $data['ref_order'] = $ref_orders_array[$i]; // Ambil ref_order ke-i
        $data['ref_mnf_order'] = $this->generateRefMnfOrder(); // Ambil ref_mnf_order ke-i
	//	$data['nomor_surat'] = $this->generateNomorSurat(); // Ambil nomor_surat ke-i

		//start --13-01-2026
        // 🔹 Ambil data cashpoint berdasarkan mesin_id/ref_order masing-masing
		$url = '/api/v1/com/master_order_atm/cashpoint';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$dt = json_decode($result);
		$cp = $dt->data;

		if (!empty($cp)) {
			$data['kode_rcc'] = $cp[0]->Sentra_kas;
			$data['servicer'] = $cp[0]->Servicer;
			$data['nama'] = $cp[0]->Cashpoint_Name;
			$data['alamat1'] = $cp[0]->Alamat1;
			$data['alamat2'] = $cp[0]->Alamat2;
			$data['alamat3'] = $cp[0]->Alamat3;
		}
		//end --13-01-2026
		
        // Insert data ke API
        $url = '/api/v1/com/manifest_order_atm/insertpengisianatm';
        $result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
        $dt = json_decode($result);

        if ($dt->status == "success") {
            $insert_results[] = "SUCCESS: " . $data['ref_order'];
			$this->approve(5,  $data['ref_order'] = $ref_orders_array[$i]);
        } else {
            $insert_results[] = "FAIL: " . $data['ref_order'];
        }
    }

    // Redirect ke halaman lain.
    redirect('ManifestOrderpengisianatm', 'refresh');
}

// Fungsi untuk generate ref_mnf_order
function generateRefMnfOrder()
{
    $table = 'tbl_manifest_order_atm';
    $field = 'Ref_Mnf_Order';
    $lastref = $this->jalinapi->getLastRef($table, $field);
    $lr = preg_replace('/[^0-9]/', '', $lastref);

    $lt = (intval($lr) + 1);
    $lr = str_pad($lt, 5, "0", STR_PAD_LEFT);
    $new_ref = "JND-MNF-" . $lr;

    // Simpan nilai baru ke database
   //$this->jalinapi->updateLastRef($table, $field, $new_ref);

    return $new_ref;
}
// Fungsi untuk generate ref_mnf_order
function generateNomorSurat()
{
    $table = 'tbl_manifest_order_atm';
    $field = 'nomor_surat';
    $lastref = $this->jalinapi->getLastRef($table, $field);
    $lr = preg_replace('/[^0-9]/', '', $lastref);

    $lt = (intval($lr) + 1);
    $lr = str_pad($lt, 5, "0", STR_PAD_LEFT);
    $new_ref = "JN-TRM" . $lr;

    // Simpan nilai baru ke database
   //$this->jalinapi->updateLastRef($table, $field, $new_ref);

    return $new_ref;
}

	// Fungsi internal untuk admin_online_insert (dipanggil dari addManifest)
	private function admin_online_insert_internal($ref_order) {
		// Debug log
		log_message('debug', 'Admin online insert internal called with ref_order: ' . $ref_order);
		
		if (!empty($ref_order)) {
			// Prepare data to pass to the API
			$data = [
				'ref_order' => $ref_order
			];
			
			// Define the API URL
			$url = '/api/v1/admin_online_insert';
			$result = $this->jalinapi->postDataFromApi($url, $data);
			
			// Log response untuk debugging
			log_message('debug', 'Admin online insert API response: ' . $result);
			
			// Decode response untuk check status
			$response = json_decode($result, true);
			
			if ($response) {
				if (isset($response['status']) && $response['status'] == 'success') {
					log_message('info', 'Admin online insert berhasil untuk ref_order: ' . $ref_order);
					return ['status' => 'success', 'ref_order' => $ref_order, 'message' => 'Data berhasil diproses ke sistem EFTS'];
				} elseif (isset($response['status']) && $response['status'] == 'failed') {
					$error_msg = isset($response['error']) ? $response['error'] : 'Tidak ada data yang berhasil di-insert';
					log_message('error', 'Admin online insert gagal untuk ref_order: ' . $ref_order . ' - Error: ' . $error_msg);
					return ['status' => 'failed', 'ref_order' => $ref_order, 'message' => $error_msg];
				} else {
					log_message('error', 'Response tidak valid dari server untuk ref_order: ' . $ref_order);
					return ['status' => 'error', 'ref_order' => $ref_order, 'message' => 'Response tidak valid dari server'];
				}
			} else {
				log_message('error', 'Tidak dapat memproses response dari server untuk ref_order: ' . $ref_order . ' - Response: ' . htmlspecialchars($result));
				return ['status' => 'error', 'ref_order' => $ref_order, 'message' => 'Tidak dapat memproses response dari server'];
			}
		} else {
			log_message('error', 'Ref order kosong untuk admin_online_insert');
			return ['status' => 'error', 'ref_order' => '', 'message' => 'Ref order kosong'];
		}
	}

	public function admin_online_insert() {
		$data = array();
		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');
		
		// Ambil ref_order dari POST data
		$ref_order = $this->input->post('ref_order');
		
		// Debug log
		log_message('debug', 'Admin online insert called with ref_order: ' . $ref_order);
		
		if (!empty($ref_order)) {
			// Prepare data to pass to the API
			$data = [
				'ref_order' => $ref_order
			];
			
			// Define the API URL
			$url = '/api/v1/admin_online_insert';
			$result = $this->jalinapi->postDataFromApi($url, $data);
			
			// Log response untuk debugging
			log_message('debug', 'Admin online insert API response: ' . $result);
			
			// Decode response untuk check status
			$response = json_decode($result, true);
			
			if ($response) {
				if (isset($response['status']) && $response['status'] == 'success') {
					$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">✅ Admin online insert berhasil! Data ref_order ' . htmlspecialchars($ref_order) . ' telah diproses ke sistem EFTS.</div>');
				} elseif (isset($response['status']) && $response['status'] == 'failed') {
					$error_msg = isset($response['error']) ? $response['error'] : 'Tidak ada data yang berhasil di-insert';
					$this->session->set_flashdata('message', '<div class="alert alert-warning" role="alert">⚠️ Admin online insert gagal untuk ref_order ' . htmlspecialchars($ref_order) . ': ' . htmlspecialchars($error_msg) . '</div>');
				} else {
					$this->session->set_flashdata('message', '<div class="alert alert-warning" role="alert">⚠️ Response tidak valid dari server untuk ref_order ' . htmlspecialchars($ref_order) . '</div>');
				}
			} else {
				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">❌ Tidak dapat memproses response dari server untuk ref_order ' . htmlspecialchars($ref_order) . '</div>');
			}
		} else {
			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">❌ Ref order tidak ditemukan!</div>');
		}
		
		// Redirect back to the page
		redirect('ManifestOrderpengisianatm', 'refresh');
	}

	public function approve($a, $b = null)
	{
		if (!isset($b))
			//$ref_atm = base64url_decode($this->input->post("ref_atm"));
			$ref_order = $this->input->post("ref_order");
		else
			$ref_order = $b;
		$data['field_content'] = $ref_order;
		$data['table'] = "tbl_master_order_atm";
		$data['field'] = "ref_order";

		if ($a == 0) {
			$data['status'] = 0;
			$data['status_order'] = 'Rejected';
			$data['status_isi'] = '1';
		}else if ($a == 1) {
			$data['status'] = 1;
			$data['status_order'] = 'Ordered';
			$data['status_isi'] = '1';
		} else if ($a == 2) {
			$data['status'] = 2;
			$data['status_order'] = 'Approved';
			$data['status_isi'] = '1';
		} else if ($a == 3) {
			$data['status'] = 3;
			$data['status_order'] = 'Accepted';
			$data['status_isi'] = '1';
		} else if ($a == 4) {
			$data['status'] = 4;
			$data['status_order'] = 'Received';
			$data['status_isi'] = '1';
		} else if ($a == 5) {
			$data['status'] = 5;
			$data['status_order'] = 'Confirmed';
			$data['status_isi'] = '1';
		}
		$url = '/api/v1/change_status_atm_terima';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		// if ($dt->status == "success") {
		//     echo "Success";
		// } else {
		// 	echo "FAIL";
		// }

	}

	public function print()
	{
		
		$data = array();
		
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

	//	$data['ref_order'] = $this->input->post('ref_order');
		if(isset($_GET['ref_order']))
        {
            $data['ref_order'] = $_GET['ref_order'];
        }
		$url = '/api/v1/com/master_order_atm/detailManifestPengisianAtm';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['cetak']= $result;
		//var_dump($result);
		//exit;
		if(isset($_GET['ref_order']))
        {
            $data['ref_order'] = $_GET['ref_order'];
        }
		$url = '/api/v1/com/master_order_atm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$data['cetakdetail']= $result;
		// var_dump($data['cetakdetail']);
		// exit;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('manifestorderpengisianatm_print',$data);	
        $this->load->view('templates/page_footer');	

    }

	public function printPerRoute()
	{
		$data = array();

		$user_id   = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		// ambil parameter dari POST
		$data['route'] = $this->input->post('routest');
		$data['numbersurat'] = $this->input->post('numbersurat');

		// API pertama
		$url    = '/api/v1/com/master_order_atm/detailManifestPengisianAtmPerRoute';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['cetak'] = $result;

		// API kedua
		$url    = '/api/v1/com/master_order_atm/list';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['detail'] = $result;

		// decode JSON hasil API
		$dt          = json_decode($data['cetak']);
		$table_data  = (!empty($dt) && isset($dt->data)) ? $dt->data : [];

		$dtdetail          = json_decode($data['detail']);
		$table_datadetail  = (!empty($dtdetail) && isset($dtdetail->data)) ? $dtdetail->data : [];

	// kalau kosong redirect dengan pesan
		if (empty($table_data) || empty($table_datadetail)) {
			$this->session->set_flashdata('swal', [
				'title' => 'Oops!',
				'text'  => 'Data tidak ditemukan untuk route yang dipilih.',
				'icon'  => 'warning'
			]);
			redirect('ManifestOrderpengisianatm', 'refresh'); 
			return;
		}


		// load views
		$this->load->view('templates/page_header');	
		$this->load->view('templates/page_sidebar',$data);
		$this->load->view('manifestorderpengisianatm_printperroute',$data);	
		$this->load->view('templates/page_footer');	
	}




    
}
