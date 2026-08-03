<?php
defined('BASEPATH') or exit('No direct script access allowed');
class TerimaAUT extends CI_Controller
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

		$add= $this->input->post('add');
if(isset($add)) {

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

		$rodr= $this->input->get('ref_order');
if(isset($rodr)) {
			$var['ref_order'] = $this->input->get('ref_order');
		}

		$url = '/api/v1/com/alokasi_jetsnet/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = json_decode($result);
		// echo "<pre>";
		// var_dump($data);
		// echo "</pre>";
		// exit;
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('terimaaut', $data);
		$this->load->view('templates/page_footer');

		$dlt= $this->input->post('delete');
if(isset($dlt)) {
			$data = array(
				'ref_order' => $this->input->post('ref_order')
			);

			$url = '/api/v1/com/kas_keluar_cpc/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			//var_dump($result);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				redirect('terimaaut', 'refresh');
			}
		}

	}



	public function edit()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');
		$datas = explode("__JETS__", base64url_decode($this->input->post("ref_order")));
		$var['ref_atm'] = $datas[0];
		$var['fs_depot_id'] = $datas[1];
		$var['status'] = 3;
		
		$url = '/api/v1/com/alokasi_jetsnet/done';
		$result = $this->jalinapi->postDataFromApi($url, $var);

		var_dump($result);
		$dt = json_decode($result);
		if ($dt->status == 'success') {
			redirect('terimaaut', 'refresh');
		}
	}


	public function cancel()
	{
		$var = [];

		$datas = explode("__JETS__", base64url_decode($this->input->post("ref_order")));
		$var['ref_atm'] = $datas[0];
		$var['fs_depot_id'] = $datas[1];
		$var['status'] = 1;
		$url = '/api/v1/com/alokasi_jetsnet/done';
		$result = $this->jalinapi->postDataFromApi($url, $var);

		//var_dump($result);
		$dt = json_decode($result);
		if ($dt->status == 'success') {
			redirect('terimaaut', 'refresh');
		}
	}

}
