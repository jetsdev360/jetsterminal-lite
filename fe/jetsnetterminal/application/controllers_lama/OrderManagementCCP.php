<?php
defined('BASEPATH') or exit('No direct script access allowed');
class OrderManagementCCP extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		//date_default_timezone_set("Asia/Bangkok");
		$this->load->library('curl');
		$this->load->library('JalinApi');
		$this->load->library('session');
		$this->load->helper('url');
		if (!$this->session->userdata('user_id')) {
			$this->session->set_flashdata('msg', 'Session Expired Or No Session Existed!');
			redirect(base_url('Auth'));
		}
	}
	function getSess($var)
	{
		return $this->session->userdata($var);
	}
	function getVar($field, $operator, $content)
	{
		$var['field'] = $field;
		$var['operator'] = $operator;
		$var['content'] = $content;
		return $var;
	}
	public function index()
	{
		$url = $this->session->set_userdata('url', current_url());
		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');
		$posisi = $this->getSess("posisi");

		$var = array();
		$url = '/api/v1/com/order_pickup/list';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));

		$dt = json_decode($result);
		$data['table_data'] = $dt->data;
		$posisi_user = strtolower($this->session->userdata('posisi_user'));
		if ($posisi_user == 'sub corporate') {
			$vr['cashp_id'] = $this->session->userdata('kd_cashpoint');

		} else if ($posisi_user == 'kantor cabang') {
			$vr['corporate_id'] = $this->session->userdata('kd_corporate');
		} else if ($posisi_user == 'kantor pusat') {
			$vr['group_id'] = $this->session->userdata('kd_group');
		} else {
			$vr = [];
		}


		$url = '/api/v1/com/cif/detail_cp';
		$result = $this->jalinapi->postDataFromApi($url, $vr, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$data['subcorp'] = $dt->data;
		// echo "<pre>";
		// var_dump($result);
		// echo "</pre>"; exit;
		$menu = "Order Management Kas Keluar";

		if ($posisi == "DEPO") {
			$menu = "Order Management Kas Pickup";
		}
		$data['menu'] = $menu;
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('ordermanagementccp', $data);
		$this->load->view('templates/page_footer');
	}

	public function generateDetailRow()
	{
		$data["no"] = $this->input->post('noMat');
		$this->load->view('generateDetailRowCPC', $data);
	}
	function getallField()
	{
		// GET DEPOT LIST


		// $result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?' . $var);
		// $data['list'] = $result;
		//var_dump($result);
		$table = 'tbl_om_cpu';
		$field = 'Ref_Order';
		$lastref = $this->jalinapi->getLastRef($table, $field);
		$lr = preg_replace('/[^0-9]/', '', $lastref);
		// var_dump($lastref);
		// exit;
		$lt = (intval($lr) + 1);
		$lr = str_pad($lt, 5, "0", STR_PAD_LEFT);
		$data = [];
		$data['lastref'] = "JN-OCP-" . $lr;
		$posisi = $this->getSess("posisi");
		echo $posisi;
		if ($posisi == "DEPO") {
			$data['kd_depo'] = $this->getSess('kd_depo');
		}
		if ($posisi == "PJPUR") {
			$data['depot_id'] = $this->getSess('depot_atm');
		}
		if ($posisi == "KANCAKO") {
			$data['kd_rcc'] = $this->getSess('kode_rcc');
		}
		$url = '/api/v1/denom';
		$result = $this->jalinapi->getDataFromApi($url, [], $this->session->userdata('access_token'));
		$dt = json_decode($result);
		if ($dt->status == "success") {
			$den = $dt->data;


			foreach ($den as $key => $value) {
				# code...
				$ddt[$value->currency . $value->type . $value->denom] = 0;
				$denom[$value->currency][$value->type][$value->denom][$value->emisi] = 0;
			}

			$data['denom'] = $denom;
		}
		$data['denomcount'] = count($ddt);
		$var = array();

		$uiid = $this->input->get('userid');
		if (isset($uiid)) {
			$var['userid'] = $this->input->get('userid');
		}
		$url = '/api/v1/com/cif/list_cp';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$data['cp'] = $dt->data;
		// echo "<pre>";
		// var_dump($data);
		// exit;
		return $data;
	}
	public function add()
	{

		$data = $this->getallField();
		// echo "<pre>";

		// var_dump($this->session->userdata());
		// echo "</pre>"; exit;

		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();
		$menu = "Order Management Kas Masuk";

		if ($this->getSess("posisi") == "DEPO") {
			$menu = "Order Management Kas Keluar";
		}
		$data['menu'] = $menu;
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('ordermanagementpickup_add', $data);


		$this->load->view('templates/page_footer');

	}
	public function editKeluar()
	{

		$data = $this->getallField();
		$var['ref_order'] = base64url_decode($this->input->post("ref_order"));
		$url = '/api/v1/com/order_pickup/detail';
		$result = $this->jalinapi->postDataFromApi($url, $var, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		if ($dt->status == "success") {
			$data['orders'] = $dt->data;
		}
		$data['edit'] = 2;

		// echo "<pre>";
		// var_dump($data);
		// echo "</pre>"; exit;
		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();
		$menu = "Edit Kas Keluar";

		if ($this->getSess("posisi") == "DEPO") {
			$menu = "Edit Kas Masuk";
		}
		$data['menu'] = $menu;
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('ordermanagementpickup_edit', $data);


		$this->load->view('templates/page_footer');

	}
	public function edit()
	{

		$data = $this->getallField();
		$var['ref_order'] = base64url_decode($this->input->post("ref_order"));
		$url = '/api/v1/com/order_pickup/detail';
		$result = $this->jalinapi->postDataFromApi($url, $var, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		if ($dt->status == "success") {
			$data['orders'] = $dt->data;
		}
		$data['edit'] = 1;

		// echo "<pre>";
		// var_dump($data);
		// echo "</pre>"; exit;
		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();
		$menu = "Edit Kas Keluar";

		if ($this->getSess("posisi") == "DEPO") {
			$menu = "Edit Kas Masuk";
		}
		$data['menu'] = $menu;
		// echo "<pre>";
		// var_dump($data);
		// echo "</pre>"; exit;
		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('ordermanagementpickup_edit', $data);


		$this->load->view('templates/page_footer');

	}
	public function view()
	{

		$data = $this->getallField();
		$var['ref_order'] = base64url_decode($this->input->post("ref_order"));
		$url = '/api/v1/com/order_pickup/detail';
		$result = $this->jalinapi->postDataFromApi($url, $var, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		if ($dt->status == "success") {
			$data['orders'] = $dt->data;
		}
		$data['edit'] = 0;

		// echo "<pre>";
		// var_dump($data);
		// echo "</pre>"; exit;
		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();
		$menu = "Edit Kas Keluar";

		if ($this->getSess("posisi") == "DEPO") {
			$menu = "Edit Kas Masuk";
		}
		$data['menu'] = $menu;
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('ordermanagementpickup_edit', $data);


		$this->load->view('templates/page_footer');

	}
	public function viewManifest()
	{
		if ($this->session->userdata('posisi') != "PJPUR") {
			show_404();
			exit;
		}
		$data = $this->getallField();
		$var['ref_order'] = base64url_decode($this->input->post("ref_order"));
		$var['jenis_order'] = "Cash Pick Up";
		$url = '/api/v1/com/order_pickup/detail';
		$result = $this->jalinapi->postDataFromApi($url, $var, $this->session->userdata('access_token'));

		$dt = json_decode($result);
		if ($dt->status == "success") {
			$data['orders'] = $dt->data;
		}

		$url = '/api/v1/com/manifest_cash_pickup/detail';
		$result = $this->jalinapi->postDataFromApi($url, $var, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		if ($dt->status == "success") {
			$data['manifest'] = $dt->data;
		}
		$data['edit'] = 0;
		$cpid = $data['orders'][0]->cashp_id;
		$cpp = array_filter($data['cp'], function ($var) use ($cpid) {
			return ($var->cashp_id == $cpid);
		});

		// echo "<pre>";
		// var_dump($cpp);
		// echo "</pre>"; exit;
		$data['cp'] = $cpp;
		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('ordermanagementpickup_editManifest', $data);


		$this->load->view('templates/page_footer');

	}
	public function addData()
	{
		$stat = false;
		$denom = $this->input->post('denom');
		$ccy = $this->input->post('ccy');
		$kualitas = $this->input->post('kualitas');
		$emisi = $this->input->post('emisi');
		$type = $this->input->post('type');
		$lembar = $this->input->post('lembar');
		$nominals = $this->input->post('nominals');
		$data['ref_order'] = $this->input->post('ref_order');
		// $data['tanggal'] = $this->input->post('tanggal');
		$data['cashp_id'] = $this->input->post('cashpoint_id');
		$data['tanggal'] = $this->input->post('order_date');
		$data['due_date'] = $this->input->post('due_date');
		$data['depot_id'] = $this->input->post('depot_id');
		// $data['total_order'] = $this->input->post('total_order');
		$data['batas_jam_operasional'] = $this->input->post('batas_jam_operasional');
		$data['userid'] = $this->session->userdata('user_id');
		$posisi = $this->getSess("posisi");
		$data['status'] = 1;
		$data['status_order'] = "Ordered";

		// $data['kode_depo'] = $this->input->post('kode_depo');
		// $data['atas_beban'] = $this->input->post('sumber');
		$url = '/api/v1/com/order_pickup/insert';
		$total = 0;
		foreach ($nominals as $key => $value) {
			$total += intval(str_replace(".", "", $value));
		}
		foreach ($denom as $key => $value) {
			$data['denom'] = str_replace(".", "", $value);
			$data['currency'] = $ccy[$key];
			// $data['total_order'] = $total;
			$data['type'] = $type[$key];
			$data['nominal'] = str_replace(".", "", $nominals[$key]);
			$data['lembar'] = $lembar[$key];
			// $data['kualitas'] = $kualitas[$key];
			// $data['emisi'] = $emisi[$key];
			// echo "<pre>";
			// var_dump($data);
			// echo "</pre>";
			// exit;
			$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
			$dt = json_decode($result);
			if ($dt->status == "success") {
				// redirect('OrderManagementCCP', 'refresh');
				$stat = true;
			} else {
				$stat = false;
				break;
			}
		}
		if ($stat) {
			redirect("OrderManagementCCP", "refresh");
		} else {
			echo "ERROR";
			exit;
		}
	}
	public function editData()
	{
		$ids = $this->input->post('id');
		$deleteId = $this->input->post('deleteid');
		$deleteids = explode(",", $deleteId);

		$stat = false;
		$denom = $this->input->post('denom');
		$ccy = $this->input->post('ccy');
		$kualitas = $this->input->post('kualitas');
		$emisi = $this->input->post('emisi');
		$type = $this->input->post('type');
		$lembar = $this->input->post('lembar');
		$nominals = $this->input->post('nominals');
		$data['ref_order'] = $this->input->post('ref_order');
		// echo $data['ref_order'];
		if (count($deleteids) > 0) {
			foreach ($deleteids as $idd) {
				if ($idd != "") {
					$this->deleteIds($idd, $data['ref_order']);
				}
			}
		}
		// $data['tanggal'] = $this->input->post('tanggal');
		$data['cashp_id'] = $this->input->post('cashp_id');
		$data['tanggal'] = $this->input->post('order_date');
		$data['due_date'] = $this->input->post('due_date');
		$data['depot_id'] = $this->input->post('depot_id');
		// $data['total_order'] = $this->input->post('total_order');
		$data['batas_jam_operasional'] = $this->input->post('batas_jam_operasional');
		$data['userid'] = $this->session->userdata('user_id');
		$isEdit = $this->input->post('isedit');
		$posisi = $this->getSess("posisi");
		$data['status'] = 1;
		$data['status_order'] = "Ordered";
		$redirect = "OrderManagementCCP";
		if ($isEdit == 2) {
			$data['status'] = 2;
			$data['status_order'] = "Approved";
			$redirect = "OrderManagementCCP/persetujuan";

		}

		
		// echo "<pre>";
		// var_dump($data);
		// var_dump($isEdit);
		// echo "</pre>"; exit;
		// $data['kode_depo'] = $this->input->post('kode_depo');
		// $data['atas_beban'] = $this->input->post('sumber');

		foreach ($denom as $key => $value) {

			$data['denom'] = str_replace(".", "", $value);
			$data['currency'] = $ccy[$key];
			// $data['total_order'] = $total;
			$data['type'] = $type[$key];
			$data['nominal'] = str_replace(".", "", $nominals[$key]);
			$data['lembar'] = $lembar[$key];
			// $data['kualitas'] = $kualitas[$key];
			// $data['emisi'] = $emisi[$key];
			// $data['total_order'] = $total;
			// echo $url."<br>";
			if (isset($ids[$key])) {
				$url = '/api/v1/com/order_pickup/update';
				$data['id'] = $ids[$key];
				$result = $this->jalinapi->putDataFromApi($url, $data, $this->session->userdata('access_token'));
			} else {
				$url = '/api/v1/com/order_pickup/insert';
				$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
			}
			$dt = json_decode($result);
			// echo $dt->status;
			// if ($dt->status == "success") {	
			// 	// redirect('ordermanagementcd', 'refresh');
			// 	$stat = true;
			// } else {
			// 	$stat = false;
			// 	break;
			// }
		}
		// echo "<pre>";
		// var_dump($data);
		// var_dump($result);
		// echo "</pre>"; exit;
		redirect($redirect, "refresh");

	}
	public function approve($a, $b = null)
	{
		if (!isset($b))
			$ref_order = base64url_decode($this->input->post("ref_order"));
		else
			$ref_order = $b;
		$data['field_content'] = $ref_order;
		$data['table'] = "tbl_om_cpu";
		$data['field'] = "ref_order";

		if ($a == 1) {
			$data['status'] = 1;
			$data['status_order'] = "Ordered";
		} else if ($a == 0) {
			$data['status'] = "0";
			$data['status_order'] = "Rejected";
		} else if ($a == 2) {
			$data['status'] = 2;
			$data['status_order'] = "Approved";
		} else if ($a == 4) {
			$data['status'] = 4;
			$data['status_order'] = "Received";
		} else if ($a == 5) {
			$data['status'] = 5;
			$data['status_order'] = "Confirmed";
		}

		$url = '/api/v1/change_status';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		if ($dt->status == "success") {
			redirect($this->getSess('url'), 'refresh');
		} else {
			echo "FAIL";
		}
		// $this->load->view('templates/page_header');
		// $this->load->view('templates/page_sidebar', $data);
		// $this->load->view('ordermanagementcpc_edit', $data);
		// $this->load->view('templates/page_footer');

	}
	public function delete()
	{
		$ref_order = base64url_decode($this->input->post("ref_order"));
		$id = base64url_decode($this->input->post("id"));
		if (isset($ref_order))
			$data['ref_order'] = $ref_order;
		if (isset($id) && strlen($id) > 0)
			$data['id'] = $id;
		$url = '/api/v1/com/order_pickup/delete';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		if ($dt->status == "success") {
			redirect('OrderManagementCCP', 'refresh');
		} else {
			echo "FAIL";
		}
	}
	public function deleteId()
	{
		// $ref_order = base64url_decode($this->input->post("ref_order"));
		$id = $this->input->post("id");
		if (isset($ref_order))
			$data['ref_order'] = $ref_order;
		if (isset($id))
			$data['id'] = $id;
		$url = '/api/v1/com/order_pickup/delete';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		if ($dt->status == "success") {
			echo "success";
		} else {
			echo "FAIL";
		}
	}
	public function deleteIds($id, $ref_order)
	{
		// $ref_order = $this->input->post("ref_order");
		// $id = $this->input->post("id");
		if (isset($ref_order))
			$data['ref_order'] = $ref_order;
		if (isset($id))
			$data['id'] = $id;
		// var_dump($data);
		// exit;
		$url = '/api/v1/com/order_pickup/delete';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		// echo $dt->status;
	}
	public function persetujuan()
	{
		// $ref_order = base64url_decode($this->input->post("ref_order"));
		// $ref_order = base64url_decode($this->input->post("ref_order"));
		$url = $this->session->set_userdata('url', current_url());
		$posisi = $this->getSess("posisi");

		$var = array();

		// $var['field'] = "Status";
		// $var['operator'] = "= 1 OR STATUS =";
		// $var['content'] = "3";
		$ssr = $this->input->post('Search');
		
		if(isset($ssr))
        {
            $var = array(
                'tanggal'=>$this->input->post('tanggal'));
            
        }

		$url = '/api/v1/com/order_pickup/search';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));

		$dt = json_decode($result);
		$data['table_data'] = $dt->data;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('ordermanagementccp_approval', $data);
		$this->load->view('templates/page_footer');
	}
	public function terimaOrder()
	{
		if ($this->session->userdata('posisi') != "PJPUR") {
			show_404();
			exit;
		}
		// $ref_order = base64url_decode($this->input->post("ref_order"));
		$url = $this->session->set_userdata('url', current_url());
		$posisi = $this->getSess("posisi");

		$var = array();

		// $var['field'] = "Status";
		// $var['operator'] = "= 3 OR STATUS =";
		// $var['content'] = "4";
		$ssr = $this->input->post('Search');
		
		if(isset($ssr))
        {
            $var = array(
                'tanggal'=>$this->input->post('tanggal'));
            
        }

		$url = '/api/v1/com/order_pickup/search';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));

		$dt = json_decode($result);
		$data['table_data'] = $dt->data;

		// echo "<pre>";
		// var_dump($data);
		// // var_dump($nominals);
		// echo "</pre>";
		// exit;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('ordermanagementccp_terima', $data);
		$this->load->view('templates/page_footer');
	}
	public function manifest()
	{
		if ($this->session->userdata('posisi') != "PJPUR") {
			show_404();
			exit;
		}
		// $ref_order = base64url_decode($this->input->post("ref_order"));

		$url = $this->session->set_userdata('url', current_url());
		$posisi = $this->getSess("posisi");

		$var = array();

		// $var['field'] = "Status";
		// $var['operator'] = "= 4 OR STATUS =";
		// $var['content'] = "5";
		$ssr = $this->input->post('Search');
		
		if(isset($ssr))
        {
            $var = array(
                'tanggal'=>$this->input->post('tanggal'));
            
        }

		$url = '/api/v1/com/order_pickup/search';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));

		$dt = json_decode($result);
		$data = $this->getManifestData();
		$data['table_data'] = $dt->data;
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('ordermanagementccp_manifest', $data);
		$this->load->view('templates/page_footer');
	}
	function addManifest()
	{
		if ($this->session->userdata('posisi') != "PJPUR") {
			show_404();
			exit;
		}
		$data['ref_order'] = $this->input->post('ref_order');
		$url = '/api/v1/com/order_pickup/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$orders = $dt->data;
		// echo "<pre>";
		// var_dump($data);
		// var_dump($orders);
		// echo "</pre>"; exit;
		$url = '/api/v1/com/cif/detail';
		$datacp['cashp_id'] = $orders[0]->cashp_id;
		$result = $this->jalinapi->postDataFromApi($url, $datacp, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$cp = $dt->data;

		$data['ref_mnf_order'] = $this->input->post('ref_mnf_order');
		$data['tanggal'] = $this->input->post('tanggal');
		$data['jenis_order'] = $this->input->post('jenis_order');
		$pegawai = json_decode($this->input->post('pegawai'));
		$driver = json_decode($this->input->post('driver'));
		$data['security'] = $this->input->post('security');
		$data['no_kta'] = $this->input->post('no_kta');
		$kendaraan = json_decode($this->input->post('jenis_kendaraan'));
		$data['pegawai'] = $pegawai->nama;
		$data['driver'] = $driver->nama;
		$data['nip_pegawai'] = $pegawai->nip;
		$data['sim_driver'] = $driver->no_kartu_identitas;
		$data['jenis_kendaraan'] = $kendaraan->jenis_kendaraan;
		$data['no_polisi'] = $kendaraan->no_polisi;
		$data['sts_confirmed'] = "Y";
		$date = date('Y-m-d h:i:s');
		$data['jam_confirmed'] = $date;
		$data['sts_manifest'] = "Open";
		$data['status_order'] = "Confirmed";
		$data['due_date'] = ($orders[0]->due_date != "None" && $orders[0]->due_date != null) ? $orders[0]->due_date : $this->input->post('tanggal');
		$data['nama'] = $cp[0]->cashpoint_name;
		$data['alamat1'] = $orders[0]->address1;
		$data['alamat2'] = $orders[0]->address2;
		$data['alamat3'] = $orders[0]->address3;
		// echo "<pre>";
		// var_dump($data);
		// echo "</pre>"; exit;

		$url = '/api/v1/com/manifest_cash_pickup/insert';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		if ($dt->status == "success") {
			$this->approve(5, $this->input->post('ref_order'));
		} else {
			echo "FAIL";
		}
	}
	function getManifestData()
	{
		$data = [];
		$table = 'tbl_manifest_order_cpu';
		$field = 'Ref_Mnf_Order';
		$lastref = $this->jalinapi->getLastRef($table, $field);
		$lr = preg_replace('/[^0-9]/', '', $lastref);

		$lt = (intval($lr) + 1);
		$lr = str_pad($lt, 5, "0", STR_PAD_LEFT);
		$data['lastref'] = "JNP-MNF-" . $lr;


		$var['where'] = "depot ='" . $this->getSess('depot_atm') . "' AND status_kendaraan = 'AKTIF'";
		$url = '/api/v1/com/manifest_kendaraan/list';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$results = $dt->data;
		$data['kendaraan'] = $results;
		$var['where'] = "depot ='" . $this->getSess('depot_atm') . "' AND status_petugas = 'AKTIF'";
		$url = '/api/v1/com/pegawai/list';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$results = $dt->data;
		foreach ($results as $key => $value) {
			if ($value->jabatan == "DRIVER") {
				$data['driver'][] = $value;
			} else {
				$data['pegawai'][] = $value;
			}
		}
		return $data;

	}
}
