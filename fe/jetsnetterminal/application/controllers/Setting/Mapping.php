<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Mapping extends CI_Controller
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

		$var = array();
		$data = array();

		//echo "<br><br><br><br><br><br>";
		//var_dump($var);





		$adds = $this->input->post('add');
		if (isset($adds)) {


			$data = [
				'pjpur' => $this->input->post('pjpur'),
				'nama_pjpur' => $this->input->post('nama_pjpur'),
				'rcc' => $this->input->post('rcc'),
				'kode_rcc' => $this->input->post('kode_rcc'),
				'nama_rcc' => $this->input->post('nama_rcc'),
				'depo' => $this->input->post('depo'),
				'kode_depo' => $this->input->post('kode_depo'),
				'nama_depo' => $this->input->post('nama_depo'),
				'bank' => $this->input->post('bank'),
				'nama_bank' => $this->input->post('nama_bank'),
				'email_pjpur' => $this->input->post('email_pjpur'),
				'email_rcc' => $this->input->post('email_rcc'),
				'email_depo' => $this->input->post('email_depo'),
			];

			$url = '/api/v1/mapping_insert';
			$result = $this->jalinapi->postDataFromApi($url, $data);
			//$data['list'] = $result;
			var_dump($result);

		}




		$uiid = $this->input->get('userid');
		if (isset($uiid)) {
			$var['userid'] = $this->input->get('userid');
		}

		$url = '/api/v1/mapping';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;



		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('Setting/Mapping', $data);


		$this->load->view('templates/page_footer');

	}


	public function add()
	{

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$adds = $this->input->post('add');
		if (isset($adds)) {

			$data = [
				'pjpur' => $this->input->post('pjpur'),
				'nama_pjpur' => $this->input->post('nama_pjpur'),
				'rcc' => $this->input->post('rcc'),
				'kode_rcc' => $this->input->post('kode_rcc'),
				'nama_rcc' => $this->input->post('nama_rcc'),
				'depo' => $this->input->post('depo'),
				'kode_depo' => $this->input->post('kode_depo'),
				'nama_depo' => $this->input->post('nama_depo'),
				'bank' => $this->input->post('bank'),
				'nama_bank' => $this->input->post('nama_bank'),
				'email_pjpur' => $this->input->post('email_pjpur'),
				'email_rcc' => $this->input->post('email_rcc'),
				'email_depo' => $this->input->post('email_depo'),
			];

			$url = '/api/v1/mapping_insert';
			$result = $this->jalinapi->postDataFromApi($url, $data);
			//$data['list'] = $result;
			var_dump($result);

		}





		$var = '';

		$uiid = $this->input->get('userid');
		if (isset($uiid)) {
			$var = $var . '&userid=' . $this->input->get('userid');
		}

		// GET DEPOT LIST


		$result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/mapping?' . $var);
		$data['list'] = $result;
		//var_dump($result);

		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('Setting/Mapping_add', $data);


		$this->load->view('templates/page_footer');

	}

	public function edit()
	{
		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$uppd = $this->input->post('update');
		if (isset($uppd)) {
			// echo "<BR><BR><BR><BR>RESULT:";
			//$url = 'http://203.194.113.231:8000/api/v1/atm/pemeliharaan_kaset_update';

			// Data yang akan dikirimkan dalam bentuk array
			$data = array(

				'pjpur' => $this->input->post('pjpur'),
				'nama_pjpur' => $this->input->post('nama_pjpur'),
				'rcc' => $this->input->post('rcc'),
				'kode_rcc' => $this->input->post('kode_rcc'),
				'nama_rcc' => $this->input->post('nama_rcc'),
				'depo' => $this->input->post('depo'),
				'kode_depo' => $this->input->post('kode_depo'),
				'nama_depo' => $this->input->post('nama_depo'),
				'bank' => $this->input->post('bank'),
				'nama_bank' => $this->input->post('nama_bank'),
				'email_pjpur' => $this->input->post('email_pjpur'),
				'email_rcc' => $this->input->post('email_rcc'),
				'email_depo' => $this->input->post('email_depo'),

			);

			$url = '/api/v1/mapping_update';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			var_dump($result);
			$dt = json_decode($result);
			// if($dt->status=='success')
			// {
			//    // redirect('/atm/Rincian_transaksi', 'refresh');
			// }

		}


		$pjpr = $this->input->get('pjpur');
		if (isset($pjpr)) {
			$data['pjpur'] = $this->input->get('pjpur');
		}


		$url = '/api/v1/mapping_update_delete';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['depot'] = $result;

		$url = '/api/v1/mapping_detail';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		//var_dump($result);
		$data['detail'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('Setting/Mapping_edit', $data);
		$this->load->view('templates/page_footer');

	}







}
