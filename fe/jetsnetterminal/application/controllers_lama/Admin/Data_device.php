<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Data_device extends CI_Controller {
public function __construct()
	{
        parent::__construct();
        date_default_timezone_set("Asia/Bangkok");
        $this->load->model('auth/Auth_Mdl');
        $this->load->model('Model_permission');
         $this->load->model('Model_device');
	}
    public function index()
	{
        $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_device");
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
        $data['list'] = $this->Model_device->List();
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('Device/List',$data);	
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

 

    public function Add_device()
	{
        $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_device");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{ 
        //$data['client'] = $this->Model_user->Client();
        $data['jaringan'] = $this->Model_device->Jaringan();
        $data['Tag_router'] = $this->Model_device->Tag_router();
        $data['Tag_modem'] = $this->Model_device->Tag_modem();
        $data['client'] = $this->Model_device->Client();
        $data['userPermission'] = $userPermission;
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('Device/Add_device',$data);	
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




    public function Add_process()
	{
        $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_device");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{ 
                        $client_id= htmlspecialchars($this->input->post('client_id',true));
                        $site= htmlspecialchars($this->input->post('site',true));
                        $ip_modem= htmlspecialchars($this->input->post('ip_modem',true));
                        $sub_ip= htmlspecialchars($this->input->post('sub_ip',true));
                        $ip_traffic =htmlspecialchars($this->input->post('ip_traffic',true));
                        $jaringan= htmlspecialchars($this->input->post('jaringan',true));
                        $lat= htmlspecialchars($this->input->post('lat',true));
                        $lon= htmlspecialchars($this->input->post('lon',true));
                        $data_utama = array(
                              'id_user' => $client_id,
                              'site_name' => $site,
                              'modem_ip' => $ip_modem,
                              'modem_type' => $jaringan,
                              'sub_ip'=>$sub_ip,
                              'lat'=>$lat,
                              'lon'=>$lon,
                              'traffic_ip'=>$ip_traffic,
                              'user_create' => $this->session->userdata('user_id'),
                              'create_date' =>date("Y-m-d H:i:s")
                                    );
                             $add=$this->db->insert('m_device', $data_utama); 
                             $last_inserted_id = $this->db->insert_id();
                        if($this->db->affected_rows($add) > 0){
                            
                        $tag_sensor = $this->input->post('tag_sensorm');
                        $nama_sensor = $this->input->post('nsensorm');
                        $oid = $this->input->post('oidm');
                        
                      //  print $tag_sensor ;
                       //  var_dump($tag_sensor);
                        if (is_array($tag_sensor)) {
                        $numFields = count($tag_sensor);
                      
                        for ($i = 0; $i < $numFields; $i++) {
                            $data[] = array(
                                'id_device' => $last_inserted_id,
                                'tag' => $tag_sensor[$i],
                                'sensor_name' => $nama_sensor[$i],
                                'oid' => $oid[$i],
                                'user_create' =>$user_id,
                                'create_date' =>date("Y-m-d H:i:s"),
                            );
                        }
                        $this->db->insert_batch('m_sensor_modem', $data);
                    }

                       

                        $tag_sensor1 = $this->input->post('tag_sensorr');
                        $nama_sensor1 = $this->input->post('nsensorr');
                        $oid1 = $this->input->post('oidr');
                        //  print $tag_sensor1 ;
                        
                        if (is_array($tag_sensor1)) {
                        $numFields1 = count($tag_sensor1);
                        for ($i = 0; $i < $numFields1; $i++) {
                            $data1[] = array(
                                'id_device' => $last_inserted_id,
                                'tag' => $tag_sensor1[$i],
                                'sensor_name' => $nama_sensor1[$i],
                                'oid' => $oid1[$i],
                                'user_create' =>$user_id,
                                'create_date' =>date("Y-m-d H:i:s"),
                            );
                        }
                        $this->db->insert_batch('m_sensor_router', $data1);
                    }
  
                        $this->session->set_flashdata('message', '<div class="alert alert-success" 
                        role="alert">Success </div>');
                     redirect('Admin/Data_device/Add_device');
                        }
                        else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                    role="alert">Failed</div>');
                    redirect('Admin/Data_device/Add_device');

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









    public function Edit_Device()
	{
        $i=htmlspecialchars($this->input->get('id',true));
        $d=decrypt_url($i);
      if(empty($i))
        {
           $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Data tidak ditemukan</div>');
    
                    redirect('Admin/Data_device');
        }
        if ($d==false)
        {
           $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Data tidak ditemukan</div>');
    
                    redirect('Admin/Data_device');
        }
        else {



        $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_device");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{
                        $data['jaringan'] = $this->Model_device->Jaringan();
                        $data['Tag_router'] = $this->Model_device->Tag_router();
                        $data['Tag_modem'] = $this->Model_device->Tag_modem();
                        $data['client'] = $this->Model_device->Client();
                        $data['modem'] = $this->Model_device->Sensor_modem($d);
                        $data['router'] = $this->Model_device->Sensor_router($d);
        $data['data'] = $this->Model_device->Data_device($d);
        $data['userPermission'] = $userPermission;
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('Device/Edit_device',$data);	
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

    public function Edit_device_proses()
	{
        $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_device");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0) 
					{   $id_device= htmlspecialchars($this->input->post('id_device',true));
                        $client_id= htmlspecialchars($this->input->post('client_id',true));
                        $site= htmlspecialchars($this->input->post('site',true));
                        $ip_modem= htmlspecialchars($this->input->post('ip_modem',true));
                        $sub_ip= htmlspecialchars($this->input->post('sub_ip',true));
                        $ip_traffic =htmlspecialchars($this->input->post('ip_traffic',true));
                        $jaringan= htmlspecialchars($this->input->post('jaringan',true));
                        $lat= htmlspecialchars($this->input->post('lat',true));
                        $lon= htmlspecialchars($this->input->post('lon',true));
                        $data_utama = array(
                              'id_user' => $client_id,
                              'site_name' => $site,
                              'modem_ip' => $ip_modem,
                              'modem_type' => $jaringan,
                              'sub_ip'=>$sub_ip,
                              'lat'=>$lat,
                              'lon'=>$lon,
                              'traffic_ip'=>$ip_traffic
                                    );
                                    $this->db->where('id_device', $id_device);
                                    $edit= $this->db->update('m_device', $data_utama);
                                    $b2='';
                                    $b1='';

                                    $tag_sensor = $this->input->post('tag_sensorm');
                                    $nama_sensor = $this->input->post('nsensorm');
                                    $oid = $this->input->post('oidm');
                                    if (is_array($tag_sensor)) {
                                    $numFields = count($tag_sensor);
                                        $data = array(); 
                                    for ($i = 0; $i < $numFields; $i++) {
                                        $data[] = array(
                                            'id_device' => $id_device,
                                            'tag' => $tag_sensor[$i],
                                            'sensor_name' => $nama_sensor[$i],
                                            'oid' => $oid[$i],
                                            'user_create' =>$user_id,
                                            'create_date' =>date("Y-m-d H:i:s"),
                                        );
                                    }
                                $this->db->insert_batch('m_sensor_modem', $data);
                                  $b2=1;
                                }
            
                                    $tag_sensor1 = $this->input->post('tag_sensorr');
                                    $nama_sensor1 = $this->input->post('nsensorr');
                                    $oid1 = $this->input->post('oidr');
                                    if (is_array($tag_sensor1)) {
                                    $numFields1 = count($tag_sensor1);
                                    $data1 = array(); 
                                    for ($i = 0; $i < $numFields1; $i++) {
                                        $data1[] = array(
                                            'id_device' => $id_device,
                                            'tag' => $tag_sensor1[$i],
                                            'sensor_name' => $nama_sensor1[$i],
                                            'oid' => $oid1[$i],
                                            'user_create' =>$user_id,
                                            'create_date' =>date("Y-m-d H:i:s"),
                                        );
                                    }
                                    $this->db->insert_batch('m_sensor_router', $data1);
                                    $b1=1;
                                }


                        if($this->db->affected_rows($edit) > 0 || $b1==1 || $b2 ==1 ){
                        $this->session->set_flashdata('message', '<div class="alert alert-success" 
                        role="alert">Success </div>');
                      redirect('Admin/Data_device/Edit_device?id='.encrypt_url($id_device).'');
                        }
                        else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                    role="alert">Failed</div>');
                       redirect('Admin/Data_device/Edit_device?id='.encrypt_url($id_device).'');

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


    public function Add_sensor_modem()
	{
       $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_device");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{ 
                           $id_device =trim(htmlspecialchars($this->input->post('id_device_add_modem',true)));
                            $tag =trim(htmlspecialchars($this->input->post('tag_add_modem',true)));
                            $sensor =trim(htmlspecialchars($this->input->post('sensor_name_add_modem',true)));
                            $oid =trim(htmlspecialchars($this->input->post('oid_add_modem',true)));
                            $data_utama = array(
                                'id_device' => $id_device,
                                'tag' => $tag,
                                'sensor_name' => $sensor,
                                'oid' => $oid,
                                'user_create' => $this->session->userdata('user_id'),
                                'create_date' =>date("Y-m-d H:i:s")
                                      );
                               $add=$this->db->insert('m_sensor_modem', $data_utama); 
                                if ($add) {
                                $this->session->set_flashdata('message', '<div class="alert alert-success" 
                                role="alert">Success</div>');
                                redirect('Admin/Data_device/Edit_device?id='.encrypt_url($id_device).'');
                                }
                                else {
                        $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Failed</div>');
                            redirect('Admin/Data_device/Edit_device?id='.encrypt_url($id_device).'');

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


    
    public function Edit_sensor_modem()
	{
       $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_device");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{ 




                            $id =trim(htmlspecialchars($this->input->post('id_edit_modem',true)));
                            $id_device =trim(htmlspecialchars($this->input->post('id_device_edit_modem',true)));
                            $tag =trim(htmlspecialchars($this->input->post('tag_edit_modem',true)));
                            $sensor =trim(htmlspecialchars($this->input->post('sensor_name_edit_modem',true)));
                            $oid =trim(htmlspecialchars($this->input->post('oid_edit_modem',true)));
                               $edit = $this->Model_device->Edit_sensor_modem($id,$id_device,$tag,$sensor,$oid);
                                if ($edit) {
                                $this->session->set_flashdata('message', '<div class="alert alert-success" 
                                role="alert">Success</div>');
                                redirect('Admin/Data_device/Edit_device?id='.encrypt_url($id_device).'');
                                }
                                else {
                        $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Failed</div>');
                            redirect('Admin/Data_device/Edit_device?id='.encrypt_url($id_device).'');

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

    

    public function Delete_sensor_modem()
	{
       $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_device");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{       $id_device =trim(htmlspecialchars($this->input->post('id_device_delete_modem',true)));
                            $id =trim(htmlspecialchars($this->input->post('id_delete_modem',true)));
                            $Delete = $this->Model_device->Delete_sensor_modem($id);
                                if ($Delete) {
                                $this->session->set_flashdata('message', '<div class="alert alert-success" 
                                role="alert">Data berhasil di hapus </div>');
                                redirect('Admin/Data_device/Edit_device?id='.encrypt_url($id_device).'');
                                }
                                else {
                        $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Gagal hapus data </div>');
                            redirect('Admin/Data_device/Edit_device?id='.encrypt_url($id_device).'');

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


    
    public function Add_sensor_router()
	{
       $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_device");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{ 
                           $id_device =trim(htmlspecialchars($this->input->post('id_device_add_router',true)));
                            $tag =trim(htmlspecialchars($this->input->post('tag_add_router',true)));
                            $sensor =trim(htmlspecialchars($this->input->post('sensor_name_add_router',true)));
                            $oid =trim(htmlspecialchars($this->input->post('oid_add_router',true)));
                            $data_utama = array(
                                'id_device' => $id_device,
                                'tag' => $tag,
                                'sensor_name' => $sensor,
                                'oid' => $oid,
                                'user_create' => $this->session->userdata('user_id'),
                                'create_date' =>date("Y-m-d H:i:s")
                                      );
                               $add=$this->db->insert('m_sensor_router', $data_utama); 
                                if ($add) {
                                $this->session->set_flashdata('message', '<div class="alert alert-success" 
                                role="alert">Success</div>');
                                redirect('Admin/Data_device/Edit_device?id='.encrypt_url($id_device).'');
                                }
                                else {
                        $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Failed</div>');
                            redirect('Admin/Data_device/Edit_device?id='.encrypt_url($id_device).'');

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



    public function Edit_sensor_router()
	{
       $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_device");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{ 




                            $id =trim(htmlspecialchars($this->input->post('id_edit_router',true)));
                            $id_device =trim(htmlspecialchars($this->input->post('id_device_edit_router',true)));
                            $tag =trim(htmlspecialchars($this->input->post('tag_edit_router',true)));
                            $sensor =trim(htmlspecialchars($this->input->post('sensor_name_edit_router',true)));
                            $oid =trim(htmlspecialchars($this->input->post('oid_edit_router',true)));
                               $edit = $this->Model_device->Edit_sensor_router($id,$id_device,$tag,$sensor,$oid);
                                if ($edit) {
                                $this->session->set_flashdata('message', '<div class="alert alert-success" 
                                role="alert">Success</div>');
                                redirect('Admin/Data_device/Edit_device?id='.encrypt_url($id_device).'');
                                }
                                else {
                        $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Failed</div>');
                            redirect('Admin/Data_device/Edit_device?id='.encrypt_url($id_device).'');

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

    

    public function Delete_sensor_router()
	{
       $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_device");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{       $id_device =trim(htmlspecialchars($this->input->post('id_device_delete_router',true)));
                            $id =trim(htmlspecialchars($this->input->post('id_delete_router',true)));
                            $Delete = $this->Model_device->Delete_sensor_router($id);
                                if ($Delete) {
                                $this->session->set_flashdata('message', '<div class="alert alert-success" 
                                role="alert">Data berhasil di hapus </div>');
                                redirect('Admin/Data_device/Edit_device?id='.encrypt_url($id_device).'');
                                }
                                else {
                        $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Gagal hapus data </div>');
                            redirect('Admin/Data_device/Edit_device?id='.encrypt_url($id_device).'');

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
