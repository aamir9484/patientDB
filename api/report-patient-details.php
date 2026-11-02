<?php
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

$patient_id = isset($_POST['patient_id']) ? (int) $_POST['patient_id'] : 0;
$report_type = isset($_POST['report_type']) ? trim($_POST['report_type']) : 'daily';
$start_date = isset($_POST['start_date']) ? trim($_POST['start_date']) : date('Y-m-d');
$end_date = isset($_POST['end_date']) ? trim($_POST['end_date']) : date('Y-m-d');

if (!in_array($report_type, array('daily', 'vip', 'paid'), true)) {
	$report_type = 'daily';
}

if ($patient_id <= 0) {
	echo json_encode(array('status' => false, 'message' => 'مریض منتخب کریں'));
	ob_end_flush();
	exit;
}

$normalizeDate = static function ($value) {
	$value = trim((string) $value);
	if ($value === '') return null;
	foreach (array('Y-m-d', 'd-m-Y', 'Y/m/d') as $format) {
		$dt = DateTime::createFromFormat($format, $value);
		if ($dt instanceof DateTime && $dt->format($format) === $value) return $dt;
	}
	$dt = date_create($value);
	return $dt instanceof DateTime ? $dt : null;
};

$start_dt = $normalizeDate($start_date) ?? new DateTime('today');
$end_dt = $normalizeDate($end_date) ?? clone $start_dt;
if ($start_dt > $end_dt) {
	$temp = $start_dt;
	$start_dt = $end_dt;
	$end_dt = $temp;
}

$start_date_clean = $start_dt->format('Y-m-d');
$end_date_clean = $end_dt->format('Y-m-d');
$start_date_escaped = mysqli_real_escape_string($connection_database, $start_date_clean);
$end_date_escaped = mysqli_real_escape_string($connection_database, $end_date_clean);

