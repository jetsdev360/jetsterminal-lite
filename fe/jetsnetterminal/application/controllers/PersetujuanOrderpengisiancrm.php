<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class PersetujuanOrderpengisiancrm extends CI_Controller {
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
		$ssr = $this->input->post('Search');
		
		if(isset($ssr))
        {
            $data = array(
                'kd_rcc'=>$this->session->userdata('kd_rcc'),
                'kode_bank'=>$this->session->userdata('kode_bank'),
                'pjpur'=>$this->session->userdata('depot_atm'),
                'due_date'=>$this->input->post('due_date'),
				'selected'=>$this->input->post('selected'),
				'test'=>$this->input->post('test'),
				'bb'=>$this->input->post('bb'),
                'depot_id'=>$this->input->post('pjpur'),);
            
        }else{
            $data = array(
                'kd_rcc'=>$this->session->userdata('kd_rcc'),
                'kode_bank'=>$this->session->userdata('kode_bank'),
                'pjpur'=>$this->session->userdata('depot_atm'),);
            
        }
		 
		$url = '/api/v1/com/master_order_crm/search';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['list'] = $result;

		$var = array();
		$url = '/api/v1/com/master_mesin_crmnew/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		//var_dump($result);
		$data['mesin'] = $result;

		$url = '/api/v1/com/master_pjpur/list';
		$result = $this->jalinapi->getDataFromApi($url, []);
		$data['pjpur'] = $result;

		$this->load->view('templates/page_header');	
		$this->load->view('templates/page_sidebar',$data);
		// if ($this->session->userdata('posisi')== 'PJPUR' && $this->session->userdata('status_ps')== 'SUPERVISOR' ) {
		// 		$this->load->view('persetujuanorderpengisianatm',$data);
		// } else {
			   
		// 		$this->load->view('persetujuanorderpengisianatm_depo',$data);	
				
		// }
		$this->load->view('persetujuanorderpengisiancrm',$data);
		$this->load->view('templates/page_footer');	
		

		if(isset($_POST['delete']))
        {
			$data = array(
				'id'=>$_POST['id']
			);
			
			$url = '/api/v1/com/master_order_crm/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);	
			
			//var_dump($result);
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			    redirect('PersetujuanOrderpengisiancrm', 'refresh');
			   
			}
        }
       



    }

public function approveall_new(){
		
	$data = array();
	
	
	$user_id = $this->session->userdata('user_id');
	$user_type = $this->session->userdata('user_type');
		// var_dump($ss);
		// 		exit;

      
	$ssr = $this->input->post('Approveall');
		
		if(isset($ssr))
        {
            $data = array(
               // 'selected'=>$this->input->post('selected'),
				'app'=>$this->input->post('Approveall'),
				'bb'=>$this->input->post('bb'),
				'test'=>$this->input->post('test'),
				'selectedMachines'=>$this->input->post('selectedMachines'),
				
			);
				
            
        }
		$url = '/api/v1/com/master_order_crm/approveAll';
		$result = $this->jalinapi->getDataFromApi($url, $data);
			//var_dump($result);
			    redirect('PersetujuanOrderpengisianatm');
			

    }

// public function approveall() {
//     $selectedMachines = $this->input->post('selected_machines');
    
//     if (is_array($selectedMachines) && !empty($selectedMachines)) {
//         $quotedMachines = array_map(function ($machine) {
//             return "'" . $machine . "'";
//         }, $selectedMachines);
        
//         $data = [
//             'ref_order' => implode(',', $quotedMachines)
// 			//'ref_order' => implode(',', $selectedMachines)
// 			//'ref_order' => implode(',', $selectedMachines)
//         ];
// 	}
//         $url = '/api/v1/com/master_order_crm/approveAllb';
//         $result = $this->jalinapi->getDataFromApi($url, $data);
        
       
    
//     redirect('PersetujuanOrderpengisianatm');
// }

	public function approveall() {
		$data = array();
		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');
		$selectedMachines = $this->input->post('selected_machines');
		
		if (is_array($selectedMachines) && !empty($selectedMachines)) {
			// Prepare data to pass to the API
			$data = [
				'ref_order' => implode(',', $selectedMachines)
			];
		}
			// Define the API URL
			$url = '/api/v1/com/master_order_crm/approvalAll';
			$result = $this->jalinapi->getDataFromApi($url, $data);
	
		
		// Redirect to the next page
		redirect('PersetujuanOrderpengisianatm','refresh');
	}

	public function approveallDepo() {
		$data = array();
		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');
		$selectedMachines = $this->input->post('selected_machines');
		
		if (is_array($selectedMachines) && !empty($selectedMachines)) {
			// Prepare data to pass to the API
			$data = [
				'ref_order' => implode(',', $selectedMachines)
			];
		}
			// Define the API URL
			$url = '/api/v1/com/master_order_crm/approvalAllDepo';
			$result = $this->jalinapi->getDataFromApi($url, $data);
	
		
		// Redirect to the next page
		redirect('PersetujuanOrderpengisianatm','refresh');
	}

