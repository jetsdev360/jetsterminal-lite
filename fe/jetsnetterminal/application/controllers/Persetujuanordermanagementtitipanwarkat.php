<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Persetujuanordermanagementtitipanwarkat extends CI_Controller {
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

   

		$var = array();

		$kit= $this->input->get('cashp_id');
if(isset($kit))
        {
            $var['cashp_id'] = $this->input->get('cashp_id');
        }
		 
		$url = '/api/v1/com/order_warkat/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;

		$url = '/api/v1/com/master_mesin/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		//var_dump($result);
		$data['mesin'] = $result;
		
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('persetujuanordermanagementtitipanwarkat',$data);	
        $this->load->view('templates/page_footer');	

		
		$kit= $this->input->post('status');
if(isset($kit))
        {
			 $cmcpData = $this->input->post("cashp_id");
			 $cmcp = explode("__JETS__", base64url_decode($cmcpData));
			
			 $datas['cashp_id'] = $cmcp[0];
			 $datas['ref_order'] = strlen($cmcp[1]) < 1 ? null : $cmcp[1];
			 $datas['status'] = $this->input->post('status');
			//  var_dump($datas);
			// exit;
			$url = '/api/v1/com/order_warkat/done';
			$result = $this->jalinapi->postDataFromApi($url, $datas);	
			
			// var_dump($result);
			// exit;
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			    redirect('persetujuanordermanagementtitipanwarkat', 'refresh');
			   
			}
        }


    }





	


    
}