function rpd_h($s) {
	return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function rpd_is_vip($amount) {
	$a = trim((string)$amount);
	if ($a === '') return false;
	if (stripos($a, 'vip') !== false) return true;
	if (mb_strpos($a, 'علوی', 0, 'UTF-8') !== false) return false;
	if (mb_strpos($a, 'مریض', 0, 'UTF-8') !== false) return false;
	$len = mb_strlen($a, 'UTF-8');
	if ($len >= 3 && $len <= 24 && mb_strpos($a, 'پ', 0, 'UTF-8') !== false) {
		if (mb_substr($a, 0, 2, 'UTF-8') === 'وی' || mb_substr($a, 0, 2, 'UTF-8') === 'وئ') {
			return true;
		}
	}
	return false;
}

function rpd_paid_value($amount) {
	$n = trim(str_replace(array('*', ' '), '', (string)$amount));
	$n = trim($n, '.');
	if ($n !== '' && preg_match('/^[0-9]+(\.[0-9]+)?$/', $n)) {
		return (float)$n;
	}
	return null;
}

function rpd_initials($name) {
	$name = trim((string)$name);
	if ($name === '') return '?';
	$parts = preg_split('/\s+/u', $name);
	if (!$parts || count($parts) === 1) {
		return mb_strtoupper(mb_substr($name, 0, 2, 'UTF-8'), 'UTF-8');
	}
	return mb_strtoupper(mb_substr($parts[0], 0, 1, 'UTF-8') . mb_substr($parts[1], 0, 1, 'UTF-8'), 'UTF-8');
}

try {
	$patient_result = mysqli_query($connection_database, "SELECT id, name, dece, cell, address, age, amount FROM info WHERE id = {$patient_id} LIMIT 1");
	if (!$patient_result || mysqli_num_rows($patient_result) === 0) {
		echo json_encode(array('status' => false, 'message' => 'مریض کا ریکارڈ نہیں ملا'));
		ob_end_flush();
		exit;
	}

	$patient = mysqli_fetch_assoc($patient_result);
	$name = rpd_h($patient['name'] ?? '');
	$dece = rpd_h($patient['dece'] ?? '');
	$cell = rpd_h($patient['cell'] ?? '');
	$address = rpd_h($patient['address'] ?? '');
	$age = rpd_h($patient['age'] ?? '');

	$history_result = mysqli_query(
		$connection_database,
		"SELECT id, `date`, amount, cond, medicine, drug_dose, next_visit
		 FROM history
		 WHERE pat_id = {$patient_id}
		 AND DATE(`date`) >= '{$start_date_escaped}' AND DATE(`date`) <= '{$end_date_escaped}'
		 ORDER BY `date` DESC"
	);
	if ($history_result === false) {
		throw new Exception('Visits query failed: ' . mysqli_error($connection_database));
	}

	$total_visits = mysqli_num_rows($history_result);
	$paid_visit_count = 0;
	$total_paid_amount = 0.0;
	$is_vip = false;
	$visit_cards = '';
	$last_visit = '—';
	$counter = 0;

	if ($total_visits > 0) {
		while ($visit = mysqli_fetch_assoc($history_result)) {
			$counter++;
			$visit_date_display = !empty($visit['date']) ? date('d-m-Y', strtotime($visit['date'])) : '—';
			if ($counter === 1) $last_visit = $visit_date_display;

			$amount_raw = trim($visit['amount'] ?? '');
			$paid_val = rpd_paid_value($amount_raw);
			$visit_vip = rpd_is_vip($amount_raw);
			if ($visit_vip) $is_vip = true;

			if ($paid_val !== null && $paid_val > 0) {
				$total_paid_amount += $paid_val;
				$paid_visit_count++;
				$amount_chip = '<span class="rp-chip rp-chip--money">Rs ' . number_format($paid_val, 0) . '</span>';
			} elseif ($visit_vip) {
				$amount_chip = '<span class="rp-chip rp-chip--vip">VIP</span>';
			} else {
				$amount_chip = '<span class="rp-chip rp-chip--muted">' . ($amount_raw !== '' ? rpd_h($amount_raw) : '—') . '</span>';
			}

			$cond = rpd_h($visit['cond'] ?? '—');
			$medicine = rpd_h($visit['medicine'] ?? '—');
			$drug_dose = rpd_h($visit['drug_dose'] ?? '—');
			$next_visit_display = '—';
			if (!empty($visit['next_visit']) && $visit['next_visit'] !== '0000-00-00' && $visit['next_visit'] !== '0000-00-00 00:00:00') {
				$next_visit_display = date('d-m-Y', strtotime($visit['next_visit']));
			}

			$visit_cards .= <<<HTML
<article class="rp-visit-card urdu" dir="rtl">
	<div class="rp-visit-card-top">
		<strong class="urdu">#{$counter} · {$visit_date_display}</strong>
		{$amount_chip}
	</div>
	<p class="urdu"><i class="fa fa-stethoscope"></i> {$cond}</p>
	<p class="urdu"><i class="fa fa-medkit"></i> {$medicine}</p>
	<p class="urdu"><i class="fa fa-tint"></i> {$drug_dose}</p>
	<p class="urdu"><i class="fa fa-calendar"></i> اگلا دورہ: {$next_visit_display}</p>
</article>
HTML;
		}
	}

	$range_label = ($start_date_clean === $end_date_clean)
		? $start_dt->format('d-m-Y')
		: $start_dt->format('d-m-Y') . ' — ' . $end_dt->format('d-m-Y');

	$report_labels = array(
		'daily' => 'چیک شدہ',
		'vip' => 'وی آئی پی',
		'paid' => 'ادائیگی'
	);
	$report_label = $report_labels[$report_type] ?? 'رپورٹ';
	$vip_badge = $is_vip ? '<span class="rp-chip rp-chip--vip">VIP</span>' : '';
	$ini = rpd_h(rpd_initials($patient['name'] ?? ''));
	$paid_fmt = number_format($total_paid_amount, 0);
	$cell_d = $cell !== '' ? $cell : '—';
	$addr_d = $address !== '' ? $address : '—';
	$age_d = $age !== '' ? $age : '—';
	$dece_d = $dece !== '' ? $dece : '—';
	$pid = (int)$patient['id'];

	$visits_block = $visit_cards !== ''
		? '<div class="rp-visit-list urdu" dir="rtl">' . $visit_cards . '</div>'
		: '<div class="rp-empty urdu" dir="rtl"><i class="fa fa-info-circle"></i><p class="urdu mb-0">اس تاریخ کی حد میں کوئی دورہ نہیں</p></div>';

	$html = <<<HTML
<div class="rp-detail urdu" dir="rtl">
	<div class="rp-detail-hero urdu">
		<div class="rp-detail-hero-top">
			<span class="rp-avatar rp-avatar--a" aria-hidden="true">{$ini}</span>
			<div style="min-width:0;flex:1">
				<h4 class="urdu">{$name} {$vip_badge}</h4>
				<p class="urdu">#{$pid} · {$report_label} · {$range_label}</p>
			</div>
		</div>
		<div class="rp-detail-kpis urdu">
			<div class="rp-detail-kpi"><span class="urdu">کل دورے</span><strong>{$total_visits}</strong></div>
			<div class="rp-detail-kpi"><span class="urdu">ادائیگی دورے</span><strong>{$paid_visit_count}</strong></div>
			<div class="rp-detail-kpi"><span class="urdu">کل رقم</span><strong>{$paid_fmt}</strong></div>
			<div class="rp-detail-kpi"><span class="urdu">آخری دورہ</span><strong>{$last_visit}</strong></div>
		</div>
	</div>
	<div class="rp-detail-grid urdu" dir="rtl">
		<div class="rp-detail-field urdu"><label class="urdu">بیماری</label><div class="urdu">{$dece_d}</div></div>
		<div class="rp-detail-field urdu"><label class="urdu">عمر</label><div class="urdu">{$age_d}</div></div>
		<div class="rp-detail-field urdu"><label class="urdu">فون</label><div class="urdu">{$cell_d}</div></div>
		<div class="rp-detail-field urdu"><label class="urdu">پتہ</label><div class="urdu">{$addr_d}</div></div>
	</div>
	{$visits_block}
</div>
HTML;

	echo json_encode(array(
		'status' => true,
		'title' => ($patient['name'] ?? 'مریض') . ' - تفصیل',
		'html' => $html,
		'patient_id' => $pid,
		'report_type' => $report_type,
		'start_date' => $start_date_clean,
		'end_date' => $end_date_clean
	), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Exception $e) {
	echo json_encode(array('status' => false, 'message' => 'Error: ' . $e->getMessage()));
}

ob_end_flush();
exit;
