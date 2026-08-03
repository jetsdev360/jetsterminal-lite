<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class User extends CI_Controller {
public function __construct()
	{
        parent::__construct();
        date_default_timezone_set("Asia/Bangkok");
        $this->load->model('auth/Auth_Mdl');
        $this->load->model('Model_permission');
         $this->load->model('Model_user');
	}
    public function index()
	{
        $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_user_list");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
				if(count($result)>0)
					{          
        $data['user'] = $this->Model_user->List_user();
        $data['userPermission'] = $userPermission;
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('Admin/List_user',$data);	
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

     public function Add_user()
	{
        $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_user_add");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{ 
                        $data['client'] = $this->Model_user->Client();
        $data['type'] = $this->Model_user->List_user_type();
        $data['userPermission'] = $userPermission;
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('Admin/Add_user',$data);	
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

    public function Add_user_proses()
	{
        $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_user_add");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{ 
                            $user_id =trim(htmlspecialchars($this->input->post('usid',true)));
                            $cek_user = $this->db->get_where('user', ['user_id' => $user_id])->row_array();
                            if($cek_user) 
                            {
                            $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Gagal Create User , Username sudah terdaftar </div>');
                            redirect('Admin/User/Add_User');
                        }
                        else
                        {   $telp= htmlspecialchars($this->input->post('telp',true));
                            $telp=preg_replace("/[^0-9]/", "",$telp);
                            $telp1= htmlspecialchars($this->input->post('telp1',true));
                            $telp1=preg_replace("/[^0-9]/", "", $telp1);
                           
                            $data = array(
                                'user_id' =>$user_id ,
                                'username' => htmlspecialchars($this->input->post('username',true)),
                                'nip' => 0,
                                'telp' => $telp,
                                'address' => htmlspecialchars($this->input->post('address',true)),
                                'password' => 123456,
                                'telp1' => $telp1,
                                'user_type' => htmlspecialchars($this->input->post('user_type',true)),
                                'customer_id' => htmlspecialchars($this->input->post('client',true)),
                                'status' => 1,
                                'create_date' =>date("Y-m-d H:i:s"),
                                'user_create' => $this->session->userdata('user_id')
                            );
                                 $add=$this->db->insert('user', $data); 
                                 if($this->db->affected_rows($add) > 0){
                                $this->session->set_flashdata('message', '<div class="alert alert-success" 
                                role="alert">Success </div>');
                                redirect('Admin/User/Add_User');
                                }
                                else {
                        $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Failed</div>');
                            redirect('Admin/User/Add_User');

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




    
     public function Edit_User()
	{
        $i=htmlspecialchars($this->input->get('id',true));
        $user=decrypt_url($i);
      if(empty($i))
        {
           $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">User tidak ditemukan</div>');
    
                    redirect('Admin/User');
        }
        if ($user==false)
        {
           $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">User tidak ditemukan</div>');
    
                    redirect('Admin/User');
        }
        else {



        $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_user_update");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{ 
                          $data['client'] = $this->Model_user->Client();
       $data['type'] = $this->Model_user->List_user_type();
        $data['user'] = $this->Model_user->Cek_user($user);
        $data['userPermission'] = $userPermission;
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('Admin/Edit_user',$data);	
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

    public function Edit_user_proses()
	{
        $user_id = $this->session->userdata('user_id');
        $pageName=array("admin_user_update");
		$userPermission=array();
		$permission = $this->Model_permission->getUserPermission($user_id);
		foreach($permission as $a)
        {
        $userPermission[] = $a['description'];
		}
       $result=array_intersect($pageName,$userPermission);
					if(count($result)>0)
					{ 
                                $user=htmlspecialchars($this->input->post('user_id',true));
                                $username=htmlspecialchars($this->input->post('username',true));
                                $telp = htmlspecialchars($this->input->post('telp',true));
                                $telp1 = htmlspecialchars($this->input->post('telp1',true));
                               // $email = htmlspecialchars($this->input->post('email',true));
                                $address = htmlspecialchars($this->input->post('address',true));
                                $password = htmlspecialchars($this->input->post('password',true));
                                $user_type = htmlspecialchars($this->input->post('user_type',true));
                                $status =htmlspecialchars($this->input->post('status',true));
                                $change_date = date("Y-m-d H:i:s");
                                $client = htmlspecialchars($this->input->post('client',true));
                                $user_change = $this->session->userdata('user_id');
                                $edit = $this->Model_user->Edit_user($user,$username,$telp1,$telp,$address,$user_type,$password,$status,$change_date,$user_change,$client);
                                if ($edit)
                                {
                                $this->session->set_flashdata('message', '<div class="alert alert-success" 
                                role="alert">User berhasil di ubah </div>');
                                redirect('Admin/User/Edit_user?id='.encrypt_url($user).'');
                                }
                                else {
                            $this->session->set_flashdata('message', '<div class="alert alert-danger" 
                            role="alert">Gagal ubah user </div>');
                            redirect('Admin/User/Edit_user?id='.encrypt_url($user).'');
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



    





	public function Export_temp()
	{ 
	  // load excel library
  $this->load->library('Excel');
  $listInfo = $this->db->get('user')->result();
  $objPHPExcel = new PHPExcel();
  $objPHPExcel->setActiveSheetIndex(0);
    //untuk auto size colomn
    foreach(range('A','H') as $columnID) {
        $objPHPExcel->getActiveSheet()->getColumnDimension($columnID)
            ->setAutoSize(true);
            $objPHPExcel->getActiveSheet()->getStyle('A1:H1')->getFont()->setBold(true);
    }
	  // set Header
      $objPHPExcel->getActiveSheet()->setCellValue('A1', 'USER ID');
      $objPHPExcel->getActiveSheet()->setCellValue('B1', 'NIP'); 
      $objPHPExcel->getActiveSheet()->setCellValue('C1', 'USERNAME'); 
      $objPHPExcel->getActiveSheet()->setCellValue('D1', 'TELP');
      $objPHPExcel->getActiveSheet()->setCellValue('E1', 'PASSWORD');
      $objPHPExcel->getActiveSheet()->setCellValue('F1', 'EMAIL'); 
      $objPHPExcel->getActiveSheet()->setCellValue('G1', 'USER TYPE'); 
      $objPHPExcel->getActiveSheet()->setCellValue('H1', 'STATUS'); 
      
    
	
	  // set Row
	  $rowCount = 2;
	  foreach ($listInfo as $list) {
          $objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowCount, $list->user_id);
          $objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowCount, $list->nip);
          $objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowCount, $list->username);
          $objPHPExcel->getActiveSheet()->SetCellValue('D'.$rowCount, $list->telp);
          $objPHPExcel->getActiveSheet()->SetCellValue('E'.$rowCount, $list->password);
          $objPHPExcel->getActiveSheet()->SetCellValue('F'.$rowCount, $list->email);
          $objPHPExcel->getActiveSheet()->SetCellValue('G'.$rowCount, $list->user_type);
          $objPHPExcel->getActiveSheet()->SetCellValue('H'.$rowCount, $list->status);
   
		  $rowCount++;
      }
      
      header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
	  header('Content-Disposition: attachment;filename="user_download.xlsx"');
	  header('Cache-Control: max-age=0');
	  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	  $objWriter->save('php://output');  
      }


              
           

  function Import()
	{
    
        $this->load->library('Excel');
        if(isset($_FILES["file"]["name"]))
		{
			$path = $_FILES["file"]["tmp_name"];
			$object = PHPExcel_IOFactory::load($path);
			foreach($object->getWorksheetIterator() as $worksheet)
			{
				$highestRow = $worksheet->getHighestRow();
				$highestColumn = $worksheet->getHighestColumn();
				for($row=2; $row<=$highestRow; $row++)
				{
                    
                    $user_id = trim($worksheet->getCellByColumnAndRow(0, $row)->getValue());
                    $nip =$worksheet->getCellByColumnAndRow(1, $row)->getValue();
                    $username =$worksheet->getCellByColumnAndRow(2, $row)->getValue();
                    $telp =$worksheet->getCellByColumnAndRow(3, $row)->getValue();
                    $password =trim($worksheet->getCellByColumnAndRow(4, $row)->getValue());
                    $email =$worksheet->getCellByColumnAndRow(5, $row)->getValue();
                    $user_type =trim($worksheet->getCellByColumnAndRow(6, $row)->getValue());
                    $status =$worksheet->getCellByColumnAndRow(7, $row)->getValue();
                           
      $cek = $this->db->query("SELECT user_id from user where user_id='$user_id'");

                        $cek_row= $cek->num_rows();

    if ($cek_row > 0) {
                $this->db->set('nip',$nip);
                $this->db->set('username',$username);
                $this->db->set('telp',$telp);
                $this->db->set('password',$password);
                $this->db->set('email',$email);
                $this->db->set('user_type',$user_type);
                $this->db->set('status',$status);
                $this->db->set('change_date',date("Y-m-d H:i:s"));
                $this->db->set('user_change',$this->session->userdata('user_id'));
                $this->db->where('user_id',$user_id);
               $up= $this->db->update('user');
                    if ($up)
                                      {
                                        echo "$user_id Update Imported successfully \n";   
                                      }
                                      else{
                                        echo "$user_id Failed Imported \n"; 
                                      }
                             } else
                                {

                    $data[0] = array(
            'user_id' => $user_id,
            'nip' => $nip,
            'username' => $username,
            'telp' => $telp,
            'password' => $password,
            'email' => $email,
            'user_type' => $user_type,
            'status' => $status,
            'create_date' =>date("Y-m-d H:i:s"),
            'user_create' => $this->session->userdata('user_id')
        );
        $upload=$this->db->insert_batch('user', $data);
                   if ($upload)
                          {
                            echo " $user_id Data Imported successfully \n";   
                          }
                          else{
                            echo "$user_id Failed Imported \n"; 
                          } 
				}
            }
         
			
        }
	
		}

           else{
                                        echo "Failed Imported file kosong \n"; 
                                      }
	}



    
}
