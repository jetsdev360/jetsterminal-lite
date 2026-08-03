<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class PersetujuanOrderpengisianatm extends CI_Controller {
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
		$ssr = $this->input->post('Search');
		$session_kd_rcc = $this->session->userdata('kd_rcc');
		$session_kode_bank = $this->session->userdata('kode_bank');
		$session_posisi = strtolower((string)$this->session->userdata('posisi'));

		if(isset($_POST['delete']))
        {
			$order_id = $this->input->post('id');
			$ref_order = $this->input->post('ref_order');
			$posisi = strtolower((string)$this->session->userdata('posisi'));
			$status_ps = strtolower((string)$this->session->userdata('status_ps'));
			$token = $this->session->userdata('access_token');
			$ok = false;
			if ($posisi === 'pjpur' && in_array($status_ps, ['supervisor', 'operator'], true)) {
				$result = $this->jalinapi->postDataFromApi(
					'/api/v1/com/master_order_atm/reject',
					array('id' => $order_id),
					$token
				);
				$dt = json_decode($result);
				$ok = $dt && isset($dt->status) && $dt->status === 'success';
				if (!$ok && !empty($ref_order)) {
					$result = $this->jalinapi->postDataFromApi(
						'/api/v1/change_status_atm_terima',
						array(
							'field_content' => $ref_order,
							'table' => 'tbl_master_order_atm',
							'field' => 'ref_order',
							'status' => '0',
							'status_order' => 'REJECTED',
							'status_isi' => '0',
						),
						$token
					);
					$dt = json_decode($result);
					$ok = $dt && isset($dt->status) && $dt->status === 'success';
				}
			} else {
				$result = $this->jalinapi->postDataFromApi(
					'/api/v1/com/master_order_atm/delete',
					array('id' => $order_id),
					$token
				);
				$dt = json_decode($result);
				$ok = $dt && isset($dt->status) && $dt->status === 'success';
			}
			// #region agent log
			file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-eb5c7c.log', json_encode([
				'sessionId' => 'eb5c7c',
				'timestamp' => round(microtime(true) * 1000),
				'location' => 'PersetujuanOrderpengisianatm.php:index',
				'message' => 'delete_or_reject_result',
				'data' => [
					'id' => $order_id,
					'ref_order' => $ref_order,
					'posisi' => $posisi,
					'status_ps' => $status_ps,
					'ok' => $ok,
				],
				'hypothesisId' => 'H1',
				'runId' => 'reject-fix',
			]) . "\n", FILE_APPEND);
			// #endregion
			if ($ok) {
				$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Order berhasil ditolak (REJECTED).</div>');
			} else {
				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Gagal menolak order. Silakan coba lagi.</div>');
			}
			redirect('PersetujuanOrderpengisianatm', 'refresh');
			return;
        }
		
		if(isset($ssr))
        {
            $data = array(
                'kd_rcc'=>$session_kd_rcc,
                'kode_bank'=>$session_kode_bank,
                'pjpur'=>$this->session->userdata('depot_atm'),
                'due_date'=>$this->input->post('due_date'),
				'selected'=>$this->input->post('selected'),
				'test'=>$this->input->post('test'),
				'bb'=>$this->input->post('bb'),
                'depot_id'=>$this->input->post('pjpur'),);
            
        }else{
            $data = array(
                'kd_rcc'=>$session_kd_rcc,
                'kode_bank'=>$session_kode_bank,
                'pjpur'=>$this->session->userdata('depot_atm'),);
            
        }
		 
		$url = '/api/v1/com/master_order_atm/search';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$data['list'] = $result;
		$data['session_kd_rcc'] = $session_kd_rcc;
		$data['session_posisi'] = $session_posisi;

		// #region agent log
		$listDecoded = json_decode($result);
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-549cc7.log', json_encode([
			'sessionId' => '549cc7',
			'timestamp' => round(microtime(true) * 1000),
			'location' => 'PersetujuanOrderpengisianatm.php:index',
			'message' => 'persetujuan_search_context',
			'data' => [
				'user_id' => $user_id,
				'posisi' => $session_posisi,
				'kd_rcc' => $session_kd_rcc,
				'kode_bank' => $session_kode_bank,
				'search_params' => $data,
				'list_count' => (is_object($listDecoded) && isset($listDecoded->data) && is_array($listDecoded->data)) ? count($listDecoded->data) : null,
				'list_status' => (is_object($listDecoded) && isset($listDecoded->status)) ? $listDecoded->status : null,
			],
			'hypothesisId' => 'H2',
			'runId' => 'persetujuan-search',
		]) . "\n", FILE_APPEND);
		// #endregion

		$var = array();
		$url = '/api/v1/com/master_mesin/list';
		$result = $this->jalinapi->getDataFromApi($url, $var);
		//var_dump($result);
		$data['mesin'] = $result;

		$url = '/api/v1/com/master_pjpur/list';
		$result = $this->jalinapi->getDataFromApi($url, []);
		$data['pjpur'] = $result;

		$this->load->view('templates/page_header');	
		$this->load->view('templates/page_sidebar',$data);
		// if ($this->session->userdata('posisi')== 'PJPUR' && $this->session->userdata('status_ps')== 'SUPERVISOR' ) {
		// 		$this->load->view('persetujuanorderpengisianatm',$data);
		// } else {
			   
		// 		$this->load->view('persetujuanorderpengisianatm_depo',$data);	
				
		// }
		$data['show_delete_button'] = false;

		// #region agent log
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', json_encode([
			'sessionId' => 'fb0872',
			'runId' => 'hide-delete-btn',
			'hypothesisId' => 'H1',
			'location' => 'PersetujuanOrderpengisianatm.php:index',
			'message' => 'render_persetujuan_list',
			'data' => [
				'show_delete_button' => false,
				'posisi' => $session_posisi,
			],
			'timestamp' => round(microtime(true) * 1000),
		]) . "\n", FILE_APPEND);
		// #endregion

		$this->load->view('persetujuanorderpengisianatm',$data);
		$this->load->view('templates/page_footer');	
       



    }

