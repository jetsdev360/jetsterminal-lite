<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Auth extends CI_Controller
{
	function __construct()
	{
		date_default_timezone_set("Asia/Bangkok");
		parent::__construct();

		$this->load->helper('url');
		$this->load->library('curl');
		$this->load->library('session');
		$this->load->library('JalinApi');
	}




	public function index()
	{


		if ($this->session->userdata('user_id')) {
			redirect('Admin/Client_return');
			exit;
		} else {
			// $this->load->view('templates/auth_header');
			$this->load->view('new_login');
		}

	}

	public function login() {
        $this->load->view('new_login'); // Tampilkan halaman login
    }

	private function _jsonResponse($payload, $runId = '2fa', $hypothesisId = 'G', $message = 'auth_2fa_response')
	{
		// #region agent log
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-e38fe2.log', json_encode(array(
			'sessionId' => 'e38fe2',
			'runId' => $runId,
			'hypothesisId' => $hypothesisId,
			'location' => 'Auth.php:2fa',
			'message' => $message,
			'data' => array(
				'status' => isset($payload['status']) ? $payload['status'] : null,
				'code' => isset($payload['code']) ? $payload['code'] : null,
			),
			'timestamp' => round(microtime(true) * 1000),
		)) . "\n", FILE_APPEND);
		// #endregion
		$this->output
			->set_content_type('application/json', 'utf-8')
			->set_output(json_encode($payload));
	}

	private function _read2faInput()
	{
		return array(
			'user_id' => trim(htmlspecialchars($this->input->post('username', true))),
			'password' => trim($this->input->post('password')),
			'channel' => trim(strtolower($this->input->post('channel', true))),
			'token' => trim($this->input->post('token', true)),
			'challenge_id' => trim($this->input->post('challenge_id', true)),
		);
	}

	private function _establishSessionFromLoginData($dt)
	{
		if (!isset($dt->data[0])) {
			return array('ok' => false, 'message' => 'Data login tidak valid.');
		}

		$user_lastsession = $dt->data[0]->last_session;
		if ($user_lastsession === 'null' || $user_lastsession === 'NULL' || $user_lastsession === 'None' || $user_lastsession === 'none') {
			$user_lastsession = null;
		}
		if (!($user_lastsession === null || $user_lastsession === '')) {
			return array('ok' => false, 'message' => 'User telah Login di Device lain.');
		}

		$posisi_user = "";
		if (isset($dt->data[0]->kd_cashpoint) && isset($dt->data[0]->kd_group) && isset($dt->data[0]->kd_corporate)) {
			$posisi_user = "SUB CORPORATE";
		} else if (isset($dt->data[0]->kd_group) && isset($dt->data[0]->kd_corporate)) {
			$posisi_user = "KANTOR CABANG";
		} else if (isset($dt->data[0]->kd_group)) {
			$posisi_user = "KANTOR PUSAT";
		}

		setcookie("user_id", $dt->data[0]->userid, time() + 360000, "/");
		setcookie("xpassword", $dt->data[0]->xpassword, time() + 360000, "/");
		setcookie("access_token", $dt->data[0]->access_token, time() + 360000, "/");
		$this->session->set_userdata('logged_in', TRUE);
		$this->session->set_userdata('last_activity', time());

		$session_data = [
			'user_id' => $dt->data[0]->userid,
			'nama' => $dt->data[0]->nama,
			'kd_depo' => $dt->data[0]->kd_depo,
			'nama_depo' => $dt->data[0]->nama_depo,
			'kd_rcc' => $dt->data[0]->kd_rcc,
			'kd_cashpoint' => $dt->data[0]->kd_cashpoint,
			'kd_corporate' => $dt->data[0]->kd_corporate,
			'kd_group' => $dt->data[0]->kd_group,
			'depot_atm' => $dt->data[0]->depot_atm,
			'kode_bank' => $dt->data[0]->kode_bank,
			'nama_bank' => $dt->data[0]->nama_bank,
			'posisi' => $dt->data[0]->posisi,
			'posisi_user' => $posisi_user,
			'status_ps' => $dt->data[0]->status_ps,
			'limit' => $dt->data[0]->limmit,
			'access_token' => $dt->data[0]->access_token,
			'xpassword' => $dt->data[0]->xpassword,
			'depot_comm' => $dt->data[0]->depot_comm
		];

		$this->session->set_userdata($session_data);

		$activities = "USER LOGGED IN SUCCESS";
		$module = "AUTH";
		$id = $this->session->userdata('user_id');
		$this->jalinapi->audit($activities, $module, $id, $this->session->userdata("access_token"));

		return array('ok' => true, 'redirect' => site_url('Home'));
	}

	public function CheckCredentials2fa()
	{
		$input = $this->_read2faInput();
		$result = $this->jalinapi->postDataFromApi('/api/v3/login/check-credentials', array(
			'user_id' => $input['user_id'],
			'password' => $input['password'],
		), '123');
		$payload = json_decode($result, true);
		if (!is_array($payload)) {
			// #region agent log
			file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', json_encode(array(
				'sessionId' => 'fb0872',
				'runId' => 'invalid-response',
				'hypothesisId' => 'H1',
				'location' => 'Auth.php:CheckCredentials2fa',
				'message' => 'json_decode_failed',
				'data' => array(
					'endpoint' => '/api/v3/login/check-credentials',
					'bytes' => is_string($result) ? strlen($result) : 0,
					'is_curl_error' => is_string($result) && strpos($result, 'Curl error:') === 0,
					'preview' => is_string($result) ? substr($result, 0, 200) : null,
				),
				'timestamp' => round(microtime(true) * 1000),
			)) . "\n", FILE_APPEND);
			// #endregion
			$payload = array('status' => 'failed', 'message' => 'Respon server tidak valid.');
		}
		$this->_jsonResponse($payload, '2fa-check', 'G1', 'check_credentials');
	}

	public function RequestToken2fa()
	{
		$input = $this->_read2faInput();
		$result = $this->jalinapi->postDataFromApi('/api/v3/login/request-token', array(
			'user_id' => $input['user_id'],
			'password' => $input['password'],
			'channel' => $input['channel'],
		), '123');
		$payload = json_decode($result, true);
		if (!is_array($payload)) {
			$payload = array('status' => 'failed', 'message' => 'Respon server tidak valid.');
		}
		$this->_jsonResponse($payload, '2fa-request', 'G2', 'request_token');
	}

	public function Verify2fa()
	{
		$input = $this->_read2faInput();
		$result = $this->jalinapi->postDataFromApi('/api/v3/login/verify', array(
			'user_id' => $input['user_id'],
			'password' => $input['password'],
			'channel' => $input['channel'],
			'token' => $input['token'],
			'challenge_id' => $input['challenge_id'],
		), '123');
		$dt = json_decode($result);

		if (!is_object($dt) || $dt->status !== 'success') {
			$message = (is_object($dt) && !empty($dt->message)) ? $dt->message : 'Kode OTP tidak valid.';
			$this->_jsonResponse(array('status' => 'failed', 'message' => $message), '2fa-verify-fail', 'G3', 'verify_failed');
			return;
		}

		$sessionResult = $this->_establishSessionFromLoginData($dt);
		if (!$sessionResult['ok']) {
			$this->_jsonResponse(array('status' => 'failed', 'message' => $sessionResult['message']), '2fa-verify-blocked', 'G3', 'verify_blocked_session');
			return;
		}

		$this->_jsonResponse(array(
			'status' => 'success',
			'message' => 'Login berhasil',
			'redirect' => $sessionResult['redirect'],
		), '2fa-verify-success', 'G3', 'verify_success');
	}

	public function ResendActivation2fa()
	{
		$input = $this->_read2faInput();
		$result = $this->jalinapi->postDataFromApi('/api/v3/login/resend-activation', array(
			'user_id' => $input['user_id'],
			'password' => $input['password'],
		), '123');
		$payload = json_decode($result, true);
		if (!is_array($payload)) {
			$payload = array('status' => 'failed', 'message' => 'Respon server tidak valid.');
		}
		$this->_jsonResponse($payload, '2fa-activation', 'G4', 'resend_activation');
	}


	public function LoginValidation()
	{

		$username = trim(htmlspecialchars($this->input->post('username', true)));
		// $password = md5(trim($this->input->post('password')));
		$password = trim($this->input->post('password'));


		$data = array(
			'user_id' => $username,
			'password' => $password
		);


		$queryString = http_build_query($data);
		$url = '/api/v2/login';
		$result = $this->jalinapi->postDataFromApi($url, $data, '123');



		$dt = json_decode($result);


		if ($dt->status == 'success') {
			$kd_cashpoint = $dt->data[0]->kd_cashpoint;
			$kd_corporate = $dt->data[0]->kd_corporate;
			$kd_group = $dt->data[0]->kd_group;
			if (isset($kd_cashpoint) && isset($kd_group) && isset($kd_corporate)) {
				$posisi_user = "SUB CORPORATE";
			} else if (isset($kd_group) && isset($kd_corporate)) {
				$posisi_user = "KANTOR CABANG";
			} else if (isset($kd_group)) {
				$posisi_user = "KANTOR PUSAT";
			} else {
				$posisi_user = "";
			}
			$data = [
				'user_id' => $dt->data[0]->userid,
				'nama' => $dt->data[0]->nama,
				'kd_depo' => $dt->data[0]->kd_depo,
				'kd_rcc' => $dt->data[0]->kd_rcc,
				'kd_cashpoint' => $dt->data[0]->kd_cashpoint,
				'kd_corporate' => $dt->data[0]->kd_corporate,
				'kd_group' => $dt->data[0]->kd_group,
				'depot_atm' => $dt->data[0]->depot_atm,
				'kode_bank' => $dt->data[0]->kode_bank,
				'nama_bank' => $dt->data[0]->nama_bank,
				'posisi' => $dt->data[0]->posisi,
				'posisi_user' => $posisi_user,
				'status_ps' => $dt->data[0]->status_ps,
				'limit' => $dt->data[0]->limmit,
				'access_token' => $dt->data[0]->access_token,
			];
			var_dump($data); // AUDITRAIL
			$this->session->set_userdata($data);
			// echo "<pre>";
			// var_dump($this->session->userdata());
			// exit;
			$this->session->unset_userdata('message');
			$activities = "USER LOGGED IN SUCCESS"; // ACTIVITY
			$module = "AUTH"; // MODUL
			$id = $this->session->userdata('user_id');
			$this->jalinapi->audit($activities, $module, $id, $this->session->userdata("access_token"));
			redirect('Home');

		} else {
			$activities = "USER LOGGED IN FAILED";
			$module = "AUTH";
			$id = $this->get_client_ip();
			$this->jalinapi->audit($activities, $module, $id,"");
			$this->session->set_flashdata('msg', 'Username atau Password Salah!');

			redirect('Auth');

		}

	}

	public function LoginValidation2()
{
    $username = trim(htmlspecialchars($this->input->post('username', true)));
    $password = trim($this->input->post('password'));

    $data = array(
        'user_id' => $username,
        'password' => $password
    );

    $url = '/api/v3/login';
    $result = $this->jalinapi->postDataFromApi($url, $data, '123'); 

    $dt = json_decode($result);

    if ($dt->status == 'success') {
        $user_lastsession = $dt->data[0]->last_session;
        if ($user_lastsession === 'null' || $user_lastsession === 'NULL' || $user_lastsession === 'None' || $user_lastsession === 'none') {
            $user_lastsession = null;
        }
		
        if ($user_lastsession === null || $user_lastsession === '') { 
            $posisi_user = ""; 
            if (isset($dt->data[0]->kd_cashpoint) && isset($dt->data[0]->kd_group) && isset($dt->data[0]->kd_corporate)) {
                $posisi_user = "SUB CORPORATE";
            } else if (isset($dt->data[0]->kd_group) && isset($dt->data[0]->kd_corporate)) {
                $posisi_user = "KANTOR CABANG";
            } else if (isset($dt->data[0]->kd_group)) {
                $posisi_user = "KANTOR PUSAT";
            }

			
			// Set a cookie named "user" with the value "John Doe", expiring in 1 hour
			setcookie("user_id",$dt->data[0]->userid , time() + 360000, "/");
			setcookie("xpassword",$dt->data[0]->xpassword , time() + 360000, "/");
			setcookie("access_token",$dt->data[0]->access_token , time() + 360000, "/");
			$this->session->set_userdata('logged_in', TRUE);
            $this->session->set_userdata('last_activity', time());


			

            // Store necessary data in session
            $session_data = [
                'user_id' => $dt->data[0]->userid,
                'nama' => $dt->data[0]->nama,
                'kd_depo' => $dt->data[0]->kd_depo,
				'nama_depo' => $dt->data[0]->nama_depo,
                'kd_rcc' => $dt->data[0]->kd_rcc,
                'kd_cashpoint' => $dt->data[0]->kd_cashpoint,
                'kd_corporate' => $dt->data[0]->kd_corporate,
                'kd_group' => $dt->data[0]->kd_group,
                'depot_atm' => $dt->data[0]->depot_atm,
                'kode_bank' => $dt->data[0]->kode_bank,
                'nama_bank' => $dt->data[0]->nama_bank,
                'posisi' => $dt->data[0]->posisi,
                'posisi_user' => $posisi_user,
                'status_ps' => $dt->data[0]->status_ps,
                'limit' => $dt->data[0]->limmit,
                'access_token' => $dt->data[0]->access_token,
				'xpassword' => $dt->data[0]->xpassword,
				'depot_comm' => $dt->data[0]->depot_comm
            ];

            $this->session->set_userdata($session_data); 

            $activities = "USER LOGGED IN SUCCESS";
            $module = "AUTH";
            $id = $this->session->userdata('user_id');
            $this->jalinapi->audit($activities, $module, $id, $this->session->userdata("access_token"));

            redirect('Home'); 
		} else {
            // User not found in local database
            $activities = "USER LOGGED IN FAILED (Local DB)";
            $module = "AUTH";
            $id = $this->get_client_ip();
            $this->jalinapi->audit($activities, $module, $id, "");

            $this->session->set_flashdata('msg', 'User telah Login di Device lain.');
            redirect('Auth');
        }
    } else {
        $activities = "USER LOGGED IN FAILED";
        $module = "AUTH";
        $id = $this->get_client_ip();
        $this->jalinapi->audit($activities, $module, $id, "");

        $this->session->set_flashdata('msg', 'Username atau Password Salah!');
        redirect('Auth');
    }
}

	function get_client_ip()
	{
		$ipaddress = '';
		if (getenv('HTTP_CLIENT_IP'))
			$ipaddress = getenv('HTTP_CLIENT_IP');
		else if (getenv('HTTP_X_FORWARDED_FOR'))
			$ipaddress = getenv('HTTP_X_FORWARDED_FOR');
		else if (getenv('HTTP_X_FORWARDED'))
			$ipaddress = getenv('HTTP_X_FORWARDED');
		else if (getenv('HTTP_FORWARDED_FOR'))
			$ipaddress = getenv('HTTP_FORWARDED_FOR');
		else if (getenv('HTTP_FORWARDED'))
			$ipaddress = getenv('HTTP_FORWARDED');
		else if (getenv('REMOTE_ADDR'))
			$ipaddress = getenv('REMOTE_ADDR');
		else
			$ipaddress = 'UNKNOWN';
		return $ipaddress;
	}

	public function Logout()
	{
		// var_dump("masuk");
		// exit;
		$id = $this->session->userdata('user_id');
		$pass = $this->session->userdata('xpassword');
		$data = array(
				'user_id' => $id,
				'password' => $pass
		);
		$url = '/api/v3/logout';
        $result = $this->jalinapi->postDataFromApi($url, $data); 

		$this->load->library('session');
		$this->session->sess_destroy();
		
		redirect('Auth');
	}




	public function NOACCES()
	{
		$this->load->library('session');
		$this->session->sess_destroy();
		$this->load->view('Welcome_message');

	}
}
