<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Mapping_Cabang extends CI_Controller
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
				'kocab_pooling' => $this->input->post('kocab_pooling'),
				'nama_cabang_pooling' => $this->input->post('nama_cabang_pooling'),
				'kode_cabang' => $this->input->post('kode_cabang'),
				'nama_cabang' => $this->input->post('nama_cabang'),
				'depot_id' => $this->input->post('depot_id'),
				'pjpur' => $this->input->post('pjpur'),
				'cut_off_time' => $this->input->post('cut_off_time'),
				'kd_rcc' => $this->input->post('kocab_pooling'),
				'nama_rcc' => $this->input->post('nama_cabang_pooling'),
				'kd_depo' => $this->input->post('kode_cabang'),
				'nama_depo' => $this->input->post('nama_cabang'),


			);

			$url = '/api/v1/com/cabang_pooling/insert';
			$result = $this->jalinapi->postDataFromApi($url, $data);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				redirect('mapping_cabang', 'refresh');

			} else {
				$this->session->set_flashdata('message', '<div class="alert alert-danger" 
				role="alert">Duplicate Data</div>');
				redirect('mapping_cabang', 'refresh');
			}
		}
		$var = array();

		// if(isset($this->input->get('id')))
		// {
		//     $var['id'] = $this->input->get('id');
		// }

		$url = '/api/v1/com/cabang_pooling/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		//var_dump($result);
		$data['list'] = $result;

		$url = '/api/v1/com/master_bank/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		//var_dump($result);
		$data['bank'] = $result;

		$url = '/api/v1/com/master_pjpur/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['pjpur'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('mapping_cabang', $data);
		$this->load->view('templates/page_footer');

		$dlt = $this->input->post('delete');
		if (isset($dlt)) {
			$data = array(
				'id' => $this->input->post('id')
			);

			$url = '/api/v1/com/cabang_pooling/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			//var_dump($result);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				redirect('mapping_cabang', 'refresh');

			}
		}

	}


	public function add()
	{

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$kit = $this->input->post('cashpoint_id');
		if (isset($kit)) {

			/* Endpoint */
			$url = 'http://203.194.113.231:8000/api/v1/user';
			/* eCurl */
			$curl = curl_init($url);
			/* Data */
			$data = [
				// 'alokasi'=>$this->input->post('alokasi'), 
				// 'funding_source'=>$this->input->post('funding_source'),
				// 'pemenuhan'=>$this->input->post('pemenuhan'),
				// 'uang_diangkut'=>$this->input->post('uang_diangkut'),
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

		$cis = $this->input->get('cashpoint_id');
		if (isset($cis)) {
			$var = $var . '&cashpoint_id=' . $this->input->get('cashpoint_id');
		}

		// GET DEPOT LIST


		$result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?' . $var);
		$data['list'] = $result;
		//var_dump($result);

		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('mapping_cabang', $data);


		$this->load->view('templates/page_footer');

	}

	public function edit()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$data = array(
			'id' => base64url_decode($this->input->post('id'))
		);

		$upd = $this->input->post('update');
		if (isset($upd)) {
			// echo "<BR><BR><BR><BR>RESULT:";
			//$url = 'http://203.194.113.231:8000/api/v1/atm/pemeliharaan_kaset_update';
			// echo  $this->input->post('id');
			// Data yang akan dikirimkan dalam bentuk array
			$data = array(
				'id' => $this->input->post('id'),
				'kocab_pooling' => $this->input->post('kocab_pooling'),
				'nama_cabang_pooling' => $this->input->post('nama_cabang_pooling'),
				'kode_cabang' => $this->input->post('kode_cabang'),
				'nama_cabang' => $this->input->post('nama_cabang'),
				'depot_id' => $this->input->post('depot_id'),
				'pjpur' => $this->input->post('pjpur'),
				'cut_off_time' => $this->input->post('cut_off_time'),
				'kd_rcc' => $this->input->post('kocab_pooling'),
				'nama_rcc' => $this->input->post('nama_cabang_pooling'),
				'kd_depo' => $this->input->post('kode_cabang'),
				'nama_depo' => $this->input->post('nama_cabang'),

			);

			$url = '/api/v1/com/cabang_pooling/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			//var_dump($result);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				redirect('mapping_cabang', 'refresh');
			}

		}


		$url = '/api/v1/com/cabang_pooling/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$dt = json_decode($result);
		if ($dt->status = 'success') {
			$data['detail'] = $result;

			$url = '/api/v1/com/master_bank/list';
			$result = $this->jalinapi->getDataFromApi($url, $data);
			//var_dump($result);
			$data['bank'] = $result;

			$url = '/api/v1/com/master_pjpur/list';
			$result = $this->jalinapi->getDataFromApi($url, $data);
			$data['pjpur'] = $result;


			$this->load->view('templates/page_header');
			$this->load->view('templates/page_sidebar', $data);
			$this->load->view('mapping_cabang_edit', $data);
			$this->load->view('templates/page_footer');
		} else {
			echo "LOH LOH LOH";
		}
	}
	public function delete()
	{
		$data = array(
			'id' => base64_decode($this->input->post('id'))
		);

		$url = '/api/v1/com/cabang_pooling/delete';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		// $data['depot'] = $result;
		$dt = json_decode($result);
		if ($dt->status = 'success')
			redirect("mapping_cabang");
	}
	public function view()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$data = array(
			'id' => base64_decode($this->input->post('id'))
		);

		$url = '/api/v1/com/cabang_pooling/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$dt = json_decode($result);
		if ($dt->status = 'success') {
			$data['detail'] = $result;

			$this->load->view('templates/page_header');
			$this->load->view('templates/page_sidebar', $data);
			$this->load->view('mapping_cabang_view', $data);
			$this->load->view('templates/page_footer');


		} else {
			echo "LOH LOH LOH";
		}


	}





}
