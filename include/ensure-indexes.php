<?php
/**
 * One-time (cached) index ensure for growing tables.
 * Safe to include from config: no-ops after indexes exist.
 */
if (preg_match('/ensure-indexes\.php/', isset($_SERVER['SCRIPT_FILENAME']) ? $_SERVER['SCRIPT_FILENAME'] : '')) {
	die('Access denied');
}

function patientdb_ensure_indexes($conn) {
	static $ran = false;
	if ($ran || !$conn) {
		return;
	}
	$ran = true;

	// Lightweight column ensure (safe if already present)
	$col = @mysqli_query($conn, "SHOW COLUMNS FROM `cupping` LIKE 'booking_fee'");
	if ($col && mysqli_num_rows($col) === 0) {
		@mysqli_query($conn, "ALTER TABLE `cupping` ADD COLUMN `booking_fee` VARCHAR(100) NOT NULL DEFAULT '' AFTER `moon_day`");
	}

	$flag = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'patientdb_idx_ok_v1';
	if (is_file($flag) && (time() - (int)filemtime($flag)) < 86400) {
		return;
	}

	$wanted = array(
		'history' => array(
			'idx_history_pat_id' => 'pat_id',
			'idx_history_date' => '`date`',
		),
		'info' => array(
			'idx_info_date' => '`date`',
		),
		'cupping_visit' => array(
			'idx_cupping_visit_cupping_id' => 'cupping_id',
			'idx_cupping_visit_due' => 'thumbnail, next_visit',
		),
		'med' => array(
			'idx_med_qty' => 'qty',
		),
	);

	// Already-present local indexes (different names) — do not duplicate.
	$aliases = array(
		'idx_history_pat_id' => array('idx_hist_pat_date'),
		'idx_history_date' => array('idx_hist_date'),
	);

	foreach ($wanted as $table => $indexes) {
		$existing = array();
		$res = @mysqli_query($conn, 'SHOW INDEX FROM `' . str_replace('`', '', $table) . '`');
		if (!$res) {
			continue;
		}
		while ($row = mysqli_fetch_assoc($res)) {
			$existing[strtolower($row['Key_name'])] = true;
		}
		foreach ($indexes as $name => $cols) {
			$skip = isset($existing[strtolower($name)]);
			if (!$skip && isset($aliases[$name])) {
				foreach ($aliases[$name] as $alias) {
					if (isset($existing[strtolower($alias)])) {
						$skip = true;
						break;
					}
				}
			}
			if ($skip) {
				continue;
			}
			@mysqli_query($conn, 'ALTER TABLE `' . str_replace('`', '', $table) . '` ADD INDEX `' . $name . '` (' . $cols . ')');
		}
	}

	@file_put_contents($flag, (string)time());
}
