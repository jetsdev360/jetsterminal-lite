<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Manifestordercashdelivery extends CI_Controller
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
		$url = '/api/v1/com/manifest_cash_delivery/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('manifestordercashdelivery', $data);


		$this->load->view('templates/page_footer');

	}



	function loadView($data, $page)
	{
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view($page, $data);


		$this->load->view('templates/page_footer');
	}

	public function view()
	{
		$datas = getDecodedUrl($this->input->post("pKey"));

		$var['cashp_id'] = $datas[0];
		$var['ref_order'] = $datas[1];

		$url = '/api/v1/com/manifest_cash_delivery/detail';
		$result = $this->jalinapi->postDataFromApi($url, $var);
		// var_dump($result);
		// exit;
		$data['detail'] = $result;
		$this->loadView($data, "manifestordercashdelivery_view");
	}
	public function edit()
	{
		$datas = getDecodedUrl($this->input->post("pKey"));

		$var['cashp_id'] = $datas[0];
		$var['ref_order'] = $datas[1];

		$url = '/api/v1/com/manifest_cash_delivery/detail';
		$result = $this->jalinapi->postDataFromApi($url, $var);
		// var_dump($result);
		// exit;
		$data['detail'] = $result;
		$this->loadView($data, "manifestordercashdelivery_edit");
	}
	public function delete()
	{
		$datas = getDecodedUrl($this->input->post("pKey"));

		$var['cashp_id'] = $datas[0];
		$var['ref_order'] = $datas[1];

		$url = '/api/v1/com/manifest_cash_delivery/delete';
		$result = $this->jalinapi->postDataFromApi($url, $var);
		$dt = json_decode($result);
		if ($dt->status == "success") {
			redirect('manifestordercashdelivery', 'refresh');
		} else {
			echo $dt->status;
		}
	}
	public function editData()
	{
		$cpid= $this->input->post('cashp_id');
if(isset($cpid)) {
			// var_dump($this->input->post);
			$var = array(
				'tanggal' => $this->input->post('tanggal'),
				'due_date' => $this->input->post('due_date'),
				'jenis_order' => $this->input->post('jenis_order'),
				'pegawai' => $this->input->post('pegawai'),
				'driver' => $this->input->post('driver'),
				'security' => $this->input->post('security'),
				'nip_pegawai' => $this->input->post('nip_pegawai'),
				'sim_driver' => $this->input->post('sim_driver'),
				'no_kta' => $this->input->post('no_kta'),
				'jenis_kendaraan' => $this->input->post('jenis_kendaraan'),
				'bank_approved' => $this->input->post('bank_approved'),
				'pjpur_approved' => $this->input->post('pjpur_approved'),
				'ref_order' => $this->input->post('ref_order'),
				'ref_mnf_order' => $this->input->post('ref_mnf_order'),
				'cashp_id' => $this->input->post('cashp_id'),
				'sts_confirmed' => $this->input->post('sts_confirmed'),
				'sts_check_in_base' => $this->input->post('sts_check_in_base'),
				'sts_check_in_client' => $this->input->post('sts_check_in_client'),
				'sts_check_out_client' => $this->input->post('sts_check_out_client'),
				'sts_check_out_base' => $this->input->post('sts_check_out_base'),
				'sts_check_in_bank' => $this->input->post('sts_check_in_bank'),
				'sts_check_out_bank' => $this->input->post('sts_check_out_bank'),
				'jam_confirmed' => $this->input->post('jam_confirmed'),
				'jam_check_in_base' => $this->input->post('jam_check_in_base'),
				'jam_check_in_client' => $this->input->post('jam_check_in_client'),
				'jam_check_out_client' => $this->input->post('jam_check_out_client'),
				'jam_check_out_base' => $this->input->post('jam_check_out_base'),
				'jam_check_in_bank' => $this->input->post('jam_check_in_bank'),
				'jam_check_out_bank' => $this->input->post('jam_check_out_bank'),
				'nama' => $this->input->post('nama'),
				'alamat1' => $this->input->post('alamat1'),
				'alamat2' => $this->input->post('alamat2'),
				'alamat3' => $this->input->post('alamat3'),
				'no_polisi' => $this->input->post('no_polisi'),
				'sts_manifest' => $this->input->post('sts_manifest'),
				'status_order' => $this->input->post('status_order')
			);

			$url = '/api/v1/com/manifest_cash_delivery/update';
			$result = $this->jalinapi->postDataFromApi($url, $var);
			// var_dump($result);
			// exit;
			$data['detail'] = $result;
			// var_dump($result);
			// exit;
			$dt = json_decode($result);
			if ($dt->status == "success") {
				redirect('manifestordercashdelivery', 'refresh');
			} else {
				echo $dt->status;
			}
		}
	}
	public function add()
	{

		$cpid= $this->input->post('cashp_id');
if(isset($cpid)) {
			// var_dump($this->input->post);
			$var = array(
				'tanggal' => $this->input->post('tanggal'),
				'due_date' => $this->input->post('due_date'),
				'jenis_order' => $this->input->post('jenis_order'),
				'pegawai' => $this->input->post('pegawai'),
				'driver' => $this->input->post('driver'),
				'security' => $this->input->post('security'),
				'nip_pegawai' => $this->input->post('nip_pegawai'),
				'sim_driver' => $this->input->post('sim_driver'),
				'no_kta' => $this->input->post('no_kta'),
				'jenis_kendaraan' => $this->input->post('jenis_kendaraan'),
				'bank_approved' => $this->input->post('bank_approved'),
				'pjpur_approved' => $this->input->post('pjpur_approved'),
				'ref_order' => $this->input->post('ref_order'),
				'ref_mnf_order' => $this->input->post('ref_mnf_order'),
				'cashp_id' => $this->input->post('cashp_id'),
				'sts_confirmed' => $this->input->post('sts_confirmed'),
				'sts_check_in_base' => $this->input->post('sts_check_in_base'),
				'sts_check_in_client' => $this->input->post('sts_check_in_client'),
				'sts_check_out_client' => $this->input->post('sts_check_out_client'),
				'sts_check_out_base' => $this->input->post('sts_check_out_base'),
				'sts_check_in_bank' => $this->input->post('sts_check_in_bank'),
				'sts_check_out_bank' => $this->input->post('sts_check_out_bank'),
				'jam_confirmed' => $this->input->post('jam_confirmed'),
				'jam_check_in_base' => $this->input->post('jam_check_in_base'),
				'jam_check_in_client' => $this->input->post('jam_check_in_client'),
				'jam_check_out_client' => $this->input->post('jam_check_out_client'),
				'jam_check_out_base' => $this->input->post('jam_check_out_base'),
				'jam_check_in_bank' => $this->input->post('jam_check_in_bank'),
				'jam_check_out_bank' => $this->input->post('jam_check_out_bank'),
				'nama' => $this->input->post('nama'),
				'alamat1' => $this->input->post('alamat1'),
				'alamat2' => $this->input->post('alamat2'),
				'alamat3' => $this->input->post('alamat3'),
				'no_polisi' => $this->input->post('no_polisi'),
				'sts_manifest' => $this->input->post('sts_manifest'),
				'status_order' => $this->input->post('status_order')
			);

			$url = '/api/v1/com/manifest_cash_delivery/insert';
			$result = $this->jalinapi->postDataFromApi($url, $var);
			// var_dump($result);
			// exit;
			$data['detail'] = $result;
			// var_dump($result);
			// exit;
			$dt = json_decode($result);
			if ($dt->status == "success") {
				redirect('manifestordercashdelivery', 'refresh');
			} else {
				echo $dt->status;
			}
		}



		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('manifestordercashdelivery', $data);


		$this->load->view('templates/page_footer');

	}


	



}
