<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Session_hook {

    public function check_session() {
		$CI =& get_instance();
        $CI->load->library('session');
		$CI->load->library('JalinApi');
 		$last_activity = $CI->session->userdata('last_activity');
            $time_now = time();
			// if (empty($CI->session->userdata('last_activity'))) {
			// 	if (isset($_COOKIE["user_id"]) && isset($_COOKIE["xpassword"]) && isset($_COOKIE["access_token"])) {
			// 		$id = $_COOKIE["user_id"];
			// 		$pass = $_COOKIE["xpassword"];
			// 		$tok = $_COOKIE["access_token"];
			// 		$data = array('user_id' => $id,'password' => $pass);
			// 	} else {
			// 	    $id = '12345'; // ganti dengan ID pengguna
			// 		$pass = 'password123'; // ganti dengan password pengguna
			// 		$tok ='123';
					
			// 	}
            //     $data = array( 'user_id' => $id, 'password' => $pass );
            //     $url = '/api/v3/logout';
            //     $result = $CI->jalinapi->postDataFromApi($url, $data, $tok);
            // } else {
            //     $CI->session->set_userdata('last_activity', time());
            // }
			if ($CI->session->userdata('last_activity')) {
            $session_start_time = $CI->session->userdata('last_activity');
            $current_time = time();
            $expiry_time = 7200; // 30 minutes in seconds

            if (($current_time - $last_activity) > $expiry_time) {
                // Session expired, redirect to login page
                $CI->session->sess_destroy();
                redirect('Auth'); // Replace 'login' with your login page URL
            } else {
                // Update session start time for next check
                $CI->session->set_userdata('last_activity', $current_time);
            }
        } else {
            // Session not started yet, set start time
            $CI->session->set_userdata('last_activity', time());
        }
    
       
    }
	
}

	
