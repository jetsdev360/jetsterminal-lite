<?php

defined('BASEPATH') or exit('No direct script access allowed');

class JalinApi
{
  private function apiBase()
  {
    $CI = &get_instance();
    return rtrim($CI->config->item('base_api'), '/');
  }

  function getSession()
  {
    $CI = &get_instance();
    $CI->load->library('session');
    $tok =  $CI->session->userdata('access_token');

    return $tok;
  }

  function dropEmpty($string)
  {
    return $string == "" ? null : $string;
  }

  public function getDataFromApi($url, $data, $accessToken = null)
  {
    if (!isset($accessToken)) {
      $accessToken = $this->getSession();
    }
    $queryString = http_build_query($data);
    $fullUrl = $this->apiBase() . '/' . ltrim($url, '/') . '?' . $queryString;

    // #region agent log
    $__dbgT0 = microtime(true);
    // #endregion
    $options = array(
      CURLOPT_URL => $fullUrl,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_SSL_VERIFYHOST => false,
      CURLOPT_SSL_VERIFYPEER => false,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $accessToken
      ),
    );

    $ch = curl_init();
    curl_setopt_array($ch, $options);

    $response = curl_exec($ch);

    if ($response === false) {
      $error = curl_error($ch);
      curl_close($ch);
      return 'Curl error: ' . $error;
    }

