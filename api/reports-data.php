<?php
// Start output buffering
ob_start();

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
require_once '../include/config.php';
require_once '../include/functions.php';

// Clear output buffer
ob_clean();

// Set JSON header
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');

// Check session
if (!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id']) || $_SESSION['admin_id'] == false) {
	echo json_encode(['status' => false, 'message' => 'Unauthorized']);
	ob_end_flush();
	exit;
}

$report_type = isset($_GET['type']) ? trim($_GET['type']) : 'daily';
$date_range = isset($_GET['range']) ? trim($_GET['range']) : 'today';
$start_date = isset($_GET['start']) ? trim($_GET['start']) : date('Y-m-d');
$end_date = isset($_GET['end']) ? trim($_GET['end']) : date('Y-m-d');

// Calculate date ranges
$date_ranges = array(
	'today' => array(
		'start' => date('Y-m-d'),
		'end' => date('Y-m-d')
	),
	'weekly' => array(
		'start' => date('Y-m-d', strtotime('-7 days')),
		'end' => date('Y-m-d')
	),
	'fortnightly' => array(
		'start' => date('Y-m-d', strtotime('-14 days')),
		'end' => date('Y-m-d')
	),
	'monthly' => array(
		'start' => date('Y-m-d', strtotime('-30 days')),
		'end' => date('Y-m-d')
	),
	'custom' => array(
		'start' => $start_date,
		'end' => $end_date
	)
);

$selected_range = isset($date_ranges[$date_range]) ? $date_ranges[$date_range] : $date_ranges['today'];
$actual_start = $selected_range['start'];
$actual_end = $selected_range['end'];

// Escape dates for SQL
$start_escaped = mysqli_real_escape_string($connection_database, $actual_start);
$end_escaped = mysqli_real_escape_string($connection_database, $actual_end);

$start_attr = htmlspecialchars($actual_start, ENT_QUOTES, 'UTF-8');
$end_attr = htmlspecialchars($actual_end, ENT_QUOTES, 'UTF-8');

$html = '';
$total_count = 0;

