<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Client_return extends CI_Controller {
public function __construct()
	{
        parent::__construct();
        date_default_timezone_set("Asia/Bangkok");
        $this->load->model('auth/Auth_Mdl');
        $this->load->model('Model_permission');
         $this->load->model('Model_device');
         $this->load->library('curl');
	}

    public function index()
	{

        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');
        
        $var = '';

        $dd = $this->input->get('due_date');
if(isset($dd))
        {
            $var = $var.'&due_date='.$this->input->get('due_date');
        }

        $did= $this->input->post('dept1_id');
if(isset($did))
        {
            if($this->input->get('dept1_id')!='all')
            {
            $var = $var.'&dept1_id='.$this->input->get('dept1_id');
            }
        }

        // GET DEPOT LIST
        $depot = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/get_depot_list');
        $data['depot'] = $depot;


        if($user_type==1)
        {
            
            $result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/get_ccr_list?'.$var);
        
        }else if($user_type==2){
            $var = $var.'&dept1_id='.$user_id;
            $result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/get_ccr_list?'.$var);
        	
        }

        /*
        $arr = json_decode($result, true);
        $data['list'] = $arr['data');
        var_dump($data['list'));
        */

        $data['list']= $result;
        
        //var_dump($result);

        //$data['userPermission'] = $userPermission;
       // $data['list'] = $this->Model_device->List();
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);

        if($user_type==1)
        {
            $this->load->view('Client_return/List_bank',$data);	

        }else{
            $this->load->view('Client_return/List_pjpur',$data);	
        }
    

        $this->load->view('templates/page_footer');	

        
        /*
        $pageName=array("admin_device");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description');
		}
       $result=array_intersect($pageName,$userPermission);
				if(count($result)>0)
					{ 
     


                 }
                    else{
         $data['userPermission'] = $userPermission;
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('no_access');	
        $this->load->view('templates/page_footer');	

                    }
                    */
    }



    public function detail()
	{
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');
        
        $result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/get_cc_detail?referenc_master='.$this->input->get('referenc_master'));

        $data['list']= $result;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);

        if($user_type==1) //PJPUR
        {
            $this->load->view('Client_return/Detail_bank',$data);	

        }else{ //BANK
            $this->load->view('Client_return/Detail_pjpur',$data);	
        }


        $this->load->view('templates/page_footer');	

        /*
        $pageName=array("admin_device");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description');
		}
    
        
       $result=array_intersect($pageName,$userPermission);
				if(count($result)>0)
					{ 
        $data['userPermission'] = $userPermission;
        $data['list'] = $this->Model_device->List();

                 }
                    else{
         $data['userPermission'] = $userPermission;
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('no_access');	
        $this->load->view('templates/page_footer');	

                    }
        */
    }

 
    
}
