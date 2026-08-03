<?php
defined('BASEPATH') or exit('No direct script access allowed');
class User extends CI_Controller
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

			$limit = preg_replace('/\./', '', (string)$this->input->post('limit'));

			// Data yang akan dikirimkan dalam bentuk array

			$data = array(
				'userid' => $this->input->post('Userid'),
				//'xpassword'=>md5($this->input->post('XPassword'),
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
				'depo' => $this->input->post('pengelola_atm'),
				'limit' => $limit,
				'email' => $this->input->post('email'),
				'email_verified' => $this->input->post('email_verified'),
				
			);
			$posisi = $this->input->post('posisi');
			if (strtolower($posisi) == "nasabah") {
				$posisi_nasabah = $this->input->post('posisi_nasabah');
				if (strtolower($posisi_nasabah) == "kantor pusat") {
					$data['kd_group'] = $this->input->post('kd_group');
				} else if (strtolower($posisi_nasabah) == "kantor cabang") {
					$data['kd_group'] = $this->input->post('kd_group');
					$data['kd_corporate'] = $this->input->post('kd_corporate');

				} else {
					$data['kd_group'] = $this->input->post('kd_group');
					$data['kd_corporate'] = $this->input->post('kd_corporate');
					$data['kd_cashpoint'] = $this->input->post('kd_cashpoint');

				}
				// $data['kd_group'] = ;
			}



			$url = '/api/v2/user_insert';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			$dt = json_decode($result);

			if (is_object($dt) && property_exists($dt, 'status') && $dt->status == 'success') {
				$activities = "INSERTING DATA SUCCESS"; // ACTIVITY
				$module = "USER"; // MODUL
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);

				$this->session->set_flashdata('message', '<div class="alert alert-success">User berhasil ditambahkan.</div>');
				redirect('Setting/User', 'refresh');
			} else {
				$activities = "INSERTING DATA FAILED";
				$module = "USER";
				$id = $this->session->userdata('user_id');
				$this->jalinapi->audit($activities, $module, $id);

				$errorMsg = 'Gagal menambahkan user.';
				if (is_object($dt)) {
					if (!empty($dt->error)) {
						$errorMsg = $dt->error;
					} elseif (!empty($dt->message)) {
						$errorMsg = $dt->message;
					}
				} elseif (is_string($result) && trim($result) !== '') {
					$errorMsg = trim($result);
				}
				$this->session->set_flashdata('message', '<div class="alert alert-danger">' . htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') . '</div>');
			}

			// echo "<pre>";
			// var_dump($result);
			// exit;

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

		$uiid = $this->input->get('userid');
		if (isset($uiid)) {
			$var['userid'] = $this->input->get('userid');
		}

		$url = '/api/v1/user';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;
		$url = '/api/v1/com/cif/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$dt = json_decode($result);
		$data['cif'] = $dt->data;
		$url = '/api/v1/com/master_bank/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$dt = json_decode($result);
		$data['bank'] = $dt->data;
		$url = '/api/v1/com/master_pjpur_pusat/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$dt = json_decode($result);
		$data['pjpur_pusat'] = $dt->data;
		$url = '/api/v1/com/master_pjpur/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$dt = json_decode($result);
		$data['pjpur'] = $dt->data;
		$data['footer_scripts'] = 'Setting/User_select2_init';
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('Setting/User', $data);


		$this->load->view('templates/page_footer', $data);


		$dlt = $this->input->post('delete');
		if (isset($dlt)) {
			$data = array(
				'userid' => $this->input->post('userid')
			);

			$url = '/api/v1/user_delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			$dt = json_decode($result);
			if ($dt->status == 'success') {
				redirect('Setting/User', 'refresh');

			}
		}

	}






	public function add()
	{

		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$uiid = $this->input->post('userid');
		if (isset($uiid)) {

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

		$uiid = $this->input->get('userid');
		if (isset($uiid)) {
			$var = $var . '&userid=' . $this->input->get('userid');
		}

		// GET DEPOT LIST


		$result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?' . $var);
		$data['list'] = $result;
		//var_dump($result);

		//$data['userPermission'] = $userPermission;
		// $data['list'] = $this->Model_device->List();
		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);

		$this->load->view('Setting/User', $data);

		$data['footer_scripts'] = 'Setting/User_select2_init';
		$this->load->view('templates/page_footer', $data);

	}
	
	
	
	
	public function edit($userid)
{
    $data = [];

    // --- Guard session (opsional)
    $user_id  = $this->session->userdata('user_id');
    $user_type = $this->session->userdata('user_type');

    // --- Handle submit update
    if ($this->input->post('update')) {
        // Validasi server-side
        $pass1 = $this->input->post('XPassword');
        $pass2 = $this->input->post('XPassword2');
        if ($pass1 === null || $pass2 === null || $pass1 !== $pass2) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Konfirmasi password tidak cocok.</div>');
            redirect('Setting/User/edit/' . urlencode($userid));
            return;
        }

        // Normalisasi angka limit (hapus titik ribuan)
        $limit = preg_replace('/\./', '', (string)$this->input->post('limit'));

        // Payload konsisten dengan "add"
        $payload = [
            'userid'       => $this->input->post('Userid'),        // wajib
            'xpassword'    => $pass1,                               // plain sesuai API saat add
            'nama'         => $this->input->post('Nama'),
            'tgl_aktif'    => $this->input->post('Tgl_aktif'),
            'aktif_ps'     => $this->input->post('aktif_ps'),
            'status_ps'    => $this->input->post('status_ps'),
            'posisi'       => $this->input->post('posisi'),
            'depot_comm'   => $this->input->post('depot_comm'),
            'depot_atm'    => $this->input->post('depot_atm'),
            'kd_rcc'       => $this->input->post('kd_rcc'),
            'kd_depo'      => $this->input->post('kd_depo'),
            'depo'         => $this->input->post('pengelola_atm'),
            'limit'        => $limit,
            'email'        => $this->input->post('email'),
            'email_verified' => $this->input->post('email_verified'),
            'last_session'        => $this->input->post('last_session'),
        ];

        // Khusus posisi nasabah (bila dipakai di masa depan)
        $posisi = strtolower((string)$this->input->post('posisi'));
        if ($posisi === 'nasabah') {
            $posisi_nasabah = strtolower((string)$this->input->post('posisi_nasabah'));
            if ($posisi_nasabah === 'kantor pusat') {
                $payload['kd_group'] = $this->input->post('kd_group');
            } elseif ($posisi_nasabah === 'kantor cabang') {
                $payload['kd_group']     = $this->input->post('kd_group');
                $payload['kd_corporate'] = $this->input->post('kd_corporate');
            } else {
                $payload['kd_group']     = $this->input->post('kd_group');
                $payload['kd_corporate'] = $this->input->post('kd_corporate');
                $payload['kd_cashpoint'] = $this->input->post('kd_cashpoint');
            }
        }

        // Panggil API update
        $url    = '/api/v1/user_update';
        $result = $this->jalinapi->postDataFromApi($url, $payload);
        $dt     = json_decode($result);

        if (is_object($dt) && property_exists($dt, 'status') && $dt->status === 'success') {
            $this->jalinapi->audit("UPDATING DATA SUCCESS", "USER", $user_id);
            $this->session->set_flashdata('message', '<div class="alert alert-success">User berhasil diperbarui.</div>');
            // #region agent log
            file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-70fab4.log', json_encode([
                'sessionId' => '70fab4',
                'runId' => 'post-fix',
                'hypothesisId' => 'A',
                'location' => 'Setting/User.php:edit',
                'message' => 'user_edit_success_redirect',
                'data' => ['target' => 'Setting/User', 'edited_userid' => $this->input->post('Userid')],
                'timestamp' => round(microtime(true) * 1000),
            ]) . "\n", FILE_APPEND);
            // #endregion
            redirect('Setting/User', 'refresh');
            return;
        } else {
            $this->jalinapi->audit("UPDATING DATA FAILED", "USER", $user_id);
            $msg = !empty($dt->message) ? htmlspecialchars($dt->message) : 'Gagal update user.';
            $this->session->set_flashdata('message', '<div class="alert alert-danger">'.$msg.'</div>');
            redirect('Setting/User/edit/' . urlencode($userid));
            return;
        }
    }

    // --- Load detail user berdasarkan param route ($userid)
    $paramId = ['userid' => $userid];

    // Detail user
    $url      = '/api/v1/user_detail';
    $result   = $this->jalinapi->getDataFromApi($url, $paramId);
    $data['detail'] = $result;

    // Dropdowns (konsisten dengan halaman add)
    $var = []; // filter opsional
    $url = '/api/v1/user';
    $data['list'] = $this->jalinapi->getDataFromApi($url, $var);

    $url = '/api/v1/com/cif/list';
    $dt  = json_decode($this->jalinapi->getDataFromApi($url, $var));
    $data['cif'] = $dt->data ?? [];

    $url = '/api/v1/com/master_bank/list';
    $dt  = json_decode($this->jalinapi->getDataFromApi($url, $var));
    $data['bank'] = $dt->data ?? [];

    $url = '/api/v1/com/master_pjpur_pusat/list';
    $dt  = json_decode($this->jalinapi->getDataFromApi($url, $var));
    $data['pjpur_pusat'] = $dt->data ?? [];

    $url = '/api/v1/com/master_pjpur/list';
    $dt  = json_decode($this->jalinapi->getDataFromApi($url, $var));
    $data['pjpur'] = $dt->data ?? [];

    // Data tambahan untuk view (opsional)
    $url = '/api/v1/user_update_delete';
    $data['depot'] = $this->jalinapi->getDataFromApi($url, $paramId);

    // Render
    $this->load->view('templates/page_header');
    $this->load->view('templates/page_sidebar', $data);
    $this->load->view('Setting/User_edit', $data);
    $this->load->view('templates/page_footer');
}



	

	public function editX($userid)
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

				'xpassword' => $this->input->post('xpassword'),
				'nama' => $this->input->post('nama'),
				'edt' => $this->input->post('edt'),
				'inputx' => $this->input->post('inputx'),
				'inps' => $this->input->post('inps'),
				'edps' => $this->input->post('edps'),
				'tbl' => $this->input->post('tbl'),
				'approved' => $this->input->post('approved'),
				'atm' => $this->input->post('atm'),
				'branch' => $this->input->post('branch'),
				'commercial' => $this->input->post('commercial'),
				'tgl_buka' => $this->input->post('tgl_buka'),
				'tgl_aktif' => $this->input->post('tgl_aktif'),
				'aktif_ps' => $this->input->post('aktif_ps'),
				'status_ps' => $this->input->post('status_ps'),
				'access' => $this->input->post('access'),
				'posisi' => $this->input->post('posisi'),
				'depot_comm' => $this->input->post('depot_comm'),
				'nama_dpt_comm' => $this->input->post('nama_dpt_comm'),
				'depot_atm' => $this->input->post('depot_atm'),
				'nama_dpt_atm' => $this->input->post('nama_dpt_atm'),
				'rcc' => $this->input->post('rcc'),
				'nama_rcc' => $this->input->post('nama_rcc'),
				'kd_depo' => $this->input->post('kd_depo'),
				'nama_depo' => $this->input->post('nama_depo'),
				'depo' => $this->input->post('depo'),
				'kd_rcc' => $this->input->post('kd_rcc'),
				'aut' => $this->input->post('aut'),
				'kode_bank' => $this->input->post('kode_bank'),
				'nama_bank' => $this->input->post('nama_bank'),
				'limmit' => $this->input->post('limmit'),
				'email' => $this->input->post('email'),

			);

			$url = '/api/v1/user_update';
			$result = $this->jalinapi->postDataFromApi($url, $data);

			//var_dump($result);
			$dt = json_decode($result);
			if ($dt->status == 'success') {
				// redirect('/atm/Rincian_transaksi', 'refresh');
			}

		}

		$uss = $userid;
		$data = array(
				'userid' => $uss,
			);


		
		$var = array();

		$uiid = $this->input->get('userid');
		if (isset($uiid)) {
			$var['userid'] = $this->input->get('userid');
		}

		$url = '/api/v1/user';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['list'] = $result;
		$url = '/api/v1/com/cif/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$dt = json_decode($result);
		$data['cif'] = $dt->data;
		$url = '/api/v1/com/master_bank/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$dt = json_decode($result);
		$data['bank'] = $dt->data;
		$url = '/api/v1/com/master_pjpur_pusat/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$dt = json_decode($result);
		$data['pjpur_pusat'] = $dt->data;
		$url = '/api/v1/com/master_pjpur/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$dt = json_decode($result);
		$data['pjpur'] = $dt->data;
		

		$url = '/api/v1/user_update_delete';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['depot'] = $result;

		
		$url = '/api/v1/user_detail';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		//var_dump($result);
		$data['detail'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('Setting/User_edit', $data);
		$this->load->view('templates/page_footer');


	}


	public function view($userid)
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$paramId = ['userid' => $userid];

		$url = '/api/v1/user_detail';
		$result = $this->jalinapi->getDataFromApi($url, $paramId);
		$data['detail'] = $result;
		$__detailObj = json_decode($result);

		$var = [];
		$url = '/api/v1/com/master_bank/list';
		$dt = json_decode($this->jalinapi->getDataFromApi($url, $var));
		$data['bank'] = $dt->data ?? [];

		$url = '/api/v1/com/master_pjpur_pusat/list';
		$dt = json_decode($this->jalinapi->getDataFromApi($url, $var));
		$data['pjpur_pusat'] = $dt->data ?? [];

		$url = '/api/v1/com/master_pjpur/list';
		$dt = json_decode($this->jalinapi->getDataFromApi($url, $var));
		$data['pjpur'] = $dt->data ?? [];

		// #region agent log
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-70fab4.log', json_encode([
			'sessionId' => '70fab4',
			'runId' => 'user-view',
			'hypothesisId' => 'A',
			'location' => 'Setting/User.php:view',
			'message' => 'user_view_detail',
			'data' => [
				'userid' => $userid,
				'apiStatus' => is_object($__detailObj) ? ($__detailObj->status ?? null) : null,
				'dataRows' => (is_object($__detailObj) && isset($__detailObj->data) && is_array($__detailObj->data)) ? count($__detailObj->data) : 0,
				'hasEmail' => (is_object($__detailObj) && !empty($__detailObj->data) && is_array($__detailObj->data) && !empty($__detailObj->data[0]->email)),
			],
			'timestamp' => round(microtime(true) * 1000),
		]) . "\n", FILE_APPEND);
		// #endregion

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('Setting/User_view', $data);
		$this->load->view('templates/page_footer');


	}



}
