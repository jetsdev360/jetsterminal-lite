<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Formcashdelivery extends CI_Controller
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
				'cashp_id' => $this->input->post('cashp_id'),
				'no_spk' => $this->input->post('no_spk'),
				'tanggal_spk' => $this->input->post('tanggal_spk'),
				'expired_date' => $this->input->post('expired_date'),
				'pjpur' => $this->input->post('pjpur'),
				'nama_pjpur' => $this->input->post('nama_pjpur'),
				'depot_id' => $this->input->post('depot_id'),
				'wl_hari_kerja' => $this->input->post('wl_hari_kerja'),
				'wl_hari_libur' => $this->input->post('wl_hari_libur'),
				'wl_sabtu_minggu' => $this->input->post('wl_sabtu_minggu'),
				'tarif' => str_replace(".", "", $this->input->post('tarif')),
				'pembebanan_invoice' => $this->input->post('pembebanan_invoice'),
				'limit_cash_pick_up' => str_replace(".", "", $this->input->post('limit_cash_pick_up')),
				'bank_nasabah' => $this->input->post('bank_nasabah'),
				'vaulting_pjpur' => $this->input->post('vaulting_pjpur'),
				'rekening_debet' => $this->input->post('rekening_debet'),
				'kode_cabang' => $this->input->post('kode_cabang'),
				'nama_cabang' => $this->input->post('nama_cabang'),
				'sub_corporate_name' => $this->input->post('sub_corporate_name'),
				'batas_jam_operasional' => $this->input->post('batas_jam_operasional'),
				'email_bank' => $this->input->post('email_bank'),
				'email_pjpur' => $this->input->post('email_pjpur'),
			);



			$url = '/api/v1/com/cash_delivery/insert';
			$result = $this->jalinapi->postDataFromApi($url, $data);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				redirect('formcashdelivery', 'refresh');

			}
		}


		$var = array();

		$cpid = $this->input->get('cashp_id');
		if (isset($cpid)) {
			$var['cashp_id'] = $this->input->get('cashp_id');
		}

		$url = '/api/v1/com/cash_delivery/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;

		$url = '/api/v1/com/cif/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['cif'] = $result;

		$url = '/api/v1/com/master_pjpur/list';
		$result = $this->jalinapi->getDataFromApi($url, []);
		$data['pjpur'] = $result;

		$url = '/api/v1/com/master_bank/list';
		$result = $this->jalinapi->getDataFromApi($url, []);
		$data['bank'] = $result;




		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('formcashdelivery', $data);


		$this->load->view('templates/page_footer');

		$dlt = $this->input->post('delete');
		if (isset($dlt)) {
			$deliveryData = $this->input->post("cashp_id");
			$deliv = explode("__JETS__", base64url_decode($deliveryData));
			// var_dump($deliv);
			// exit;
			$data['cashp_id'] = $deliv[0];
			$data['no_spk'] = $deliv[1];

			$url = '/api/v1/com/cash_delivery/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			//var_dump($result);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				redirect('formcashdelivery', 'refresh');

			}
		}

	}






	public function add()
	{

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$cpid = $this->input->post('cashp_id');
		if (isset($cpid)) {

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

		$cpid = $this->input->get('cashp_id');
		if (isset($cpid)) {
			$var = $var . '&cashp_id=' . $this->input->get('cashp_id');
		}

		// GET DEPOT LIST


		$result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?' . $var);
		$data['list'] = $result;
		//var_dump($result);

		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('formcashdelivery', $data);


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
				'cashp_id' => $this->input->post('cashp_id'),
				'no_spk' => $this->input->post('no_spk'),
				'tanggal_spk' => $this->input->post('tanggal_spk'),
				'expired_date' => $this->input->post('expired_date'),
				'pjpur' => $this->input->post('pjpur'),
				'nama_pjpur' => $this->input->post('nama_pjpur'),
				'depot_id' => $this->input->post('depot_id'),
				'wl_hari_kerja' => $this->input->post('wl_hari_kerja'),
				'wl_hari_libur' => $this->input->post('wl_hari_libur'),
				'wl_sabtu_minggu' => $this->input->post('wl_sabtu_minggu'),
				'tarif' => str_replace(".", "", $this->input->post('tarif')),
				'pembebanan_invoice' => $this->input->post('pembebanan_invoice'),
				'limit_cash_pick_up' => str_replace(".", "", $this->input->post('limit_cash_pick_up')),
				'bank_nasabah' => $this->input->post('bank_nasabah'),
				'vaulting_pjpur' => $this->input->post('vaulting_pjpur'),
				'rekening_debet' => $this->input->post('rekening_debet'),
				'kode_cabang' => $this->input->post('kode_cabang'),
				'nama_cabang' => $this->input->post('nama_cabang'),
				'sub_corporate_name' => $this->input->post('sub_corporate_name'),
				'batas_jam_operasional' => $this->input->post('batas_jam_operasional'),
				'email_bank' => $this->input->post('email_bank'),
				'email_pjpur' => $this->input->post('email_pjpur'),
			);
			// var_dump($data);
			// exit;
			$url = '/api/v1/com/cash_delivery/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			//var_dump($result);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				redirect('formcashdelivery', 'refresh');
			}

		}


		$deliveryData = $this->input->post("cashp_id");
		$deliv = explode("__JETS__", base64url_decode($deliveryData));
		// var_dump($deliv);
		// exit;
		$data['cashp_id'] = $deliv[0];
		$data['no_spk'] = $deliv[1];
		// $user = base64url_decode($userid);
		// $data['userid'] = $user;

		// $url = '/api/v1/com/cash_delivery/delete';
		// $result = $this->jalinapi->getDataFromApi($url, $data);	
		// $data['depot'] = $result;

		$url = '/api/v1/com/cash_delivery/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		//var_dump($result);
		// exit;
		$data['detail'] = $result;
		$url = '/api/v1/com/cif/list';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		//var_dump($result);
		$data['cif'] = $result;

		$url = '/api/v1/com/master_pjpur/list';
		$result = $this->jalinapi->getDataFromApi($url, []);
		$data['pjpur'] = $result;

		$url = '/api/v1/com/master_bank/list';
		$result = $this->jalinapi->getDataFromApi($url, []);
		$data['bank'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('formcashdelivery_edit', $data);
		$this->load->view('templates/page_footer');

	}

	public function view()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$deliveryData = $this->input->post("cashp_id");
		$deliv = explode("__JETS__", base64url_decode($deliveryData));
		// var_dump($deliv);
		// exit;
		$data['cashp_id'] = $deliv[0];
		$data['no_spk'] = $deliv[1];

		$url = '/api/v1/com/cash_delivery/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$data['detail'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('formcashdelivery_view', $data);
		$this->load->view('templates/page_footer');

	}




}
