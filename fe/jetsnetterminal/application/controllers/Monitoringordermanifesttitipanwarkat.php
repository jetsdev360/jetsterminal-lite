<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Monitoringordermanifesttitipanwarkat extends CI_Controller {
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
            'tanggal'=>$this->input->post('tanggal'), 
            'cashp_id'=>$this->input->post('cashp_id'),
            'ref_order'=>$this->input->post('ref_order'),
            'sub_corporate_name'=>$this->input->post('sub_corporate_name'),
            'wl_hari_kerja'=>$this->input->post('wl_hari_kerja'),
            'wl_sabtu_minggu'=>$this->input->post('wl_sabtu_minggu'),
            'wl_hari_libur'=>$this->input->post('wl_hari_libur'),   
            'bank_nasabah'=>$this->input->post('bank_nasabah'),
            'rekening_debit'=>$this->input->post('rekening_debit'),
			'pjpur'=>$this->input->post('pjpur'),
			'nama_pjpur'=>$this->input->post('nama_pjpur'),
			'due_date'=>$this->input->post('due_date'),
			'currency'=>$this->input->post('currency'),
			'denom'=>$this->input->post('denom'),
			'lembar'=>$this->input->post('lembar'),
			'nominal'=>$this->input->post('nominal'),
			'status'=>$this->input->post('status'),
			'bank_approved'=>$this->input->post('bank_approved'),
			'pjpur_approved'=>$this->input->post('pjpur_approved'),
			'user_id'=>$this->input->post('user_id'),
			'kode_depo'=>$this->input->post('kode_depo'),
			'kode_rcc'=>$this->input->post('kode_rcc'),
			'over_time'=>$this->input->post('over_time'),
			'batas_jam_operasional'=>$this->input->post('batas_jam_operasional'),
			'sts_over_time'=>$this->input->post('sts_over_time'),
			'email_pjpur_bank'=>$this->input->post('email_pjpur_bank'),
			'email_pjpur_pjpur'=>$this->input->post('email_pjpur_pjpur'),
			'status_order'=>$this->input->post('status_order'),
        );
		
		$url = '/api/v1/com/manifest_titipan_warkat/insert';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		//var_dump($result);
        }

		$var = array();

		$kit= $this->input->get('cashp_id');
if(isset($kit))
        {
            $var['cashp_id'] = $this->input->get('cashp_id');
        }
		 
		$url = '/api/v1/com/manifest_titipan_warkat/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		// var_dump($result);
		// exit;
		$data['list'] = $result;

		$url = '/api/v1/com/master_mesin/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		//var_dump($result);
		$data['mesin'] = $result;
		
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('monitoringordermanifesttitipanwarkat',$data);	
        $this->load->view('templates/page_footer');	

		$dlt= $this->input->post('delete');
if(isset($dlt))
        {
			$data = array(
				'cashp_id'=>$this->input->post('cashp_id')
			);
			
			$url = '/api/v1/com/manifest_titipan_warkat/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);	
			
			//var_dump($result);
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			    redirect('monitoringordermanifesttitipanwarkat', 'refresh');
			   
			}
        }

    }


    public function add()
	{

        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');
        
        $kit= $this->input->post('cashp_id');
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

        $kit= $this->input->get('cashp_id');
if(isset($kit))
        {
            $var = $var.'&cashp_id='.$this->input->get('cashp_id');
        }

        // GET DEPOT LIST

        
        $result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?'.$var);
        $data['list']= $result;
        //var_dump($result);

        //$data['userPermission'] = $userPermission;
       // $data['list'] = $this->Model_device->List();
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);

        $this->load->view('monitoringordermanifesttitipanwarkat',$data);	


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
			'tanggal'=>$this->input->post('tanggal'), 
            'cashp_id'=>$this->input->post('cashp_id'),
            'ref_order'=>$this->input->post('ref_order'),
            'sub_corporate_name'=>$this->input->post('sub_corporate_name'),
            'wl_hari_kerja'=>$this->input->post('wl_hari_kerja'),
            'wl_sabtu_minggu'=>$this->input->post('wl_sabtu_minggu'),
            'wl_hari_libur'=>$this->input->post('wl_hari_libur'),   
            'bank_nasabah'=>$this->input->post('bank_nasabah'),
            'rekening_debit'=>$this->input->post('rekening_debit'),
			'pjpur'=>$this->input->post('pjpur'),
			'nama_pjpur'=>$this->input->post('nama_pjpur'),
			'due_date'=>$this->input->post('due_date'),
			'currency'=>$this->input->post('currency'),
			'denom'=>$this->input->post('denom'),
			'lembar'=>$this->input->post('lembar'),
			'nominal'=>$this->input->post('nominal'),
			'status'=>$this->input->post('status'),
			'bank_approved'=>$this->input->post('bank_approved'),
			'pjpur_approved'=>$this->input->post('pjpur_approved'),
			'user_id'=>$this->input->post('user_id'),
			'kode_depo'=>$this->input->post('kode_depo'),
			'kode_rcc'=>$this->input->post('kode_rcc'),
			'over_time'=>$this->input->post('over_time'),
			'batas_jam_operasional'=>$this->input->post('batas_jam_operasional'),
			'sts_over_time'=>$this->input->post('sts_over_time'),
			'email_pjpur_bank'=>$this->input->post('email_pjpur_bank'),
			'email_pjpur_pjpur'=>$this->input->post('email_pjpur_pjpur'),
			'status_order'=>$this->input->post('status_order'),
				
			);
			
			$url = '/api/v1/com/order_manifest_titipan_warkatwarkat/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);	

			//var_dump($result);
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			    redirect('monitoringordermanifesttitipanwarkat', 'refresh');
			}

        }

		
		$cmtpData = $this->input->post("cashp_id");
		$cmtp = explode("__JETS__", base64url_decode($cmtpData));
		$data['cashp_id'] = $cmtp[0];
		$data['ref_order'] = $cmtp[1];


		$url = '/api/v1/com/manifest_titipan_warkat/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('monitoringordermanifesttitipanwarkat_edit',$data);	
        $this->load->view('templates/page_footer');	

    }

	public function view()
	{
		
		$data = array();
		
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

	    $cmtpData = $this->input->post("cashp_id");
		$cmtp = explode("__JETS__", base64url_decode($cmtpData));
		 //var_dump($cmtp);
		 //exit;
		$data['cashp_id'] = $cmtp[0];
		$data['ref_order'] = $cmtp[1];

		$url = '/api/v1/com/manifest_titipan_warkat/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
	//	var_dump($result);
		$data['detail']= $result;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('monitoringordermanifesttitipanwarkat_view',$data);	
        $this->load->view('templates/page_footer');	

    }



    
}
