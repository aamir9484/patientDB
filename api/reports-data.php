<?php
/**
 * Fast reports API — one lightweight date-range query, PHP aggregation.
 * Avoids MySQL REGEXP / correlated subqueries (those were the bottleneck).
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

$report_type = isset($_GET['type']) ? trim($_GET['type']) : 'daily';
$date_range = isset($_GET['range']) ? trim($_GET['range']) : 'monthly';
$start_date = isset($_GET['start']) ? trim($_GET['start']) : date('Y-m-d');
$end_date = isset($_GET['end']) ? trim($_GET['end']) : date('Y-m-d');
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$per_page = isset($_GET['limit']) ? min(100, max(20, (int)$_GET['limit'])) : 50;
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if (!in_array($report_type, array('daily', 'vip', 'paid'), true)) {
	$report_type = 'daily';
}

$conn = $connection_database;

// Cache latest activity date for 5 minutes (avoids MAX scan every request)
$activity_end = date('Y-m-d');
$cache_key = 'rpt_activity_end';
$cache_ok = false;
if (!empty($_SESSION[$cache_key]) && !empty($_SESSION[$cache_key . '_at']) && (time() - (int)$_SESSION[$cache_key . '_at']) < 300) {
	$activity_end = $_SESSION[$cache_key];
	$cache_ok = true;
}
if (!$cache_ok) {
	$latest_q = mysqli_query($conn, "SELECT DATE(MAX(`date`)) AS d FROM history WHERE `date` IS NOT NULL AND `date` > '1970-01-01'");
	if ($latest_q && ($latest_row = mysqli_fetch_assoc($latest_q)) && !empty($latest_row['d']) && $latest_row['d'] !== '0000-00-00') {
		$activity_end = $latest_row['d'];
	}
	$_SESSION[$cache_key] = $activity_end;
	$_SESSION[$cache_key . '_at'] = time();
}
$anchor_ts = strtotime($activity_end);

$date_ranges = array(
	'today' => array('start' => $activity_end, 'end' => $activity_end),
	'weekly' => array('start' => date('Y-m-d', strtotime('-6 days', $anchor_ts)), 'end' => $activity_end),
	'fortnightly' => array('start' => date('Y-m-d', strtotime('-13 days', $anchor_ts)), 'end' => $activity_end),
	'monthly' => array('start' => date('Y-m-d', strtotime('-29 days', $anchor_ts)), 'end' => $activity_end),
	'custom' => array('start' => $start_date, 'end' => $end_date)
);

$selected_range = isset($date_ranges[$date_range]) ? $date_ranges[$date_range] : $date_ranges['monthly'];
$actual_start = $selected_range['start'];
$actual_end = $selected_range['end'];

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $actual_start)) $actual_start = $activity_end;
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $actual_end)) $actual_end = $activity_end;
if ($actual_start > $actual_end) {
	$tmp = $actual_start;
	$actual_start = $actual_end;
	$actual_end = $tmp;
}

$start_escaped = mysqli_real_escape_string($conn, $actual_start);
$end_next = date('Y-m-d', strtotime($actual_end . ' +1 day'));
$end_next_escaped = mysqli_real_escape_string($conn, $end_next);

function rpt_is_vip($amount) {
	$a = trim((string)$amount);
	if ($a === '') return false;
	$lower = strtolower($a);
	if (strpos($lower, 'vip') !== false) return true;
	if (mb_strpos($a, 'علوی', 0, 'UTF-8') !== false) return false;
	if (mb_strpos($a, 'مریض', 0, 'UTF-8') !== false) return false;
	if (mb_strpos($a, 'دوا', 0, 'UTF-8') !== false) return false;
	$len = mb_strlen($a, 'UTF-8');
	if ($len < 3 || $len > 24) {
		// still allow common mid-string VIP markers
		return (mb_strpos($a, 'آئی پی', 0, 'UTF-8') !== false
			|| mb_strpos($a, 'آئی پی', 0, 'UTF-8') !== false
			|| mb_strpos($a, 'آتی پی', 0, 'UTF-8') !== false);
	}
	$prefix2 = mb_substr($a, 0, 2, 'UTF-8');
	if (($prefix2 === 'وی' || $prefix2 === 'وئ') && mb_strpos($a, 'پ', 0, 'UTF-8') !== false) {
		return true;
	}
	return (mb_strpos($a, 'آئی پی', 0, 'UTF-8') !== false
		|| mb_strpos($a, 'آئی پی', 0, 'UTF-8') !== false
		|| mb_strpos($a, 'اۤئی پی', 0, 'UTF-8') !== false
		|| mb_strpos($a, 'آتی پی', 0, 'UTF-8') !== false
		|| mb_strpos($a, 'آئ پی', 0, 'UTF-8') !== false);
}

function rpt_paid_value($amount) {
	$n = trim(str_replace(array('*', ' '), '', (string)$amount));
	$n = trim($n, '.');
	if ($n !== '' && preg_match('/^[0-9]+(\.[0-9]+)?$/', $n)) {
		$v = (float)$n;
		return $v > 0 ? $v : null;
	}
	return null;
}

try {
	$t0 = microtime(true);

	// Single indexed range scan — no DATE(), no REGEXP, no subqueries
	$sql = "SELECT h.pat_id, h.amount, h.`date`,
			i.id, i.name, i.dece, i.cell
		FROM history h
		INNER JOIN info i ON i.id = h.pat_id
		WHERE h.`date` >= '{$start_escaped} 00:00:00'
		  AND h.`date` <  '{$end_next_escaped} 00:00:00'";

	$result = mysqli_query($conn, $sql);
	if ($result === false) {
		throw new Exception('Query failed: ' . mysqli_error($conn));
	}

	$patients = array();
	$total_visits = 0;
	$total_revenue = 0.0;
	$vip_visit_total = 0;
	$paid_visit_total = 0;

	while ($row = mysqli_fetch_assoc($result)) {
		$pid = (int)$row['pat_id'];
		$amount = $row['amount'] ?? '';
		$is_vip = rpt_is_vip($amount);
		$paid = rpt_paid_value($amount);
		$ts = !empty($row['date']) ? strtotime($row['date']) : 0;

		if (!isset($patients[$pid])) {
			$patients[$pid] = array(
				'id' => (int)$row['id'],
				'name' => $row['name'] ?? '',
				'dece' => $row['dece'] ?? '',
				'cell' => $row['cell'] ?? '',
				'visit_count' => 0,
				'vip_visits' => 0,
				'paid_visits' => 0,
				'paid_amount' => 0.0,
				'last_visit_ts' => 0,
				'last_visit' => ''
			);
		}

		$patients[$pid]['visit_count']++;
		$total_visits++;

		if ($is_vip) {
			$patients[$pid]['vip_visits']++;
			$vip_visit_total++;
		}
		if ($paid !== null) {
			$patients[$pid]['paid_visits']++;
			$patients[$pid]['paid_amount'] += $paid;
			$total_revenue += $paid;
			$paid_visit_total++;
		}
		if ($ts > $patients[$pid]['last_visit_ts']) {
			$patients[$pid]['last_visit_ts'] = $ts;
			$patients[$pid]['last_visit'] = date('d-m-Y', $ts);
		}
	}

	// Filter by report type
	$list = array();
	$vip_patient_ids = array();
	$paid_patient_ids = array();

	foreach ($patients as $p) {
		if ($p['vip_visits'] > 0) $vip_patient_ids[$p['id']] = true;
		if ($p['paid_visits'] > 0) $paid_patient_ids[$p['id']] = true;

		if ($report_type === 'vip' && $p['vip_visits'] <= 0) continue;
		if ($report_type === 'paid' && $p['paid_visits'] <= 0) continue;

		if ($q !== '') {
			$hay = mb_strtolower($p['name'] . ' ' . $p['dece'] . ' ' . $p['cell'] . ' ' . $p['id'], 'UTF-8');
			if (mb_strpos($hay, mb_strtolower($q, 'UTF-8'), 0, 'UTF-8') === false) continue;
		}

		$list[] = $p;
	}

	usort($list, function ($a, $b) {
		return $b['last_visit_ts'] - $a['last_visit_ts'];
	});

	$total_count = count($list);
	$total_pages = max(1, (int)ceil($total_count / $per_page));
	if ($page > $total_pages) $page = $total_pages;
	$offset = ($page - 1) * $per_page;
	$page_rows = array_slice($list, $offset, $per_page);

	// Compact payload for client render
	$out_patients = array();
	foreach ($page_rows as $p) {
		$out_patients[] = array(
			'id' => $p['id'],
			'name' => $p['name'],
			'dece' => $p['dece'],
			'cell' => $p['cell'],
			'visits' => $report_type === 'vip' ? $p['vip_visits'] : ($report_type === 'paid' ? $p['paid_visits'] : $p['visit_count']),
			'paid' => round($p['paid_amount'], 0),
			'vip' => $p['vip_visits'] > 0,
			'last' => $p['last_visit']
		);
	}

	// Stats depend on report type
	if ($report_type === 'vip') {
		$vip_paid_count = 0;
		$vip_paid_sum = 0.0;
		foreach ($patients as $p) {
			if ($p['vip_visits'] <= 0) continue;
			if ($p['paid_visits'] > 0) {
				$vip_paid_count++;
				$vip_paid_sum += $p['paid_amount'];
			}
		}
		$stats = array(
			array('mod' => 'amber', 'ico' => 'fa-star', 'label' => 'کل وی آئی پی', 'value' => (string)count($vip_patient_ids), 'hint' => $vip_visit_total . ' VIP دورے'),
			array('mod' => 'emerald', 'ico' => 'fa-money', 'label' => 'ادائیگی والے', 'value' => (string)$vip_paid_count, 'hint' => 'VIP مریضوں کی نقد'),
			array('mod' => 'sky', 'ico' => 'fa-line-chart', 'label' => 'کل رقم', 'value' => number_format($vip_paid_sum, 0), 'hint' => 'روپے')
		);
		$feed_title = 'وی آئی پی فہرست';
	} elseif ($report_type === 'paid') {
		$vip_among_paid = 0;
		foreach ($patients as $p) {
			if ($p['paid_visits'] > 0 && $p['vip_visits'] > 0) $vip_among_paid++;
		}
		$stats = array(
			array('mod' => 'emerald', 'ico' => 'fa-money', 'label' => 'کل ادائیگی والے', 'value' => (string)count($paid_patient_ids), 'hint' => $paid_visit_total . ' ادائیگیاں'),
			array('mod' => 'amber', 'ico' => 'fa-star', 'label' => 'وی آئی پی', 'value' => (string)$vip_among_paid, 'hint' => 'ادائیگی + VIP'),
			array('mod' => 'sky', 'ico' => 'fa-line-chart', 'label' => 'کل رقم', 'value' => number_format($total_revenue, 0), 'hint' => 'روپے')
		);
		$feed_title = 'ادائیگی فہرست';
	} else {
		$stats = array(
			array('mod' => 'indigo', 'ico' => 'fa-users', 'label' => 'کل چیک شدہ', 'value' => (string)count($patients), 'hint' => $total_visits . ' دورے'),
			array('mod' => 'amber', 'ico' => 'fa-star', 'label' => 'وی آئی پی', 'value' => (string)count($vip_patient_ids), 'hint' => 'VIP مریض'),
			array('mod' => 'emerald', 'ico' => 'fa-money', 'label' => 'ادائیگی والے', 'value' => (string)count($paid_patient_ids), 'hint' => 'نقد ادائیگی'),
			array('mod' => 'sky', 'ico' => 'fa-line-chart', 'label' => 'کل رقم', 'value' => number_format($total_revenue, 0), 'hint' => 'روپے')
		);
		$feed_title = 'مریضوں کی فہرست';
	}

	$start_fmt = date('d-m-Y', strtotime($actual_start));
	$end_fmt = date('d-m-Y', strtotime($actual_end));
	$range_label = ($actual_start === $actual_end) ? $start_fmt : ($start_fmt . ' — ' . $end_fmt);

	echo json_encode(array(
		'status' => true,
		'report_type' => $report_type,
		'date_range' => $date_range,
		'start_date' => $actual_start,
		'end_date' => $actual_end,
		'activity_end' => $activity_end,
		'range_label' => $range_label,
		'feed_title' => $feed_title,
		'stats' => $stats,
		'patients' => $out_patients,
		'total_count' => $total_count,
		'page' => $page,
		'per_page' => $per_page,
		'total_pages' => $total_pages,
		'ms' => (int)round((microtime(true) - $t0) * 1000)
	), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Exception $e) {
	echo json_encode(array('status' => false, 'message' => 'Error: ' . $e->getMessage()));
}

ob_end_flush();
exit;
