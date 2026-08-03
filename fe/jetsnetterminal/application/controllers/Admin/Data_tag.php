<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Data_tag extends CI_Controller {
public function __construct()
	{
        parent::__construct();
        date_default_timezone_set("Asia/Bangkok");
        $this->load->model('auth/Auth_Mdl');
        $this->load->model('Model_permission');
         $this->load->model('Model_tag');
	}
    public function index()
	{
        $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_client");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
				if(count($result)>0)
					{ 
        $data['userPermission'] = $userPermission;
        $data['list'] = $this->Model_tag->List();
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('Tag/List',$data);	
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

 

    public function Tambah()
	{
        $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_client");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{ 
                       
                            $tag =trim(htmlspecialchars($this->input->post('tag',true)));
                            $unit =trim(htmlspecialchars($this->input->post('unit',true)));
                            $category =trim(htmlspecialchars($this->input->post('category',true)));
                   
                            $cek = $this->db->get_where('m_tag', ['tag' => $tag])->row_array();
                            if($cek) 
                            {
                            $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Gagal tambah data , Nama tag sudah terdaftar </div>');
                            redirect('Admin/Data_tag');
                        }
                        else
                        {
                           
                            $data = array(
            'tag' => $tag,
            'unit' => $unit,
            'category' => $category,
          //  'create_date' =>date("Y-m-d H:i:s"),
           // 'user_create' => $this->session->userdata('user_id')
        );
                                 $add=$this->db->insert('m_tag', $data); 
                                 if($this->db->affected_rows($add) > 0){
                                $this->session->set_flashdata('message', '<div class="alert alert-success" 
                                role="alert">Data berhasil di simpan </div>');
                              redirect('Admin/Data_tag');
                                }
                                else {
                        $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Gagal input data </div>');
                             redirect('Admin/Data_tag');

                                }
                        }	
                 }
                    else{
         $data['userPermission'] = $userPermission;
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('no_access');	
        $this->load->view('templates/page_footer');	

                    }
                    
    }




    
     public function Edit()
	{
       $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_client");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{ 
                        $id =trim(htmlspecialchars($this->input->post('id_edit',true)));
                        $tag =trim(htmlspecialchars($this->input->post('tag_edit',true)));
                        $unit =trim(htmlspecialchars($this->input->post('unit_edit',true)));
                        $category =trim(htmlspecialchars($this->input->post('category_edit',true)));
                   /*
                            $cek = $this->db->get_where('m_tag', ['tag' => $tag])->row_array();
                            if($cek) 
                            {
                            $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Gagal update data , Nama tag sudah terdaftar </div>');
                            redirect('Admin/Data_tag');
                        }
                        else
            {*/
                               $edit = $this->Model_tag->Edit($id,$tag,$unit,$category);
                                if ($edit) {
                                $this->session->set_flashdata('message', '<div class="alert alert-success" 
                                role="alert">Data berhasil di rubah </div>');
                              redirect('Admin/Data_tag');
                                }
                                else {
                        $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Gagal rubah data </div>');
                             redirect('Admin/Data_tag');

                                }
                       // }	
                 }
                    else{
         $data['userPermission'] = $userPermission;
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('no_access');	
        $this->load->view('templates/page_footer');	

                    }
    }

     public function Delete()
	{
       $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_client");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{ 
                       
                           
                            $id =trim(htmlspecialchars($this->input->post('id_delete',true)));
                   
                            $Delete = $this->Model_tag->Delete($id);
                                if ($Delete) {
                                $this->session->set_flashdata('message', '<div class="alert alert-success" 
                                role="alert">Data berhasil di hapus </div>');
                              redirect('Admin/Data_tag');
                                }
                                else {
                        $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Gagal hapus data </div>');
                             redirect('Admin/Data_tag');

                                }
                    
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
