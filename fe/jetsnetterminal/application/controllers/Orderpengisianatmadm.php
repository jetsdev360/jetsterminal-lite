<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orderpengisianatmadm extends CI_Controller {
    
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

    /**
     * Index page - Admin Online: Confirmed, Approved, Received
     */
    public function index()
    {
        $today = date('Y-m-d');
        $search = $this->input->get('search');

        $filter_mesin_id = '';
        $filter_ref_order = '';
        $filter_order_date_from = '';
        $filter_order_date_to = '';
        $filter_due_date_from = $today;
        $filter_due_date_to = $today;
        $filter_status_order = 'all';

        $var = array();

        if ($search) {
            $filter_mesin_id = trim((string) $this->input->get('mesin_id'));
            $filter_ref_order = trim((string) $this->input->get('ref_order'));
            $filter_order_date_from = trim((string) $this->input->get('order_date_from'));
            $filter_order_date_to = trim((string) $this->input->get('order_date_to'));
            $filter_due_date_from = trim((string) $this->input->get('due_date_from'));
            $filter_due_date_to = trim((string) $this->input->get('due_date_to'));
            $filter_status_order = trim((string) $this->input->get('status_order'));
            if ($filter_status_order === '') {
                $filter_status_order = 'all';
            }

            if ($filter_mesin_id !== '') {
                $var['mesin_id'] = $filter_mesin_id;
            }
            if ($filter_ref_order !== '') {
                $var['ref_order'] = $filter_ref_order;
            }
            if ($filter_order_date_from !== '') {
                $var['order_date_from'] = $filter_order_date_from;
            }
            if ($filter_order_date_to !== '') {
                $var['order_date_to'] = $filter_order_date_to;
            }
            if ($filter_due_date_from !== '') {
                $var['due_date_from'] = $filter_due_date_from;
            }
            if ($filter_due_date_to !== '') {
                $var['due_date_to'] = $filter_due_date_to;
            }
            if ($filter_status_order !== '' && $filter_status_order !== 'all') {
                $var['status_order'] = $filter_status_order;
            }
        } else {
            $var['due_date_from'] = $today;
            $var['due_date_to'] = $today;
        }

        file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-d10515.log', json_encode(array(
            'sessionId' => 'd10515',
            'runId' => 'admin-online-list',
            'hypothesisId' => 'H4',
            'location' => 'Orderpengisianatmadm.php:index',
            'message' => 'listAdminOnline_api_request',
            'data' => array(
                'search' => (bool) $search,
                'apiParams' => $var,
            ),
            'timestamp' => round(microtime(true) * 1000),
        )) . "\n", FILE_APPEND);

        $url = '/api/v1/com/master_order_atm/listAdminOnline';
        $result = $this->jalinapi->getDataFromApi($url, $var);
        // #region agent log
        $decoded = json_decode($result, true);
        $statusCounts = array();
        if (is_array($decoded) && !empty($decoded['data'])) {
            foreach ($decoded['data'] as $row) {
                $s = isset($row['status_order']) ? strtoupper(trim($row['status_order'])) : '';
                if (!isset($statusCounts[$s])) {
                    $statusCounts[$s] = 0;
                }
                $statusCounts[$s]++;
            }
        }
        file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-d10515.log', json_encode(array(
            'sessionId' => 'd10515',
            'runId' => 'admin-online-list',
            'hypothesisId' => 'H1',
            'location' => 'Orderpengisianatmadm.php:index',
            'message' => 'listAdminOnline_controller_response',
            'data' => array(
                'apiStatus' => is_array($decoded) ? ($decoded['status'] ?? null) : null,
                'rowCount' => (is_array($decoded) && isset($decoded['data'])) ? count($decoded['data']) : 0,
                'statusCounts' => $statusCounts,
                'search' => (bool) $search,
                'filters' => $var,
            ),
            'timestamp' => round(microtime(true) * 1000),
        )) . "\n", FILE_APPEND);
        // #endregion
        $data['list'] = $result;
        $data['filter_mesin_id'] = $filter_mesin_id;
        $data['filter_ref_order'] = $filter_ref_order;
        $data['filter_order_date_from'] = $filter_order_date_from;
        $data['filter_order_date_to'] = $filter_order_date_to;
        $data['filter_due_date_from'] = $filter_due_date_from;
        $data['filter_due_date_to'] = $filter_due_date_to;
        $data['filter_status_order'] = $filter_status_order;
        $data['status_options'] = array('Confirmed', 'Approved', 'Received');
        $data['list_row_count'] = (is_array($decoded) && isset($decoded['data']) && is_array($decoded['data'])) ? count($decoded['data']) : 0;
        
        // Get list of machines
        $url = '/api/v1/com/master_mesin/list';
        $result = $this->jalinapi->getDataFromApi($url, array());
        $data['mesin'] = $result;

        // Load views
        $this->load->view('templates/page_header');	
        $this->load->view('templates/page_sidebar', $data);
        $this->load->view('orderpengisianatm_adminonline', $data);	
        $this->load->view('templates/page_footer');	
    }

    /**
     * Get SFTP files list (Repush)
     */
    public function getSftpFiles()
    {
        $url = '/api/v1/com/master_order_atm/listSftpFiles';
        $var = array('type' => 'repush');
        $result = $this->jalinapi->getDataFromApi($url, $var);
        
        header('Content-Type: application/json');
        echo $result;
        exit;
    }

    /**
     * Get SFTP files list (Residual)
     */
    public function getSftpFilesResidual()
    {
        $url = '/api/v1/com/master_order_atm/listSftpFiles';
        $var = array('type' => 'residual');
        $result = $this->jalinapi->getDataFromApi($url, $var);
        
        header('Content-Type: application/json');
        echo $result;
        exit;
    }

    /**
     * Get Residual Daily summary
     */
    public function getResidualDaily()
    {
        $url = '/api/v1/com/master_order_atm/listResidualDaily';
        $var = array();
        $result = $this->jalinapi->getDataFromApi($url, $var);

        header('Content-Type: application/json');
        echo $result;
        exit;
    }

    /**
     * Push Residual Daily (generate & send CSV for a date)
     */
    public function pushResidualDaily()
    {
        $date = $this->input->post('date');

        if (!$date) {
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'failed',
                'message' => 'Missing date parameter'
            ]);
            exit;
        }

        // Clean date: remove whitespace and any special characters
        $date = trim($date);
        // Remove time if present
        if (strpos($date, ' ') !== false) {
            $date = explode(' ', $date)[0];
        }
        // Remove any query string characters
        $date = preg_replace('/[?&].*$/', '', $date);
        
        // Validate date format (YYYY-MM-DD)
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'failed',
                'message' => 'Invalid date format. Expected YYYY-MM-DD'
            ]);
            exit;
        }

        $url = '/api/v1/com/master_order_atm/scheduleResidual?date=' . urlencode($date);
        $var = array();
        $result = $this->jalinapi->getDataFromApi($url, $var);

        header('Content-Type: application/json');
        echo $result;
        exit;
    }

    /**
     * Re-push file to SFTP
     */
    public function repushSftp()
    {
        // Try to get data from POST first, then from raw input (for JSON)
        $ref_order = $this->input->post('ref_order');
        $mesin_id = $this->input->post('mesin_id');
        $due_date = $this->input->post('due_date');
        
        // If not found in POST, try to get from raw input (JSON)
        if (!$ref_order || !$mesin_id || !$due_date) {
            $raw_input = file_get_contents('php://input');
            if (!empty($raw_input)) {
                $json_data = json_decode($raw_input, true);
                if ($json_data) {
                    $ref_order = $ref_order ?: (isset($json_data['ref_order']) ? $json_data['ref_order'] : null);
                    $mesin_id = $mesin_id ?: (isset($json_data['mesin_id']) ? $json_data['mesin_id'] : null);
                    $due_date = $due_date ?: (isset($json_data['due_date']) ? $json_data['due_date'] : null);
                }
            }
        }
        
        // Clean due_date (remove time if present)
        if ($due_date && strpos($due_date, ' ') !== false) {
            $due_date = explode(' ', $due_date)[0];
        }
        
        // Debug: log received data (remove in production)
        error_log("RepushSftp Controller - ref_order: " . ($ref_order ?: 'empty'));
        error_log("RepushSftp Controller - mesin_id: " . ($mesin_id ?: 'empty'));
        error_log("RepushSftp Controller - due_date: " . ($due_date ?: 'empty'));
        error_log("RepushSftp Controller - POST data: " . print_r($_POST, true));
        error_log("RepushSftp Controller - Raw input: " . file_get_contents('php://input'));
        
        if (!$ref_order || !$mesin_id || !$due_date) {
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'failed',
                'message' => 'Missing required parameters: ref_order, mesin_id, and due_date are required',
                'debug' => [
                    'ref_order' => $ref_order ?: 'empty',
                    'mesin_id' => $mesin_id ?: 'empty',
                    'due_date' => $due_date ?: 'empty',
                    'post_data' => $_POST,
                    'raw_input' => file_get_contents('php://input'),
                    'request_method' => $_SERVER['REQUEST_METHOD'] ?? 'unknown'
                ]
            ]);
            exit;
        }
        
        $url = '/api/v1/com/master_order_atm/repushSftp';
        $var = array(
            'ref_order' => $ref_order,
            'mesin_id' => $mesin_id,
            'due_date' => $due_date
        );
        
        // Log data being sent
        error_log("RepushSftp - Sending to API: " . json_encode($var));
        
        $result = $this->jalinapi->postDataFromApi($url, $var);
        
        // Log API response
        error_log("RepushSftp - API Response: " . $result);
        
        // If result is a string, try to decode it
        if (is_string($result)) {
            $decoded = json_decode($result, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $result = $decoded;
            }
        }
        
        header('Content-Type: application/json');
        
        // If result is already an array, encode it back to JSON
        if (is_array($result)) {
            echo json_encode($result);
        } else {
            echo $result;
        }
        exit;
    }

    /**
     * Check if residual data exists in tbl_sisa_kas_atm_c
     */
    public function checkResidual()
    {
        // Try to get data from POST first, then from raw input (for JSON)
        $ref_order = $this->input->post('ref_order');
        $mesin_id = $this->input->post('mesin_id');
        $due_date = $this->input->post('due_date');
        
        // If not found in POST, try to get from raw input (JSON)
        if (!$ref_order || !$mesin_id || !$due_date) {
            $raw_input = file_get_contents('php://input');
            if (!empty($raw_input)) {
                $json_data = json_decode($raw_input, true);
                if ($json_data) {
                    $ref_order = $ref_order ?: (isset($json_data['ref_order']) ? $json_data['ref_order'] : null);
                    $mesin_id = $mesin_id ?: (isset($json_data['mesin_id']) ? $json_data['mesin_id'] : null);
                    $due_date = $due_date ?: (isset($json_data['due_date']) ? $json_data['due_date'] : null);
                }
            }
        }
        
        // Clean due_date (remove time if present)
        if ($due_date && strpos($due_date, ' ') !== false) {
            $due_date = explode(' ', $due_date)[0];
        }
        
        if (!$ref_order || !$mesin_id || !$due_date) {
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'failed',
                'message' => 'Missing required parameters',
                'has_residual' => false
            ]);
            exit;
        }
        
        $url = '/api/v1/com/master_order_atm/checkResidual';
        $var = array(
            'ref_order' => $ref_order,
            'mesin_id' => $mesin_id,
            'due_date' => $due_date
        );
        
        $result = $this->jalinapi->getDataFromApi($url, $var);
        
        // If result is a string, try to decode it
        if (is_string($result)) {
            $decoded = json_decode($result, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $result = $decoded;
            }
        }
        
        header('Content-Type: application/json');
        
        // If result is already an array, encode it back to JSON
        if (is_array($result)) {
            echo json_encode($result);
        } else {
            echo $result;
        }
        exit;
    }

    /**
     * Push residual file to SFTP
     */
    public function pushResidual()
    {
        // Try to get data from POST first, then from raw input (for JSON)
        $ref_order = $this->input->post('ref_order');
        $mesin_id = $this->input->post('mesin_id');
        $due_date = $this->input->post('due_date');
        
        // If not found in POST, try to get from raw input (JSON)
        if (!$ref_order || !$mesin_id || !$due_date) {
            $raw_input = file_get_contents('php://input');
            if (!empty($raw_input)) {
                $json_data = json_decode($raw_input, true);
                if ($json_data) {
                    $ref_order = $ref_order ?: (isset($json_data['ref_order']) ? $json_data['ref_order'] : null);
                    $mesin_id = $mesin_id ?: (isset($json_data['mesin_id']) ? $json_data['mesin_id'] : null);
                    $due_date = $due_date ?: (isset($json_data['due_date']) ? $json_data['due_date'] : null);
                }
            }
        }
        
        // Clean due_date (remove time if present)
        if ($due_date && strpos($due_date, ' ') !== false) {
            $due_date = explode(' ', $due_date)[0];
        }
        
        // Debug: log received data
        error_log("PushResidual Controller - ref_order: " . ($ref_order ?: 'empty'));
        error_log("PushResidual Controller - mesin_id: " . ($mesin_id ?: 'empty'));
        error_log("PushResidual Controller - due_date: " . ($due_date ?: 'empty'));
        
        if (!$ref_order || !$mesin_id || !$due_date) {
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'failed',
                'message' => 'Missing required parameters: ref_order, mesin_id, and due_date are required'
            ]);
            exit;
        }
        
        $url = '/api/v1/com/master_order_atm/pushResidual';
        $var = array(
            'ref_order' => $ref_order,
            'mesin_id' => $mesin_id,
            'due_date' => $due_date
        );
        
        // Log data being sent
        error_log("PushResidual - Sending to API: " . json_encode($var));
        
        $result = $this->jalinapi->postDataFromApi($url, $var);
        
        // Log API response
        error_log("PushResidual - API Response: " . $result);
        
        // If result is a string, try to decode it
        if (is_string($result)) {
            $decoded = json_decode($result, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $result = $decoded;
            }
        }
        
        header('Content-Type: application/json');
        
        // If result is already an array, encode it back to JSON
        if (is_array($result)) {
            echo json_encode($result);
        } else {
            echo $result;
        }
        exit;
    }
}

