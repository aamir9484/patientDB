<?php
/**
 * Silent receipt print for local Windows clinic PCs.
 * Launches Chrome/Edge with --kiosk-printing so window.print()
 * goes to the default printer without the print dialog.
 */
ob_start();
session_start();
require_once '../include/config.php';
require_once '../include/functions.php';
ob_clean();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');

if (!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id']) || $_SESSION['admin_id'] == false) {
	echo json_encode(['status' => false, 'message' => 'Unauthorized']);
	ob_end_flush();
	exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
$html = isset($data['html']) ? $data['html'] : '';

if ($html === '' || !is_string($html)) {
	echo json_encode(['status' => false, 'message' => 'Missing HTML']);
	ob_end_flush();
	exit;
}

// Strip scripts from receipt HTML for safety, then wrap with our print bootstrap
$html = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $html);

$doc = '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
	. '<title>Print</title>'
	. '<style>'
	. '@font-face{font-family:\'font-urdu\';src:url(\'fonts/font-urdu.ttf\') format(\'truetype\');font-display:swap;} '
	. '@media print { body{margin:0;} } '
	. 'body{font-family:Arial,sans-serif;font-size:11px;width:80mm;margin:0} '
	. '.urdu{font-family:\'font-urdu\',serif;direction:rtl;text-align:right;font-size:11px;line-height:1.5} '
	. '.snap,.h6{margin:0 0 10px;text-align:center;font-size:13px} '
	. '.table{width:100%;border-collapse:collapse;margin-bottom:3px} '
	. '.table td,.table th{padding:3px;font-size:13px;text-align:right;border:none} '
	. '.bordered-table td,.bordered-table th{border:1px solid #000;padding:3px;text-align:center;font-size:12px} '
	. '.bordered-table .code-col{width:18%} '
	. '.bordered-table .code-col-value{width:18%;font-size:14px;font-weight:bold} '
	. '.footNote,.authNote{margin-top:6px;font-size:9px;text-align:left}'
	. '</style></head><body>'
	. $html
	. '<script>'
	. 'window.onload=function(){'
	. 'setTimeout(function(){'
	. 'try{window.focus();window.print();}'
	. 'catch(e){}'
	. 'setTimeout(function(){try{window.close();}catch(e){}},800);'
	. '},200);'
	. '};'
	. '</script></body></html>';

$tmpDir = sys_get_temp_dir();
$tmpFile = $tmpDir . DIRECTORY_SEPARATOR . 'patientdb_receipt_' . uniqid('', true) . '.html';
if (file_put_contents($tmpFile, $doc) === false) {
	echo json_encode(['status' => false, 'message' => 'Could not write temp file']);
	ob_end_flush();
	exit;
}

function patientdb_find_browser() {
	$candidates = array();
	$localAppData = getenv('LOCALAPPDATA');
	$programFiles = getenv('ProgramFiles');
	$programFilesX86 = getenv('ProgramFiles(x86)');

	if ($programFiles) {
		$candidates[] = $programFiles . '\\Google\\Chrome\\Application\\chrome.exe';
		$candidates[] = $programFiles . '\\Microsoft\\Edge\\Application\\msedge.exe';
	}
	if ($programFilesX86) {
		$candidates[] = $programFilesX86 . '\\Google\\Chrome\\Application\\chrome.exe';
		$candidates[] = $programFilesX86 . '\\Microsoft\\Edge\\Application\\msedge.exe';
	}
	if ($localAppData) {
		$candidates[] = $localAppData . '\\Google\\Chrome\\Application\\chrome.exe';
		$candidates[] = $localAppData . '\\Microsoft\\Edge\\Application\\msedge.exe';
	}
	// Common defaults
	$candidates[] = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
	$candidates[] = 'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe';
	$candidates[] = 'C:\\Program Files\\Microsoft\\Edge\\Application\\msedge.exe';
	$candidates[] = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';

	foreach ($candidates as $path) {
		if ($path && is_file($path)) {
			return $path;
		}
	}
	return null;
}

$browser = patientdb_find_browser();
if (!$browser) {
	@unlink($tmpFile);
	echo json_encode(['status' => false, 'message' => 'Chrome/Edge not found']);
	ob_end_flush();
	exit;
}

$fileUrl = 'file:///' . str_replace('\\', '/', $tmpFile);
$profileDir = $tmpDir . DIRECTORY_SEPARATOR . 'patientdb_chrome_print_profile';
if (!is_dir($profileDir)) {
	@mkdir($profileDir, 0777, true);
}

// Separate user-data-dir so --kiosk-printing applies even when Chrome is already open
$cmd = 'start "" /B ' . escapeshellarg($browser)
	. ' --kiosk-printing --disable-print-preview --new-window '
	. '--user-data-dir=' . escapeshellarg($profileDir) . ' '
	. escapeshellarg($fileUrl);

$handle = @popen($cmd, 'r');
if ($handle === false) {
	@unlink($tmpFile);
	echo json_encode(['status' => false, 'message' => 'Could not launch browser']);
	ob_end_flush();
	exit;
}
pclose($handle);

echo json_encode([
	'status' => true,
	'message' => 'Silent print started',
	'tmp' => basename($tmpFile)
]);
ob_end_flush();
exit;
