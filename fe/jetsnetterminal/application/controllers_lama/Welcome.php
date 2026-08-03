<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {
	
	function __construct() {
		date_default_timezone_set("Asia/Bangkok");
		parent::__construct();	
		
         $this->load->helper('url');	
		 $this->load->library('curl');
	}

	public function index()
	{
		 $this->load->view('welcome_message');  
		
		#$username = trim(htmlspecialchars($this->input->post('username',true)));
		#$password = trim($this->input->post('password'));
		
		$username = 'SSI_PBG_BNI';
		$pass = '123';

		// GET DATA FROM CURL
		$url = 'https://10.132.128.20:4443/api/v1/login';

		// Data yang akan dikirimkan dalam bentuk array
		$data = array(
			'user_id' => $username,
			'password' => $pass
		);

		$options = array(
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => http_build_query($data),
			CURLOPT_SSL_VERIFYHOST => false,  // Hanya untuk pengujian, jangan gunakan di produksi
			CURLOPT_SSL_VERIFYPEER => false   // Hanya untuk pengujian, jangan gunakan di produksi
		);

		$ch = curl_init();
		curl_setopt_array($ch, $options);

		$result = curl_exec($ch);

		if(curl_errno($ch)) {
			echo 'Curl error: ' . curl_error($ch);
		} else {
			$dt = json_decode($result);
			var_dump($result);
		}

		curl_close($ch);



	}

    	public function Test_data()
		{
          $js = file_get_contents('php://input');
          $json = json_decode($js,true);	
          $a = isset($json['total_space']) ? $json['total_space']: '';
          $b = isset($json['used_space']) ? $json['used_space']: '';
          $c = isset($json['free_space']) ? $json['free_space']: '';
          $d = isset($json['ip_address']) ? $json['ip_address']: '';
		  $e = isset($json['hostname']) ? $json['hostname']: '';
          $itbs = isset($json['itbs']) ? $json['itbs']: '';
		  $data = array(
			'total_space' => $a,
			'used_space' => $b,
			'free_space' => $c,
			'ip_address' => $d,
			'hostname'   =>    $e,
			//'create_date' =>date("Y-m-d H:i:s")
				  );
		   $add=$this->db->insert('cek_storage', $data); 
    $res['status']= 'Berhasil';
  $json = json_encode($res);
echo $json;

}





	
}
