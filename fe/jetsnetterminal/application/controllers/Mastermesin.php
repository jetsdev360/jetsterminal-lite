<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Mastermesin extends CI_Controller {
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
		if(isset($adds))
        {
          
        // Data yang akan dikirimkan dalam bentuk array
        $data = array(
            'cashpoint_id'=>$this->input->post('cashpoint_id'), 
			'cashpoint_name'=>$this->input->post('cashpoint_name'), 
            'bank'=>$this->input->post('bank'),
            'merk'=>$this->input->post('merk'),
            'jenis'=>$this->input->post('jenis'),
            'denom'=>$this->input->post('denom'),
            'lembar'=>str_replace('.','', $this->input->post('lembar')),
            'max_nominal'=>str_replace('.','', $this->input->post('max_nominal')),
            'alamat1'=>$this->input->post('alamat1'),   
            'alamat2'=>$this->input->post('alamat2'),
            'alamat3'=>$this->input->post('alamat3'),
			'kode_pos'=>$this->input->post('kode_pos'),
			'depot_id'=>$this->input->post('depot_id'),
			'date_status'=>$this->input->post('date_status'),
			'status'=>$this->input->post('status'),
			'id_atm_lama'=>$this->input->post('id_atm_lama'),
			'info1'=>$this->input->post('info1'),
			'info2'=>$this->input->post('info2'),
			'info3'=>$this->input->post('info3'),
			'info4'=>$this->input->post('info4'),
			'info5'=>$this->input->post('info5'),
			'servicer'=>$this->input->post('servicer'),
			'sentra_kas'=>$this->input->post('sentra_kas'),
			'tipe_merk'=>$this->input->post('tipe_merk'),
			'depot'=>$this->input->post('depot'),
        );
		
		$url = '/api/v1/com/master_mesin/insert';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		//var_dump($result);
		$dt = json_decode($result);

		 if (is_object($dt) && property_exists($dt, 'status') && $dt->status == 'success') {
        $activities = "INSERTING DATA SUCCESS"; // ACTIVITY
        $module = "MASTER MESIN"; // MODUL
        $id = $this->session->userdata('user_id');
        $this->jalinapi->audit($activities, $module, $id);

        // Redirect setelah insert berhasil
        redirect('Mastermesin', 'refresh');
      } else {
        $activities = "INSERTING DATA FAILED";
        $module = "MASTER MESIN";
        $id = $this->session->userdata('user_id');
        $this->jalinapi->audit($activities, $module, $id);
      }
        }

        $ganti = $this->input->post('ganti_mesin');
        if (isset($ganti)) {
            $denomBaru = $this->input->post('denom_baru');
            if ($denomBaru === null || $denomBaru === false || $denomBaru === '') {
                $denomBaru = $this->input->post('denom');
            }
            $denomClean = preg_replace('/[^0-9]/', '', (string) $denomBaru);
            if ($denomClean === '' || !in_array($denomClean, array('50000', '100000'), true)) {
                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">Denom baru wajib dipilih (50.000 atau 100.000).</div>'
                );
                redirect('Mastermesin', 'refresh');
                return;
            }
            $data = array(
                'cashpoint_id' => $this->input->post('cashpoint_id'),
                'tipe_merk' => $this->input->post('tipe_merk'),
                'merk' => $this->input->post('merk'),
                'denom_baru' => $denomClean,
                'denom' => $denomClean,
                'start_date' => $this->input->post('start_date'),
            );
            $url = '/api/v1/com/master_mesin/ganti_mesin';
            $result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
            $dt = json_decode($result);
            if (is_object($dt) && property_exists($dt, 'status') && $dt->status == 'success') {
                $successMsg = 'Ganti mesin berhasil.';
                if (!empty($dt->message)) {
                    $successMsg = $dt->message;
                }
                $this->session->set_flashdata('message', '<div class="alert alert-success">' . htmlspecialchars($successMsg) . '</div>');
                $activities = "GANTI MESIN SUCCESS";
            } else {
                $msg = 'Ganti mesin gagal';
                if (is_object($dt)) {
                    if (!empty($dt->message)) {
                        $msg = $dt->message;
                    } elseif (!empty($dt->error)) {
                        $msg = $dt->error;
                    }
                } elseif (is_string($result) && trim($result) !== '') {
                    if (stripos($result, '404 Not Found') !== false) {
                        $apiBase = rtrim($this->config->item('base_api'), '/');
                        $msg = 'API endpoint ganti_mesin tidak ditemukan di ' . $apiBase
                            . '. Restart Flask API: scripts\\start-api.ps1 (pastikan base_api = http://127.0.0.1:8200/)';
                    } else {
                        $msg = trim($result);
                    }
                }
                $this->session->set_flashdata('message', '<div class="alert alert-danger">' . htmlspecialchars($msg) . '</div>');
                $activities = "GANTI MESIN FAILED";
            }
            $module = "MASTER MESIN";
            $id = $this->session->userdata('user_id');
            $this->jalinapi->audit($activities, $module, $id);
            redirect('Mastermesin', 'refresh');
        }

		// #region agent log
		$__mmDbgT0 = microtime(true);
		$__mmDbgLog = function ($message, $data = array(), $hypothesisId = 'A') {
			file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-70fab4.log', json_encode(array(
				'sessionId' => '70fab4',
				'runId' => 'mastermesin-debug',
				'hypothesisId' => $hypothesisId,
				'location' => 'Mastermesin.php:index',
				'message' => $message,
				'data' => $data,
				'timestamp' => round(microtime(true) * 1000),
			)) . "\n", FILE_APPEND);
		};
		$__mmDbgLog('controller_api_phase_start', array());
		// #endregion

		$var = array();
		$kit = $this->input->get('depot_id');
		if (isset($kit)) {
			$var['depot_id'] = $this->input->get('depot_id');
		}

		$url = '/api/v1/com/master_pjpur_pusat/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['depot'] = $result;
		$__depotDt = json_decode($result);

		$url = '/api/v1/com/master_pjpur_pusat/listServicer';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['servicer'] = $result;
		$__servicerDt = json_decode($result);

		$kode_bank = $this->session->userdata('kode_bank');
		$kb = substr($kode_bank, -2); // Mengambil 2 angka terakhir
		$data['kd_bank'] = "T" .$kb;
		$data['bank_default_kode'] = trim((string) $kode_bank);

		$this->_loadDaftarBankData($data, $var);

		$url = '/api/v1/com/master_bank/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['sentrakas'] = $result;

		$url = '/api/v1/com/master_mesin/tipe_merk';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['tipemerk'] = $result;
		 
		$url = '/api/v1/com/master_mesin/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$dt = json_decode($result);
		$data['list'] = $result;

		// #region agent log
		$__listRows = (is_object($dt) && isset($dt->data) && is_array($dt->data)) ? count($dt->data) : 0;
		$__mmDbgLog('controller_api_phase_complete', array(
			'ms' => round((microtime(true) - $__mmDbgT0) * 1000, 2),
			'listRows' => $__listRows,
			'listBytes' => is_string($result) ? strlen($result) : 0,
			'depotRows' => (is_object($__depotDt) && isset($__depotDt->data) && is_array($__depotDt->data)) ? count($__depotDt->data) : 0,
			'servicerRows' => (is_object($__servicerDt) && isset($__servicerDt->data) && is_array($__servicerDt->data)) ? count($__servicerDt->data) : 0,
			'kd_depo_session' => $this->session->userdata('kd_depo'),
		), 'B');
		// #endregion
		
		//if ($dt->status != "success") {
		if (!$this->session->userdata('user_id')) {

			if (isset($_COOKIE["user_id"]) && isset($_COOKIE["xpassword"]) && isset($_COOKIE["access_token"])) {
				$id = $_COOKIE["user_id"];
				$pass = $_COOKIE["xpassword"];
				$tok = $_COOKIE["access_token"];
				$data = array('user_id' => $id,'password' => $pass);
				
				// Call logout API
				$url = '/api/v3/logout';
				$result = $this->jalinapi->postDataFromApi($url, $data, $tok);
				
				// Clear cookies
				setcookie("user_id", "", time() - 3600, "/");
				setcookie("xpassword", "", time() - 3600, "/");
				setcookie("access_token", "", time() - 3600, "/");
			}

		//$this->session->sess_destroy();
		$this->session->set_flashdata('msg', 'API Session Expired Or No Session Existed!');
		redirect('Auth');
		} 

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('mastermesin',$data);	
        $this->load->view('templates/page_footer');

		// #region agent log
		if (isset($__mmDbgLog)) {
			$__mmDbgLog('controller_views_complete', array(
				'msTotal' => round((microtime(true) - $__mmDbgT0) * 1000, 2),
			), 'D');
		}
		// #endregion	

		$dlt= $this->input->post('delete');
		if(isset($dlt))
        {
			$data = array(
				'cashpoint_id'=>$this->input->post('cashpoint_id'),
				'record_id'=>$this->input->post('record_id'),
			);
			
			$url = '/api/v1/com/master_mesin/delete';
			$result = $this->jalinapi->postDataFromApi($url, $data);	
			
			//var_dump($result);
			$dt = json_decode($result);
			// if($dt->status=='success')
			// {
			    redirect('Mastermesin', 'refresh');
			   
		//	}
        }

    }

	public function getDepotByServicer() {

   $varser['servicer'] = $_SESSION['servicer'];
		$url = '/api/v1/com/master_pjpur_pusat/listLock';
		$result = $this->jalinapi->postDataFromApi($url, $varser, $this->session->userdata('access_token'));
		$data['depot'] = $result;

		$this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('mastermesin',$data);	
        $this->load->view('templates/page_footer');	
}


    public function add()
	{

        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');
        
        $kit= $this->input->post('cashpoint_id');
if(isset($kit))
        {
    
            /* Endpoint */
            $url = 'http://203.194.113.231:8000/api/v1/user';
            /* eCurl */
            $curl = curl_init($url);
            /* Data */
            $data = [
                'alokasi'=>$this->input->post('alokasi'), 
                'funding_source'=>$this->input->post('funding_source'),
                'pemenuhan'=>$this->input->post('pemenuhan'),
                'uang_diangkut'=>$this->input->post('uang_diangkut'),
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

        $cis= $this->input->get('cashpoint_id');
if(isset($cis))
        {
            $var = $var.'&cashpoint_id='.$this->input->get('cashpoint_id');
        }

        // GET DEPOT LIST

        
        $result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?'.$var);
        $data['list']= $result;
        //var_dump($result);

        //$data['userPermission'] = $userPermission;
       // $data['list'] = $this->Model_device->List();
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);

        $this->load->view('mastermesin',$data);	


        $this->load->view('templates/page_footer');	

    }

	 public function edit()
	{
		
		$data = array();
		
		
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

        $upd = $this->input->post('update');
if(isset($upd))
        {
            $tipeAsal = trim((string) $this->input->post('tipe_merk_asal'));
            $denomAsal = preg_replace('/[^0-9]/', '', (string) $this->input->post('denom_asal'));
            $tipeBaru = trim((string) $this->input->post('tipe_merk'));
            $denomBaru = preg_replace('/[^0-9]/', '', (string) $this->input->post('denom'));
            $startDate = $this->input->post('date_status');
            if (empty($startDate)) {
                $startDate = date('Y-m-d');
            }
            $dateStatus = $this->input->post('date_status');
            if (empty($dateStatus)) {
                $dateStatus = $startDate;
            }

            $needGanti = ($tipeBaru !== $tipeAsal) || ($denomBaru !== $denomAsal);
            if ($needGanti) {
                if ($denomBaru === '' || !in_array($denomBaru, array('50000', '100000'), true)) {
                    $this->session->set_flashdata(
                        'message',
                        '<div class="alert alert-danger">Denom tidak valid untuk Ganti Mesin.</div>'
                    );
                    redirect('Mastermesin/edit?cashpoint_id=' . urlencode($this->input->post('cashpoint_id')));
                    return;
                }
                $gantiData = array(
                    'cashpoint_id' => $this->input->post('cashpoint_id'),
                    'tipe_merk' => $tipeBaru,
                    'merk' => $this->input->post('merk'),
                    'denom_baru' => $denomBaru,
                    'denom' => $denomBaru,
                    'start_date' => $startDate,
                );
                $gantiResult = $this->jalinapi->postDataFromApi(
                    '/api/v1/com/master_mesin/ganti_mesin',
                    $gantiData,
                    $this->session->userdata('access_token')
                );
                $gantiDt = json_decode($gantiResult);
                if (!is_object($gantiDt) || !property_exists($gantiDt, 'status') || $gantiDt->status != 'success') {
                    $msg = 'Ganti mesin gagal';
                    if (is_object($gantiDt) && !empty($gantiDt->message)) {
                        $msg = $gantiDt->message;
                    } elseif (is_object($gantiDt) && !empty($gantiDt->error)) {
                        $msg = $gantiDt->error;
                    }
                    $this->session->set_flashdata(
                        'message',
                        '<div class="alert alert-danger">' . htmlspecialchars($msg) . '</div>'
                    );
                    redirect('Mastermesin/edit?cashpoint_id=' . urlencode($this->input->post('cashpoint_id')));
                    return;
                }
            }

			$data = array(
			'cashpoint_id'=>$this->input->post('cashpoint_id'), 
			'cashpoint_name'=>$this->input->post('cashpoint_name'), 
            'bank'=>$this->input->post('bank'),
            'merk'=>$this->input->post('merk'),
            'jenis'=>$this->input->post('jenis'),
            'denom'=>$denomBaru !== '' ? $denomBaru : $this->input->post('denom'),
            'lembar'=>str_replace('.','', $this->input->post('lembar')),
            'max_nominal'=>str_replace('.','', $this->input->post('max_nominal')),
            'alamat1'=>$this->input->post('alamat1'),   
            'alamat2'=>$this->input->post('alamat2'),
            'alamat3'=>$this->input->post('alamat3'),
			'kode_pos'=>$this->input->post('kode_pos'),
			'depot_id'=>$this->input->post('depot_id'),
			'date_status'=>$dateStatus,
			'status'=>$this->input->post('status'),
			'id_atm_lama'=>$this->input->post('id_atm_lama'),
			'info1'=>$this->input->post('info1'),
			'info2'=>$this->input->post('info2'),
			'info3'=>$this->input->post('info3'),
			'info4'=>$this->input->post('info4'),
			'info5'=>$this->input->post('info5'),
			'servicer'=>$this->input->post('servicer'),
			'sentra_kas'=>$this->input->post('sentra_kas'),
			'tipe_merk'=>$tipeBaru,
			'depot'=>$this->input->post('depot'),
			);
			if (!$needGanti) {
				$data['record_id'] = $this->input->post('record_id');
				$data['original_cashpoint_id'] = $this->input->post('original_cashpoint_id');
			}
			
			$url = '/api/v1/com/master_mesin/update';
			$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));	

			$dt = json_decode($result);
            if (is_object($dt) && property_exists($dt, 'status') && $dt->status == 'success') {
                $successMsg = 'Update berhasil.';
                if ($needGanti && is_object($gantiDt) && !empty($gantiDt->message)) {
                    $successMsg = $gantiDt->message . ' Data lainnya diperbarui.';
                }
                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-success">' . htmlspecialchars($successMsg) . '</div>'
                );
            } else {
                $msg = 'Update gagal';
                if (is_object($dt) && !empty($dt->message)) {
                    $msg = $dt->message;
                } elseif (is_object($dt) && !empty($dt->error)) {
                    $msg = $dt->error;
                } elseif (is_string($result) && trim($result) !== '') {
                    if (stripos($result, '<html') !== false || stripos($result, '500 Internal') !== false) {
                        $msg = 'Update gagal: error server API. Pastikan Flask API sudah di-restart.';
                    } else {
                        $msg = trim($result);
                    }
                }
                if ($needGanti && isset($gantiDt) && is_object($gantiDt) && $gantiDt->status == 'success') {
                    $msg .= ' (Ganti mesin sudah berhasil, silakan cek data di list.)';
                }
                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">' . htmlspecialchars($msg) . '</div>'
                );
            }
			redirect('Mastermesin', 'refresh');
            return;

        }

		
		$cis= $this->input->get('cashpoint_id');
