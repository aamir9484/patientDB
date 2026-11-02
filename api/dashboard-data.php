<?php
/**
 * Read-only dashboard analytics API.
 * SELECT queries only — no schema or data modifications.
 */
ob_start();
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
require_once __DIR__ . '/../include/config.php';
require_once __DIR__ . '/../include/functions.php';
ob_clean();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');

if (!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id']) || $_SESSION['admin_id'] == false) {
	echo json_encode(array('status' => false, 'message' => 'Unauthorized'));
	ob_end_flush();
	exit;
}

function dash_num($conn, $sql) {
	$r = mysqli_query($conn, $sql);
	if (!$r) return 0;
	$row = mysqli_fetch_assoc($r);
	if (!$row) return 0;
	$v = reset($row);
	return $v === null ? 0 : (is_numeric($v) ? (0 + $v) : 0);
}

function dash_rows($conn, $sql) {
	$out = array();
	$r = mysqli_query($conn, $sql);
	if (!$r) return $out;
	while ($row = mysqli_fetch_assoc($r)) {
		$out[] = $row;
	}
	return $out;
}

$conn = $connection_database;
$today = date('Y-m-d');
$cache_file = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'patientdb_dash_v11.json';
if (is_file($cache_file) && (time() - (int)filemtime($cache_file)) < 45) {
	$cached = @file_get_contents($cache_file);
	if ($cached !== false && $cached !== '') {
		echo $cached;
		ob_end_flush();
		exit;
	}
}

function dash_paid_value($amount) {
	$n = trim(str_replace(array('*', ' '), '', (string)$amount));
	$n = trim($n, '.');
	if ($n !== '' && preg_match('/^[0-9]+(\.[0-9]+)?$/', $n)) {
		$v = (float)$n;
		return $v > 0 ? $v : 0;
	}
	return 0;
}

function dash_is_vip($amount) {
	$a = trim((string)$amount);
	if ($a === '') return false;
	if (stripos($a, 'vip') !== false) return true;
	return (mb_strpos($a, 'آئی پی', 0, 'UTF-8') !== false
		|| mb_strpos($a, 'آئی پی', 0, 'UTF-8') !== false
		|| mb_strpos($a, 'وي آئي پي', 0, 'UTF-8') !== false);
}

/* KPI "today" = calendar today. Chart window ends on last clinic day
   that has data (info or history), never after today — avoids empty trailing days. */
$today_esc = mysqli_real_escape_string($conn, $today);
$last_hist = '';
$last_info = '';
$lq = mysqli_query($conn, "SELECT DATE(MAX(`date`)) AS d FROM history WHERE `date` IS NOT NULL AND `date` > '1970-01-01' AND `date` NOT LIKE '0000%'");
if ($lq && ($lr = mysqli_fetch_assoc($lq)) && !empty($lr['d']) && strpos($lr['d'], '0000') !== 0) {
	$last_hist = substr($lr['d'], 0, 10);
}
$lq2 = mysqli_query($conn, "SELECT DATE(MAX(`date`)) AS d FROM info WHERE `date` IS NOT NULL AND `date` > '1970-01-01' AND `date` NOT LIKE '0000%'");
if ($lq2 && ($lr2 = mysqli_fetch_assoc($lq2)) && !empty($lr2['d']) && strpos($lr2['d'], '0000') !== 0) {
	$last_info = substr($lr2['d'], 0, 10);
}
$last_data = $last_hist;
if ($last_info !== '' && ($last_data === '' || $last_info > $last_data)) {
	$last_data = $last_info;
}
$chart_end = $today;
if ($last_data !== '' && $last_data <= $today) {
	$chart_end = $last_data;
} elseif ($last_data !== '' && $last_data > $today) {
	$chart_end = $last_data; // rare future-dated rows
}
/* Keep $activity_end alias for existing KPI/14-day block (calendar today for live KPIs) */
$activity_end = $today;
$anchor_esc = mysqli_real_escape_string($conn, $activity_end);
$anchor_ts = strtotime($activity_end . ' 12:00:00');
$chart_ts = strtotime($chart_end . ' 12:00:00');
$day_end = date('Y-m-d', strtotime('+1 day', $anchor_ts));
$day_end_esc = mysqli_real_escape_string($conn, $day_end);
$chart_day_end = date('Y-m-d', strtotime('+1 day', $chart_ts));
$chart_day_end_esc = mysqli_real_escape_string($conn, $chart_day_end);
$month_start = date('Y-m-d', strtotime('-29 days', $anchor_ts));
$month_start_esc = mysqli_real_escape_string($conn, $month_start);
$week_start = date('Y-m-d', strtotime('-6 days', $anchor_ts));
$d14_start = date('Y-m-d', strtotime('-13 days', $anchor_ts));

