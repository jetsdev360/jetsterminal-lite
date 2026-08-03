<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Content_adds extends CI_Controller {
public function __construct()
	{
        parent::__construct();
        date_default_timezone_set("Asia/Bangkok");
	}
    public function index()
	{  
 $time=htmlspecialchars($this->input->get('time',true));
           $portal_id=htmlspecialchars($this->input->get('portal_id',true));
             $ip=htmlspecialchars($this->input->get('ip',true));
               $client_mac=htmlspecialchars($this->input->get('client_mac',true));
                 $host_ip=htmlspecialchars($this->input->get('host_ip',true));
                   $orig_url=htmlspecialchars($this->input->get('orig_url',true));
                     $form_action=htmlspecialchars($this->input->get('form_action',true));
                       $ssid=htmlspecialchars($this->input->get('ssid',true));
                         $sn=htmlspecialchars($this->input->get('sn',true));
                           $host_mac=htmlspecialchars($this->input->get('host_mac',true));
                             $device_name=htmlspecialchars($this->input->get('device_name',true));
                               $browser=htmlspecialchars($this->input->get('browser',true));
                                 $ssid=htmlspecialchars($this->input->get('ssid',true));
                                   $vlan=htmlspecialchars($this->input->get('vlan',true));
                                     $res=htmlspecialchars($this->input->get('res',true));
                                       $orig_url=htmlspecialchars($this->input->get('orig_url',true));
                                         $form_action=htmlspecialchars($this->input->get('form_action',true));
                                           $message=htmlspecialchars($this->input->get('message',true));
                                             $auth_code=htmlspecialchars($this->input->get('auth_code',true));
                                               $auth_msg=htmlspecialchars($this->input->get('auth_msg',true));
                                                 $time_left=htmlspecialchars($this->input->get('time_left',true));
                                                   $data_left=htmlspecialchars($this->input->get('data_left',true));
                                                     $device_name=htmlspecialchars($this->input->get('device_name',true));
                                                       $login=htmlspecialchars($this->input->get('login',true));
                                                          $status=htmlspecialchars($this->input->get('status',true));






         $data['time']=htmlspecialchars($this->input->get('time',true));
           $data['tportal_id']=htmlspecialchars($this->input->get('portal_id',true));
             $data['tip']=htmlspecialchars($this->input->get('ip',true));
               $data['tclient_mac']=htmlspecialchars($this->input->get('client_mac',true));
                 $data['thost_ip']=htmlspecialchars($this->input->get('host_ip',true));
                   $data['torig_url']=htmlspecialchars($this->input->get('orig_url',true));
                     $data['tform_action']=htmlspecialchars($this->input->get('form_action',true));
                       $data['tssid']=htmlspecialchars($this->input->get('ssid',true));
                         $data['tsn']=htmlspecialchars($this->input->get('sn',true));
                           $data['thost_mac']=htmlspecialchars($this->input->get('host_mac',true));
                             $data['tdevice_name']=htmlspecialchars($this->input->get('device_name',true));
                               $data['tbrowser']=htmlspecialchars($this->input->get('browser',true));
                                 $data['tssid']=htmlspecialchars($this->input->get('ssid',true));
                                   $data['tvlan']=htmlspecialchars($this->input->get('vlan',true));
                                     $data['tres']=htmlspecialchars($this->input->get('res',true));
                                       $data['torig_url']=htmlspecialchars($this->input->get('orig_url',true));
                                         $data['tform_action']=htmlspecialchars($this->input->get('form_action',true));
                                           $data['tmessage']=htmlspecialchars($this->input->get('message',true));
                                             $data['tauth_code']=htmlspecialchars($this->input->get('auth_code',true));
                                               $data['tauth_msg']=htmlspecialchars($this->input->get('auth_msg',true));
                                                 $data['ttime_left']=htmlspecialchars($this->input->get('time_left',true));
                                                   $data['tdata_left']=htmlspecialchars($this->input->get('data_left',true));
                                                     $data['tdevice_name']=htmlspecialchars($this->input->get('device_name',true));
                                                       $data['tlogin']=htmlspecialchars($this->input->get('login',true));
                                                          $data['tstatus']=htmlspecialchars($this->input->get('status',true));
                                                          $data['url']="$form_action?username=20&host_ip=$host_ip&host_mac=$host_mac&ip=$ip&mac=&ssid=$portal_id&vlan=0&res=&orig_url=success.cgi&form_action=$form_action&message=&message=&auth_code=200&auth_msg=Login Success&time_left=1800&data_left=0&device_name=$device_name&type=login&status=success";
                                    /*   	echo "<pre>";
        print_r($data);
        echo "</pre>"; 
        */
$this->db->select(
		'C.content,C.link');
		$this->db->from('aset_modem as A');
	 $this->db->join('instalasi_modem B','B.id_aset = A.id', 'left');
   	 $this->db->join('group_content C','C.id = B.group_id', 'left');
		$this->db->where('A.ip',$ip);
    	$this->db->where('B.status',1);
		$cek = $this->db->get()->row_array();
        	if($cek){
    $link= $cek['link'];
    $content = $cek['content'];
          }
          else
          {
    $link= 'https://ugmandiri.co.id/';
    $content = 'logo.png';
          }
             if(empty($link) || $link=='')
          {
              $link= 'https://ugmandiri.co.id/';
          }

  if(empty($content) || $content=='')
          {
              $content = 'logo.png';
          }
    $data['link'] = $link;
    $data['content'] =  $content;
                if (substr($content,-3) == 'mp4')
    {
    $this->load->view('content_adds/pop_up_vidio',$data);		
       }
       else
       {
        $this->load->view('content_adds/pop_up_img',$data);	
       } 


     }






}
