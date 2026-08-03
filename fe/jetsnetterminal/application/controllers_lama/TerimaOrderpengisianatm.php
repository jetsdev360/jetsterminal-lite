<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class TerimaOrderpengisianatm extends CI_Controller {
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
		
		$url = '/api/v1/com/master_order_atm/insert';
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

		$url = '/api/v1/com/master_mesin/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		//var_dump($result);
		$data['mesin'] = $result;
		
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('terimaorderpengisianatm',$data);	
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
			    redirect('terimaorderpengisianatm', 'refresh');
			   
			}
        }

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

        $this->load->view('terimaorderpengisianatm',$data);	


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
			    redirect('terimaorderpengisianatm', 'refresh');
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

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('terimaorderpengisianatm_edit',$data);	
        $this->load->view('templates/page_footer');	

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
			    redirect('terimaorderpengisianatm', 'refresh');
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

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('terimaorderpengisianatm_cancel',$data);	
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
            $data['ref_order'] =  $this->input->post("ref_order");
      //  }

		$url = '/api/v1/com/master_order_atm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;
		// var_dump($result);
		// exit;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('terimaorderpengisianatm_view',$data);	
        $this->load->view('templates/page_footer');	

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
		redirect('TerimaOrderpengisianatm', 'refresh');
		// if ($dt->status == "success") {
		// 	redirect($this->getSess('url'), 'refresh');
		// } else {
		// 	echo "FAIL";
		// }
		// $this->load->view('templates/page_header');
		// $this->load->view('templates/page_sidebar', $data);
		// $this->load->view('ordermanagementcpc_edit', $data);
		// $this->load->view('templates/page_footer');

	}



    
}
