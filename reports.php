<?php
	require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';

	$report_type = isset($_GET['type']) ? cleanStr($_GET['type']) : 'daily';
	$date_range = isset($_GET['range']) ? cleanStr($_GET['range']) : 'monthly';
	$start_date = isset($_GET['start']) ? cleanStr($_GET['start']) : '';
	$end_date = isset($_GET['end']) ? cleanStr($_GET['end']) : '';

	$activity_end = date('Y-m-d');
	if (!empty($_SESSION['rpt_activity_end']) && !empty($_SESSION['rpt_activity_end_at']) && (time() - (int)$_SESSION['rpt_activity_end_at']) < 300) {
		$activity_end = $_SESSION['rpt_activity_end'];
	} else {
		$latest_q = mysqli_query($connection_database, "SELECT DATE(MAX(`date`)) AS d FROM history WHERE `date` IS NOT NULL AND `date` > '1970-01-01'");
		if ($latest_q && ($latest_row = mysqli_fetch_assoc($latest_q)) && !empty($latest_row['d']) && $latest_row['d'] !== '0000-00-00') {
			$activity_end = $latest_row['d'];
		}
		$_SESSION['rpt_activity_end'] = $activity_end;
		$_SESSION['rpt_activity_end_at'] = time();
	}
	$anchor_ts = strtotime($activity_end);

	$date_ranges = array(
		'today' => array('start' => $activity_end, 'end' => $activity_end),
		'weekly' => array('start' => date('Y-m-d', strtotime('-6 days', $anchor_ts)), 'end' => $activity_end),
		'fortnightly' => array('start' => date('Y-m-d', strtotime('-13 days', $anchor_ts)), 'end' => $activity_end),
		'monthly' => array('start' => date('Y-m-d', strtotime('-29 days', $anchor_ts)), 'end' => $activity_end),
		'custom' => array(
			'start' => $start_date !== '' ? $start_date : date('Y-m-d', strtotime('-29 days', $anchor_ts)),
			'end' => $end_date !== '' ? $end_date : $activity_end
		)
	);

	$selected_range = isset($date_ranges[$date_range]) ? $date_ranges[$date_range] : $date_ranges['monthly'];
	$actual_start = $selected_range['start'];
	$actual_end = $selected_range['end'];
	if (!in_array($report_type, array('daily', 'vip', 'paid'), true)) {
		$report_type = 'daily';
	}
?>

<link rel="stylesheet" type="text/css" href="css/reports.css?v=20260723d">

<div class="rp-page">
	<header class="rp-toolbar">
		<div class="rp-toolbar-left">
			<div class="rp-toolbar-icon"><i class="fa fa-bar-chart"></i></div>
			<div>
				<h1 class="rp-toolbar-title urdu">رپورٹس</h1>
				<p class="rp-toolbar-sub urdu">کلینک کی تفصیلی رپورٹس · آخری سرگرمی: <?php echo htmlspecialchars(date('d-m-Y', strtotime($activity_end))); ?></p>
			</div>
		</div>
		<div class="rp-tabs urdu" role="tablist">
			<button type="button" class="rp-tab <?php echo $report_type === 'daily' ? 'active' : ''; ?>" data-report-type="daily">
				<i class="fa fa-calendar-check-o"></i><span>چیک شدہ</span>
			</button>
			<button type="button" class="rp-tab <?php echo $report_type === 'vip' ? 'active' : ''; ?>" data-report-type="vip">
				<i class="fa fa-star"></i><span>وی آئی پی</span>
			</button>
			<button type="button" class="rp-tab <?php echo $report_type === 'paid' ? 'active' : ''; ?>" data-report-type="paid">
				<i class="fa fa-money"></i><span>ادائیگی</span>
			</button>
		</div>
	</header>

	<section class="rp-filters urdu">
		<div class="rp-filters-row">
			<div class="rp-filter-item">
				<label for="quickDateRange">تاریخ کی حد</label>
				<select id="quickDateRange" class="form-control form-control-sm urdu">
					<option value="today" <?php echo $date_range === 'today' ? 'selected' : ''; ?>>آخری دن</option>
					<option value="weekly" <?php echo $date_range === 'weekly' ? 'selected' : ''; ?>>ہفتہ</option>
					<option value="fortnightly" <?php echo $date_range === 'fortnightly' ? 'selected' : ''; ?>>دو ہفتے</option>
					<option value="monthly" <?php echo $date_range === 'monthly' ? 'selected' : ''; ?>>ماہانہ</option>
					<option value="custom" <?php echo $date_range === 'custom' ? 'selected' : ''; ?>>مخصوص</option>
				</select>
			</div>
			<div class="rp-filter-item <?php echo $date_range !== 'custom' ? 'd-none' : ''; ?>" id="startDateContainer">
				<label for="startDate">شروع</label>
				<input type="date" id="startDate" class="form-control form-control-sm" value="<?php echo htmlspecialchars($actual_start); ?>">
			</div>
			<div class="rp-filter-item <?php echo $date_range !== 'custom' ? 'd-none' : ''; ?>" id="endDateContainer">
				<label for="endDate">آخر</label>
				<input type="date" id="endDate" class="form-control form-control-sm" value="<?php echo htmlspecialchars($actual_end); ?>">
			</div>
			<div class="rp-filter-item <?php echo $date_range !== 'custom' ? 'd-none' : ''; ?>" id="applyButtonContainer">
				<label class="invisible">لاگو</label>
				<button type="button" class="btn btn-apply urdu" id="applyFiltersBtn">
					<i class="fa fa-check"></i> لاگو کریں
				</button>
			</div>
			<div class="rp-filter-item rp-filter-search">
				<label for="rpSearch">تلاش</label>
				<div class="rp-search-wrap">
					<i class="fa fa-search"></i>
					<input type="search" id="rpSearch" class="form-control form-control-sm urdu" placeholder="نام، فون، بیماری، آئی ڈی..." autocomplete="off">
				</div>
			</div>
		</div>
	</section>

	<section id="report-results-container" class="rp-results urdu">
		<div class="rp-skeleton">
			<div class="rp-skel-stats"><span></span><span></span><span></span><span></span></div>
			<div class="rp-skel-feed"><span></span><span></span><span></span><span></span><span></span></div>
		</div>
	</section>
</div>

<div class="modal fade patient-detail-modal" id="patientDetailModal" tabindex="-1" role="dialog" aria-labelledby="patientDetailModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered patient-detail-dialog" role="document">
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
				<button type="button" class="btn btn-secondary urdu" data-dismiss="modal">بند کریں</button>
			</div>
		</div>
	</div>
</div>

<script src="js/reports.js?v=20260723a"></script>
<script>
window.ReportsPage.init({
	reportType: <?php echo json_encode($report_type); ?>,
	dateRange: <?php echo json_encode($date_range); ?>,
	startDate: <?php echo json_encode($actual_start); ?>,
	endDate: <?php echo json_encode($actual_end); ?>,
	activityEnd: <?php echo json_encode($activity_end); ?>
});
</script>

<?php
	include 'include/footer.php';
?>