if(isset($cis))
        {
            $data['cashpoint_id'] = $this->input->get('cashpoint_id');
        }
		if ($this->input->get('record_id')) {
			$data['record_id'] = $this->input->get('record_id');
		}

		$url = '/api/v1/com/master_mesin/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));	
		$dt = json_decode($result);

		if (!is_object($dt) || $dt->status != "success") {
			if (!$this->session->userdata('user_id')) {
				$this->session->set_flashdata('msg', 'API Session Expired Or No Session Existed!');
				redirect('Auth');
			}
			$this->session->set_flashdata('message', '<div class="alert alert-danger">Data mesin tidak ditemukan atau API gagal.</div>');
			redirect('Mastermesin');
		}

		$data['detail']= $result;

		$var = array();
		$url = '/api/v1/com/master_pjpur_pusat/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['depot'] = $result;
		$__editDepotDt = json_decode($result);

		$url = '/api/v1/com/master_pjpur_pusat/listServicer';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['servicer'] = $result;
		$__editServicerDt = json_decode($result);

		$url = '/api/v1/com/master_bank/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['sentrakas'] = $result;
		$__editSentraDt = json_decode($result);

		$this->_loadDaftarBankData($data, $var);
		$storedBank = isset($dt->data[0]->bank) ? $dt->data[0]->bank : '';
		$url = '/api/v1/com/master_bank/listBank';
		$listBankResult = $this->jalinapi->getDataFromApi($url, $var);
		$data['bank_selected_kode'] = $this->_resolveBankSelectionKode(
			$storedBank,
			$data['daftar_bank'],
			$listBankResult
		);

		$url = '/api/v1/com/master_mesin/tipe_merk';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['tipemerk'] = $result;

		// #region agent log
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-d060dd.log', json_encode(array(
			'sessionId' => 'd060dd',
			'runId' => 'post-fix',
			'hypothesisId' => 'H2-H4',
			'location' => 'Mastermesin.php:edit',
			'message' => 'bank_dropdown_edit_resolve',
			'data' => array(
				'cashpoint_id' => $data['cashpoint_id'] ?? null,
				'stored_bank' => $storedBank,
				'bank_selected_kode' => $data['bank_selected_kode'],
				'daftar_bank_rows' => (isset($data['daftar_bank']) && is_string($data['daftar_bank'])) ? count(json_decode($data['daftar_bank'])->data ?? array()) : 0,
			),
			'timestamp' => round(microtime(true) * 1000),
		)) . "\n", FILE_APPEND);
		// #endregion

		// #region agent log
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-70fab4.log', json_encode([
			'sessionId' => '70fab4',
			'runId' => 'mastermesin-edit',
			'hypothesisId' => 'A',
			'location' => 'Mastermesin.php:edit',
			'message' => 'edit_dropdown_counts',
			'data' => [
				'cashpoint_id' => $data['cashpoint_id'] ?? null,
				'depotRows' => (is_object($__editDepotDt) && isset($__editDepotDt->data) && is_array($__editDepotDt->data)) ? count($__editDepotDt->data) : 0,
				'servicerRows' => (is_object($__editServicerDt) && isset($__editServicerDt->data) && is_array($__editServicerDt->data)) ? count($__editServicerDt->data) : 0,
				'sentraRows' => (is_object($__editSentraDt) && isset($__editSentraDt->data) && is_array($__editSentraDt->data)) ? count($__editSentraDt->data) : 0,
			],
			'timestamp' => round(microtime(true) * 1000),
		]) . "\n", FILE_APPEND);
		// #endregion

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('mastermesin_edit',$data);	
        $this->load->view('templates/page_footer');	

    }

	public function view()
	{

		$data = array();


		$user_id = $this->session->userdata('user_id');
		$user_type = $this->session->userdata('user_type');

		$cis= $this->input->get('cashpoint_id');
if(isset($cis))
        {
            $data['cashpoint_id'] = $this->input->get('cashpoint_id');
        }

		$url = '/api/v1/com/master_mesin/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));
		$dt = json_decode($result);

		if (!is_object($dt) || $dt->status != "success") {
			if (!$this->session->userdata('user_id')) {
				$this->session->set_flashdata('msg', 'API Session Expired Or No Session Existed!');
				redirect('Auth');
			}
			$this->session->set_flashdata('message', '<div class="alert alert-danger">Data mesin tidak ditemukan atau API gagal.</div>');
			redirect('Mastermesin');
		}

		$data['detail'] = $result;

		$var = array();
		$url = '/api/v1/com/master_pjpur_pusat/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['depot'] = $result;

		$url = '/api/v1/com/master_pjpur_pusat/listServicer';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['servicer'] = $result;

		$url = '/api/v1/com/master_bank/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['sentrakas'] = $result;

		$url = '/api/v1/com/master_mesin/tipe_merk';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['tipemerk'] = $result;

		$this->load->view('templates/page_header');
		$this->load->view('templates/page_sidebar', $data);
		$this->load->view('mastermesin_view', $data);
		$this->load->view('templates/page_footer');

	}

	public function history()
	{
		if (!$this->session->userdata('user_id')) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(array('status' => 'failed', 'message' => 'Session expired')));
			return;
		}

		$cashpoint_id = $this->input->post('cashpoint_id');
		if (empty($cashpoint_id)) {
			$cashpoint_id = $this->input->get('cashpoint_id');
		}

		$url = '/api/v1/com/master_mesin/history';
		$data = array('cashpoint_id' => $cashpoint_id);
		$result = $this->jalinapi->postDataFromApi($url, $data, $this->session->userdata('access_token'));

		$this->output
			->set_content_type('application/json')
			->set_output($result);
	}

	private function _loadDaftarBankData(&$data, $var = array())
	{
		$url = '/api/v1/com/master_bank/daftar_bank';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		$data['daftar_bank'] = $result;
		$data['bank'] = $result;

		$dt = json_decode($result);
		$rows = (is_object($dt) && isset($dt->data) && is_array($dt->data)) ? count($dt->data) : 0;
		$sample = array();
		if ($rows > 0) {
			foreach (array_slice($dt->data, 0, 3) as $row) {
				$sample[] = array(
					'kode_bank' => isset($row->kode_bank) ? $row->kode_bank : null,
					'nama_bank' => isset($row->nama_bank) ? $row->nama_bank : null,
				);
			}
		}

		// #region agent log
		@file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-d060dd.log', json_encode(array(
			'sessionId' => 'd060dd',
			'runId' => 'post-fix',
			'hypothesisId' => 'H1-H2',
			'location' => 'Mastermesin.php:_loadDaftarBankData',
			'message' => 'daftar_bank_loaded',
			'data' => array(
				'userid' => $this->session->userdata('user_id'),
				'session_kode_bank' => $this->session->userdata('kode_bank'),
				'daftar_bank_rows' => $rows,
				'sample' => $sample,
			),
			'timestamp' => round(microtime(true) * 1000),
		)) . "\n", FILE_APPEND);
		// #endregion
	}

	private function _resolveBankSelectionKode($storedBank, $daftarBankJson, $listBankJson = null)
	{
		$stored = trim((string) $storedBank);
		if ($stored === '') {
			return '';
		}

		$daftar = json_decode($daftarBankJson);
		if ($daftar && isset($daftar->data) && is_array($daftar->data)) {
			foreach ($daftar->data as $row) {
				if (isset($row->kode_bank) && (string) $row->kode_bank === $stored) {
					return $stored;
				}
			}
		}

		if ($listBankJson) {
			$listBank = json_decode($listBankJson);
			if ($listBank && isset($listBank->data) && is_array($listBank->data)) {
				foreach ($listBank->data as $row) {
					if (isset($row->singkatan) && (string) $row->singkatan === $stored && !empty($row->kode_bank)) {
						return (string) $row->kode_bank;
					}
				}
			}
		}

		return $stored;
	}

}
