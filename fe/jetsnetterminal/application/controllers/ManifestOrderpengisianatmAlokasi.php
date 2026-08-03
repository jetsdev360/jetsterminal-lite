<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class ManifestOrderpengisianatmAlokasi extends CI_Controller {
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
		 
		$url = '/api/v1/com/master_order_atm/listTerima';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;

		$url = '/api/v1/com/master_order_atm/listManifestAlokasi';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['listmanifest'] = $result;

		$varroute['where'] = "depot_id ='" . $this->getSess('depot_atm') . "'";
		$url = '/api/v1/com/master_order_atm/listRoute';
		$result = $this->jalinapi->getDataFromApi($url, $varroute);
		$data['listroute'] = $result;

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
		$table = 'tbl_manifest_order_alokasi';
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
		$var['where'] = "depot ='" . $this->getSess('depot_atm') . "' AND status_petugas = 'AKTIF'";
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
        $this->load->view('manifestorderpengisianatmalokasi',$data);	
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
			    redirect('manifestorderpengisianatmalokasi', 'refresh');
			   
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

        $this->load->view('manifestorderpengisianatmalokasi',$data);	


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
			    redirect('manifestorderpengisianatmalokasi', 'refresh');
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
		$var['jenis_order'] = "ALOKASI";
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
			    redirect('manifestorderpengisianatmalokasi', 'refresh');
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
		$url = '/api/v1/com/master_order_atm/detailManifestPengisianAlokasi';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['cetak']= $result;
		//var_dump($result);
		//exit;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('manifestorderpengisianatmalokasi_print',$data);	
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
	// 	// var_dump($orders);
	// 	// exit;

	// 	// $url = '/api/v1/com/cif/detail';
	// 	// $datacp['cashp_id'] = $orders[0]->cashp_id;
	// 	// $result = $this->jalinapi->postDataFromApi($url, $datacp, $this->session->userdata('access_token'));
	// 	// $dt = json_decode($result);
	// 	// $cp = $dt->data;
		
	// 	$data['tanggal'] = $this->input->post('tanggal');
	// //	$data['due_date'] = ($orders[0]->due_date != "None" && $orders[0]->due_date != null) ? $orders[0]->due_date : $this->input->post('tanggal');
	// 	$data['due_date'] = date('Y-m-d h:i:s');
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
	// 	//$data['driver'] = $driver->nama;

	// 	$data['security'] = $this->input->post('security');
	// 	$data['nip_pegawai'] = $pegawai->nip;
	// 	$data['no_kta'] = $this->input->post('no_kta');

	// 	$kendaraan = json_decode($this->input->post('jenis_kendaraan'));
	// 	if ($kendaraan === null) {
	// 		$data['jenis_kendaraan'] = $this->input->post('jenis_kendaraan2');
	// 	} else {
	// 		$data['jenis_kendaraan'] = $kendaraan->jenis_kendaraan;
	// 		$data['no_polisi'] = $kendaraan->no_polisi;
	// 	}
	// 	//$data['jenis_kendaraan'] = $kendaraan->jenis_kendaraan;

	// 	$data['ref_order'] = $this->input->post('ref_atm');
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
    //     $data['nama'] = $orders[0]->nama_cabang;
	// 	$data['alamat1'] = $orders[0]->alamat1;
	// 	$data['alamat2'] = $orders[0]->alamat2;
	// 	$data['alamat3'] = $orders[0]->alamat3;
	// 	// $data['nama'] = "nama";
	// 	// $data['alamat1'] = "alamat1";
	// 	// $data['alamat2'] = "alamat2";
	// 	// $data['alamat3'] = "alamat3";
		
	// 	$data['sts_manifest'] = "OPEN";
	// 	$data['status_order'] = "Confirmed";
	
	// 	// echo "<pre>";
	// 	// var_dump($data);
	// 	// echo "</pre>"; exit;
	// 	$url = '/api/v1/com/manifest_order_atm/insert';
	// 	$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
	// 	$dt = json_decode($result);
	// 	if ($dt->status == "success") {
	// 		$this->approve(5, $this->input->post('ref_atm'));
	// 	} else {
	// 		echo "FAIL";
	// 	}
	// }

	function addManifest()
{
    if ($this->session->userdata('posisi') != "PJPUR") {
        show_404();
        exit;
    }

    // Ambil ref_order dari input POST
    $ref_orders = $this->input->post('ref_atm'); // Misalnya: array('ref_order_1', 'ref_order_2')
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
	$data['pegawai2'] = $this->input->post('pegawai2');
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

    // Mendapatkan data dari API
    $url = '/api/v1/com/master_order_atm/sentrakas';
    $result = $this->jalinapi->postDataFromApi($url, $data);
    $dt = json_decode($result);
    $orders = $dt->data;

    // Menambahkan data alamat dari API
    $data['nama'] = $orders[0]->nama_cabang;
    $data['alamat1'] = $orders[0]->alamat1;
    $data['alamat2'] = $orders[0]->alamat2;
    $data['alamat3'] = $orders[0]->alamat3;

	// Pegawai
    $url = '/api/v1/com/master_order_atm/infoPegawai';
    $result = $this->jalinapi->postDataFromApi($url, $data);
    $dt = json_decode($result);
    $pegs = $dt->data;
	$data['nip_pegawai'] = $pegs[0]->nip;
	
	// Pegawai 2
    $url = '/api/v1/com/master_order_atm/infoPegawai2';
    $result = $this->jalinapi->postDataFromApi($url, $data);
    $dt = json_decode($result);
    $pegs = $dt->data;
	$data['nip_pegawai2'] = $pegs[0]->nip;
	
	// Driver
    //$url = '/api/v1/com/master_order_atm/infoDriver';
    //$result = $this->jalinapi->postDataFromApi($url, $data);
    //$dt = json_decode($result);
    //$pegs = $dt->data;
	//$data['sim_driver'] = $pegs[0]->no_kartu_identitas;
	$data['sim_driver'] = "0";

	// Kendaraan
    $url = '/api/v1/com/master_order_atm/infoKendaraan';
    $result = $this->jalinapi->postDataFromApi($url, $data);
    $dt = json_decode($result);
    $kends = $dt->data;
	$data['no_polisi'] = $kends[0]->no_polisi;

    $insert_results = []; // Array untuk menyimpan hasil insert

    // Loop untuk setiap ref_order dan ref_mnf_order
    for ($i = 0; $i < $count; $i++) {
        $data['ref_order'] = $ref_orders_array[$i]; // Ambil ref_order ke-i
        $data['ref_mnf_order'] = $this->generateRefMnfOrder(); // Ambil ref_mnf_order ke-i

        // Insert data ke API
        $url = '/api/v1/com/manifest_order_atm/insert';
        $result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
        $dt = json_decode($result);

        if ($dt->status == "success") {
            $insert_results[] = "SUCCESS: " . $data['ref_order'];
		//	for ($i = 0; $i < $count; $i++) {
			$this->approve(5,  $data['ref_order'] = $ref_orders_array[$i]);
		//	}
        } else {
            $insert_results[] = "FAIL: " . $data['ref_order'];
        }
    }

    // Setelah semua insert selesai, redirect atau tampilkan hasil
    // Contoh: Tampilkan hasil insert
    // echo "<pre>";
    // print_r($insert_results);
    // echo "</pre>";

    // Atau redirect ke halaman lain
    redirect('ManifestOrderpengisianatmAlokasi', 'refresh');
}

// Fungsi untuk generate ref_mnf_order
function generateRefMnfOrder()
{
    $table = 'tbl_manifest_order_alokasi';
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

	public function approve($a, $b = null)
	{
		if (!isset($b))
			//$ref_atm = base64url_decode($this->input->post("ref_atm"));
			$ref_atm = $this->input->post("ref_atm");
		else
			$ref_atm = $b;
		$data['field_content'] = $ref_atm;
		$data['table'] = "tbl_grp_aut_atm_dev";
		$data['field'] = "ref_atm";

		if ($a == 1) {
			$data['sts_terima'] = 1;
		//	$data['sts_terima'] = "Ordered";
			$data['sts_terima'] = "1";
		} else if ($a == 0) {
			$data['sts_terima'] = 0;
		//	$data['sts_terima'] = "Rejected";
			$data['sts_terima'] = "0";
		} else if ($a == 2) {
			$data['sts_terima'] = 2;
		//	$data['sts_terima'] = "Approved";
			$data['sts_terima'] = "2";
		} else if ($a == 4) {
			$data['sts_terima'] = 4;
		//	$data['sts_terima'] = "Received";
			$data['sts_terima'] = "4";
		} else if ($a == 5) {
			$data['sts_terima'] = 5;
		//	$data['sts_terima'] = "Confirmed";
			$data['sts_terima'] = "5";
		}
		// echo "<pre>";
		// var_dump($data);
		// echo "</pre>"; exit;
		$url = '/api/v1/change_status_atm';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		// if ($dt->status == "success") {
		// echo "Success";
		// } else {
		// 	echo "FAIL";
		// }

		
	}

	
	public function gantiRoute()
    {
		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'ref_atm'=>$_GET['ref_atm']
		);

		// Membuat query string dari array data
		$queryString = http_build_query($data);		 
		$url = '/api/v1/rekomendasi';
		$result = $this->jalinapi->getDataFromApi($url, $data);

		$dt= json_decode($result);
        $mydata = $dt->data;
        echo(json_encode($mydata));
    }

	public function printPerRoute()
	{
		$data = array();

		$user_id   = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		// ambil parameter dari POST
		$data['route'] = $this->input->post('routest');

		// API pertama
		$url    = '/api/v1/com/master_order_atm/detailManifestPengisianAlokasiPerRoute';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['cetak'] = $result;

		// API kedua
		$url    = '/api/v1/com/master_order_atm/listManifestAlokasi';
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
			redirect('ManifestOrderpengisianatmAlokasi', 'refresh'); 
			return;
		}


		// load views
		$this->load->view('templates/page_header');	
		$this->load->view('templates/page_sidebar',$data);
		$this->load->view('manifestorderpengisianatmalokasi_printperroute',$data);	
		$this->load->view('templates/page_footer');	
	}



    
}