public function approveall_new(){
		
	$data = array();
	
	
	$user_id = $this->session->userdata('user_id');
	$user_type = $this->session->userdata('user_type');
		// var_dump($ss);
		// 		exit;

      
	$ssr = $this->input->post('Approveall');
		
		if(isset($ssr))
        {
            $data = array(
               // 'selected'=>$this->input->post('selected'),
				'app'=>$this->input->post('Approveall'),
				'bb'=>$this->input->post('bb'),
				'test'=>$this->input->post('test'),
				'selectedMachines'=>$this->input->post('selectedMachines'),
				
			);
				
            
        }
		$url = '/api/v1/com/master_order_atm/approveAll';
		$result = $this->jalinapi->getDataFromApi($url, $data);
			//var_dump($result);
			    redirect('PersetujuanOrderpengisianatm');
			

    }

// public function approveall() {
//     $selectedMachines = $this->input->post('selected_machines');
    
//     if (is_array($selectedMachines) && !empty($selectedMachines)) {
//         $quotedMachines = array_map(function ($machine) {
//             return "'" . $machine . "'";
//         }, $selectedMachines);
        
//         $data = [
//             'ref_order' => implode(',', $quotedMachines)
// 			//'ref_order' => implode(',', $selectedMachines)
// 			//'ref_order' => implode(',', $selectedMachines)
//         ];
// 	}
//         $url = '/api/v1/com/master_order_atm/approveAllb';
//         $result = $this->jalinapi->getDataFromApi($url, $data);
        
       
    
