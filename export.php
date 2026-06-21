<?php
require_once __DIR__ . '/include/config.php';

ignore_user_abort(true);
set_time_limit(0);

function respondWithError(string $message): void
{
	header('Content-Type: text/plain; charset=utf-8');
	header('Content-Disposition: inline');
	header('X-Backup-Status: error');
	echo $message;
	exit;
}

function locateMysqldumpExecutable(): string
{
	$isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
	$binaryNames = $isWindows ? ['mysqldump.exe', 'mysqldump'] : ['mysqldump'];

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

	$whichCommand = $isWindows ? 'where mysqldump' : 'which mysqldump';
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

$mysqldump = locateMysqldumpExecutable();
if ($mysqldump === '') {
	respondWithError('mysqldump executable could not be located automatically.');
}

$databaseName = $data_base ?? 'patientdb';
$filename = sprintf('%s_backup_%s.sql', $databaseName, date('Y-m-d_H-i-s'));

header('Content-Type: application/sql; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');
header('X-Backup-Status: success');

$commandParts = [
	escapeshellarg($mysqldump),
	'-h', escapeshellarg($server ?? 'localhost'),
	'-u', escapeshellarg($user ?? 'root'),
	'--skip-lock-tables',
];

if (!empty($password)) {
	$commandParts[] = '--password=' . escapeshellarg($password);
}

$commandParts[] = escapeshellarg($databaseName);

$command = implode(' ', $commandParts);

$process = @popen($command, 'rb');
if (!is_resource($process)) {
	respondWithError('Failed to initialise database backup process.');
}

while (!feof($process)) {
	$buffer = fread($process, 131072);
	if ($buffer === false) {
		break;
	}
	echo $buffer;
	flush();
}

$status = pclose($process);
if ($status !== 0) {
	respondWithError('mysqldump command exited with a non-zero status (code: ' . $status . ').');
}

exit;
?>
