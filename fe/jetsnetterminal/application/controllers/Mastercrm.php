<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Mastercrm extends CI_Controller {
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
            'bank'=>$this->input->post('bank'),
            'merk'=>$this->input->post('merk'),
            'jenis'=>$this->input->post('jenis'),
            'denom1'=>$this->input->post('denom1'),
			'denom2'=>$this->input->post('denom2'),
			'denom3'=>$this->input->post('denom3'),
			'denom4'=>$this->input->post('denom4'),
            'lembar1'=>$this->input->post('lembar1'),
			'lembar2'=>$this->input->post('lembar2'),
			'lembar3'=>$this->input->post('lembar3'),
			'lembar4'=>$this->input->post('lembar4'),
            'nominal1'=>$this->input->post('nominal1'),
			'nominal2'=>$this->input->post('nominal2'),
			'nominal3'=>$this->input->post('nominal3'),
			'nominal4'=>$this->input->post('nominal4'),
			'alamat1'=>$this->input->post('alamat1'),
			'alamat2'=>$this->input->post('alamat2'),
			'alamat3'=>$this->input->post('alamat3'),
			'depot_id'=>$this->input->post('depot_id'),
			'kode_pos'=>$this->input->post('kode_pos'),
			
        );
		
		$url = '/api/v1/com/master_mesin_crm/insert';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		//var_dump($result);
        }

		$var = array();

		$cis= $this->input->get('cashpoint_id');
if(isset($cis))
        {
            $var['cashpoint_id'] = $this->input->get('cashpoint_id');
        }
		 
		$url = '/api/v1/com/master_mesin_crm/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		//var_dump($result);
		$data['list'] = $result;
		
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('mastercrm',$data);	
        $this->load->view('templates/page_footer');	

		$dlt= $this->input->post('delete');
if(isset($dlt))
        {
			$data = array(
				'cashpoint_id'=>$this->input->post('cashpoint_id')
			);
			
			$url = '/api/v1/com/master_mesin_crm/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);	
			
		    //var_dump($result);
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			    redirect('mastercrm', 'refresh');
			   
			}
        }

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
                // 'alokasi'=>$this->input->post('alokasi'), 
                // 'funding_source'=>$this->input->post('funding_source'),
                // 'pemenuhan'=>$this->input->post('pemenuhan'),
                // 'uang_diangkut'=>$this->input->post('uang_diangkut'),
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

        $this->load->view('mastercrm',$data);	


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
            'bank'=>$this->input->post('bank'),
            'merk'=>$this->input->post('merk'),
            'jenis'=>$this->input->post('jenis'),
            'denom1'=>$this->input->post('denom1'),
			'denom2'=>$this->input->post('denom2'),
			'denom3'=>$this->input->post('denom3'),
			'denom4'=>$this->input->post('denom4'),
            'lembar1'=>$this->input->post('lembar1'),
			'lembar2'=>$this->input->post('lembar2'),
			'lembar3'=>$this->input->post('lembar3'),
			'lembar4'=>$this->input->post('lembar4'),
            'nominal1'=>$this->input->post('nominal1'),
			'nominal2'=>$this->input->post('nominal2'),
			'nominal3'=>$this->input->post('nominal3'),
			'nominal4'=>$this->input->post('nominal4'),
			'alamat1'=>$this->input->post('alamat1'),
			'alamat2'=>$this->input->post('alamat2'),
			'alamat3'=>$this->input->post('alamat3'),
			'depot_id'=>$this->input->post('depot_id'),
			'kode_pos'=>$this->input->post('kode_pos'),
				
			);
			
			$url = '/api/v1/com/master_mesin_crm/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);	

			//var_dump($result);
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			    redirect('mastercrm', 'refresh');
			}

        }

		
		$cis= $this->input->get('cashpoint_id');
if(isset($cis))
        {
            $data['cashpoint_id'] = $this->input->get('cashpoint_id');
        }

		$url = '/api/v1/com/master_mesin_crm/delete';
		$result = $this->jalinapi->getDataFromApi($url, $data);	
		$data['depot'] = $result;

		$url = '/api/v1/com/master_mesin_crm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('mastercrm_edit',$data);	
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
	
		$url = '/api/v1/com/master_mesin_crm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('mastercrm_view',$data);	
        $this->load->view('templates/page_footer');	

    }




    
}