//     redirect('PersetujuanOrderpengisianatm');
// }
 
	public function approveall() {
		$selectedMachines = $this->input->post('selected_machines');

		// #region agent log
		$this->_debug_log('approveall:entry', 'approveall called', [
			'selected_count' => is_array($selectedMachines) ? count($selectedMachines) : 0,
			'ref_orders' => is_array($selectedMachines) ? $selectedMachines : []
		], 'H2');
		// #endregion

		if (!is_array($selectedMachines) || empty($selectedMachines)) {
			header('Content-Type: application/json');
			echo json_encode(['status' => 'failed', 'message' => 'Tidak ada order dipilih']);
			return;
		}

		$data = ['ref_order' => implode(',', $selectedMachines)];
		$url = '/api/v1/com/master_order_atm/approvalAll';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$dt = json_decode($result);

		// #region agent log
		$this->_debug_log('approveall:after_approval', 'approvalAll API finished', [
			'api_status' => isset($dt->status) ? $dt->status : null,
			'updated_rows' => isset($dt->updated_rows) ? $dt->updated_rows : null
		], 'H3');
		// #endregion

		// Admin online hanya di tahap CABANG, bukan PJPUR approveall
		// #region agent log
		$this->_debug_log('approveall:complete', 'approveall finished (admin online skipped for PJPUR)', [
			'posisi' => strtolower((string)$this->session->userdata('posisi')),
			'admin_online_skipped' => true
		], 'H1');
		// #endregion

		header('Content-Type: application/json');
		echo json_encode([
			'status' => ($dt && isset($dt->status)) ? $dt->status : 'failed',
			'admin_online' => []
		]);
	}

	public function approveallDepo() {
		$selectedMachines = $this->input->post('selected_machines');
		$posisi = strtolower((string)$this->session->userdata('posisi'));

		// #region agent log
		$this->_debug_log('approveallDepo:entry', 'approveallDepo called', [
			'posisi' => $posisi,
			'selected_count' => is_array($selectedMachines) ? count($selectedMachines) : 0,
			'is_cabang' => $this->_is_cabang_approver()
		], 'H2');
		// #endregion

		$data = [];
		if (is_array($selectedMachines) && !empty($selectedMachines)) {
			$data = ['ref_order' => implode(',', $selectedMachines)];
		}

		$url = '/api/v1/com/master_order_atm/approvalAllDepo';
		$result = $this->jalinapi->getDataFromApi($url, $data);
		$dt = json_decode($result);

		// #region agent log
		$this->_debug_log('approveallDepo:after_approval', 'approvalAllDepo API finished', [
			'api_status' => isset($dt->status) ? $dt->status : null,
			'updated_rows' => isset($dt->updated_rows) ? $dt->updated_rows : null
		], 'H3');
		// #endregion

		$admin_results = [];
		if ($this->_is_cabang_approver() && $dt && isset($dt->status) && $dt->status === 'success' && is_array($selectedMachines) && !empty($selectedMachines)) {
			$admin_results = $this->process_admin_online_after_approval($selectedMachines);
		}

		// #region agent log
		$this->_debug_log('approveallDepo:complete', 'approveallDepo finished', [
			'admin_online_count' => count($admin_results),
			'admin_online' => $admin_results,
			'admin_online_triggered' => $this->_is_cabang_approver()
		], 'H5');
		// #endregion

		if (!empty($admin_results)) {
			$this->_flash_admin_online_results($admin_results, 'Persetujuan');
		}

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			echo json_encode([
				'status' => ($dt && isset($dt->status)) ? $dt->status : 'failed',
				'updated_rows' => ($dt && isset($dt->updated_rows)) ? $dt->updated_rows : 0,
				'admin_online_jobs' => $admin_results,
			]);
			return;
		}

		redirect('PersetujuanOrderpengisianatm', 'refresh');
	}

	public function admin_online_status() {
		$job_ids = $this->input->get('job_ids');
		$ref_orders = $this->input->get('ref_orders');
		$params = [];
		if (!empty($job_ids)) {
			$params['job_ids'] = $job_ids;
		}
		if (!empty($ref_orders)) {
			$params['ref_orders'] = $ref_orders;
		}
		$result = $this->jalinapi->getDataFromApi('/api/v1/admin_online_status', $params);
		header('Content-Type: application/json');
		echo $result;
	}

