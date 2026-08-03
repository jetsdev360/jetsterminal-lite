<?php
defined('BASEPATH') or exit('No direct script access allowed');
class ManifestAUT extends CI_Controller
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

		$url = '/api/v1/com/alokasi_jetsnet/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;
		// echo "<pre>";
		// var_dump(json_decode($result));
		// echo "</pre>";
		// exit;
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('manifestaut', $data);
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
				redirect('manifestaut', 'refresh');
			}
		}

	}



	public function edit()
	{

		$var = [];
		$datas = json_decode(base64url_decode($this->input->post("ref_order")));

		$var['due_date'] = $datas->due_date;
		$var['ref_atm'] = $datas->ref_atm;
		$var['fs_depot_id'] = $datas->fs_depot_id;
		$var['rcc'] = $datas->kode_rcc;
		$url = '/api/v1/com/alokasi_jetsnet/detail';
		$result = $this->jalinapi->postDataFromApi($url, $var);
		$data['list'] = json_decode($result);

		$url = '/api/v1/com/master_mesin/detail';
		$result = $this->jalinapi->postDataFromApi($url, $var);
		$data['mesin'] = json_decode($result);

		$url = '/api/v1/com/pegawai/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['pegawai'] = json_decode($result);


		$url = '/api/v1/com/manifest_kendaraan/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['kendaraan'] = json_decode($result);

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('manifestaut_edit', $data);
		$this->load->view('templates/page_footer');

	}

	public function manifest()
	{
		$var = [];
		$varManifest['rcc'] = $this->input->post('rcc');
		$varManifest['due_date'] = $this->input->post('due_date');
		$varManifest['fs_depot_id'] = $this->input->post('fs_depot_id');

		$var['tanggal'] = $this->input->post('tanggal');
		$var['due_date'] = $this->input->post('due_date');
		$var['ref_order'] = $this->input->post('ref_order');
		$var['fs_depot_id'] = $this->input->post('fs_depot_id');
		$pegawai = explode("-", $this->input->post('pegawai'));
		$var['nip_pegawai'] = $pegawai[0];
		$var['pegawai'] = $pegawai[1];
		$drivers = $this->input->post('driver');
		$driver = explode("-", $this->input->post('driver'));
		$var['sim_driver'] = $driver[0];
		$var['driver'] = $driver[1];
		$kendaraan = explode("-", $this->input->post('kendaraan'));
		$var['jenis_kendaraan'] = $kendaraan[0];
		$var['no_polisi'] = $kendaraan[1];
		$var['security'] = $this->input->post('security');
		$var['no_kta'] = $this->input->post('no_kta');
		$var['ref_mnf_order'] = strtoupper("Ref-Mnf-" . rand(100, 10000));
		$var['status_order'] = "Confirmed";
		$var['jenis_order'] = "ALOKASI";
		$var['sts_manifest'] = "OPEN";
		$url = '/api/v1/com/alokasi_data_manifest/detail';
		$result = $this->jalinapi->postDataFromApi($url, $varManifest);
		$manifestData = json_decode($result);
		$mesinData = $manifestData->data->mesin;
		$depotData = $manifestData->data->depot;
		$resultAPI = true;
		$url = '/api/v1/com/mnf_alokasi/insert';
		if (isset($depotData)) {
			$var['alamat1'] = $depotData[0]->alamat1;
			$var['alamat2'] = $depotData[0]->alamat2;
			$var['alamat3'] = $depotData[0]->alamat3;
			$var['nama'] = $depotData[0]->nama_cabang;
		}
		$result = $this->jalinapi->postDataFromApi($url, $var);
		$dt = json_decode($result);
		if ($dt->status != 'success') {
			$resultAPI = false;
		}

		// echo "<pre>";
		// var_dump($var);
		// echo "</pre>";
		// exit;
		if ($resultAPI) {
			$varDone['ref_atm'] = $var['ref_order'];
			$varDone['fs_depot_id'] = $var['fs_depot_id'];
			$varDone['status'] = 4;
			$url = '/api/v1/com/alokasi_jetsnet/done';
			$result = $this->jalinapi->postDataFromApi($url, $varDone);
			$dt = json_decode($result);
			if ($dt->status != 'success') {
				echo "ERROR Updatting status - Please Contact ADM";
			} else {
				redirect('manifestaut', 'refresh');
			}
		} else {
			echo "ERROR Insert Manifest - Please Contact ADM";
		}
		exit;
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
				redirect('manifestaut', 'refresh');
			}

		}


		$rfo = $this->input->post('ref_order');
		if (isset($rfo)) {
			$data['ref_order'] = base64url_decode($this->input->post('ref_order'));
		}

		// $url = '/api/v1/com/master_pjpur/delete';
		// $result = $this->jalinapi->getDataFromApi($url, $data);	
		// $data['depot'] = $result;

		$url = '/api/v1/com/kas_keluar_cpc/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$data['detail'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('manifestaut_cancel', $data);
		$this->load->view('templates/page_footer');

	}


}
