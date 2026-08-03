<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Formtitipanwarkat extends CI_Controller {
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
            'cashp_id'=>$this->input->post('cashp_id'), 
            'no_spk'=>$this->input->post('no_spk'),
            'pjpur'=>$this->input->post('pjpur'),
            'nama_pjpur'=>$this->input->post('nama_pjpur'),
            'wl_hari_kerja'=>$this->input->post('wl_hari_kerja'),
            'wl_hari_libur'=>$this->input->post('wl_hari_libur'),
            'wl_sabtu_minggu'=>$this->input->post('wl_sabtu_minggu'),
            'tarif'=>$this->input->post('tarif'),
            'pembebanan_invoice'=>$this->input->post('pembebanan_invoice'),   
            'lama_penitipan'=>$this->input->post('lama_penitipan'),
			'bank_nasabah'=>$this->input->post('bank_nasabah'),
			'rekening_kredit'=>$this->input->post('rekening_kredit'),
			'kode_cabang'=>$this->input->post('kode_cabang'),
			'nama_cabang'=>$this->input->post('nama_cabang'),
			'sub_corporate_name'=>$this->input->post('sub_corporate_name'),
			'batas_jam_operasional'=>$this->input->post('batas_jam_operasional'),
			'email_bank'=>$this->input->post('email_bank'),
			'email_pjpur'=>$this->input->post('email_pjpur'),
        );
		
		
		
		$url = '/api/v1/com/warkat/insert';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		
		var_dump($result);
		
		/*
		  echo "<BR><BR><BR><BR>RESULT:";
            $url = 'http://203.194.113.231:8000/api/v1/user_insert';
			
        var_dump($data);
        // Mengirim POST request dengan CURL
        $result = $this->curl->simple_post($url, http_build_query($data, '', '&') );
        // Menampilkan hasil response
        var_dump($result);
		*/
		

        }


		$var = array();

		$kit= $this->input->get('cashp_id');
if(isset($kit))
        {
            $var['cashp_id'] = $this->input->get('cashp_id');
        }
		 
		$url = '/api/v1/com/warkat/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;

        $url = '/api/v1/com/cif/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		//var_dump($result);
		$data['cif'] = $result;
		
		
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);

        $this->load->view('formtitipanwarkat',$data);	


        $this->load->view('templates/page_footer');	

		 $dlt= $this->input->post('delete');
if(isset($dlt))
        {
			$data = array(
				'cashp_id'=>$this->input->post('cashp_id')
			);
			
			$url = '/api/v1/com/warkat/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);	
			
			//var_dump($result);
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			    redirect('formtitipanwarkat', 'refresh');
			   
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

        $this->load->view('formtitipanwarkat',$data);	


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

		   // 'corporate_id'=>$this->input->post('corporate_id'), 

			'cashp_id'=>$this->input->post('cashp_id'), 
            'no_spk'=>$this->input->post('no_spk'),
            'pjpur'=>$this->input->post('pjpur'),
            'nama_pjpur'=>$this->input->post('nama_pjpur'),
            'wl_hari_kerja'=>$this->input->post('wl_hari_kerja'),
            'wl_hari_libur'=>$this->input->post('wl_hari_libur'),
            'wl_sabtu_minggu'=>$this->input->post('wl_sabtu_minggu'),
            'tarif'=>$this->input->post('tarif'),
            'pembebanan_invoice'=>$this->input->post('pembebanan_invoice'),   
            'lama_penitipan'=>$this->input->post('lama_penitipan'),
			'bank_nasabah'=>$this->input->post('bank_nasabah'),
			'rekening_kredit'=>$this->input->post('rekening_kredit'),
			'kode_cabang'=>$this->input->post('kode_cabang'),
			'nama_cabang'=>$this->input->post('nama_cabang'),
			'sub_corporate_name'=>$this->input->post('sub_corporate_name'),
			'batas_jam_operasional'=>$this->input->post('batas_jam_operasional'),
			'email_bank'=>$this->input->post('email_bank'),
			'email_pjpur'=>$this->input->post('email_pjpur'),
				
			);
			
			$url = '/api/v1/com/warkat/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);	

			//var_dump($result);
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			    redirect('formtitipanwarkat', 'refresh');
			}

        }

		
		$kit= $this->input->get('cashp_id');
if(isset($kit))
        {
            $data['cashp_id'] = $this->input->get('cashp_id');
        }
		// $user = base64url_decode($userid);
		// $data['userid'] = $user;
		
		$url = '/api/v1/com/warkat/delete';
		$result = $this->jalinapi->getDataFromApi($url, $data);	
		$data['depot'] = $result;

		$url = '/api/v1/com/warkat/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		//var_dump($result);
		// exit;
		$data['detail']= $result;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('formtitipanwarkat_edit',$data);	
        $this->load->view('templates/page_footer');	

    }

	public function view()
	{
		
		$data = array();
		
		
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

		$kit= $this->input->get('cashp_id');
if(isset($kit))
        {
            $data['cashp_id'] = $this->input->get('cashp_id');
        }
	
		$url = '/api/v1/com/warkat/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('formtitipanwarkat_view',$data);	
        $this->load->view('templates/page_footer');	

    }



    
}
