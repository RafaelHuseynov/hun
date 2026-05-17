<?php
// Secret key - only requests with this key will be processed
define('SECRET_KEY', 'hun_bridge_2024_xK9mP3nQ');
define('CPANEL_USER', 'massazxq');
define('CPANEL_TOKEN', 'RV7HHCS0V5YIERPUXQ45RSBQ7I80XP1U');
define('CPANEL_HOST', 'localhost');
define('CPANEL_PORT', 2083);

header('Content-Type: application/json');

// Auth check
$key = $_GET['key'] ?? $_POST['key'] ?? '';
if ($key !== SECRET_KEY) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

function cpanel_request($module, $function, $params = []) {
    $query = http_build_query($params);
    $url = "https://" . CPANEL_HOST . ":" . CPANEL_PORT . "/execute/{$module}/{$function}" . ($query ? "?{$query}" : "");

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_HTTPHEADER => [
            'Authorization: cpanel ' . CPANEL_USER . ':' . CPANEL_TOKEN
        ],
        CURLOPT_TIMEOUT => 30,
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) return ['curl_error' => $error];
    return json_decode($response, true) ?? ['raw' => $response];
}

switch ($action) {

    // List files in a directory
    case 'list':
        $dir = $_GET['dir'] ?? '/home/massazxq/public_html';
        echo json_encode(cpanel_request('Fileman', 'list_files', [
            'dir' => $dir,
            'include_mime' => 1
        ]));
        break;

    // Read file content
    case 'read':
        $file = $_GET['file'] ?? '';
        if (!$file) { echo json_encode(['error' => 'No file specified']); break; }
        echo json_encode(cpanel_request('Fileman', 'get_file_content', ['file' => $file]));
        break;

    // Write file content
    case 'write':
        $file = $_POST['file'] ?? '';
        $content = $_POST['content'] ?? '';
        if (!$file) { echo json_encode(['error' => 'No file specified']); break; }
        echo json_encode(cpanel_request('Fileman', 'save_file_content', [
            'file' => $file,
            'content' => $content
        ]));
        break;

    // Create directory
    case 'mkdir':
        $dir = $_GET['dir'] ?? '';
        if (!$dir) { echo json_encode(['error' => 'No dir specified']); break; }
        echo json_encode(cpanel_request('Fileman', 'mkdir', ['path' => $dir]));
        break;

    // Delete file or directory
    case 'delete':
        $files = $_GET['files'] ?? '';
        if (!$files) { echo json_encode(['error' => 'No files specified']); break; }
        echo json_encode(cpanel_request('Fileman', 'trash_files', [
            'files-0' => $files
        ]));
        break;

    // List email accounts
    case 'emails':
        echo json_encode(cpanel_request('Email', 'list_pops'));
        break;

    // List databases
    case 'databases':
        echo json_encode(cpanel_request('Mysql', 'list_databases'));
        break;

    // List domains
    case 'domains':
        echo json_encode(cpanel_request('DomainInfo', 'domains_data'));
        break;

    // Disk usage
    case 'disk':
        echo json_encode(cpanel_request('Quota', 'get_quota_info'));
        break;

    // Ping - test if bridge is working
    case 'ping':
        echo json_encode(['status' => 'ok', 'user' => CPANEL_USER, 'time' => date('Y-m-d H:i:s')]);
        break;

    default:
        echo json_encode(['error' => 'Unknown action', 'available' => [
            'ping', 'list', 'read', 'write', 'mkdir', 'delete',
            'emails', 'databases', 'domains', 'disk'
        ]]);
}