public function rejectall() {
	$data = array();
	$user_id = $this->session->userdata('user_id');
	$user_type = $this->session->userdata('user_type');
	$selectedMachines = $this->input->post('selected_machines');
	
	if (is_array($selectedMachines) && !empty($selectedMachines)) {
		// Prepare data to pass to the API
		$data = [
			'ref_order' => implode(',', $selectedMachines)
		];
	}
		// Define the API URL
		$url = '/api/v1/com/master_order_crm/rejectAll';
		$result = $this->jalinapi->getDataFromApi($url, $data);
	
		
		// Redirect to the next page
		redirect('PersetujuanOrderpengisianatm','refresh');
	}

	public function rejectallDepo() {
			$data = array();
			$user_id = $this->session->userdata('user_id');
			$user_type = $this->session->userdata('user_type');
			$selectedMachines = $this->input->post('selected_machines');
		
		if (is_array($selectedMachines) && !empty($selectedMachines)) {
			// Prepare data to pass to the API
			$data = [
				'ref_order' => implode(',', $selectedMachines)
			];
	}
			// Define the API URL
			$url = '/api/v1/com/master_order_crm/rejectAllDepo';
			$result = $this->jalinapi->getDataFromApi($url, $data);
	
		
		// Redirect to the next page
		redirect('PersetujuanOrderpengisianatm','refresh');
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

        $this->load->view('persetujuanorderpengisianatm',$data);	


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
			$sts;
			$sts_order;
			if ($this->session->userdata('posisi') =='PJPUR' && $this->session->userdata('status_ps') =='SUPERVISOR' ) {
				$sts = '';
				$sts_order = '';
			} else {
				$sts = '1';
				$sts_order = 'Ordered';
			}
			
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
				'denom'=>str_replace('.','', $_POST['denom']),
				'depot_id'=>$_POST['depot_id'],
				'nama_pjpur'=>$_POST['nama_pjpur'],
				'rekomendasi'=>$_POST['rekomendasi'],
				'alasan'=>$_POST['alasan'],
				'nominal_order'=>str_replace('.','', $_POST['nominal_order']),
				'nominal_setuju'=>str_replace('.','', $_POST['nominal_setuju']),
				'kode_rcc'=>$_POST['kode_rcc'],
				'kode_depo'=>$_POST['kode_depo'],
				// 'status_order'=>$_POST['status_order'],
				// 'status'=>$_POST['status'],
				'status_order'=>$sts_order,
				'status'=>$sts,
				'userid'=>$_POST['userid'],
				'bank_approved'=>$_POST['bank_approved'],
				'pjpur_approved'=>$_POST['pjpur_approved'],
				'keterangan'=>$_POST['keterangan'],
				'lembar'=>str_replace('.','', $_POST['lembar']),
				'lembar_setuju'=>str_replace('.','', $_POST['lembar_setuju']),
				'sumber_dana'=>$_POST['sumber_dana'],
				'status_isi'=>$_POST['status_isi'],
				'keterangan_batal'=>$_POST['keterangan_batal'],
				'servicer'=>$_POST['servicer'],
			
				
			);
			
			$url = '/api/v1/com/master_order_crm/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);	

			//var_dump($result);
			// $dt = json_decode($result);
			// if($dt->status=='success')
			// {
			    redirect('PersetujuanOrderpengisianatm');
			//}

        }

		$data['cashpoint_id'] = $_GET['mesin_id'];
		$url = '/api/v1/com/master_mesin/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$data['mesin'] = $result;	
		
		if(isset($_GET['ref_order']))
        {
            $data['ref_order'] = $_GET['ref_order'];
        }

		$url = '/api/v1/com/master_order_crm/delete';
		$result = $this->jalinapi->getDataFromApi($url, $data);	
		$data['depot'] = $result;

		$url = '/api/v1/com/master_order_crm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('persetujuanorderpengisianatm_edit',$data);	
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
			
			$url = '/api/v1/com/master_order_crm/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);	

			//var_dump($result);
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			    redirect('PersetujuanOrderpengisianatm', 'refresh');
			}

        }

		
		if(isset($_GET['mesin_id']))
        {
            $data['mesin_id'] = $_GET['mesin_id'];
        }

		$url = '/api/v1/com/master_order_crm/delete';
		$result = $this->jalinapi->getDataFromApi($url, $data);	
		$data['depot'] = $result;

		$url = '/api/v1/com/master_order_crm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('persetujuanorderpengisianatm_cancel',$data);	
        $this->load->view('templates/page_footer');	

    }

	// upload file excel to update order
	public function importExcel() {
		if (isset($_FILES['import_file']) && $_FILES['import_file']['error'] == 0) {
			$file_tmp = $_FILES['import_file']['tmp_name'];
			$file_name = $_FILES['import_file']['name'];
	
			// Use JalinApi to post the file
			$url = '/api/v1/com/master_order_crm/uploadUpdate';
			$result = $this->jalinapi->postFileToApi($url, 'import_file', $file_tmp, $file_name);

			echo $result;
		} else {
			http_response_code(400);
			echo json_encode(['status' => 'error', 'message' => 'No file uploaded']);
		}
	}

	public function view()
	{
		
		$data = array();
		
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

		if(isset($_GET['ref_order']))
        {
            $data['ref_order'] = $_GET['ref_order'];
        }

		$url = '/api/v1/com/master_order_crm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('persetujuanorderpengisianatm_view',$data);	
        $this->load->view('templates/page_footer');	

    }

		public function terimaOrder()
	{
		if ($this->session->userdata('posisi') != "PJPUR") {
			show_404();
			exit;
		}
		// $ref_order = base64url_decode($this->input->post("ref_order"));
		$url = $this->session->set_userdata('url', current_url());
		$posisi = $this->getSess("posisi");

		$var = array();

		/*$var['field'] = "Status";
			  $var['operator'] = "= 1 OR STATUS =";
			  $var['content'] = "2";*/
		// $var['field'] = "Status";
		// $var['operator'] = "= 3 OR STATUS =";
		// $var['content'] = "4";

		$ssr = $this->input->post('Search');
		
		if(isset($ssr))
        {
            $var = array(
                'tanggal'=>$this->input->post('tanggal'));
            
        }

		$url = '/api/v1/com/order_delivery/search';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));

		$dt = json_decode($result);
		$data['table_data'] = $dt->data;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('terimaorderpengisianatm', $data);
		$this->load->view('templates/page_footer');
	}



    
}
