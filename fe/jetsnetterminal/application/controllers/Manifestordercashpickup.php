<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Manifestordercashpickup extends CI_Controller
{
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

		$adds = $this->input->post('add');
		if (isset($adds)) {


			// Data yang akan dikirimkan dalam bentuk array
			$data = array(
				'userid' => $this->input->post('Userid'),
				'xpassword' => $this->input->post('XPassword'),
				'nama' => $this->input->post('Nama'),
				'tgl_aktif' => $this->input->post('Tgl_aktif'),
				'aktif_ps' => $this->input->post('aktif_ps'),
				'status_ps' => $this->input->post('status_ps'),
				'posisi' => $this->input->post('posisi'),
				'depot_comm' => $this->input->post('depot_comm'),
				'depot_atm' => $this->input->post('depot_atm'),
				'kd_rcc' => $this->input->post('kd_rcc'),
				'kd_depo' => $this->input->post('kd_depo'),
				'limit' => $this->input->post('limit'),
			);



			$url = '/api/v1/user_insert';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			var_dump($result);

			/*
					echo "<BR><BR><BR><BR>RESULT:";
					  $url = 'http://203.194.113.231:8000/api/v1/user_insert';
					  
				  var_dump($data);
				  // Mengirim POST request dengan CURL
				  $result = $this->curl->simple_post($url, http_build_query($data, '', '&') );
				  // Menampilkan hasil response
				  var_dump($result);
				  */


		}


		$var = array();

		$uiid = $this->input->get('userid');
		if (isset($uiid)) {
			$var['userid'] = $this->input->get('userid');
		}

		$url = '/api/v1/user';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;


		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('manifestordercashpickup', $data);


		$this->load->view('templates/page_footer');

	}






	public function add()
	{

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$uid = $this->input->post('userid');
		if (isset($uid)) {

			/* Endpoint */
			$url = 'http://203.194.113.231:8000/api/v1/user';
			/* eCurl */
			$curl = curl_init($url);
			/* Data */
			$data = [
				'alokasi' => $this->input->post('alokasi'),
				'funding_source' => $this->input->post('funding_source'),
				'pemenuhan' => $this->input->post('pemenuhan'),
				'uang_diangkut' => $this->input->post('uang_diangkut'),
			];

			//**curl_setopt($curl,CURLOPT_CUSTOMREQUEST,"PUT")**;

			/* Set JSON data to POST */
			curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

			/* Define content type */
			curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));

			/* Return json */
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

			/* make request */
			$result = curl_exec($curl);

			/* close curl */
			curl_close($curl);


		}


		$var = '';

		$uiid = $this->input->get('userid');
		if (isset($uiid)) {
			$var = $var . '&userid=' . $this->input->get('userid');
		}

		// GET DEPOT LIST


		$result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?' . $var);
		$data['list'] = $result;
		//var_dump($result);

		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('manifestordercashpickup', $data);


		$this->load->view('templates/page_footer');

	}




}
