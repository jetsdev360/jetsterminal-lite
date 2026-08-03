<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Tracking_data extends CI_Controller {
public function __construct()
	{
        parent::__construct();
        date_default_timezone_set("Asia/Bangkok");
        $this->load->model('auth/Auth_Mdl');
        $this->load->model('Model_permission');
        $this->load->model('Model_tracking');
	}
    public function index()
	{
        $user_id = $this->session->userdata('user_id');
        $pageName=array("monitoring");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
		if(count($result)>0)
					{ 
        $dd =$this->Model_tracking->data_device(); 
        //var_dump($dd);
        $data['track'] = $dd; 
        $data['userPermission'] = $userPermission;
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('Tracking/tracking',$data);	
        $this->load->view('templates/page_footer');	
                 }
                    else{
         $data['userPermission'] = $userPermission;
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('no_access');	
        $this->load->view('templates/page_footer');	

                    }
                    
    }


    public function History()
	{
        $user_id = $this->session->userdata('user_id');
        $pageName=array("monitoring");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
		if(count($result)>0)
					{ 
        $id=htmlspecialchars($this->input->get('id',true)); 
        $data['track'] = $this->Model_tracking->data($id);
        $data['userPermission'] = $userPermission;
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('Tracking/history_tracking',$data);	
        $this->load->view('templates/page_footer');	
                 }
                    else{
         $data['userPermission'] = $userPermission;
         $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('no_access');	
       $this->load->view('templates/page_footer');

                    }
                    
    }









}
