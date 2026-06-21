<?php 
	require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';
	
	// Get date range from URL or default to today
	$report_type = isset($_GET['type']) ? cleanStr($_GET['type']) : 'daily';
	$date_range = isset($_GET['range']) ? cleanStr($_GET['range']) : 'today';
	$start_date = isset($_GET['start']) ? cleanStr($_GET['start']) : date('Y-m-d');
	$end_date = isset($_GET['end']) ? cleanStr($_GET['end']) : date('Y-m-d');
	
	// Calculate date ranges
	$date_ranges = array(
		'today' => array(
			'start' => date('Y-m-d'),
			'end' => date('Y-m-d'),
			'label' => 'آج'
		),
		'weekly' => array(
			'start' => date('Y-m-d', strtotime('-7 days')),
			'end' => date('Y-m-d'),
			'label' => 'ہفتہ'
		),
		'fortnightly' => array(
			'start' => date('Y-m-d', strtotime('-14 days')),
			'end' => date('Y-m-d'),
			'label' => 'دو ہفتے'
		),
		'monthly' => array(
			'start' => date('Y-m-d', strtotime('-30 days')),
			'end' => date('Y-m-d'),
			'label' => 'ماہانہ'
		),
		'custom' => array(
			'start' => $start_date,
			'end' => $end_date,
			'label' => 'مخصوص تاریخ'
		)
	);
	
	$selected_range = isset($date_ranges[$date_range]) ? $date_ranges[$date_range] : $date_ranges['today'];
	$actual_start = $selected_range['start'];
	$actual_end = $selected_range['end'];
?>

<!-- Ultra-Compact Professional Reports Header -->
<div class="row pt-2 mt-3">
	<div class="col-12">
		<div class="card reports-header-card border-0 shadow-sm text-white">
			<div class="card-body py-3 px-4">
				<div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
					<div class="reports-header-title urdu">
						<span class="header-icon"><i class="fa fa-bar-chart"></i></span>
						<span>رپورٹس</span>
					</div>
					<div class="reports-tabs-container urdu">
						<button type="button" class="report-tab-btn urdu <?php echo $report_type == 'daily' ? 'active' : ''; ?>" data-report-type="daily" onclick="switchReportType('daily')">
							<i class="fa fa-calendar-check-o"></i>
							<span>چیک شدہ</span>
						</button>
						<button type="button" class="report-tab-btn urdu <?php echo $report_type == 'vip' ? 'active' : ''; ?>" data-report-type="vip" onclick="switchReportType('vip')">
							<i class="fa fa-star"></i>
							<span>وی آئی پی</span>
						</button>
						<button type="button" class="report-tab-btn urdu <?php echo $report_type == 'paid' ? 'active' : ''; ?>" data-report-type="paid" onclick="switchReportType('paid')">
							<i class="fa fa-money"></i>
							<span>ادائیگی</span>
						</button>
					</div>
				</div>
				<div class="reports-filter-container urdu mt-3">
					<div class="filter-row">
						<div class="filter-item">
							<label class="form-label mb-1 urdu text-end w-100">تاریخ:</label>
							<select id="quickDateRange" class="form-control form-control-sm urdu" onchange="applyQuickDateRange()">
								<option value="today" <?php echo $date_range == 'today' ? 'selected' : ''; ?>>آج</option>
								<option value="weekly" <?php echo $date_range == 'weekly' ? 'selected' : ''; ?>>ہفتہ</option>
								<option value="fortnightly" <?php echo $date_range == 'fortnightly' ? 'selected' : ''; ?>>دو ہفتے</option>
								<option value="monthly" <?php echo $date_range == 'monthly' ? 'selected' : ''; ?>>ماہانہ</option>
								<option value="custom" <?php echo $date_range == 'custom' ? 'selected' : ''; ?>>مخصوص</option>
							</select>
						</div>
						<div class="filter-item <?php echo $date_range != 'custom' ? 'd-none' : ''; ?>" id="startDateContainer">
							<label class="form-label mb-1 urdu text-end w-100">شروع:</label>
							<input type="date" id="startDate" class="form-control form-control-sm" value="<?php echo $actual_start; ?>">
						</div>
						<div class="filter-item <?php echo $date_range != 'custom' ? 'd-none' : ''; ?>" id="endDateContainer">
							<label class="form-label mb-1 urdu text-end w-100">آخر:</label>
							<input type="date" id="endDate" class="form-control form-control-sm" value="<?php echo $actual_end; ?>">
						</div>
						<div class="filter-item <?php echo $date_range != 'custom' ? 'd-none' : ''; ?>" id="applyButtonContainer">
							<label class="form-label mb-1 invisible">btn</label>
							<button type="button" class="btn btn-sm btn-primary urdu" onclick="applyFilters()">
								<i class="fa fa-check"></i> لاگو
							</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Results Container - Bootstrap Card -->
