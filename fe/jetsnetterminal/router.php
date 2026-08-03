<?php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
// #region agent log
$__routerStart = microtime(true);
// #endregion
if (strpos($uri, '/assets/') === 0) {
    $assetPath = __DIR__ . $uri;
    if (file_exists($assetPath)) {
        return false;
    }
    http_response_code(404);
    header('Content-Type: text/plain');
    echo 'Not Found';
    return true;
}
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false;
}
require_once __DIR__ . '/index.php';
// #region agent log
file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-e38fe2.log', json_encode(array(
  'sessionId' => 'e38fe2',
  'runId' => 'pre-fix',
  'hypothesisId' => 'B',
  'location' => 'router.php',
  'message' => 'request_complete',
  'data' => array(
    'uri' => $uri,
    'ms' => round((microtime(true) - $__routerStart) * 1000, 2),
  ),
  'timestamp' => round(microtime(true) * 1000),
)) . "\n", FILE_APPEND);
// #endregion
