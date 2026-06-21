<?php
require_once __DIR__ . '/include/config.php';

ignore_user_abort(true);
set_time_limit(0);

$redirectTarget = 'patients.php';

function respondAndExit(string $status, string $message, string $target): void
{
	header('Location: ' . $target . '?status=' . rawurlencode($status) . '&message=' . rawurlencode($message));
	exit;
}

function locateMysqlExecutable(): string
{
	$isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
	$binaryNames = $isWindows ? ['mysql.exe', 'mysql'] : ['mysql'];

	$candidateDirs = [];

	if (defined('PHP_BINARY')) {
		$phpDir = realpath(dirname(PHP_BINARY));
		if ($phpDir) {
			$candidateDirs[] = $phpDir . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'mysql' . DIRECTORY_SEPARATOR . 'bin';
		}
	}

	$dir = __DIR__;
	for ($i = 0; $i < 5; $i++) {
		$dir = realpath($dir);
		if (!$dir) {
			break;
		}
		$candidateDirs[] = $dir . DIRECTORY_SEPARATOR . 'mysql' . DIRECTORY_SEPARATOR . 'bin';
		$dir = dirname($dir);
	}

	$envMysqlHome = getenv('MYSQL_HOME');
	if ($envMysqlHome) {
		$candidateDirs[] = $envMysqlHome;
	}

	$pathEnv = getenv('PATH');
	if ($pathEnv) {
		$candidateDirs = array_merge($candidateDirs, explode(PATH_SEPARATOR, $pathEnv));
	}

	$candidateDirs = array_unique(array_filter(array_map('trim', $candidateDirs)));

	foreach ($candidateDirs as $directory) {
		foreach ($binaryNames as $binary) {
			$fullPath = rtrim($directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $binary;
			if (is_file($fullPath) && is_executable($fullPath)) {
				return $fullPath;
			}
		}
	}

	$whichCommand = $isWindows ? 'where mysql' : 'which mysql';
	$whichOutput = @shell_exec($whichCommand . ' 2>&1');
	if ($whichOutput) {
		foreach (preg_split('/\r\n|\r|\n/', trim($whichOutput)) as $line) {
			if ($line !== '' && is_file($line) && is_executable($line)) {
				return $line;
			}
		}
	}

	return '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_FILES['restore_db'])) {
	respondAndExit('error', 'No backup file was uploaded.', $redirectTarget);
}

$file = $_FILES['restore_db'];
if ($file['error'] !== UPLOAD_ERR_OK) {
	respondAndExit('error', 'Upload failed (code: ' . $file['error'] . ').', $redirectTarget);
}

if (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'sql') {
	respondAndExit('error', 'Please upload a valid .sql backup file.', $redirectTarget);
}

if (!is_readable($file['tmp_name'])) {
	respondAndExit('error', 'Uploaded backup is not accessible.', $redirectTarget);
}

$mysqlBinary = locateMysqlExecutable();
if ($mysqlBinary === '') {
	respondAndExit('error', 'MySQL executable could not be located automatically.', $redirectTarget);
}

$commandParts = [
	escapeshellarg($mysqlBinary),
	'-h', escapeshellarg($server ?? 'localhost'),
	'-u', escapeshellarg($user ?? 'root'),
];

if (!empty($password)) {
	$commandParts[] = '--password=' . escapeshellarg($password);
}

$commandParts[] = escapeshellarg($data_base ?? '');
$command = implode(' ', $commandParts);

$descriptorSpec = [
	0 => ['file', $file['tmp_name'], 'r'],
	1 => ['pipe', 'w'],
	2 => ['pipe', 'w'],
];

$process = @proc_open($command, $descriptorSpec, $pipes);

if (!is_resource($process)) {
	respondAndExit('error', 'Failed to initialise database restore process.', $redirectTarget);
}

$stdout = stream_get_contents($pipes[1]);
$stderr = stream_get_contents($pipes[2]);

foreach ($pipes as $pipe) {
	if (is_resource($pipe)) {
		fclose($pipe);
	}
}

$returnCode = proc_close($process);

if ($returnCode !== 0) {
	$errorMessage = trim($stderr) !== '' ? trim($stderr) : 'Database restore command returned a non-zero status.';
	respondAndExit('error', $errorMessage, $redirectTarget);
}

respondAndExit('success', 'Database restored successfully.', $redirectTarget);
?>