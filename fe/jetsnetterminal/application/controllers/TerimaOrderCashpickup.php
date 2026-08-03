<?php
defined('BASEPATH') or exit('No direct script access allowed');
class TerimaOrderCashpickup extends CI_Controller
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
				'order_date' => $this->input->post('order_date'),
				'ref_order' => $this->input->post('ref_order'),
				'kode_cabang_asal' => $this->input->post('kode_cabang_asal'),
				'nama_cabang_asal' => $this->input->post('nama_cabang_asal'),
				'kode_cabang_tujuan' => $this->input->post('kode_cabang_tujuan'),
				'nama_cabang_tujuan' => $this->input->post('nama_cabang_tujuan'),
				'cit_by' => $this->input->post('cit_by'),
				'depot_id' => $this->input->post('depot_id'),
				'pjpur' => $this->input->post('pjpur'),
				'denom' => $this->input->post('denom'),
				'currency' => $this->input->post('currency'),
				'type' => $this->input->post('type'),
				'lembar' => $this->input->post('lembar'),
				'nominal' => $this->input->post('nominal'),
				'kualitas' => $this->input->post('kualitas'),
				'total_order' => $this->input->post('total_order'),
				'userid' => $this->input->post('userid'),
				'bank_approved' => $this->input->post('bank_approved'),
				'status' => $this->input->post('status'),
				'status_order' => $this->input->post('status_order'),
				'kode_rcc' => $this->input->post('kode_rcc'),
				'kode_depo' => $this->input->post('kode_depo'),
				'atas_beban' => $this->input->post('atas_beban'),
			);

			$url = '/api/v1/com/kas_keluar_cpc/insert';
			$result = $this->jalinapi->postDataFromApi($url, $data);
			//var_dump($result);
		}

		$var = array();

		$rodr = $this->input->get('ref_order');
		if (isset($rodr)) {
			$var['ref_order'] = $this->input->get('ref_order');
		}

		$url = '/api/v1/com/order_pickup/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('terimaordercahpickup', $data);
		$this->load->view('templates/page_footer');

		$dlt = $this->input->post('delete');
		if (isset($dlt)) {
			$data = array(
				'ref_order' => $this->input->post('ref_order')
			);

			$url = '/api/v1/com/kas_keluar_cpc/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			//var_dump($result);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				redirect('terimaordercahpickup', 'refresh');
			}
		}

	}


	public function add()
	{

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$rfo = $this->input->post('ref_order');
		if (isset($rfo)) {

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

		$rodr = $this->input->get('ref_order');
		if (isset($rodr)) {
			$var = $var . '&ref_order=' . $this->input->get('ref_order');
		}

		// GET DEPOT LIST


		$result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?' . $var);
		$data['list'] = $result;
		//var_dump($result);

		$url = '/api/v1/com/kas_keluar_cpc/list';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['list'] = $result;

		$url = '/api/v1/pjpur';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['depot'] = $result;

		$url = '/api/v1/master_vault';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['vault'] = $result;

		$url = '/api/v1/master_ccy';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['ccy'] = $result;

		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('terimaordermanagementcpc_add', $data);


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
				'order_date' => $this->input->post('order_date'),
				'ref_order' => $this->input->post('ref_order'),
				'kode_cabang_asal' => $this->input->post('kode_cabang_asal'),
				'nama_cabang_asal' => $this->input->post('nama_cabang_asal'),
				'kode_cabang_tujuan' => $this->input->post('kode_cabang_tujuan'),
				'nama_cabang_tujuan' => $this->input->post('nama_cabang_tujuan'),
				'cit_by' => $this->input->post('cit_by'),
				'depot_id' => $this->input->post('depot_id'),
				'pjpur' => $this->input->post('pjpur'),
				'denom' => $this->input->post('denom'),
				'currency' => $this->input->post('currency'),
				'type' => $this->input->post('type'),
				'lembar' => $this->input->post('lembar'),
				'nominal' => $this->input->post('nominal'),
				'kualitas' => $this->input->post('kualitas'),
				'total_order' => $this->input->post('total_order'),
				'userid' => $this->input->post('userid'),
				'bank_approved' => $this->input->post('bank_approved'),
				'status' => $this->input->post('status'),
				'status_order' => $this->input->post('status_order'),
				'kode_rcc' => $this->input->post('kode_rcc'),
				'kode_depo' => $this->input->post('kode_depo'),
				'atas_beban' => $this->input->post('atas_beban'),

			);

			$url = '/api/v1/com/kas_keluar_cpc/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			//var_dump($result);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				redirect('terimaordercashpickup', 'refresh');
			}

		}


		$rfo = $this->input->post('ref_order');
		if (isset($rfo)) {
			// 	$data['ref_order'] = base64url_decode($this->input->post('ref_order'));

			// }
			$pKeys = $this->input->post("cashp_id");
			$cmcp = explode("__JETS__", base64url_decode($pKeys));
			$data['cashp_id'] = $cmcp[0];
			$data['ref_order'] = $cmcp[1];

			// $url = '/api/v1/com/master_pjpur/delete';
			// $result = $this->jalinapi->getDataFromApi($url, $data);	
			// $data['depot'] = $result;

			$url = '/api/v1/com/order_pickup/detail';
			$result = $this->jalinapi->postDataFromApi($url, $data);
			$data['detail'] = $result;

			$this->load->view('templates/page_header');
			$this->load->view('templates/page_sidebar', $data);
			$this->load->view('terimaordercashpickup_edit', $data);
			$this->load->view('templates/page_footer');

		}
	}


	public function cancel()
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
				'order_date' => $this->input->post('order_date'),
				'ref_order' => $this->input->post('ref_order'),
				'kode_cabang_asal' => $this->input->post('kode_cabang_asal'),
				'nama_cabang_asal' => $this->input->post('nama_cabang_asal'),
				'kode_cabang_tujuan' => $this->input->post('kode_cabang_tujuan'),
				'nama_cabang_tujuan' => $this->input->post('nama_cabang_tujuan'),
				'cit_by' => $this->input->post('cit_by'),
				'depot_id' => $this->input->post('depot_id'),
				'pjpur' => $this->input->post('pjpur'),
				'denom' => $this->input->post('denom'),
				'currency' => $this->input->post('currency'),
				'type' => $this->input->post('type'),
				'lembar' => $this->input->post('lembar'),
				'nominal' => $this->input->post('nominal'),
				'kualitas' => $this->input->post('kualitas'),
				'total_order' => $this->input->post('total_order'),
				'userid' => $this->input->post('userid'),
				'bank_approved' => $this->input->post('bank_approved'),
				'status' => $this->input->post('status'),
				'status_order' => $this->input->post('status_order'),
				'kode_rcc' => $this->input->post('kode_rcc'),
				'kode_depo' => $this->input->post('kode_depo'),
				'atas_beban' => $this->input->post('atas_beban'),

			);

			$url = '/api/v1/com/kas_keluar_cpc/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			//var_dump($result);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				redirect('terimaordercashpickup', 'refresh');
			}

		}


		$rfo = $this->input->post('ref_order');
		if (isset($rfo)) {
			$data['ref_order'] = base64url_decode($this->input->post('ref_order'));
		}

		// $url = '/api/v1/com/master_pjpur/delete';
		// $result = $this->jalinapi->getDataFromApi($url, $data);	
		// $data['depot'] = $result;

		$url = '/api/v1/com/order_pickup/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$data['detail'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('terimaordercashpickup_cancel', $data);
		$this->load->view('templates/page_footer');

	}

	public function view()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$rfo = $this->input->post('ref_order');
		if (isset($rfo)) {
			$data['ref_order'] = base64url_decode($this->input->post('ref_order'));
		}

		$url = '/api/v1/com/kas_keluar_cpc/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$data['detail'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('terimaordermanagementcpc_view', $data);
		$this->load->view('templates/page_footer');

	}
}