public function rejectall() {
	$data = array();
	$user_id = $this->session->userdata('user_id');
	$user_type = $this->session->userdata('user_type');
	$selectedMachines = $this->input->post('selected_machines');
	
	if (is_array($selectedMachines) && !empty($selectedMachines)) {
		// Prepare data to pass to the API
		$data = [
			'ref_order' => implode(',', $selectedMachines)
		];
	}
		// Define the API URL
		$url = '/api/v1/com/master_order_atm/rejectAll';
		$result = $this->jalinapi->getDataFromApi($url, $data);
	
		
		// Redirect to the next page
		redirect('PersetujuanOrderpengisianatm','refresh');
	}

	public function rejectallDepo() {
			$data = array();
			$user_id = $this->session->userdata('user_id');
			$user_type = $this->session->userdata('user_type');
			$selectedMachines = $this->input->post('selected_machines');
		
		if (is_array($selectedMachines) && !empty($selectedMachines)) {
			// Prepare data to pass to the API
			$data = [
				'ref_order' => implode(',', $selectedMachines)
			];
	}
			// Define the API URL
			$url = '/api/v1/com/master_order_atm/rejectAllDepo';
			$result = $this->jalinapi->getDataFromApi($url, $data);
	
		
		// Redirect to the next page
		redirect('PersetujuanOrderpengisianatm','refresh');
	}



	

    public function add()
	{

        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');
        
        if(isset($_POST['mesin_id']))
        {
    
            /* Endpoint */
            $url = 'http://203.194.113.231:8000/api/v1/user';
            /* eCurl */
            $curl = curl_init($url);
            /* Data */
            $data = [
                'alokasi'=>$_POST['alokasi'], 
                'funding_source'=>$_POST['funding_source'],
                'pemenuhan'=>$_POST['pemenuhan'],
                'uang_diangkut'=>$_POST['uang_diangkut'],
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

        if(isset($_GET['mesin_id']))
        {
            $var = $var.'&mesin_id='.$_GET['mesin_id'];
        }

        // GET DEPOT LIST

        
        $result = $this->curl->simple_get('http://203.194.113.231:8000/api/v1/setting/user?'.$var);
        $data['list']= $result;
        //var_dump($result);

        //$data['userPermission'] = $userPermission;
       // $data['list'] = $this->Model_device->List();
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);

        $data['show_delete_button'] = false;
        $this->load->view('persetujuanorderpengisianatm',$data);	


        $this->load->view('templates/page_footer');	

    }

	 public function edit()
	{
		
		$data = array();
		
		
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

        if(isset($_POST['update']))
        {
			$keterangan_error = validate_keterangan_field(isset($_POST['keterangan']) ? $_POST['keterangan'] : '');
			if ($keterangan_error !== null) {
				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">' . htmlspecialchars($keterangan_error) . '</div>');
				redirect('PersetujuanOrderpengisianatm/edit?ref_order=' . urlencode($_POST['ref_order']) . '&mesin_id=' . urlencode($_POST['mesin_id']));
				return;
			}

			// #region agent log
			$this->_debug_log('edit:post_received', 'edit form submitted', [
				'ref_order' => isset($_POST['ref_order']) ? $_POST['ref_order'] : null,
				'keterangan' => isset($_POST['keterangan']) ? $_POST['keterangan'] : null,
				'lembar1_post' => isset($_POST['lembar1']) ? $_POST['lembar1'] : null,
				'lembar2_post' => isset($_POST['lembar2']) ? $_POST['lembar2'] : null,
				'lembar_setuju_post' => isset($_POST['lembar_setuju']) ? $_POST['lembar_setuju'] : null,
				'post_keys' => array_keys($_POST),
				'has_mesin_id' => isset($_POST['mesin_id']),
			], 'H1');
			// #endregion

			// echo "<BR><BR><BR><BR>RESULT:";
            //$url = 'http://203.194.113.231:8000/api/v1/atm/pemeliharaan_kaset_update';

			// Data yang akan dikirimkan dalam bentuk array
			$sts;
			$sts_order;
			if ($this->session->userdata('posisi') =='PJPUR' && $this->session->userdata('status_ps') =='SUPERVISOR' ) {
				$sts = '';
				$sts_order = '';
			} else {
				$sts = '1';
				$sts_order = 'Ordered';
			}
			
			$lembar_post = str_replace('.', '', $_POST['lembar']);
			$nominal_order_post = str_replace('.', '', $_POST['nominal_order']);
			$nominal_setuju_post = str_replace('.', '', $_POST['nominal_setuju']);
			$lembar_setuju_post = str_replace('.', '', $_POST['lembar_setuju']);
			if (strtolower((string)$this->session->userdata('posisi')) === 'pjpur'
				&& in_array(strtolower((string)$this->session->userdata('status_ps')), ['operator', 'supervisor'], true)) {
				$lembar_setuju_post = $lembar_post;
				$nominal_setuju_post = $nominal_order_post;
			}
			// #region agent log
			$this->_debug_log('edit:pjpur_copy_setuju', 'PJPUR edit copies lembar/nominal setuju from order', [
				'ref_order' => isset($_POST['ref_order']) ? $_POST['ref_order'] : null,
				'posisi' => strtolower((string)$this->session->userdata('posisi')),
				'lembar' => $lembar_post,
				'nominal_order' => $nominal_order_post,
				'lembar_setuju' => $lembar_setuju_post,
				'nominal_setuju' => $nominal_setuju_post,
			], 'H5');
			// #endregion

			$data = array(
				'mesin_id'=>$_POST['mesin_id'], 
				'order_date'=>$_POST['order_date'],
				'due_date'=>$_POST['due_date'],
				'ref_order'=>$_POST['ref_order'],
				'nama_bank'=>$_POST['nama_bank'],
				'jenis'=>$_POST['jenis'],
				'alamat1'=>$_POST['alamat1'],   
				'alamat2'=>$_POST['alamat2'],
				'alamat3'=>$_POST['alamat3'],
				'kode_pos'=>$_POST['kode_pos'],
				'mata_uang'=>$_POST['mata_uang'],
				'denom'=>str_replace('.','', $_POST['denom']),
				'depot_id'=>$_POST['depot_id'],
				'nama_pjpur'=>$_POST['nama_pjpur'],
				'rekomendasi'=>$_POST['rekomendasi'],
				'alasan'=>$_POST['alasan'],
				'nominal_order'=>$nominal_order_post,
				'nominal_setuju'=>$nominal_setuju_post,
				'kode_rcc'=>$_POST['kode_rcc'],
				'kode_depo'=>$_POST['kode_depo'],
				// 'status_order'=>$_POST['status_order'],
				// 'status'=>$_POST['status'],
				'status_order'=>$sts_order,
				'status'=>$sts,
				'userid'=>$_POST['userid'],
				'bank_approved'=>$_POST['bank_approved'],
				'pjpur_approved'=>$_POST['pjpur_approved'],
				'keterangan'=>$_POST['keterangan'],
				'lembar'=>$lembar_post,
				'lembar1'=>str_replace('.','', $_POST['lembar1']),
				'lembar2'=>str_replace('.','', $_POST['lembar2']),
				'lembar_setuju'=>$lembar_setuju_post,
				'sumber_dana'=>$_POST['sumber_dana'],
				'sumber_dana2'=>$_POST['sumber_dana2'],
				'status_isi'=>$_POST['status_isi'],
				'keterangan_batal'=>$_POST['keterangan_batal'],
				'servicer'=>$_POST['servicer'],
			
				
			);
			
			$url = '/api/v1/com/master_order_atm/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);
			$result = is_string($result) ? trim($result) : $result;
			$dt = json_decode($result);

			// #region agent log
			$this->_debug_log('edit:after_update', 'update API finished', [
				'ref_order' => $_POST['ref_order'],
				'keterangan_sent' => $_POST['keterangan'],
				'nominal_setuju_post' => $_POST['nominal_setuju'],
				'status_order' => $sts_order,
				'update_status' => ($dt && isset($dt->status)) ? $dt->status : null,
				'api_raw_preview' => is_string($result) ? substr($result, 0, 300) : null,
				'json_last_error' => json_last_error_msg(),
			], 'H3');
			// #endregion

			// Admin online tidak dipanggil saat edit — hanya saat approveallDepo (bulk approve cabang)
			// #region agent log
			$this->_debug_log('edit:admin_online_skipped', 'edit save skips admin online', [
				'ref_order' => $_POST['ref_order'],
				'posisi' => strtolower((string)$this->session->userdata('posisi')),
				'sts_order' => $sts_order,
			], 'H4');
			// #endregion

			if ($dt && isset($dt->status) && $dt->status === 'success') {
				$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Data berhasil disimpan.</div>');
			} else {
				$error_msg = ($dt && isset($dt->error)) ? $dt->error : 'Gagal menyimpan data ke server.';
				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">' . htmlspecialchars($error_msg) . '</div>');
			}

			redirect('PersetujuanOrderpengisianatm');

        }

		$data['cashpoint_id'] = $_GET['mesin_id'];
		$url = '/api/v1/com/master_mesin/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$data['mesin'] = $result;	
		
		if(isset($_GET['ref_order']))
        {
            $data['ref_order'] = $_GET['ref_order'];
        }

		$url = '/api/v1/com/master_order_atm/delete';
		$result = $this->jalinapi->getDataFromApi($url, $data);	
		$data['depot'] = $result;

		$url = '/api/v1/com/master_order_atm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;

        // #region agent log
        file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', json_encode([
            'sessionId' => 'fb0872',
            'runId' => 'persetujuan-order-form',
            'hypothesisId' => 'H1',
            'location' => 'PersetujuanOrderpengisianatm.php:edit',
            'message' => 'edit_page_render',
            'data' => [
                'posisi' => strtolower((string) $this->session->userdata('posisi')),
                'status_ps' => strtolower((string) $this->session->userdata('status_ps')),
                'is_operator_edit' => (strtolower((string) $this->session->userdata('posisi')) === 'pjpur'
                    && strtolower((string) $this->session->userdata('status_ps')) === 'operator'),
                'hide_setuju_edit' => (strtolower((string) $this->session->userdata('posisi')) === 'pjpur'),
                'is_pjpur_supervisor' => (strtolower((string) $this->session->userdata('posisi')) === 'pjpur'
                    && strtolower((string) $this->session->userdata('status_ps')) === 'supervisor'),
                'ref_order' => isset($data['ref_order']) ? $data['ref_order'] : null,
            ],
            'timestamp' => round(microtime(true) * 1000),
        ]) . "\n", FILE_APPEND);
        // #endregion

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('persetujuanorderpengisianatm_edit',$data);	
        $this->load->view('templates/page_footer');	

    }

	public function cancel()
	{
		
		$data = array();
		
		
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

        if(isset($_POST['update']))
        {
			// echo "<BR><BR><BR><BR>RESULT:";
            //$url = 'http://203.194.113.231:8000/api/v1/atm/pemeliharaan_kaset_update';

			// Data yang akan dikirimkan dalam bentuk array
			$data = array(
			'mesin_id'=>$_POST['mesin_id'], 
            'order_date'=>$_POST['order_date'],
            'due_date'=>$_POST['due_date'],
            'ref_order'=>$_POST['ref_order'],
            'nama_bank'=>$_POST['nama_bank'],
            'jenis'=>$_POST['jenis'],
            'alamat1'=>$_POST['alamat1'],   
            'alamat2'=>$_POST['alamat2'],
            'alamat3'=>$_POST['alamat3'],
			'kode_pos'=>$_POST['kode_pos'],
			'mata_uang'=>$_POST['mata_uang'],
			'denom'=>$_POST['denom'],
			'depot_id'=>$_POST['depot_id'],
			'nama_pjpur'=>$_POST['nama_pjpur'],
			'rekomendasi'=>$_POST['rekomendasi'],
			'alasan'=>$_POST['alasan'],
			'nominal_order'=>$_POST['nominal_order'],
			'nominal_setuju'=>$_POST['nominal_setuju'],
			'kode_rcc'=>$_POST['kode_rcc'],
			'kode_depo'=>$_POST['kode_depo'],
			'status_order'=>$_POST['status_order'],
			'status'=>$_POST['status'],
			'userid'=>$_POST['userid'],
			'bank_approved'=>$_POST['bank_approved'],
			'pjpur_approved'=>$_POST['pjpur_approved'],
				
			);
			
			$url = '/api/v1/com/master_order_atm/update';
			$result = $this->jalinapi->postDataFromApi($url, $data);	

			//var_dump($result);
			$dt = json_decode($result);
			if($dt->status=='success')
			{
			    redirect('PersetujuanOrderpengisianatm', 'refresh');
			}

        }

		
		if(isset($_GET['mesin_id']))
        {
            $data['mesin_id'] = $_GET['mesin_id'];
        }

		$url = '/api/v1/com/master_order_atm/delete';
		$result = $this->jalinapi->getDataFromApi($url, $data);	
		$data['depot'] = $result;

		$url = '/api/v1/com/master_order_atm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('persetujuanorderpengisianatm_cancel',$data);	
        $this->load->view('templates/page_footer');	

    }

	// upload file excel to update order
	public function debugCheckboxLog() {
		$raw = file_get_contents('php://input');
		if ($raw) {
			file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', $raw . "\n", FILE_APPEND);
		}
		header('Content-Type: application/json');
		echo json_encode(['ok' => true]);
	}

	public function importExcel() {
		$posisi = strtolower($this->session->userdata('posisi') ?? '');

		// #region agent log
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-549cc7.log', json_encode([
			'sessionId' => '549cc7',
			'timestamp' => round(microtime(true) * 1000),
			'location' => 'PersetujuanOrderpengisianatm.php:importExcel',
			'message' => 'import_excel_access_check',
			'data' => ['posisi' => $posisi, 'allowed' => ($posisi === 'cabang')],
			'hypothesisId' => 'H2',
			'runId' => 'pre-fix'
		]) . "\n", FILE_APPEND);
		// #endregion

		if (!in_array($posisi, ['cabang', 'bank'], true)) {
			http_response_code(403);
			echo json_encode(['status' => 'error', 'message' => 'Import referensi hanya untuk user CABANG atau BANK']);
			return;
		}

		// #region agent log
		file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-d10515.log', json_encode(array(
			'sessionId' => 'd10515',
			'runId' => 'import-ref',
			'hypothesisId' => 'H3',
			'location' => 'PersetujuanOrderpengisianatm.php:importExcel',
			'message' => 'import_excel_called',
			'data' => array(
				'hasFile' => isset($_FILES['import_file']),
				'fileError' => isset($_FILES['import_file']) ? $_FILES['import_file']['error'] : null,
				'fileName' => isset($_FILES['import_file']) ? $_FILES['import_file']['name'] : null,
			),
			'timestamp' => round(microtime(true) * 1000),
		)) . "\n", FILE_APPEND);
		// #endregion
		if (isset($_FILES['import_file']) && $_FILES['import_file']['error'] == 0) {
			$file_tmp = $_FILES['import_file']['tmp_name'];
			$file_name = $_FILES['import_file']['name'];
	
			// Use JalinApi to post the file
			$url = '/api/v1/com/master_order_atm/uploadUpdate';
			$result = $this->jalinapi->postFileToApi($url, 'import_file', $file_tmp, $file_name);

			// #region agent log
			file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-d10515.log', json_encode(array(
				'sessionId' => 'd10515',
				'runId' => 'import-ref',
				'hypothesisId' => 'H3',
				'location' => 'PersetujuanOrderpengisianatm.php:importExcel',
				'message' => 'import_excel_api_result',
				'data' => array(
					'resultBytes' => is_string($result) ? strlen($result) : 0,
					'resultPreview' => is_string($result) ? substr($result, 0, 120) : null,
				),
				'timestamp' => round(microtime(true) * 1000),
			)) . "\n", FILE_APPEND);
			// #endregion

			echo $result;
		} else {
			http_response_code(400);
			echo json_encode(['status' => 'error', 'message' => 'No file uploaded']);
		}
	}

	public function view()
	{
		
		$data = array();
		
        $user_id = $this->session->userdata('user_id');
        $user_type = $this->session->userdata('user_type');

		if(isset($_GET['ref_order']))
        {
            $data['ref_order'] = $_GET['ref_order'];
        }

		$url = '/api/v1/com/master_order_atm/detail';
		$result = $this->jalinapi->postDataFromApi($url, $data);	
		$data['detail']= $result;

        // #region agent log
        $posisi_lower = strtolower((string) $this->session->userdata('posisi'));
        $status_ps_lower = strtolower((string) $this->session->userdata('status_ps'));
        file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', json_encode([
            'sessionId' => 'fb0872',
            'runId' => 'persetujuan-view',
            'hypothesisId' => 'H1',
            'location' => 'PersetujuanOrderpengisianatm.php:view',
            'message' => 'view_page_render',
            'data' => [
                'posisi' => $posisi_lower,
                'status_ps' => $status_ps_lower,
                'hide_setuju_view' => ($posisi_lower === 'pjpur'),
                'can_edit_setuju_view' => in_array($posisi_lower, ['cabang', 'cabang_pooling'], true),
                'hide_sumber_dana_split' => true,
                'ref_order' => isset($data['ref_order']) ? $data['ref_order'] : null,
            ],
            'timestamp' => round(microtime(true) * 1000),
        ]) . "\n", FILE_APPEND);
        // #endregion

        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar',$data);
        $this->load->view('persetujuanorderpengisianatm_view',$data);	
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
		$this->load->view('terimaorderpengisianatm', $data);
		$this->load->view('templates/page_footer');
	}


	private function _debug_log($location, $message, $data, $hypothesisId) {
		// #region agent log
		$logPath = '/home/ubuntu/jetsterminal/mdr/.cursor/debug-549cc7.log';
		$entry = json_encode([
			'sessionId' => '549cc7',
			'timestamp' => round(microtime(true) * 1000),
			'location' => 'PersetujuanOrderpengisianatm.php:' . $location,
			'message' => $message,
			'data' => $data,
			'hypothesisId' => $hypothesisId,
			'runId' => 'pre-fix'
		]);
		file_put_contents($logPath, $entry . "\n", FILE_APPEND | LOCK_EX);
		// #endregion
	}

	private function _is_cabang_approver() {
		$posisi = strtolower((string)$this->session->userdata('posisi'));
		return in_array($posisi, ['cabang', 'cabang_pooling'], true);
	}

	private function get_order_nominal_setuju($ref_order) {
		$data = ['ref_order' => $ref_order];
		$result = $this->jalinapi->postDataFromApi('/api/v1/com/master_order_atm/detail', $data);
		$dt = json_decode($result);
		if ($dt && isset($dt->status) && $dt->status === 'success' && !empty($dt->data[0])) {
			return intval($dt->data[0]->nominal_setuju);
		}
		return 0;
	}

	private function process_admin_online_after_approval($ref_orders) {
		$results = [];
		foreach ($ref_orders as $i => $ref_order) {
			$nominal_setuju = $this->get_order_nominal_setuju($ref_order);

			// #region agent log
			$this->_debug_log('process_admin_online:pre_check', 'checking nominal_setuju before admin online', [
				'ref_order' => $ref_order,
				'nominal_setuju' => $nominal_setuju,
				'index' => $i
			], 'H4');
			// #endregion

			if ($nominal_setuju <= 0) {
				$results[] = [
					'status' => 'skipped',
					'ref_order' => $ref_order,
					'message' => 'nominal_setuju kosong, admin online dilewati'
				];
				continue;
			}

			$results[] = $this->admin_online_insert_internal($ref_order);
		}
		return $results;
	}

	private function _flash_admin_online_results($admin_results, $context_label = 'Persetujuan') {
		$job_ids = [];
		$queued = 0;
		$skipped = 0;
		$failed = 0;
		foreach ($admin_results as $admin_result) {
			if (isset($admin_result['status']) && $admin_result['status'] === 'queued' && !empty($admin_result['job_id'])) {
				$job_ids[] = $admin_result['job_id'];
				$queued++;
			} elseif (isset($admin_result['status']) && $admin_result['status'] === 'skipped') {
				$skipped++;
			} elseif (isset($admin_result['status']) && in_array($admin_result['status'], ['failed', 'error'], true)) {
				$failed++;
			}
		}
		if ($queued > 0) {
			$this->session->set_flashdata('admin_online_job_ids', implode(',', $job_ids));
			$this->session->set_flashdata('message', '<div class="alert alert-info" role="alert">' . htmlspecialchars($context_label) . ' berhasil. Admin online (' . $queued . ' order) diproses di background — pantau status di notifikasi.</div>');
		} elseif ($skipped > 0 && $failed === 0 && $queued === 0) {
			$this->session->set_flashdata('message', '<div class="alert alert-warning" role="alert">' . htmlspecialchars($context_label) . ' berhasil. Admin online dilewati karena nominal setuju belum terisi.</div>');
		} elseif ($failed > 0) {
			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">' . htmlspecialchars($context_label) . ' berhasil, tetapi gagal mengantre admin online.</div>');
		}
	}

	private function admin_online_insert_internal($ref_order) {
		if (empty($ref_order)) {
			return ['status' => 'error', 'ref_order' => '', 'message' => 'Ref order kosong'];
		}

		$data = [
			'ref_order' => $ref_order,
			'background' => '1',
			'created_by' => (string)$this->session->userdata('user_id'),
		];
		$url = '/api/v1/admin_online_insert';
		$result = $this->jalinapi->postDataFromApi($url, $data);
		$response = json_decode($result, true);

		// #region agent log
		$this->_debug_log('admin_online_insert_internal:response', 'admin online API response', [
			'ref_order' => $ref_order,
			'response_status' => isset($response['status']) ? $response['status'] : null,
			'job_id' => isset($response['job_id']) ? $response['job_id'] : null,
			'enqueue_ms' => isset($response['enqueue_ms']) ? $response['enqueue_ms'] : null,
		], 'H5');
		// #endregion

		if ($response && isset($response['status']) && $response['status'] === 'queued') {
			return [
				'status' => 'queued',
				'ref_order' => $ref_order,
				'job_id' => isset($response['job_id']) ? $response['job_id'] : null,
				'message' => isset($response['message']) ? $response['message'] : 'Admin online diproses di background',
			];
		}

		if ($response && isset($response['status']) && $response['status'] === 'success') {
			return ['status' => 'success', 'ref_order' => $ref_order, 'message' => 'Data berhasil diproses ke sistem EFTS'];
		}

		if ($response && isset($response['status']) && $response['status'] === 'skipped') {
			return ['status' => 'skipped', 'ref_order' => $ref_order, 'message' => isset($response['message']) ? $response['message'] : 'Dilewati'];
		}

		$error_msg = isset($response['error']) ? $response['error'] : 'Tidak ada data yang berhasil di-insert';
		return ['status' => 'failed', 'ref_order' => $ref_order, 'message' => $error_msg];
	}

    
}