try {
	$total_patients = dash_num($conn, "SELECT COUNT(*) AS c FROM info");
	$med_row = dash_rows($conn, "SELECT SUM(qty != 0) AS in_stock, SUM(qty = 0) AS empty_qty FROM med");
	$total_medicines = !empty($med_row[0]['in_stock']) ? (int)$med_row[0]['in_stock'] : 0;
	$empty_medicines = !empty($med_row[0]['empty_qty']) ? (int)$med_row[0]['empty_qty'] : 0;
	$total_cupping = dash_num($conn, "SELECT COUNT(*) AS c FROM cupping");
	$total_visits = dash_num($conn, "SELECT COUNT(*) AS c FROM history");

	$today_patients = dash_num($conn, "SELECT COUNT(*) AS c FROM info WHERE DATE(`date`) = '{$anchor_esc}'");

	$today_visits = 0;
	$today_revenue = 0;
	$week_visits = 0;
	$week_revenue = 0;
	$month_visits = 0;
	$month_revenue = 0;
	$vip_visits_month = 0;
	$map_14 = array();

	$hist_rows = dash_rows($conn, "SELECT DATE(`date`) AS d, amount FROM history WHERE DATE(`date`) >= '{$month_start_esc}' AND DATE(`date`) < '{$day_end_esc}'");
	foreach ($hist_rows as $hrow) {
		$d = !empty($hrow['d']) ? substr($hrow['d'], 0, 10) : '';
		if ($d === '' || $d === '0000-00-00') continue;
		$paid = dash_paid_value($hrow['amount'] ?? '');
		$month_visits++;
		$month_revenue += $paid;
		if (dash_is_vip($hrow['amount'] ?? '')) $vip_visits_month++;
		if ($d >= $week_start && $d <= $activity_end) {
			$week_visits++;
			$week_revenue += $paid;
		}
		if ($d === $activity_end) {
			$today_visits++;
			$today_revenue += $paid;
		}
		if ($d >= $d14_start && $d <= $activity_end) {
			if (!isset($map_14[$d])) $map_14[$d] = array('visits' => 0, 'revenue' => 0);
			$map_14[$d]['visits']++;
			$map_14[$d]['revenue'] += $paid;
		}
	}

	/* Bookings awaiting first visit — current calendar month only */
	$cup_month_start = date('Y-m-01');
	$cup_month_end = date('Y-m-01', strtotime('+1 month', strtotime($cup_month_start)));
	$cup_month_start_esc = mysqli_real_escape_string($conn, $cup_month_start);
	$cup_month_end_esc = mysqli_real_escape_string($conn, $cup_month_end);
	$cupping_due_today = dash_num($conn,
		"SELECT COUNT(*) AS c FROM cupping c
		 WHERE NOT EXISTS (SELECT 1 FROM cupping_visit cv WHERE cv.cupping_id = c.id)
		   AND DATE(c.`date`) >= '{$cup_month_start_esc}'
		   AND DATE(c.`date`) < '{$cup_month_end_esc}'"
	);
	$labels_14 = array();
	$series_visits = array();
	$series_revenue = array();
	for ($i = 13; $i >= 0; $i--) {
		$d = date('Y-m-d', strtotime("-$i days", $anchor_ts));
		$labels_14[] = date('d M', strtotime($d));
		$series_visits[] = isset($map_14[$d]) ? (int)$map_14[$d]['visits'] : 0;
		$series_revenue[] = isset($map_14[$d]) ? (float)$map_14[$d]['revenue'] : 0;
	}

	/* ---- 6 months: calendar months ending at chart_end ----
	   New patients = rows in `info` by DATE(date)
	   Visits       = rows in `history` by DATE(date)
	   Same month_keys drive labels + both series (no drift). */
	$month_keys = array();
	$labels_months = array();
	$month_cursor = new DateTime(date('Y-m-01', $chart_ts));
	$month_cursor->modify('-5 months');
	for ($i = 0; $i < 6; $i++) {
		$month_keys[] = $month_cursor->format('Y-m');
		$labels_months[] = $month_cursor->format('M Y');
		$month_cursor->modify('+1 month');
	}
	$m6_start = $month_keys[0] . '-01';
	$m6_start_esc = mysqli_real_escape_string($conn, $m6_start);

	$patients_6m = dash_rows($conn,
		"SELECT DATE_FORMAT(DATE(`date`), '%Y-%m') AS ym, COUNT(*) AS c
		 FROM info
		 WHERE `date` IS NOT NULL
		   AND `date` > '1970-01-01'
		   AND `date` NOT LIKE '0000%'
		   AND DATE(`date`) >= '{$m6_start_esc}'
		   AND DATE(`date`) < '{$chart_day_end_esc}'
		 GROUP BY DATE_FORMAT(DATE(`date`), '%Y-%m')"
	);
	$map_m = array_fill_keys($month_keys, 0);
	foreach ($patients_6m as $row) {
		$ym = !empty($row['ym']) ? $row['ym'] : '';
		if ($ym !== '' && isset($map_m[$ym])) $map_m[$ym] = (int)$row['c'];
	}

	$visits_monthly = dash_rows($conn,
		"SELECT DATE_FORMAT(DATE(`date`), '%Y-%m') AS ym, COUNT(*) AS c
		 FROM history
		 WHERE `date` IS NOT NULL
		   AND `date` > '1970-01-01'
		   AND `date` NOT LIKE '0000%'
		   AND DATE(`date`) >= '{$m6_start_esc}'
		   AND DATE(`date`) < '{$chart_day_end_esc}'
		 GROUP BY DATE_FORMAT(DATE(`date`), '%Y-%m')"
	);
	$map_visits_m = array_fill_keys($month_keys, 0);
	foreach ($visits_monthly as $row) {
		$ym = !empty($row['ym']) ? $row['ym'] : '';
		if ($ym !== '' && isset($map_visits_m[$ym])) $map_visits_m[$ym] = (int)$row['c'];
	}

	$series_patients = array();
	$series_visits_6m = array();
	foreach ($month_keys as $ym) {
		$series_patients[] = (int)$map_m[$ym];
		$series_visits_6m[] = (int)$map_visits_m[$ym];
	}

	/* ---- 1 month: calendar month of chart_end (day 1 → chart_end) ---- */
	$day_keys = array();
	$labels_1m = array();
	$cal_month_start = date('Y-m-01', $chart_ts);
	$cal_cursor = strtotime($cal_month_start . ' 12:00:00');
	$cal_last = $chart_ts;
	while ($cal_cursor <= $cal_last) {
		$d = date('Y-m-d', $cal_cursor);
		$day_keys[] = $d;
		$labels_1m[] = date('d M', $cal_cursor);
		$cal_cursor = strtotime('+1 day', $cal_cursor);
	}
	$d1_start_esc = mysqli_real_escape_string($conn, $cal_month_start);

	$patients_1m = dash_rows($conn,
		"SELECT DATE(`date`) AS d, COUNT(*) AS c
		 FROM info
		 WHERE `date` IS NOT NULL
		   AND `date` > '1970-01-01'
		   AND `date` NOT LIKE '0000%'
		   AND DATE(`date`) >= '{$d1_start_esc}'
		   AND DATE(`date`) < '{$chart_day_end_esc}'
		 GROUP BY DATE(`date`)"
	);
	$map_d = array_fill_keys($day_keys, 0);
	foreach ($patients_1m as $row) {
		$dk = !empty($row['d']) ? substr($row['d'], 0, 10) : '';
		if ($dk !== '' && isset($map_d[$dk])) $map_d[$dk] = (int)$row['c'];
	}

	$visits_daily = dash_rows($conn,
		"SELECT DATE(`date`) AS d, COUNT(*) AS c
		 FROM history
		 WHERE `date` IS NOT NULL
		   AND `date` > '1970-01-01'
		   AND `date` NOT LIKE '0000%'
		   AND DATE(`date`) >= '{$d1_start_esc}'
		   AND DATE(`date`) < '{$chart_day_end_esc}'
		 GROUP BY DATE(`date`)"
	);
	$map_visits_d = array_fill_keys($day_keys, 0);
	foreach ($visits_daily as $row) {
		$dk = !empty($row['d']) ? substr($row['d'], 0, 10) : '';
		if ($dk !== '' && isset($map_visits_d[$dk])) $map_visits_d[$dk] = (int)$row['c'];
	}

	$series_patients_1m = array();
	$series_visits_1m = array();
	foreach ($day_keys as $d) {
		$series_patients_1m[] = (int)$map_d[$d];
		$series_visits_1m[] = (int)$map_visits_d[$d];
	}

	// Top diseases
	$top_diseases = dash_rows($conn,
		"SELECT dece AS label, COUNT(*) AS c
		 FROM info
		 WHERE dece IS NOT NULL AND dece != ''
		 GROUP BY dece
		 ORDER BY c DESC
		 LIMIT 8"
	);

	// Low stock medicines (1–10)
	$low_stock = dash_rows($conn,
		"SELECT id, name, qty FROM med WHERE qty > 0 AND qty <= 10 ORDER BY qty ASC LIMIT 8"
	);

	// Recent patients
	$recent_patients = dash_rows($conn,
		"SELECT id, name, dece, cell, DATE_FORMAT(`date`, '%d-%m-%Y') AS reg_date
		 FROM info ORDER BY id DESC LIMIT 8"
	);

	// Recent visits
	$recent_visits = dash_rows($conn,
		"SELECT h.id, h.pat_id, h.cond, h.amount, h.medicine,
			DATE_FORMAT(h.`date`, '%d-%m-%Y %H:%i') AS visit_date,
			i.name AS patient_name
		 FROM history h
		 LEFT JOIN info i ON i.id = h.pat_id
		 ORDER BY h.id DESC LIMIT 8"
	);

	$payload = json_encode(array(
		'status' => true,
		'generated_at' => date('Y-m-d H:i:s'),
		'kpis' => array(
			'total_patients' => (int)$total_patients,
			'today_patients' => (int)$today_patients,
			'today_visits' => (int)$today_visits,
			'today_revenue' => (float)$today_revenue,
			'week_visits' => (int)$week_visits,
			'week_revenue' => (float)$week_revenue,
			'month_visits' => (int)$month_visits,
			'month_revenue' => (float)$month_revenue,
			'total_medicines' => (int)$total_medicines,
			'empty_medicines' => (int)$empty_medicines,
			'total_cupping' => (int)$total_cupping,
			'cupping_due_today' => (int)$cupping_due_today,
			'total_visits' => (int)$total_visits,
			'vip_visits_month' => (int)$vip_visits_month
		),
		'charts' => array(
			'activity' => array(
				'labels' => $labels_14,
				'visits' => $series_visits,
				'revenue' => $series_revenue
			),
			'patients_monthly' => array(
				'labels' => $labels_months,
				'counts' => $series_patients,
				'visits' => $series_visits_6m,
				'total_new' => array_sum($series_patients),
				'total_visits' => array_sum($series_visits_6m),
				'range_end' => $chart_end
			),
			'patients_1m' => array(
				'labels' => $labels_1m,
				'counts' => $series_patients_1m,
				'visits' => $series_visits_1m,
				'total_new' => array_sum($series_patients_1m),
				'total_visits' => array_sum($series_visits_1m),
				'range_start' => $cal_month_start,
				'range_end' => $chart_end
			),
			'medicine_stock' => array(
				'labels' => array('In Stock', 'Empty'),
				'values' => array((int)$total_medicines, (int)$empty_medicines)
			),
			'top_diseases' => array(
				'labels' => array_map(function ($r) { return trim($r['label']); }, $top_diseases),
				'values' => array_map(function ($r) { return (int)$r['c']; }, $top_diseases)
			)
		),
		'lists' => array(
			'low_stock' => $low_stock,
			'recent_patients' => $recent_patients,
			'recent_visits' => $recent_visits
		)
	), JSON_UNESCAPED_UNICODE);
	if ($payload) {
		@file_put_contents($cache_file, $payload);
		echo $payload;
	}

} catch (Exception $e) {
	echo json_encode(array('status' => false, 'message' => 'Failed to load dashboard data'));
}

ob_end_flush();
exit;
