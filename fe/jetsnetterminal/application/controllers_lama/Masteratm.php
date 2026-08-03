<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Masteratm extends CI_Controller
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
				'cashpoint_id' => $this->input->post('cashpoint_id'),
				'bank' => $this->input->post('Bank'),
				'merk' => $this->input->post('Merk'),
				'jenis' => $this->input->post('Jenis'),
				'denom1' => $this->input->post('Denom1'),
				'denom2' => $this->input->post('Denom2'),
				'denom3' => $this->input->post('Denom3'),
				'denom4' => $this->input->post('Denom4'),
				'denom5' => $this->input->post('Denom5'),
				'Lembar1' => $this->input->post('Lembar1'),
				'Lembar2' => $this->input->post('Lembar2'),
				'Lembar3' => $this->input->post('Lembar3'),
				'Lembar4' => $this->input->post('Lembar4'),
				'Lembar5' => $this->input->post('Lembar5'),
				'Nominal1' => $this->input->post('Nominal1'),
				'Nominal2' => $this->input->post('Nominal2'),
				'Nominal3' => $this->input->post('Nominal3'),
				'Nominal4' => $this->input->post('Nominal4'),
				'Nominal5' => $this->input->post('Nominal5'),
				'depot_id' => $this->input->post('depot_id'),
				'kode_pos' => $this->input->post('kode_pos'),

			);

			$url = '/api/v1/com/master_mesin_crm/insert';
			$result = $this->jalinapi->postDataFromApi($url, $data);
			$dt = json_decode($result);
			if ($dt->status == "success") {
				$activities = "INSERTING NEW ATM";
				$module = "MASTER ATM";
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);
			}
			//var_dump($result);
		}

		$var = array();

		$kit = $this->input->get('cashpoint_id');
		if (isset($kit)) {
			$var['cashpoint_id'] = $this->input->get('cashpoint_id');
		}

		$url = '/api/v1/com/master_mesin_crm/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		//var_dump($result);
		$data['list'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('masteratm', $data);
		$this->load->view('templates/page_footer');

		$dlt = $this->input->post('delete');
		if (isset($dlt)) {
			$data = array(
				'cashpoint_id' => $this->input->post('cashpoint_id')
			);

			$url = '/api/v1/com/master_mesin_crm/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			//var_dump($result);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				$activities = "DELETING CASHPOINT " + $this->input->post('cashpoint_id');
				$module = "MASTER ATM";
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);
				redirect('masteratm', 'refresh');

			}
		}

	}


	public function add()
	{

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$cpid = $this->input->post('cashpoint_id');
		if (isset($cpid)) {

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

		$kit = $this->input->get('cashpoint_id');
		if (isset($kit)) {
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

		$this->load->view('masteratm', $data);


		$this->load->view('templates/page_footer');

	}

	public function edit()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$upd = $this->input->post('update');
		if (isset($upd)) {
			// echo "<BR><BR><BR><BR>RESULT:";
			//$url = 'http://203.194.113.231:8000/api/v1/atm/pemeliharaan_kaset_update';

			// Data yang akan dikirimkan dalam bentuk array
			$data = array(

				'cashpoint_id' => $this->input->post('cashpoint_id'),
				'alamatb1' => $this->input->post('alamatb1'),
				'kode_bank' => $this->input->post('kode_bank'),
				'nama_bank' => $this->input->post('nama_bank'),
				'kode_cabang' => $this->input->post('kode_cabang'),
				'nama_cabang' => $this->input->post('nama_cabang'),
				'singkatan' => $this->input->post('singkatan'),
				'alamatb2' => $this->input->post('alamatb2'),
				'alamatb3' => $this->input->post('alamatb3'),
				'merk' => $this->input->post('merk'),
				'jenis' => $this->input->post('jenis'),
				'denom' => $this->input->post('denom'),
				'lembar' => $this->input->post('lembar'),
				'max_nominal' => $this->input->post('max_nominal'),
				'alamata1' => $this->input->post('alamata1'),
				'alamata2' => $this->input->post('alamata2'),
				'alamata3' => $this->input->post('alamata3'),
				'kodeposa' => $this->input->post('kodeposa'),
				'depot_id' => $this->input->post('depot_id'),
				'nama_pjpur' => $this->input->post('nama_pjpur'),
				'pjpur' => $this->input->post('pjpur'),
				'alamatp1' => $this->input->post('alamatp1'),
				'alamatp2' => $this->input->post('alamatp2'),
				'alamatp3' => $this->input->post('alamatp3'),

			);

			$url = '/api/v1/com/master_mesin_crm/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			//var_dump($result);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				redirect('masteratm', 'refresh');
			}

		}


		$kit = $this->input->get('cashpoint_id');
		if (isset($kit)) {
			$data['cashpoint_id'] = $this->input->get('cashpoint_id');
		}

		$url = '/api/v1/com/master_mesin_crm/delete';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['depot'] = $result;

		$url = '/api/v1/com/master_mesin_crm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$data['detail'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('masteratm_edit', $data);
		$this->load->view('templates/page_footer');

	}




}
