<?php
ob_start();

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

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

$patient_id = isset($_POST['patient_id']) ? (int) $_POST['patient_id'] : 0;
$report_type = isset($_POST['report_type']) ? trim($_POST['report_type']) : 'daily';
$start_date = isset($_POST['start_date']) ? trim($_POST['start_date']) : date('Y-m-d');
$end_date = isset($_POST['end_date']) ? trim($_POST['end_date']) : date('Y-m-d');

$allowed_types = ['daily', 'vip', 'paid'];
if (!in_array($report_type, $allowed_types, true)) {
	$report_type = 'daily';
}

if ($patient_id <= 0) {
	echo json_encode(['status' => false, 'message' => 'مریض منتخب کریں']);
	ob_end_flush();
	exit;
}

$normalizeDate = static function ($value) {
	$value = trim((string) $value);
	if ($value === '') {
		return null;
	}
	$formats = ['Y-m-d', 'd-m-Y', 'Y/m/d'];
	foreach ($formats as $format) {
		$dt = DateTime::createFromFormat($format, $value);
		if ($dt instanceof DateTime && $dt->format($format) === $value) {
			return $dt;
		}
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
$start_boundary = $start_dt->format('Y-m-d 00:00:00');
$end_boundary = $end_dt->format('Y-m-d 23:59:59');

$start_date_escaped = mysqli_real_escape_string($connection_database, $start_date_clean);
$end_date_escaped = mysqli_real_escape_string($connection_database, $end_date_clean);
$start_boundary_escaped = mysqli_real_escape_string($connection_database, $start_boundary);
$end_boundary_escaped = mysqli_real_escape_string($connection_database, $end_boundary);

try {
	$patient_query = "SELECT id, name, dece, cell, address, age, amount FROM info WHERE id = {$patient_id} LIMIT 1";
	$patient_result = mysqli_query($connection_database, $patient_query);

	if (!$patient_result || mysqli_num_rows($patient_result) === 0) {
		echo json_encode(['status' => false, 'message' => 'مریض کا ریکارڈ نہیں ملا']);
		ob_end_flush();
		exit;
	}

	$patient = mysqli_fetch_assoc($patient_result);
	$name = htmlspecialchars($patient['name'] ?? '', ENT_QUOTES, 'UTF-8');
	$dece = htmlspecialchars($patient['dece'] ?? '', ENT_QUOTES, 'UTF-8');
	$cell = htmlspecialchars($patient['cell'] ?? '', ENT_QUOTES, 'UTF-8');
	$address = htmlspecialchars($patient['address'] ?? '', ENT_QUOTES, 'UTF-8');
	$age = htmlspecialchars($patient['age'] ?? '', ENT_QUOTES, 'UTF-8');
	$patient_amount = htmlspecialchars($patient['amount'] ?? '', ENT_QUOTES, 'UTF-8');

	$is_vip = false;
	if (!empty($patient['amount'])) {
		$amount_lower = strtolower($patient['amount']);
		$is_vip = (strpos($amount_lower, 'vip') !== false || strpos($patient['amount'], 'وی آئی پی') !== false);
	}

	$history_query = "SELECT id, `date`, amount, cond, medicine, drug_dose, next_visit FROM history WHERE pat_id = {$patient_id} AND DATE(`date`) >= '{$start_date_escaped}' AND DATE(`date`) <= '{$end_date_escaped}' ORDER BY `date` DESC";
	$history_result = mysqli_query($connection_database, $history_query);

	if ($history_result === false) {
		throw new Exception('Visits query failed: ' . mysqli_error($connection_database));
	}

	$total_visits = mysqli_num_rows($history_result);
	$paid_visit_count = 0;
	$total_paid_amount = 0.0;
	$visits_rows = '';
	$last_visit = '';
	$first_visit = '';
	$counter = 0;

	if ($total_visits > 0) {
		while ($visit = mysqli_fetch_assoc($history_result)) {
			$counter++;
			$visit_date_raw = $visit['date'] ?? '';
			$visit_date_display = !empty($visit_date_raw) ? date('d-m-Y', strtotime($visit_date_raw)) : '';
			if ($counter === 1) {
				$last_visit = $visit_date_display;
			}
			$first_visit = $visit_date_display;

			$amount_raw = trim($visit['amount'] ?? '');
			$amount_display = $amount_raw !== '' ? htmlspecialchars($amount_raw, ENT_QUOTES, 'UTF-8') : '-';
			if (preg_match('/^[0-9]+(\.[0-9]+)?$/', $amount_raw)) {
				$amount_value = (float) $amount_raw;
				$total_paid_amount += $amount_value;
				if ($amount_value > 0) {
					$paid_visit_count++;
				}
				$amount_display = number_format($amount_value, 2);
			}

			$cond = htmlspecialchars($visit['cond'] ?? '', ENT_QUOTES, 'UTF-8');
			$medicine = htmlspecialchars($visit['medicine'] ?? '', ENT_QUOTES, 'UTF-8');
			$drug_dose = htmlspecialchars($visit['drug_dose'] ?? '', ENT_QUOTES, 'UTF-8');

			$next_visit_raw = $visit['next_visit'] ?? '';
			$next_visit_display = '';
			if (!empty($next_visit_raw) && $next_visit_raw !== '0000-00-00' && $next_visit_raw !== '0000-00-00 00:00:00') {
				$next_visit_display = date('d-m-Y', strtotime($next_visit_raw));
			}

			$visits_rows .= <<<HTML
<tr>
	<td class="text-center">{$counter}</td>
	<td class="text-center text-nowrap">{$visit_date_display}</td>
	<td class="text-center text-nowrap">{$amount_display}</td>
	<td class="urdu">{$cond}</td>
	<td class="urdu">{$medicine}</td>
	<td class="urdu">{$drug_dose}</td>
	<td class="text-center text-nowrap">{$next_visit_display}</td>
</tr>
HTML;
		}
	}

	$range_label = ($start_date_clean === $end_date_clean)
		? $start_dt->format('d-m-Y')
		: $start_dt->format('d-m-Y') . ' سے ' . $end_dt->format('d-m-Y');
	$total_paid_formatted = $total_paid_amount > 0 ? number_format($total_paid_amount, 2) : '0.00';
	$paid_visit_count_display = $paid_visit_count > 0 ? $paid_visit_count : '0';
	$last_visit_display = !empty($last_visit) ? $last_visit : '-';
	$first_visit_display = !empty($first_visit) ? $first_visit : '-';
	$total_visits_display = $total_visits > 0 ? $total_visits : '0';

	$amount_accents = [
		'badge' => 'badge badge-warning text-dark',
		'alt' => 'badge badge-primary'
	];

	$amount_text = $patient_amount !== '' ? $patient_amount : '-';
	if (preg_match('/\b(vip|وی آئی پی)\b/i', $amount_text)) {
		$amount_text = '<span class="' . $amount_accents['badge'] . '">VIP</span> ' . htmlspecialchars($patient_amount, ENT_QUOTES, 'UTF-8');
	} else {
		$amount_text = htmlspecialchars($amount_text, ENT_QUOTES, 'UTF-8');
	}

	$report_labels = [
		'daily' => 'چیک شدہ مریض',
		'vip' => 'وی آئی پی مریض',
		'paid' => 'ادائیگی والے مریض'
	];
	$report_label = $report_labels[$report_type] ?? 'رپورٹ';

	$vip_badge = $is_vip ? '<span class="badge badge-warning text-dark ml-2">VIP</span>' : '';
	$name_badged = $vip_badge ? $name . ' ' . $vip_badge : $name;
	$cell_display = $cell !== '' ? $cell : '-';
	$address_display = $address !== '' ? $address : '-';
	$age_display = $age !== '' ? $age : '-';
	$condition_display = $dece !== '' ? $dece : '-';
	$patient_amount_display = $patient_amount !== '' ? $amount_text : '-';
	$range_display = $range_label;

	$visits_table = '';
	if (!empty($visits_rows)) {
		$visits_table = <<<HTML
<div class="card border-0 shadow-sm border border-indigo-100">
	<div class="card-header bg-indigo-100 border-indigo-100 py-2 d-flex justify-content-between align-items-center">
		<h6 class="mb-0 urdu text-indigo-700">دوروں کی تفصیل</h6>
		<span class="badge badge-light text-indigo-700 border border-indigo-200">کل دورے: {$total_visits_display}</span>
	</div>
	<div class="card-body p-0 bg-white">
		<div class="table-responsive">
			<table class="table table-sm table-striped table-bordered mb-0 align-middle urdu">
				<thead class="table-light text-center">
					<tr>
						<th class="text-center">#</th>
						<th class="text-center">تاریخ</th>
						<th class="text-center">ادائیگی</th>
						<th>حالت</th>
						<th>ادویات</th>
						<th>خوراک</th>
						<th class="text-center">اگلا دورہ</th>
					</tr>
				</thead>
				<tbody>
					{$visits_rows}
				</tbody>
			</table>
		</div>
	</div>
</div>
HTML;
	} else {
		$visits_table = '<div class="alert alert-info urdu text-center mb-0">اس تاریخ کی حد میں کوئی دورہ ریکارڈ نہیں ہوا</div>';
	}

	$patient_id_display = htmlspecialchars((string) $patient['id'], ENT_QUOTES, 'UTF-8');

	$html = <<<HTML
<div class="patient-detail-wrapper urdu">
	<div class="card border-0 shadow-sm border border-indigo-100 mb-2">
		<div class="card-body py-3 px-3">
			<div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-2 mb-2">
				<div>
					<h4 class="mb-1 fw-bold text-indigo-900">{$name_badged}</h4>
					<div class="small text-indigo-700">شناخت: #{$patient_id_display} | رپورٹ کی قسم: {$report_label}</div>
					<div class="small text-indigo-700">منتخب تاریخیں: {$range_display}</div>
				</div>
				<div class="text-lg-right small text-indigo-700">
					<div class="mb-1">فون: {$cell_display}</div>
					<div>پتہ: {$address_display}</div>
				</div>
			</div>
			<div class="row text-center text-lg-right g-2 mb-2">
				<div class="col-6 col-lg-3">
					<div class="px-2 py-2 bg-white border border-indigo-100 rounded">
						<div class="text-indigo-600 mb-1">کل دورے</div>
						<div class="h5 mb-0 text-indigo-900">{$total_visits_display}</div>
					</div>
				</div>
				<div class="col-6 col-lg-3">
					<div class="px-2 py-2 bg-white border border-indigo-100 rounded">
						<div class="text-indigo-600 mb-1">ادائیگی والے دورے</div>
						<div class="h5 mb-0 text-indigo-900">{$paid_visit_count_display}</div>
					</div>
				</div>
				<div class="col-6 col-lg-3">
					<div class="px-2 py-2 bg-white border border-indigo-100 rounded">
						<div class="text-indigo-600 mb-1">کل ادائیگی</div>
						<div class="h5 mb-0 text-indigo-900">{$total_paid_formatted} <span class="small text-indigo-600">روپے</span></div>
					</div>
				</div>
				<div class="col-6 col-lg-3">
					<div class="px-2 py-2 bg-white border border-indigo-100 rounded">
						<div class="text-indigo-600 mb-1">آخری دورہ</div>
						<div class="h5 mb-0 text-indigo-900">{$last_visit_display}</div>
					</div>
				</div>
			</div>
			<div class="row g-2 small text-indigo-700 mb-0">
				<div class="col-sm-6 col-lg-3">
					<div class="px-2 py-2 bg-indigo-50 border border-indigo-100 rounded h-100">
						<div class="text-indigo-600 mb-1" style="font-size: 1.08rem;">مریض کی حالت</div>
						<div class="fw-semibold text-indigo-900 mb-0" style="font-size: 1.08rem;">{$condition_display}</div>
					</div>
				</div>
				<div class="col-sm-6 col-lg-3">
					<div class="px-2 py-2 bg-indigo-50 border border-indigo-100 rounded h-100">
						<div class="text-indigo-600 mb-1" style="font-size: 1.08rem;">عمر</div>
						<div class="fw-semibold text-indigo-900 mb-0" style="font-size: 1.08rem;">{$age_display}</div>
					</div>
				</div>
				<div class="col-sm-6 col-lg-3">
					<div class="px-2 py-2 bg-indigo-50 border border-indigo-100 rounded h-100">
						<div class="text-indigo-600 mb-1" style="font-size: 1.08rem;">مریض کی رقم / نوٹ</div>
						<div class="fw-semibold text-indigo-900 mb-0" style="font-size: 1.08rem;">{$patient_amount_display}</div>
					</div>
				</div>
				<div class="col-sm-6 col-lg-3">
					<div class="px-2 py-2 bg-indigo-50 border border-indigo-100 rounded h-100">
						<div class="text-indigo-600 mb-1" style="font-size: 1.08rem;">پہلا ریکارڈ شدہ دورہ</div>
						<div class="fw-semibold text-indigo-900 mb-0" style="font-size: 1.08rem;">{$first_visit_display}</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	{$visits_table}
</div>
HTML;

	$title = $name . ' - #' . $patient_id_display;

	echo json_encode([
		'status' => true,
		'title' => $title,
		'html' => $html
	], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Exception $e) {
	echo json_encode([
		'status' => false,
		'message' => 'Error: ' . $e->getMessage()
	]);
}

ob_end_flush();
exit;
