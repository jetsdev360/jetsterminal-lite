<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Cifcorporate extends CI_Controller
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

		$add = $this->input->post('add');
		if (isset($add)) {

			// Data yang akan dikirimkan dalam bentuk array
			$data = array(
				'corporate_id' => $this->input->post('corporate_id'),
				'corporate_name' => $this->input->post('corporate_name'),
				'group_id' => $this->input->post('group_id'),
				'group_name' => $this->input->post('group_name'),
				'cashp_id' => $this->input->post('cashp_id'),
				'sts_corporate' => $this->input->post('sts_corporate'),
				'sub_corporate_name' => $this->input->post('sub_corporate_name'),
				'contact_name' => $this->input->post('contact_name'),
				'telepon' => $this->input->post('telepon'),
				'alamat1' => $this->input->post('alamat1'),
				'alamat2' => $this->input->post('alamat2'),
				'alamat3' => $this->input->post('alamat3'),
				'email' => $this->input->post('email'),
				'layanan' => $this->input->post('layanan'),
				'kode_cabang' => $this->input->post('kode_cabang'),
			);
			$url = '/api/v1/com/cif/insert';
			$result = $this->jalinapi->postDataFromApi($url, $data);
			//var_dump($result);
		}

		$var = array();

		$uiid = $this->input->get('userid');
		if (isset($uiid)) {
			$var['userid'] = $this->input->get('userid');
		}
		$url = '/api/v1/com/cif/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;

		$url = '/api/v1/com/master_bank/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['bank'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('cifcorporate', $data);
		$this->load->view('templates/page_footer');

		$dlt = $this->input->post('delete');
		if (isset($dlt)) {
			$data = array(
				'corporate_id' => $this->input->post('corporate_id')
			);

			$url = '/api/v1/com/cif/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			//var_dump($result);
			$dt = json_decode($result);
			if ($dt->Status == 'success') {
				redirect('cifcorporate', 'refresh');

			}
		}

	}


	public function add()
	{
		$japi = $this->jalinapi;
		$add = $this->input->post('add');
		if (isset($add)) {

			// Data yang akan dikirimkan dalam bentuk array
			$grupexist = false;
			$corporateExist = false;
			$var['group_id'] = $this->input->post('group_id');
			$url = '/api/v1/com/cif/detail';
			$result = $this->jalinapi->postDataFromApi($url, $var);
			$grp = json_decode($result);
			if (count($grp->data) > 0)
				$grupexist = true;


			$var = [];
			$var['corporate_id'] = $this->input->post('corporate_id');
			$url = '/api/v1/com/cif/detail';
			$result = $this->jalinapi->postDataFromApi($url, $var);

			$grp = json_decode($result);
			if (count($grp->data) > 0)
				$corporateExist = true;


			if (!$grupexist) {
				$data = array(
					'group_id' => $this->input->post('group_id'),
					'name' => $this->input->post('group_name'),

				);
				$url = '/api/v1/com/cif/insert_grup';
				$result = $this->jalinapi->postDataFromApi($url, $data);
				var_dump($result);

			}
			if (!$corporateExist) {
				$data = array(
					'corporate_id' => $this->input->post('corporate_id'),
					'corporate_name' => $this->input->post('corporate_name'),
					'group_id' => $this->input->post('group_id'),
					'sts_corporate' => $this->input->post('sts_corporate'),

				);
				$url = '/api/v1/com/cif/insert_corporate';
				$result = $this->jalinapi->postDataFromApi($url, $data);
				var_dump($result);

			}
			// var_dump($grupexist);
			// var_dump($corporateExist);
			// exit;
			$data = array(
				'corporate_id' => $japi->dropEmpty($this->input->post('corporate_id')),
				'cashp_id' => $japi->dropEmpty($this->input->post('cashp_id')),
				'cashpoint_name' => $japi->dropEmpty($this->input->post('sub_corporate_name')),
				'contact_name' => $japi->dropEmpty($this->input->post('contact_name')),
				'phone' => $japi->dropEmpty($this->input->post('telepon')),
				'address1' => $japi->dropEmpty($this->input->post('alamat1')),
				'address2' => $japi->dropEmpty($this->input->post('alamat2')),
				'address3' => $japi->dropEmpty($this->input->post('alamat3')),
				'email' => $japi->dropEmpty($this->input->post('email')),
				'layanan' => implode(",", $japi->dropEmpty($this->input->post('layanan'))),
				'kode_cabang' => $japi->dropEmpty($this->input->post('kode_cabang')),
			);
			// echo "<pre>";
			// var_dump($data);
			// exit;
			echo "<script>console.log('Debug Objects: " . var_dump($data) . "' );</script>";
			$url = '/api/v1/com/cif/insert';
			$result = $this->jalinapi->postDataFromApi($url, $data);
			redirect('Cifcorporate', 'refresh');
		}

	}
	public function updateData()
	{
		$data = array(
			'corporate_id' => $this->input->post('corporate_id'),
			'cashp_id' => $this->input->post('cashp_id'),
			'cashpoint_name' => $this->input->post('sub_corporate_name'),
			'contact_name' => $this->input->post('contact_name'),
			'phone' => $this->input->post('telepon'),
			'address1' => $this->input->post('alamat1'),
			'address2' => $this->input->post('alamat2'),
			'address3' => $this->input->post('alamat3'),
			'email' => $this->input->post('email'),
			'layanan' => $this->input->post('layanan'),
			'kode_cabang' => $this->input->post('kode_cabang'),

		);
		$grupData = [
			'group_id' => $this->input->post('group_id'),
			'name' => $this->input->post('group_name'),
		];
		$url = '/api/v1/com/cif/update_grup';
		$result = $this->jalinapi->putDataFromApi($url, $grupData);
		$corporateData = array(
			'corporate_id' => $this->input->post('corporate_id'),
			'corporate_name' => $this->input->post('corporate_name'),
			'sts_corporate' => $this->input->post('sts_corporate'),
			'group_id' => $this->input->post('group_id')
		);
		// var_dump($corporateData);
		$url = '/api/v1/com/cif/update_corporate';
		$result = $this->jalinapi->putDataFromApi($url, $corporateData);
		// var_dump($result);
		$url = '/api/v1/com/cif/update';
		$result = $this->jalinapi->putDataFromApi($url, $data);
		// var_dump($result);
		redirect('Cifcorporate/edit?cashp_id=' . $this->input->post('cashp_id'), 'refresh');
	}
	public function edit()
	{
		$japi = $this->jalinapi;
		$data = array();

		$cpid =  $japi->dropEmpty($this->input->get('cashp_id'));
		$corpid = $japi->dropEmpty($this->input->get('corporate_id'));
		if (isset($cpid)) {
			$data['cashp_id'] = $this->input->get('cashp_id');
		}else if(isset($corpid)){
			$data['corporate_id'] = $this->input->get('corporate_id');
		}
		$url = '/api/v1/com/cif/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		// var_dump($data);
		// exit;
		$data['detail'] = $result;
		$url = '/api/v1/com/master_bank/list';
		$result = $this->jalinapi->getDataFromApi($url, []);
		$data['bank'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('cifcorporate_edit', $data);
		$this->load->view('templates/page_footer');

	}

	public function view()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$cpid = $this->input->get('cashp_id');
		if (isset($cpid)) {
			$data['cashp_id'] = $this->input->get('cashp_id');
		}

		$url = '/api/v1/com/cif/delete';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['depot'] = $result;

		$url = '/api/v1/com/cif/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$data['detail'] = $result;

		$url = '/api/v1/com/master_bank/list';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['bank'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('cifcorporate_view', $data);
		$this->load->view('templates/page_footer');

	}




}
