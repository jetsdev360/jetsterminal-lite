<?php
defined('BASEPATH') or exit('No direct script access allowed');
class OrderManagementCD extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		date_default_timezone_set("Asia/Bangkok");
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
		if ($posisi == "DEPO") {
			$var = $this->getVar("Kode_Depo", "=", $this->getSess('kd_depo'));
		} else if ($posisi == "KANCAKO") {
			$var = $this->getVar("Kode_Rcc", "=", $this->getSess('kd_rcc'));
		}
		$url = '/api/v1/com/order_delivery/list';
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


		$url = '/api/v1/com/cif/detail';
		$result = $this->jalinapi->postDataFromApi($url, $vr, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$data['subcorp'] = $dt->data;
		// echo "<pre>";
		// var_dump($data);
		// echo "</pre>"; exit;


		$menu = "Order Management Kas Keluar";

		if ($posisi == "DEPO") {
			$menu = "Order Management Kas Delivery";
		}
		$data['menu'] = $menu;
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('ordermanagementcd', $data);
		$this->load->view('templates/page_footer');
	}

	public function generateDetailRow()
	{
		$data["no"] = $this->input->post('noMat');
		$this->load->view('generateDetailRowEditNom', $data);
	}
	function getallField()
	{
		// GET DEPOT LIST


		// $result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?' . $var);
		// $data['list'] = $result;
		//var_dump($result);
		$table = 'tbl_om_cd';
		$field = 'Ref_Order';
		$lastref = $this->jalinapi->getLastRef($table, $field);
		$lr = preg_replace('/[^0-9]/', '', $lastref);
		// var_dump($lastref);
		// exit;
		$lt = (intval($lr) + 1);
		$lr = str_pad($lt, 5, "0", STR_PAD_LEFT);
		$data = [];
		$data['lastref'] = "JN-OCD-" . $lr;
		$posisi = $this->getSess("posisi");
		echo $posisi;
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
		$url = '/api/v1/com/cif/list';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$data['cp'] = $dt->data;
		return $data;
	}
	public function add()
	{
		if ($this->session->userdata('posisi') != "NASABAH") {
			show_404();
			exit;
		}
		// $url = '/api/v1/com/corporate/list';
		// $result = $this->jalinapi->getDataFromApi($url, []);
		// // echo "<pre>";
		// // var_dump(json_decode($result));
		// // exit;
		$data = $this->getallField();

		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();

		$menu = "Order Management Kas Keluar";

		if ($this->getSess("posisi") == "DEPO") {
			$menu = "Order Management Kas Masuk";
		}
		$data['menu'] = $menu;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('ordermanagementdelivery_add', $data);


		$this->load->view('templates/page_footer');

	}
	public function editKeluar()
	{

		$data = $this->getallField();
		$var['ref_order'] = base64url_decode($this->input->post("ref_order"));
		$url = '/api/v1/com/order_delivery/detail';
		$result = $this->jalinapi->postDataFromApi($url, $var, $this->session->userdata('access_token'));
		
		$dt = json_decode($result);
		if ($dt->status == "success") {
			$data['orders'] = $dt->data;
			
		}
		$data['edit'] = 2;
		

		$menu = "Edit Kas Keluar";

		if ($this->getSess("posisi") == "DEPO") {
			$menu = "Edit Kas Masuk";
		}
		$data['menu'] = $menu;
		
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('ordermanagementdelivery_edit', $data);
		$details = json_decode($result);
		var_dump($details);
		//exit;

$urlInsertHistory = '/api/v1/com/order_delivery/inserthistory';

// Periksa apakah $details valid
if (is_array($details) || is_object($details)) {
    // Loop untuk setiap entri $details
    foreach ($details as $key => $value) {
        // Header data
        $headerData = [
			 'ref_order'  => $value['ref_order'] ?? null,
             'date_create'=> date('Y-m-d H:i:s'),
             'userid'     => $this->session->userdata('user_id'),
        ];

        // Detail data
        $detailData = [];
        if (isset($value->details) && is_array($value->details)) {
            foreach ($value->details as $detail) {
                $detailData[] = [
                    'denomold'   => $detail->denom ? (is_numeric($detail->denom) ? $detail->denom : 0) : null,
                    'typeold'    => $detail->type ? $detail->type : null,
                    'lembarold'  => $detail->lembar ? $detail->lembar : null,
                    'nominalold' => $detail->nominal ? $detail->nominal : null,
                ];
            }
        }

        // Gabungkan Header dan Details
        $data = [
            'header'  => $headerData,
            'details' => $detailData,
        ];

        // Kirim data ke API
        $result = $this->jalinapi->postDataFromApi($urlInsertHistory, $data, $this->session->userdata('access_token'));
        $dt = json_decode($result);

        // Tambahkan logika untuk menangani respons dari API
        if (isset($dt->status) && $dt->status != 'success') {
            // Log atau tangani error jika respons gagal
            log_message('error', 'Failed to insert history: ' . json_encode($dt));
        }
    }
} else {
    log_message('error', 'Invalid $details format: ' . json_encode($details));
}



		$this->load->view('templates/page_footer');

	}
	public function edit()
	{

		$data = $this->getallField();
		$var['ref_order'] = base64url_decode($this->input->post("ref_order"));
		$url = '/api/v1/com/order_delivery/detail';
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
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('ordermanagementdelivery_edit', $data);


		$this->load->view('templates/page_footer');

	}
	public function view()
	{

		$data = $this->getallField();
		$var['ref_order'] = base64url_decode($this->input->post("ref_order"));
		$url = '/api/v1/com/order_delivery/detail';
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

		$this->load->view('ordermanagementdelivery_edit', $data);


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
		$var['jenis_order'] = "Cash Delivery";
		$url = '/api/v1/com/order_delivery/detail';
		$result = $this->jalinapi->postDataFromApi($url, $var, $this->session->userdata('access_token'));

		$dt = json_decode($result);
		if ($dt->status == "success") {
			$data['orders'] = $dt->data;
		}

		$url = '/api/v1/com/manifest_cash_delivery/detail';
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
		$data['cp'] = $cpp;

		// echo "<pre>";
		// var_dump($data);
		// echo "</pre>"; exit;
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('ordermanagementdelivery_editManifest', $data);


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
		// echo "<pre>";
		// var_dump($data);
		// echo "</pre>";
		// $data['kode_depo'] = $this->input->post('kode_depo');
		// $data['atas_beban'] = $this->input->post('sumber');
		$url = '/api/v1/com/order_delivery/insert';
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
			$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
			// exit;
			$dt = json_decode($result);
			if ($dt->status == "success") {
				// redirect('ordermanagementcd', 'refresh');
				$stat = true;
			} else {
				$stat = false;
				break;
			}
		}
		if ($stat) {
			redirect("OrderManagementCD", "refresh");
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
		if (count($deleteids) > 0) {
			foreach ($deleteids as $idd) {
				# code...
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
		// if ($isEdit == 2) {
		// $data['status'] = 3;
		// $data['status_order'] = "Accepted";
		// }
		if ($isEdit == 2) {
		$data['status'] = 2;
		$data['status_order'] = "Approved";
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
			// Data Old
			$data['nominalold'] =$nominals[$key];
			$data['lembarold'] = '1000';
			// var_dump([$key]);
			// exit;
			// $data['kualitas'] = $kualitas[$key];
			// $data['emisi'] = $emisi[$key];
			// $data['total_order'] = $total;
			// echo $url."<br>";
			// echo "<pre>";
			// var_dump($ids);
			// exit;
			if (isset($ids[$key])) {
				$url = '/api/v1/com/order_delivery/update';
				$data['id'] = $ids[$key];
				$result = $this->jalinapi->putDataFromApi($url, $data, $this->session->userdata('access_token'));
			} else {
				$url = '/api/v1/com/order_delivery/insert';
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
		$redirect = "OrderManagementCD";
		if ($isEdit == 2) {
			$redirect = "OrderManagementCD/persetujuan";

		}
		// echo "<pre>";
		// var_dump($data);
		// var_dump($result);
		// echo "</pre>"; exit;
		redirect($redirect, "refresh");

	}

	public function editDataPersetujuan()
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
		if (count($deleteids) > 0) {
			foreach ($deleteids as $idd) {
				# code...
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
		// if ($isEdit == 2) {
		// $data['status'] = 3;
		// $data['status_order'] = "Accepted";
		// }
		if ($isEdit == 2) {
		$data['status'] = 2;
		$data['status_order'] = "Approved";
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
			// Data Old
			$data['nominalold'] =$nominals[$key];
			$data['lembarold'] = '1000';
			// var_dump([$key]);
			// exit;
			// $data['kualitas'] = $kualitas[$key];
			// $data['emisi'] = $emisi[$key];
			// $data['total_order'] = $total;
			// echo $url."<br>";
			// echo "<pre>";
			// var_dump($ids);
			// exit;
			if (isset($ids[$key])) {
				$url = '/api/v1/com/order_delivery/update';
				$data['id'] = $ids[$key];
				$result = $this->jalinapi->putDataFromApi($url, $data, $this->session->userdata('access_token'));
			} else {
				$url = '/api/v1/com/order_delivery/insert';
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
		$redirect = "OrderManagementCD";
		if ($isEdit == 2) {
			$redirect = "OrderManagementCD/persetujuan";

		}
		// echo "<pre>";
		// var_dump($data);
		// var_dump($result);
		// echo "</pre>"; exit;
		redirect($redirect, "refresh");

	}
	public function editNominal()
	{
		$stat = false;
		$denom = $this->input->post('denom');
		$ccy = $this->input->post('ccy');
		$kualitas = $this->input->post('kualitas');
		$emisi = $this->input->post('emisi');
		$type = $this->input->post('type');
		$lembar = $this->input->post('lembar');
		$nominals = $this->input->post('nominals');
		$nominal_setuju = $this->input->post('nominal_setuju');
		$data['ref_order'] = $this->input->post('ref_order');
		$data['order_date'] = $this->input->post('order_date');
		$data['due_date'] = $this->input->post('due_date');
		$data['depot_id'] = $this->input->post('depot_id');
		$data['pjpur'] = $this->input->post('pjpur');
		$data['total_order'] = $this->input->post('total_order');
		$data['userid'] = $this->session->userdata('user_id');
		$ids = $this->input->post('id');
		$data['atas_beban'] = $this->input->post('sumber');

		$data['kode_rcc'] = $this->input->post('kode_rcc');
		$data['kode_depo'] = $this->input->post('kode_depo');
		// $posisi = $this->getSess("posisi");
		// if ($posisi == "DEPO") {
		// 	$data['kode_depo'] = $this->input->post('kode_depo');
		// }
		$total = 0;
		foreach ($nominals as $key => $value) {
			$total += intval(str_replace(".", "", $value));
		}

		// $data['kode_depo'] = $this->input->post('kode_depo');
		// $data['atas_beban'] = $this->input->post('sumber');

		foreach ($denom as $key => $value) {
			if (isset($ids[$key])) {
				$url = '/api/v1/com/kas_keluar_cpc/update';
				$data['id'] = $ids[$key];
			} else {
				unset($data['id']);
				$url = '/api/v1/com/kas_keluar_cpc/insert';
			}

			$data['denom'] = str_replace(".", "", $value);
			$data['currency'] = $ccy[$key];
			$data['type'] = $type[$key];
			$data['nominal'] = str_replace(".", "", $nominals[$key]);
			if ($nominal_setuju[$key] == "")
				$nomset = str_replace(".", "", $nominals[$key]);
			else
				$nomset = str_replace(".", "", $nominal_setuju[$key]);

			$data['nominal_setuju'] = $nomset;
			$data['lembar'] = $lembar[$key];
			if ($emisi[$key] == "tidak tersedia" || $kualitas[$key] == "tidak tersedia") {
				$data['kualitas'] = "";
				$data['emisi'] = "";
			} else {
				$data['kualitas'] = $kualitas[$key];
				$data['emisi'] = $emisi[$key];
			}
			$data['total_order'] = $total;
			$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
			$dt = json_decode($result);
			echo $dt->status;
			if ($dt->status == "success") {
				$stat = true;
			} else {
				echo $url;
				$stat = false;
			}
		}
		// exit;
		if ($stat) {
			$this->approve(2, $data['ref_order']);
		}
		// exit;
		redirect("OrderManagementCD/persetujuan", "refresh");

	}
	public function approve($a, $b = null)
	{
		if (!isset($b))
			$ref_order = base64url_decode($this->input->post("ref_order"));
		else
			$ref_order = $b;
		$data['field_content'] = $ref_order;
		$data['table'] = "tbl_om_cd";
		$data['field'] = "ref_order";

		if ($a == 1) {
			$data['status'] = 1;
			$data['status_order'] = "Ordered";
		} else if ($a == 0) {
			$data['status'] = 0;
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
		// echo "<pre>";
		// var_dump($data);
		// echo "</pre>"; exit;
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
		$url = '/api/v1/com/order_delivery/delete';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		if ($dt->status == "success") {
			redirect('OrderManagementCD', 'refresh');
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
		$url = '/api/v1/com/order_delivery/delete';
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
		// $ref_order = base64url_decode($this->input->post("ref_order"));
		// $id = $this->input->post("id");
		if (isset($ref_order))
			$data['ref_order'] = $ref_order;
		if (isset($id))
			$data['id'] = $id;
		$url = '/api/v1/com/order_delivery/delete';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		// if ($dt->status == "success") {
		// 	echo "success";
		// } else {
		// 	echo "FAIL";
		// }
	}
	public function persetujuan()
	{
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

		$url = '/api/v1/com/order_delivery/search';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));

		$dt = json_decode($result);
		$data['table_data'] = $dt->data;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('ordermanagementcd_approval', $data);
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

		/*$var['field'] = "Status";
			  $var['operator'] = "= 1 OR STATUS =";
			  $var['content'] = "2";*/
		// $var['field'] = "Status";
		// $var['operator'] = "= 3 OR STATUS =";
		// $var['content'] = "4";

		$ssr = $this->input->post('Search');
		
		if(isset($ssr))
        {
            $var = array(
                'tanggal'=>$this->input->post('tanggal'));
            
        }

		$url = '/api/v1/com/order_delivery/search';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));

		$dt = json_decode($result);
		$data['table_data'] = $dt->data;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('ordermanagementcd_terima', $data);
		$this->load->view('templates/page_footer');
	}
	public function manifest()
	{
		if ($this->session->userdata('posisi') != "PJPUR") {
			show_404();
			exit;
		}
		$url = $this->session->set_userdata('url', current_url());
		$posisi = $this->getSess("posisi");

		$var = array();

		

		// $var['field'] = "Status";
		// $var['operator'] = "= 1 OR STATUS =";
		// $var['content'] = "2";

		$ssr = $this->input->post('Search');
		
		if(isset($ssr))
        {
            $var = array(
                'tanggal'=>$this->input->post('tanggal'));
            
        }

		$url = '/api/v1/com/order_delivery/search';
		$result = $this->jalinapi->getDataFromApi($url, $var, $this->session->userdata('access_token'));

		$dt = json_decode($result);
		$data = $this->getManifestData();
		$data['table_data'] = $dt->data;
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('ordermanagementcd_manifest', $data);
		$this->load->view('templates/page_footer');
	}
	function addManifest()
	{
		if ($this->session->userdata('posisi') != "PJPUR") {
			show_404();
			exit;
		}
		$data['ref_order'] = $this->input->post('ref_order');
		$url = '/api/v1/com/order_delivery/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);
		$orders = $dt->data;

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

		$url = '/api/v1/com/manifest_cash_delivery/insert';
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
		if ($this->session->userdata('posisi') != "PJPUR") {
			show_404();
			exit;
		}
		$data = [];
		$table = 'tbl_manifest_order_cd';
		$field = 'Ref_Mnf_Order';
		$lastref = $this->jalinapi->getLastRef($table, $field);
		$lr = preg_replace('/[^0-9]/', '', $lastref);

		$lt = (intval($lr) + 1);
		$lr = str_pad($lt, 5, "0", STR_PAD_LEFT);
		$data['lastref'] = "JND-MNF-" . $lr;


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