    curl_close($ch);
    // #region agent log
    file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-e38fe2.log', json_encode(array(
      'sessionId' => 'e38fe2',
      'runId' => 'pre-fix',
      'hypothesisId' => 'A',
      'location' => 'JalinApi.php:getDataFromApi',
      'message' => 'curl_get_complete',
      'data' => array(
        'url' => $url,
        'ms' => round((microtime(true) - $__dbgT0) * 1000, 2),
        'bytes' => is_string($response) ? strlen($response) : 0,
        'failed' => false,
      ),
      'timestamp' => round(microtime(true) * 1000),
    )) . "\n", FILE_APPEND);
    // #endregion
    return $response;
  }

  public function postJsonToApi($url, $data, $accessToken = null)
  {
    if (!isset($accessToken)) {
      $accessToken = $this->getSession();
    }
    $fullUrl = $this->apiBase() . '/' . ltrim($url, '/');

    // #region agent log
    $__dbgT0 = microtime(true);
    // #endregion
    $options = array(
      CURLOPT_URL => $fullUrl,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_POST => true,
      CURLOPT_POSTFIELDS => json_encode($data),
      CURLOPT_SSL_VERIFYHOST => false,
      CURLOPT_SSL_VERIFYPEER => false,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $accessToken,
        'Content-Type: application/json'
      ),
    );

    $ch = curl_init();
    curl_setopt_array($ch, $options);
    $response = curl_exec($ch);

    if ($response === false) {
      $error = curl_error($ch);
      curl_close($ch);
      return 'Curl error: ' . $error;
    }

    curl_close($ch);
    // #region agent log
    file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-e38fe2.log', json_encode(array(
      'sessionId' => 'e38fe2',
      'runId' => 'post-fix',
      'hypothesisId' => 'A',
      'location' => 'JalinApi.php:postJsonToApi',
      'message' => 'curl_post_json_complete',
      'data' => array(
        'url' => $url,
        'ms' => round((microtime(true) - $__dbgT0) * 1000, 2),
        'bytes' => is_string($response) ? strlen($response) : 0,
      ),
      'timestamp' => round(microtime(true) * 1000),
    )) . "\n", FILE_APPEND);
    // #endregion
    return $response;
  }

  public function postDataFromApi($url, $data, $accessToken = null)
  {
    if (!isset($accessToken)) {
      $accessToken = $this->getSession();
    }
    $fullUrl = $this->apiBase() . '/' . ltrim($url, '/');

    // #region agent log
    $__dbgT0 = microtime(true);
    // #endregion
    $options = array(
      CURLOPT_URL => $fullUrl,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_POST => true,
      CURLOPT_POSTFIELDS => http_build_query($data),
      CURLOPT_SSL_VERIFYHOST => false,
      CURLOPT_SSL_VERIFYPEER => false,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $accessToken
      ),
    );

    $ch = curl_init();
    curl_setopt_array($ch, $options);

    $response = curl_exec($ch);

    if ($response === false) {
      $error = curl_error($ch);
      curl_close($ch);
      // #region agent log
      file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', json_encode(array(
        'sessionId' => 'fb0872',
        'runId' => 'invalid-response',
        'hypothesisId' => 'H1',
        'location' => 'JalinApi.php:postDataFromApi',
        'message' => 'curl_post_failed',
        'data' => array(
          'url' => $url,
          'api_base' => $this->apiBase(),
          'error' => $error,
        ),
        'timestamp' => round(microtime(true) * 1000),
      )) . "\n", FILE_APPEND);
      // #endregion
      return 'Curl error: ' . $error;
    }

    $__dbgHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    // #region agent log
    if (strpos($url, '/api/v3/login/') !== false && json_decode($response) === null) {
      file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', json_encode(array(
        'sessionId' => 'fb0872',
        'runId' => 'invalid-response',
        'hypothesisId' => 'H3',
        'location' => 'JalinApi.php:postDataFromApi',
        'message' => 'non_json_login_response',
        'data' => array(
          'url' => $url,
          'http_code' => $__dbgHttpCode,
          'bytes' => is_string($response) ? strlen($response) : 0,
          'preview' => is_string($response) ? substr($response, 0, 200) : null,
        ),
        'timestamp' => round(microtime(true) * 1000),
      )) . "\n", FILE_APPEND);
    }
    $__dbgPayload = array(
      'sessionId' => '549cc7',
      'runId' => 'post-fix',
      'hypothesisId' => 'H3',
      'location' => 'JalinApi.php:postDataFromApi',
      'message' => 'curl_post_complete',
      'data' => array(
        'url' => $url,
        'ms' => round((microtime(true) - $__dbgT0) * 1000, 2),
        'bytes' => is_string($response) ? strlen($response) : 0,
        'http_code' => $__dbgHttpCode,
      ),
      'timestamp' => round(microtime(true) * 1000),
    );
    if (strpos($url, 'master_order_atm/update') !== false && is_string($response)) {
      $__dbgPayload['data']['response_preview'] = substr($response, 0, 400);
      $__dbgPayload['data']['json_decode_ok'] = json_decode($response) !== null;
    }
    if (strpos($url, 'user_insert') !== false && is_string($response)) {
      $__dbgPayload['data']['response_preview'] = substr($response, 0, 400);
      $__dbgPayload['data']['json_decode_ok'] = json_decode($response) !== null;
    }
    file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-549cc7.log', json_encode($__dbgPayload) . "\n", FILE_APPEND);
    file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-e38fe2.log', json_encode(array(
      'sessionId' => 'e38fe2',
      'runId' => 'pre-fix',
      'hypothesisId' => 'A',
      'location' => 'JalinApi.php:postDataFromApi',
      'message' => 'curl_post_complete',
      'data' => $__dbgPayload['data'],
      'timestamp' => round(microtime(true) * 1000),
    )) . "\n", FILE_APPEND);
    // #endregion
    return $response;
  }

  public function putDataFromApi($url, $data, $accessToken = null)
  {
    if (!isset($accessToken)) {
      $accessToken = $this->getSession();
    }
    $fullUrl = $this->apiBase() . '/' . ltrim($url, '/');

    $options = array(
      CURLOPT_URL => $fullUrl,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_CUSTOMREQUEST => "PUT",
      CURLINFO_HEADER_OUT => TRUE,
      CURLOPT_POSTFIELDS => http_build_query($data),
      CURLOPT_SSL_VERIFYHOST => false,
      CURLOPT_SSL_VERIFYPEER => false,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $accessToken
      ),
    );

    $ch = curl_init();
    curl_setopt_array($ch, $options);

    $response = curl_exec($ch);

    if ($response === false) {
      $error = curl_error($ch);
      curl_close($ch);
      return 'Curl error: ' . $error;
    }

    curl_close($ch);
    return $response;
  }

  public function deleteDataFromApi($url, $data, $accessToken)
  {
    $fullUrl = $this->apiBase() . '/' . ltrim($url, '/');

    $options = array(
      CURLOPT_URL => $fullUrl,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_CUSTOMREQUEST => "DELETE",
      CURLINFO_HEADER_OUT => TRUE,
      CURLOPT_POSTFIELDS => http_build_query($data),
      CURLOPT_SSL_VERIFYHOST => false,
      CURLOPT_SSL_VERIFYPEER => false,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $accessToken
      ),
    );

    $ch = curl_init();
    curl_setopt_array($ch, $options);

    $response = curl_exec($ch);

    if ($response === false) {
      $error = curl_error($ch);
      curl_close($ch);
      return 'Curl error: ' . $error;
    }

    curl_close($ch);
    return $response;
  }

  public function postFileToApi($url, $fileField, $filePath, $fileName, $accessToken = null)
  {
    if (!isset($accessToken)) {
      $accessToken = $this->getSession();
    }
    $fullUrl = $this->apiBase() . '/' . ltrim($url, '/');

    $cfile = new CURLFile($filePath, mime_content_type($filePath), $fileName);
    $post = array($fileField => $cfile);

    $headers = [
      'Authorization: Bearer ' . $accessToken
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $fullUrl);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $result = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);

    if ($err) {
      return json_encode(['status' => 'error', 'message' => $err]);
    } else {
      return $result;
    }
  }

  public function audit($act, $mod, $id)
  {
    $data['user_id'] = $id;
    $data['activities'] = $act;
    $data['module'] = $mod;
    $data['apps'] = "JETSNET";
    $url = '/api/v1/audit_trail';
    $result = $this->postDataFromApi($url, $data);
    $dt = json_decode($result);
    return $dt->status;
  }

  public function getLastRef($table, $field)
  {
    $res = null;
    $var['table'] = $table;
    $var['field'] = $field;
    $url = '/api/v1/lastref';
    $result = $this->postDataFromApi($url, $var);
    $dt = json_decode($result);
    if ($dt->status == "success") {
      $res = $dt->data[0]->lastref;
    }
    return $res;
  }

  public function getLastRef_Order_ATM($table, $field, $depid)
  {
    $res = null;
    $var['table'] = $table;
    $var['field'] = $field;
    $var['dep'] = $depid;
    $url = '/api/v1/lastref_order_atm';
    $result = $this->postDataFromApi($url, $var);
    $dt = json_decode($result);
    if ($dt->status == "success") {
      $res = $dt->data[0]->lastref;
    }
    return $res;
  }

  public function getLastRef_Order_CRM($table, $field, $depid)
  {
    $res = null;
    $var['table'] = $table;
    $var['field'] = $field;
    $var['dep'] = $depid;
    $url = '/api/v1/lastref_order_crm';
    $result = $this->postDataFromApi($url, $var);
    $dt = json_decode($result);
    if ($dt->status == "success") {
      $res = $dt->data[0]->lastref;
    }
    return $res;
  }

  /**
   * Run multiple API requests in parallel via curl_multi.
   * Each entry: ['url' => '...', 'method' => 'GET'|'POST', 'data' => [...], 'json' => bool]
   */
  public function multiRequest($requests, $accessToken = null)
  {
    if (!isset($accessToken)) {
      $accessToken = $this->getSession();
    }

    // #region agent log
    $__dbgT0 = microtime(true);
    // #endregion

    $mh = curl_multi_init();
    $handles = array();

    foreach ($requests as $key => $req) {
      $method = isset($req['method']) ? strtoupper($req['method']) : 'GET';
      $url = $this->apiBase() . '/' . ltrim($req['url'], '/');

      if ($method === 'GET' && !empty($req['data'])) {
        $url .= '?' . http_build_query($req['data']);
      }

      $headers = array('Authorization: Bearer ' . $accessToken);
      $opts = array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_HTTPHEADER => $headers,
      );

      if ($method === 'POST') {
        $opts[CURLOPT_POST] = true;
        if (!empty($req['json'])) {
          $opts[CURLOPT_POSTFIELDS] = json_encode($req['data'] ?? array());
          $headers[] = 'Content-Type: application/json';
          $opts[CURLOPT_HTTPHEADER] = $headers;
        } else {
          $opts[CURLOPT_POSTFIELDS] = http_build_query($req['data'] ?? array());
        }
      }

      $ch = curl_init();
      curl_setopt_array($ch, $opts);
      curl_multi_add_handle($mh, $ch);
      $handles[$key] = $ch;
    }

    $running = null;
    do {
      $status = curl_multi_exec($mh, $running);
      if ($running) {
        curl_multi_select($mh, 1.0);
      }
    } while ($running && $status === CURLM_OK);

    $results = array();
    foreach ($handles as $key => $ch) {
      $results[$key] = curl_multi_getcontent($ch);
      curl_multi_remove_handle($mh, $ch);
      curl_close($ch);
    }
    curl_multi_close($mh);

    // #region agent log
    file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-eb5c7c.log', json_encode(array(
      'sessionId' => 'eb5c7c',
      'runId' => 'perf-opt',
      'hypothesisId' => 'H4',
      'location' => 'JalinApi.php:multiRequest',
      'message' => 'curl_multi_complete',
      'data' => array(
        'ms' => round((microtime(true) - $__dbgT0) * 1000, 2),
        'keys' => array_keys($requests),
      ),
      'timestamp' => round(microtime(true) * 1000),
    )) . "\n", FILE_APPEND);
    // #endregion

    return $results;
  }
}