try {
	// Format dates for display
	$start_date_formatted = date('d-m-Y', strtotime($actual_start));
	$end_date_formatted = date('d-m-Y', strtotime($actual_end));
	$date_range_label = '';
	if ($actual_start == $actual_end) {
		$date_range_label = $start_date_formatted;
	} else {
		$date_range_label = $start_date_formatted . ' سے ' . $end_date_formatted;
	}

	switch ($report_type) {
		case 'daily':
			// Daily Checked Patients - All patients who had visits in the date range
			$query = "SELECT i.id, i.name, i.dece, i.cell, i.address, i.age, i.amount,
				COUNT(h.id) AS visit_count,
				MAX(h.date) AS last_visit_date,
				SUM(CASE 
					WHEN h.amount IS NOT NULL AND h.amount != '' AND h.amount REGEXP '^[0-9]+(\\.[0-9]+)?$' 
						THEN CAST(h.amount AS DECIMAL(10,2)) 
					ELSE 0 
				END) AS total_paid_amount
				FROM history h
				INNER JOIN info i ON h.pat_id = i.id
				WHERE DATE(h.date) >= '$start_escaped' AND DATE(h.date) <= '$end_escaped'
				GROUP BY i.id, i.name, i.dece, i.cell, i.address, i.age, i.amount
				ORDER BY last_visit_date DESC";

			$result = mysqli_query($connection_database, $query);
			$total_count = mysqli_num_rows($result);

			// Get statistics for checked patients in this date range
			$stats_query = "SELECT 
				COUNT(DISTINCT h.pat_id) AS total_checked_patients,
				COUNT(DISTINCT CASE WHEN h.amount IS NOT NULL AND h.amount != '' AND h.amount REGEXP '^[0-9]+(\\.[0-9]+)?$' THEN h.pat_id END) AS paid_patients_count,
				COUNT(DISTINCT CASE WHEN (i.amount LIKE '%vip%' OR i.amount LIKE '%VIP%' OR i.amount LIKE '%وی آئی پی%') THEN h.pat_id END) AS vip_checked_count,
				COUNT(DISTINCT CASE WHEN (i.amount LIKE '%vip%' OR i.amount LIKE '%VIP%' OR i.amount LIKE '%وی آئی پی%')
					AND h.amount IS NOT NULL AND h.amount != '' AND h.amount REGEXP '^[0-9]+(\\.[0-9]+)?$'
				THEN h.pat_id END) AS vip_paid_patients
				FROM history h
				INNER JOIN info i ON h.pat_id = i.id
				WHERE DATE(h.date) >= '$start_escaped' AND DATE(h.date) <= '$end_escaped'";

			$stats_result = mysqli_query($connection_database, $stats_query);
			$stats_row = mysqli_fetch_assoc($stats_result);
			$total_checked = (int)($stats_row['total_checked_patients'] ?? 0);
			$paid_count = (int)($stats_row['paid_patients_count'] ?? 0);
			$vip_checked_count = (int)($stats_row['vip_checked_count'] ?? 0);
			$vip_paid_count = (int)($stats_row['vip_paid_patients'] ?? 0);
			$paid_regular_count = max($paid_count - $vip_paid_count, 0);
			$unpaid_count = max($total_checked - $paid_count, 0);
			$vip_unpaid_count = max($vip_checked_count - $vip_paid_count, 0);

			if ($result && $total_count > 0) {
				$checked_breakdown = 'ادائیگی والے: ' . $paid_count . ' | بغیر ادائیگی: ' . $unpaid_count . ' | وی آئی پی: ' . $vip_checked_count;
				$vip_breakdown = 'ادائیگی والے: ' . $vip_paid_count . ' | بغیر ادائیگی: ' . $vip_unpaid_count;
				$paid_breakdown = 'وی آئی پی: ' . $vip_paid_count . ' | دیگر: ' . $paid_regular_count;

				$html = <<<HTML
<div class="date-range-label urdu">
	<i class="fa fa-calendar"></i> {$date_range_label}
</div>
<div class="report-stats-container row g-2">
	<div class="col-12 col-sm-4">
		<div class="card info-card primary urdu">
			<div class="card-body urdu" style="direction: rtl;">
				<div class="d-flex justify-content-between align-items-center mb-1">
					<span class="info-card-label urdu">کل چیک شدہ</span>
					<span class="info-card-value urdu">{$total_checked}</span>
				</div>
				<div class="info-card-meta urdu">{$checked_breakdown}</div>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-4">
		<div class="card info-card info urdu">
			<div class="card-body urdu" style="direction: rtl;">
				<div class="d-flex justify-content-between align-items-center mb-1">
					<span class="info-card-label urdu">وی آئی پی</span>
					<span class="info-card-value urdu">{$vip_checked_count}</span>
				</div>
				<div class="info-card-meta urdu">{$vip_breakdown}</div>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-4">
		<div class="card info-card success urdu">
			<div class="card-body urdu" style="direction: rtl;">
				<div class="d-flex justify-content-between align-items-center mb-1">
					<span class="info-card-label urdu">ادائیگی والے</span>
					<span class="info-card-value urdu">{$paid_count}</span>
				</div>
				<div class="info-card-meta urdu">{$paid_breakdown}</div>
			</div>
		</div>
	</div>
</div>
<div class="card table-card border-0 shadow-sm mb-3">
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover table-sm align-middle mb-0 urdu">
				<thead class="table-primary text-center">
					<tr>
						<th class="urdu">آئی ڈی</th>
						<th class="urdu">نام</th>
						<th class="urdu">بیماری</th>
						<th class="urdu">فون</th>
						<th class="urdu">رقم</th>
						<th class="urdu">دوروں کی تعداد</th>
						<th class="urdu">آخری دورہ</th>
					</tr>
				</thead>
				<tbody>
HTML;

				while ($row = mysqli_fetch_assoc($result)) {
					$patientId = (int) $row['id'];
					$name = htmlspecialchars($row['name'] ?? '', ENT_QUOTES, 'UTF-8');
					$dece = htmlspecialchars($row['dece'] ?? '', ENT_QUOTES, 'UTF-8');
					$cell = htmlspecialchars($row['cell'] ?? '', ENT_QUOTES, 'UTF-8');
					$amount = htmlspecialchars($row['amount'] ?? '', ENT_QUOTES, 'UTF-8');
					$total_paid_amount = isset($row['total_paid_amount']) ? (float)$row['total_paid_amount'] : 0;
					$visit_count = (int) $row['visit_count'];
					$last_visit = !empty($row['last_visit_date']) ? date('d-m-Y', strtotime($row['last_visit_date'])) : '';
					$amount_display = $total_paid_amount > 0 ? number_format($total_paid_amount, 2) : (!empty($amount) ? $amount : '-');

					$html .= <<<HTML
			<tr class="report-row" data-patient-id="{$patientId}" data-patient-name="{$name}" data-report-type="daily" data-start="{$start_attr}" data-end="{$end_attr}">
				<td class="text-center">{$patientId}</td>
				<td class="urdu text-end text-nowrap">{$name}</td>
				<td class="urdu text-end text-nowrap">{$dece}</td>
				<td class="text-center text-nowrap">{$cell}</td>
				<td class="urdu text-center text-nowrap">{$amount_display}</td>
				<td class="text-center"><span class="badge badge-info">{$visit_count}</span></td>
				<td class="text-center text-nowrap">{$last_visit}</td>
			</tr>
HTML;
				}

				$html .= <<<HTML
		</tbody>
	</table>
</div>
</div>
</div>
HTML;
			} else {
				$html = '<div class="card table-card border-0 shadow-sm"><div class="card-body text-center py-5"><i class="fa fa-info-circle text-muted fa-2x mb-3"></i><p class="urdu text-muted mb-0">اس تاریخ کی حد میں کوئی چیک شدہ مریض نہیں ملا</p></div></div>';
			}
			break;

		case 'vip':
			// VIP Patients - VIP patients who had visits in the date range
			$query = "SELECT i.id, i.name, i.dece, i.cell, i.address, i.age, i.amount,
				COUNT(h.id) AS visit_count,
				MAX(h.date) AS last_visit_date,
				SUM(CASE 
					WHEN h.amount IS NOT NULL AND h.amount != '' AND h.amount REGEXP '^[0-9]+(\\.[0-9]+)?$'
						THEN CAST(h.amount AS DECIMAL(10,2))
					ELSE 0
				END) AS total_paid_amount
				FROM history h
				INNER JOIN info i ON h.pat_id = i.id
				WHERE DATE(h.date) >= '$start_escaped' AND DATE(h.date) <= '$end_escaped'
				AND (i.amount LIKE '%vip%' OR i.amount LIKE '%VIP%' OR i.amount LIKE '%وی آئی پی%')
				GROUP BY i.id, i.name, i.dece, i.cell, i.address, i.age, i.amount
				ORDER BY last_visit_date DESC";

			$result = mysqli_query($connection_database, $query);
			$total_count = mysqli_num_rows($result);

			// Get statistics for VIP patients in this date range
			$stats_query = "SELECT 
				COUNT(DISTINCT h.pat_id) AS total_vip_checked,
				COUNT(DISTINCT CASE WHEN h.amount IS NOT NULL AND h.amount != '' AND h.amount REGEXP '^[0-9]+(\\.[0-9]+)?$' THEN h.pat_id END) AS vip_paid_count,
				SUM(CASE WHEN h.amount IS NOT NULL AND h.amount != '' AND h.amount REGEXP '^[0-9]+(\\.[0-9]+)?$' THEN CAST(h.amount AS DECIMAL(10,2)) ELSE 0 END) AS vip_total_amount
				FROM history h
				INNER JOIN info i ON h.pat_id = i.id
				WHERE DATE(h.date) >= '$start_escaped' AND DATE(h.date) <= '$end_escaped'
				AND (i.amount LIKE '%vip%' OR i.amount LIKE '%VIP%' OR i.amount LIKE '%وی آئی پی%')";

			$stats_result = mysqli_query($connection_database, $stats_query);
			$stats_row = mysqli_fetch_assoc($stats_result);
			$total_vip_checked = $stats_row['total_vip_checked'] ?? 0;
			$vip_paid_count = $stats_row['vip_paid_count'] ?? 0;
			$vip_total_amount = $stats_row['vip_total_amount'] ?? 0;
			$vip_total_amount_formatted = number_format($vip_total_amount, 2);

			if ($result && $total_count > 0) {
				$html = <<<HTML
<div class="date-range-label urdu">
	<i class="fa fa-calendar"></i> {$date_range_label}
</div>
<div class="report-stats-container row g-2">
	<div class="col-12 col-sm-4">
		<div class="card info-card warning urdu">
			<div class="card-body d-flex justify-content-between align-items-center">
				<span class="info-card-label urdu">کل وی آئی پی</span>
				<span class="info-card-value urdu">{$total_vip_checked}</span>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-4">
		<div class="card info-card success urdu">
			<div class="card-body d-flex justify-content-between align-items-center">
				<span class="info-card-label urdu">ادائیگی والے</span>
				<span class="info-card-value urdu">{$vip_paid_count}</span>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-4">
		<div class="card info-card info urdu">
			<div class="card-body d-flex justify-content-between align-items-center">
				<span class="info-card-label urdu">کل رقم</span>
				<span class="info-card-value urdu">{$vip_total_amount_formatted}</span>
			</div>
		</div>
	</div>
</div>
<div class="card table-card border-0 shadow-sm">
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover table-sm align-middle mb-0 urdu">
				<thead class="table-primary text-center">
					<tr>
						<th class="urdu">آئی ڈی</th>
						<th class="urdu">نام</th>
						<th class="urdu">بیماری</th>
						<th class="urdu">فون</th>
						<th class="urdu">رقم</th>
						<th class="urdu">دوروں کی تعداد</th>
						<th class="urdu">آخری دورہ</th>
					</tr>
				</thead>
				<tbody>
HTML;

				while ($row = mysqli_fetch_assoc($result)) {
					$patientId = (int) $row['id'];
					$name = htmlspecialchars($row['name'] ?? '', ENT_QUOTES, 'UTF-8');
					$dece = htmlspecialchars($row['dece'] ?? '', ENT_QUOTES, 'UTF-8');
					$cell = htmlspecialchars($row['cell'] ?? '', ENT_QUOTES, 'UTF-8');
					$amount = htmlspecialchars($row['amount'] ?? '', ENT_QUOTES, 'UTF-8');
					$total_paid_amount = isset($row['total_paid_amount']) ? (float)$row['total_paid_amount'] : 0;
					$visit_count = (int) $row['visit_count'];
					$last_visit = !empty($row['last_visit_date']) ? date('d-m-Y', strtotime($row['last_visit_date'])) : '';
					$amount_display = $total_paid_amount > 0 ? number_format($total_paid_amount, 2) : (!empty($amount) ? $amount : '-');

					$html .= <<<HTML
			<tr class="report-row" data-patient-id="{$patientId}" data-patient-name="{$name}" data-report-type="vip" data-start="{$start_attr}" data-end="{$end_attr}">
				<td class="text-center">{$patientId}</td>
				<td class="urdu text-end text-nowrap"><span class="badge badge-warning" style="margin-left: 6px;">VIP</span>{$name}</td>
				<td class="urdu text-end text-nowrap">{$dece}</td>
				<td class="text-center text-nowrap">{$cell}</td>
				<td class="urdu text-center text-nowrap">{$amount_display}</td>
				<td class="text-center"><span class="badge badge-info">{$visit_count}</span></td>
				<td class="text-center text-nowrap">{$last_visit}</td>
			</tr>
HTML;
				}

				$html .= <<<HTML
		</tbody>
	</table>
</div>
</div>
</div>
HTML;
			} else {
				$html = '<div class="card table-card border-0 shadow-sm"><div class="card-body text-center py-5"><i class="fa fa-info-circle text-muted fa-2x mb-3"></i><p class="urdu text-muted mb-0">اس تاریخ کی حد میں کوئی وی آئی پی مریض نہیں ملا</p></div></div>';
			}
			break;

		case 'paid':
			// Paid Patients - Patients who made payments in the date range
			// Group by patient to show unique patients with their payment details
			$query = "SELECT i.id, i.name, i.dece, i.cell, i.address, i.age, i.amount,
						COUNT(h.id) as paid_visit_count,
						SUM(CAST(h.amount AS DECIMAL(10,2))) as total_paid_amount,
						MAX(h.date) as last_paid_date
						FROM history h
						INNER JOIN info i ON h.pat_id = i.id
						WHERE DATE(h.date) >= '$start_escaped' AND DATE(h.date) <= '$end_escaped'
						AND h.amount IS NOT NULL 
						AND h.amount != ''
						AND h.amount REGEXP '^[0-9]+(\\.[0-9]+)?$'
						AND CAST(h.amount AS DECIMAL(10,2)) > 0
						GROUP BY i.id, i.name, i.dece, i.cell, i.address, i.age, i.amount
						ORDER BY last_paid_date DESC";

			$result = mysqli_query($connection_database, $query);
			$total_count = mysqli_num_rows($result);

			// Get statistics for paid patients in this date range
			$stats_query = "SELECT 
				COUNT(DISTINCT h.pat_id) AS total_paid_patients,
				COUNT(DISTINCT CASE WHEN (i.amount LIKE '%vip%' OR i.amount LIKE '%VIP%' OR i.amount LIKE '%وی آئی پی%') THEN h.pat_id END) AS vip_paid_count,
				SUM(CASE WHEN h.amount IS NOT NULL AND h.amount != '' AND h.amount REGEXP '^[0-9]+(\\.[0-9]+)?$' THEN CAST(h.amount AS DECIMAL(10,2)) ELSE 0 END) AS total_paid_amount
				FROM history h
				INNER JOIN info i ON h.pat_id = i.id
				WHERE DATE(h.date) >= '$start_escaped' AND DATE(h.date) <= '$end_escaped'
				AND h.amount IS NOT NULL 
				AND h.amount != ''
				AND h.amount REGEXP '^[0-9]+(\\.[0-9]+)?$'";

			$stats_result = mysqli_query($connection_database, $stats_query);
			$stats_row = mysqli_fetch_assoc($stats_result);
			$total_paid_patients = $stats_row['total_paid_patients'] ?? 0;
			$vip_paid_count = $stats_row['vip_paid_count'] ?? 0;
			$total_paid_amount = $stats_row['total_paid_amount'] ?? 0;
			$total_paid_amount_formatted = number_format($total_paid_amount, 2);

			if ($result && $total_count > 0) {
				$html = <<<HTML
<div class="date-range-label urdu">
	<i class="fa fa-calendar"></i> {$date_range_label}
</div>
<div class="report-stats-container row g-2">
	<div class="col-12 col-sm-4">
		<div class="card info-card success urdu">
			<div class="card-body d-flex justify-content-between align-items-center">
				<span class="info-card-label urdu">کل ادائیگی والے</span>
				<span class="info-card-value urdu">{$total_paid_patients}</span>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-4">
		<div class="card info-card warning urdu">
			<div class="card-body d-flex justify-content-between align-items-center">
				<span class="info-card-label urdu">وی آئی پی</span>
				<span class="info-card-value urdu">{$vip_paid_count}</span>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-4">
		<div class="card info-card info urdu">
			<div class="card-body d-flex justify-content-between align-items-center">
				<span class="info-card-label urdu">کل رقم</span>
				<span class="info-card-value urdu">{$total_paid_amount_formatted}</span>
			</div>
		</div>
	</div>
</div>
<div class="card table-card border-0 shadow-sm">
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover table-sm align-middle mb-0 urdu">
				<thead class="table-primary text-center">
					<tr>
						<th class="urdu">آئی ڈی</th>
						<th class="urdu">نام</th>
						<th class="urdu">بیماری</th>
						<th class="urdu">فون</th>
						<th class="urdu">رقم (مریض)</th>
						<th class="urdu">کل ادائیگی</th>
						<th class="urdu">ادائیگی کی تعداد</th>
						<th class="urdu">آخری ادائیگی</th>
					</tr>
				</thead>
				<tbody>
HTML;

				while ($row = mysqli_fetch_assoc($result)) {
					$patientId = (int) $row['id'];
					$name = htmlspecialchars($row['name'] ?? '', ENT_QUOTES, 'UTF-8');
					$dece = htmlspecialchars($row['dece'] ?? '', ENT_QUOTES, 'UTF-8');
					$cell = htmlspecialchars($row['cell'] ?? '', ENT_QUOTES, 'UTF-8');
					$patient_amount = htmlspecialchars($row['amount'] ?? '', ENT_QUOTES, 'UTF-8');
					$paid_visit_count = (int) $row['paid_visit_count'];
					$total_paid_amount = number_format((float)$row['total_paid_amount'], 2);
					$last_paid_date = !empty($row['last_paid_date']) ? date('d-m-Y', strtotime($row['last_paid_date'])) : '';
					$patient_amount_display = !empty($patient_amount) ? $patient_amount : '-';
					
					// Check if VIP
					$is_vip = (stripos($patient_amount, 'vip') !== false || stripos($patient_amount, 'وی آئی پی') !== false);
					$vip_badge = $is_vip ? '<span class="badge badge-warning" style="margin-left: 6px;">VIP</span>' : '';

					$html .= <<<HTML
			<tr class="report-row" data-patient-id="{$patientId}" data-patient-name="{$name}" data-report-type="paid" data-start="{$start_attr}" data-end="{$end_attr}">
				<td class="text-center">{$patientId}</td>
				<td class="urdu text-end text-nowrap">{$vip_badge}{$name}</td>
				<td class="urdu text-end text-nowrap">{$dece}</td>
				<td class="text-center text-nowrap">{$cell}</td>
				<td class="urdu text-center text-nowrap">{$patient_amount_display}</td>
				<td class="text-center text-nowrap">
					<span class="text-success fw-semibold">{$total_paid_amount}</span>
					<small class="text-muted urdu ms-1">روپے</small>
				</td>
				<td class="text-center"><span class="badge badge-info">{$paid_visit_count}</span></td>
				<td class="text-center text-nowrap">{$last_paid_date}</td>
			</tr>
HTML;
				}

				$html .= <<<HTML
		</tbody>
	</table>
</div>
</div>
</div>
HTML;
			} else {
				$html = '<div class="card table-card border-0 shadow-sm"><div class="card-body text-center py-5"><i class="fa fa-info-circle text-muted fa-2x mb-3"></i><p class="urdu text-muted mb-0">اس تاریخ کی حد میں کوئی ادائیگی والا مریض نہیں ملا</p></div></div>';
			}
			break;

		default:
			$html = '<div class="text-center p-4"><i class="fa fa-exclamation-triangle text-danger" style="font-size: 48px;"></i><p class="urdu text-danger mt-3">غلط رپورٹ کی قسم</p></div>';
	}

	echo json_encode([
		'status' => true,
		'html' => $html,
		'total_count' => $total_count,
		'report_type' => $report_type,
		'date_range' => $date_range,
		'start_date' => $actual_start,
		'end_date' => $actual_end
	], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Exception $e) {
	echo json_encode([
		'status' => false,
		'message' => 'Error: ' . $e->getMessage()
	]);
}

ob_end_flush();
exit;