<div class="row">
	<div class="col-12">
		<div id="report-results-container" class="urdu">
			<div class="card table-card border-0 shadow-sm">
				<div class="card-body text-center py-5">
					<i class="fa fa-spinner fa-spin fa-2x text-primary mb-3"></i>
					<p class="urdu mb-0">لوڈ ہو رہا ہے...</p>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Patient Detail Modal -->
<div class="modal fade patient-detail-modal" id="patientDetailModal" tabindex="-1" role="dialog" aria-labelledby="patientDetailModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-xl modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title urdu" id="patientDetailModalLabel">مریض کی تفصیل</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="py-5 text-center">
					<i class="fa fa-spinner fa-spin fa-2x text-primary mb-3"></i>
					<p class="urdu mb-0">تفصیل لوڈ ہو رہی ہے...</p>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary urdu text-left" data-dismiss="modal">بند کریں</button>
			</div>
		</div>
	</div>
</div>

<style>
	/* Urdu Typeface Enforcement */
	.urdu, .urdu * {
		font-family: 'font-urdu' !important;
	}

	/* Ultra-Compact Professional Reports Styling - Modern */
	.reports-header-card {
		background: linear-gradient(135deg, #0f766e 0%, #0ea5e9 100%);
		border-radius: 14px;
		margin-bottom: 18px;
		box-shadow: 0 8px 22px rgba(14, 165, 233, 0.25);
	}

	.reports-header-title {
		display: flex;
		align-items: center;
		gap: 10px;
		font-size: 17px;
		font-weight: 600;
		direction: rtl;
		margin-bottom: 0;
	}

	.header-icon {
		display: flex;
		align-items: center;
		justify-content: center;
		width: 36px;
		height: 36px;
		border-radius: 50%;
		background: rgba(255,255,255,0.22);
		backdrop-filter: blur(2px);
		font-size: 16px;
	}

	.header-icon i {
		color: #ffffff;
		font-family: 'FontAwesome' !important;
	}

	.reports-tabs-container {
		display: flex;
		flex-wrap: wrap;
		gap: 8px;
		direction: rtl;
	}

	.report-tab-btn {
		display: flex;
		align-items: center;
		gap: 6px;
		padding: 6px 16px;
		border-radius: 999px;
		border: 1px solid rgba(255,255,255,0.45);
		background: rgba(255,255,255,0.16);
		color: #f8fafc;
		font-size: 13px;
		font-weight: 500;
		cursor: pointer;
		transition: all 0.2s ease;
		direction: rtl;
	}

	.report-tab-btn:hover {
		background: rgba(255,255,255,0.28);
		color: #ffffff;
	}

	.report-tab-btn.active {
		background: #ffffff;
		color: #0f766e;
		border-color: #ffffff;
		box-shadow: 0 4px 12px rgba(15, 118, 110, 0.25);
		font-weight: 600;
	}

	.report-tab-btn i {
		font-size: 14px;
	}
	
	/* Compact Filter Row - Modern */
	.reports-filter-container {
		background: #ffffff;
		border-radius: 12px;
		padding: 12px 14px;
		box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
		border: 1px solid rgba(14, 165, 233, 0.18);
	}
	
	.filter-row {
		display: flex;
		gap: 12px;
		align-items: flex-end;
		direction: rtl;
		flex-wrap: wrap;
	}
	
	.filter-item {
		flex: 1 1 200px;
		min-width: 0;
	}
	
	.filter-item:first-child {
		flex: 0 0 220px;
	}

	#applyButtonContainer {
		flex: 0 0 150px;
	}

	#applyButtonContainer .btn-sm {
		width: 100%;
	}
	
	.reports-filter-container .form-control-sm {
		width: 100%;
		height: 32px;
		font-size: 13px;
		border-radius: 6px;
		border: 1px solid rgba(14, 165, 233, 0.25);
		box-shadow: none;
	}
	
	.reports-filter-container .btn-sm {
		height: 32px;
		padding: 6px 16px;
		font-size: 12px;
		border-radius: 20px;
	}

	.reports-filter-container .btn-primary {
		background-color: #0f766e;
		border-color: #0f766e;
	}

	.reports-filter-container .btn-primary:hover,
	.reports-filter-container .btn-primary:focus {
		background-color: #0d9488;
		border-color: #0d9488;
	}
	
 	/* Info Cards - Bootstrap Compact */
 	.report-stats-container {
 		margin-bottom: 18px;
 	}

	.info-card {
		border: none;
		border-radius: 14px;
		box-shadow: 0 6px 20px rgba(15, 23, 42, 0.12);
		background: rgba(255, 255, 255, 0.95);
		backdrop-filter: blur(8px);
	}

	.info-card.primary { border-top: 3px solid #2563eb; }
	.info-card.success { border-top: 3px solid #047857; }
	.info-card.warning { border-top: 3px solid #c2410c; }
	.info-card.info { border-top: 3px solid #0f766e; }

	.info-card .card-body {
		padding: 8px 12px;
		direction: rtl;
	}

	.info-card-label.urdu {
		font-size: 14px;
		font-weight: 600;
		color: #1f2937;
		margin: 0;
		text-align: right;
	}

	.info-card-value.urdu {
		font-size: 20px;
		font-weight: 700;
		margin: 0;
		text-align: right;
	}

	.info-card-meta {
		font-size: 13px;
		color: #1d4ed8;
		margin: 0;
		text-align: right;
	}

	.info-card.primary .info-card-value { color: #2563eb; }
	.info-card.success .info-card-value { color: #047857; }
	.info-card.warning .info-card-value { color: #c2410c; }
	.info-card.info .info-card-value { color: #0f766e; }

	/* Bootstrap Table Card */
	.table-card {
		border-radius: 16px;
		background: rgba(255, 255, 255, 0.95);
		border: 1px solid rgba(148, 163, 184, 0.25);
		box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
		overflow: hidden;
	}

	.table-card .table {
		margin: 0;
	}

	.table-card .table thead th {
		font-size: 14px;
		font-weight: 600;
		white-space: nowrap;
		text-align: center;
	}

	.table-card .table tbody td {
		font-size: 14px;
		vertical-align: middle;
	}

	.report-row {
		cursor: pointer;
	}

	.report-row:hover {
		background: rgba(14, 165, 233, 0.08);
	}

	.patient-detail-modal .modal-dialog {
		max-width: 1100px;
		width: calc(100% - 40px);
	}

	@media (min-width: 1600px) {
		.patient-detail-modal .modal-dialog {
			max-width: 1300px;
		}
	}

	:root {
		--indigo-50: #eef2ff;
		--indigo-100: #e0e7ff;
		--indigo-200: #c7d2fe;
		--indigo-300: #a5b4fc;
		--indigo-500: #6366f1;
		--indigo-600: #4f46e5;
		--indigo-700: #4338ca;
		--indigo-900: #312e81;
	}

	.patient-detail-modal .modal-content {
		border-radius: 16px;
		border: 1px solid rgba(99, 102, 241, 0.18);
		box-shadow: 0 14px 32px rgba(79, 70, 229, 0.16);
	}

	.patient-detail-modal .modal-body {
		padding: 0.75rem 1rem;
	}

	.patient-detail-modal .modal-header,
	.patient-detail-modal .modal-footer {
		padding: 0.5rem 0.9rem;
		border-color: rgba(99, 102, 241, 0.16);
	}

	.patient-detail-modal .bg-indigo-50 {
		background-color: var(--indigo-50) !important;
	}

	.patient-detail-modal .bg-indigo-100 {
		background-color: var(--indigo-100) !important;
	}

	.patient-detail-modal .bg-indigo-200 {
		background-color: var(--indigo-200) !important;
	}

	.patient-detail-modal .text-indigo-500 {
		color: var(--indigo-500) !important;
	}

	.patient-detail-modal .text-indigo-600 {
		color: var(--indigo-600) !important;
	}

	.patient-detail-modal .text-indigo-700 {
		color: var(--indigo-700) !important;
	}

	.patient-detail-modal .text-indigo-900 {
		color: var(--indigo-900) !important;
	}

	.patient-detail-modal .border-indigo-100 {
		border-color: var(--indigo-100) !important;
	}

	.patient-detail-modal .border-indigo-200 {
		border-color: var(--indigo-200) !important;
	}
 
 	/* Date Range Label */
 	.date-range-label {
 		font-size: 12px;
		color: #666;
		margin-bottom: 8px;
		direction: rtl;
		text-align: right;
		padding: 0 4px;
	}
	
	/* Dark Mode Support */
	html[data-theme="dark"] .reports-header-card {
		background: linear-gradient(135deg, #0f172a 0%, #0b1120 100%);
		box-shadow: 0 12px 32px rgba(2, 6, 23, 0.55);
	}

	html[data-theme="dark"] .header-icon {
		background: rgba(148, 163, 184, 0.2);
	}

	html[data-theme="dark"] .report-tab-btn {
		border-color: rgba(148, 163, 184, 0.3);
		background: rgba(148, 163, 184, 0.15);
		color: #e2e8f0;
	}

	html[data-theme="dark"] .report-tab-btn:hover {
		background: rgba(148, 163, 184, 0.28);
		color: #f8fafc;
	}

	html[data-theme="dark"] .report-tab-btn.active {
		color: #0f766e;
	}

	html[data-theme="dark"] .reports-filter-container {
		background: rgba(15, 23, 42, 0.95);
		border-color: rgba(59, 130, 246, 0.3);
		box-shadow: 0 10px 28px rgba(2, 6, 23, 0.5);
	}
 
	html[data-theme="dark"] .reports-filter-container .form-control-sm {
		background-color: #1e293b;
		border-color: rgba(59, 130, 246, 0.35);
		color: #f3f4f6;
	}

	html[data-theme="dark"] .reports-filter-container .btn-primary {
		background-color: #14b8a6;
		border-color: #14b8a6;
	}
 
	html[data-theme="dark"] .info-card {
		background: rgba(30, 41, 59, 0.9);
		box-shadow: 0 10px 28px rgba(2, 6, 23, 0.4);
	}
	
	html[data-theme="dark"] .info-card .info-card-label,
	html[data-theme="dark"] .info-card .info-card-value {
		color: #e2e8f0;
	}
	
	html[data-theme="dark"] .table-card {
		background: rgba(17, 24, 39, 0.96);
		border-color: rgba(71, 85, 105, 0.45);
		box-shadow: 0 12px 36px rgba(2, 6, 23, 0.55);
	}
	
	html[data-theme="dark"] .table-card .table thead th {
		background: rgba(51, 65, 85, 0.85);
		color: #e2e8f0;
		border-color: rgba(71, 85, 105, 0.5);
	}
	
	html[data-theme="dark"] .table-card .table tbody td {
		color: #e2e8f0;
		border-color: rgba(71, 85, 105, 0.4);
	}
	
	html[data-theme="dark"] .table-card .table tbody tr:hover {
		background: rgba(51, 65, 85, 0.7);
	}
	
	/* Responsive */
	@media (max-width: 768px) {
		.reports-tabs-container {
			flex-wrap: wrap;
		}
		
		.report-tab-btn {
			flex: 1;
			min-width: 100px;
			justify-content: center;
		}
		
		.filter-row {
			flex-direction: column;
		}
		
		.filter-item {
			width: 100%;
		}
		
		.report-stats-container {
			grid-template-columns: 1fr;
		}
	}
</style>

<script>
	var currentReportType = '<?php echo $report_type; ?>';
	var currentDateRange = '<?php echo $date_range; ?>';
	var currentStartDate = '<?php echo $actual_start; ?>';
	var currentEndDate = '<?php echo $actual_end; ?>';
	
	function calculateDateRange(range) {
		var today = new Date();
		var startDate, endDate;
		
		// Format date as YYYY-MM-DD
		function formatDate(date) {
			var year = date.getFullYear();
			var month = String(date.getMonth() + 1).padStart(2, '0');
			var day = String(date.getDate()).padStart(2, '0');
			return year + '-' + month + '-' + day;
		}
		
		switch(range) {
			case 'today':
				startDate = new Date(today);
				endDate = new Date(today);
				break;
			case 'weekly':
				startDate = new Date(today);
				startDate.setDate(today.getDate() - 7);
				endDate = new Date(today);
				break;
			case 'fortnightly':
				startDate = new Date(today);
				startDate.setDate(today.getDate() - 14);
				endDate = new Date(today);
				break;
			case 'monthly':
				startDate = new Date(today);
				startDate.setDate(today.getDate() - 30);
				endDate = new Date(today);
				break;
			case 'custom':
				// Keep existing dates
				startDate = $('#startDate').val() ? new Date($('#startDate').val()) : new Date(today);
				endDate = $('#endDate').val() ? new Date($('#endDate').val()) : new Date(today);
				break;
			default:
				startDate = new Date(today);
				endDate = new Date(today);
		}
		
		return {
			start: formatDate(startDate),
			end: formatDate(endDate)
		};
	}
	
	function toggleDateFields() {
		if($('#quickDateRange').val() === 'custom') {
			$('#startDateContainer, #endDateContainer, #applyButtonContainer').removeClass('d-none');
		} else {
			$('#startDateContainer, #endDateContainer, #applyButtonContainer').addClass('d-none');
		}
	}
	
	$(document).ready(function() {
		loadReportData();
		toggleDateFields();
		$('#quickDateRange').on('change', toggleDateFields);

		$('#report-results-container').on('click', '.report-row', function() {
			var $row = $(this);
			var patientId = $row.data('patient-id');
			if (!patientId) {
				return;
			}
			var patientName = $row.data('patient-name') || '';
			var reportType = $row.data('report-type') || currentReportType;
			var startDate = $row.data('start') || currentStartDate;
			var endDate = $row.data('end') || currentEndDate;
			showPatientDetails(patientId, reportType, startDate, endDate, patientName);
		});
	});
	
	function switchReportType(type) {
		currentReportType = type;
		// Update active tab
		$('.report-tab-btn').removeClass('active');
		$('.report-tab-btn[data-report-type="' + type + '"]').addClass('active');
		loadReportData();
	}
	
	function applyQuickDateRange() {
		currentDateRange = $('#quickDateRange').val();
		var dates = calculateDateRange(currentDateRange);
		currentStartDate = dates.start;
		currentEndDate = dates.end;
		
		// Update date inputs if visible
		if(currentDateRange === 'custom') {
			$('#startDate').val(currentStartDate);
			$('#endDate').val(currentEndDate);
		}
		
		toggleDateFields();
		if(currentDateRange !== 'custom') {
			loadReportData();
		}
	}
	
	function applyFilters() {
		currentDateRange = $('#quickDateRange').val();
		currentStartDate = $('#startDate').val();
		currentEndDate = $('#endDate').val();
		
		// Validate dates
		if(!currentStartDate || !currentEndDate) {
			alert('براہ کرم تاریخ منتخب کریں');
			return;
		}
		
		if(new Date(currentStartDate) > new Date(currentEndDate)) {
			alert('شروع کی تاریخ آخر تاریخ سے زیادہ نہیں ہونی چاہیے');
			return;
		}
		
		loadReportData();
	}
	
	function loadReportData() {
		$('#report-results-container').html('<div class="card table-card border-0 shadow-sm"><div class="card-body text-center py-5"><i class="fa fa-spinner fa-spin fa-2x text-primary mb-3"></i><p class="urdu mb-0">لوڈ ہو رہا ہے...</p></div></div>');
		
		var requestData = {
			type: currentReportType,
			range: currentDateRange,
			start: currentStartDate,
			end: currentEndDate
		};
		
		console.log('=== loadReportData ===');
		console.log('Report Type:', currentReportType);
		console.log('Date Range:', currentDateRange);
		console.log('Start Date:', currentStartDate);
		console.log('End Date:', currentEndDate);
		console.log('Request Data:', requestData);
		console.log('Full URL:', 'api/reports-data.php?' + $.param(requestData));
		
		$.ajax({
			url: 'api/reports-data.php',
			method: 'GET',
			data: requestData,
			dataType: 'json',
			success: function(response) {
				if(response.status) {
					// Update current dates from response
					if(response.start_date) currentStartDate = response.start_date;
					if(response.end_date) currentEndDate = response.end_date;
					
					$('#report-results-container').html(response.html);
				} else {
					console.error('API Error:', response.message);
					$('#report-results-container').html('<div class="alert alert-danger urdu text-center">' + (response.message || 'خطا: ڈیٹا لوڈ نہیں ہو سکا') + '</div>');
				}
			},
			error: function(xhr, status, error) {
				console.error('=== AJAX Error ===');
				console.error('Status:', status);
				console.error('Error:', error);
				console.error('XHR:', xhr);
				console.error('Response Text:', xhr.responseText);
				$('#report-results-container').html('<div class="alert alert-danger urdu text-center">خطا: سرور سے رابطہ قائم نہیں ہو سکا</div>');
			}
		});
	}

	function showPatientDetails(patientId, reportType, startDate, endDate, patientName) {
		var modal = $('#patientDetailModal');
		var fallbackTitle = patientName ? (patientName + ' - مریض کی تفصیل') : 'مریض کی تفصیل';
		modal.find('.modal-title').text(fallbackTitle);
		modal.find('.modal-body').html('<div class="py-5 text-center"><i class="fa fa-spinner fa-spin fa-2x text-primary mb-3"></i><p class="urdu mb-0">تفصیل لوڈ ہو رہی ہے...</p></div>');
		modal.modal('show');

		$.ajax({
			url: 'api/report-patient-details.php',
			method: 'POST',
			dataType: 'json',
			data: {
				patient_id: patientId,
				report_type: reportType,
				start_date: startDate,
				end_date: endDate
			},
			success: function(response) {
				if(response.status) {
					if(response.title) {
						modal.find('.modal-title').text(response.title);
					}
					modal.find('.modal-body').html(response.html);
				} else {
					modal.find('.modal-body').html('<div class="alert alert-warning urdu text-center mb-0">' + (response.message || 'تفصیل دستیاب نہیں ہے') + '</div>');
				}
			},
			error: function() {
				modal.find('.modal-body').html('<div class="alert alert-danger urdu text-center mb-0">تفصیل لوڈ کرنے میں مسئلہ آیا</div>');
			}
		});
	}
</script>

<?php
	include 'include/footer.php';
?>

