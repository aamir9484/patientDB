<?php
	require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';

	// Cupping task is done (existing behavior — unchanged)
	if(isset($_POST['done'])){
		$visiter_id 	= cleanStr($_POST['visiter_id']);
		$cupping_id 	= cleanStr($_POST['cupping_id']);
		
		$update = insert_and_update_data('update', 'cupping_visit', 
		array('thumbnail'		=> '1'),"cupping_id ='$cupping_id' and id = '$visiter_id'" );
		if($update == true){
			$error[] = "Cupping is done";   
		}else{
			$error[] = "Something Went Wrong == exclamation-triangle  == danger";
		}
	}

	$current_date = date('Y-m-d');
	$month_start = date('Y-m-01');
	$month_end_excl = date('Y-m-01', strtotime('+1 month', strtotime($month_start)));
	/* Booking = no visits yet, registered in current calendar month only */
	$hijama_booking = selectQuery("SELECT 0 AS visiter_id, c.id AS cupping_id, c.total_cup, '' AS amount,
		c.hajama_time AS time, c.moon_day,
		c.id, c.name, c.cell, c.reason, c.address, c.picture, c.booking_fee, c.hajama_time, c.date AS reg_date
		FROM cupping c
		WHERE NOT EXISTS (
			SELECT 1 FROM cupping_visit cv WHERE cv.cupping_id = c.id
		)
		AND DATE(c.`date`) >= '$month_start'
		AND DATE(c.`date`) < '$month_end_excl'
		ORDER BY c.id DESC");
	$hijama_done = selectQuery("SELECT cv.id AS visiter_id, cv.cupping_id, cv.total_cup, cv.amount, cv.time, cv.moon_day,
		c.id, c.name, c.cell, c.reason, c.address, c.picture, c.booking_fee, c.hajama_time, c.date AS reg_date
		FROM cupping_visit cv
		INNER JOIN cupping c ON c.id = cv.cupping_id
		WHERE cv.thumbnail = '1' AND DATE(cv.`date`) = '$current_date'
		ORDER BY cv.id DESC");

	if (!function_exists('da_hijama_cards')) {
		function da_hijama_cards($rows, $mode) {
			if (empty($rows) || !is_array($rows)) {
				$empty_msg = ($mode === 'done') ? 'آج کوئی مکمل حجامہ نہیں' : 'کوئی بکنگ نہیں';
				echo '<div class="da-hj-empty urdu">'.$empty_msg.'</div>';
				return;
			}
			foreach ($rows as $data) {
				$cuppingId   = (int)$data['id'];
				$name        = htmlspecialchars((string)$data['name'], ENT_QUOTES, 'UTF-8');
				$cell        = htmlspecialchars((string)$data['cell'], ENT_QUOTES, 'UTF-8');
				$reason      = htmlspecialchars((string)$data['reason'], ENT_QUOTES, 'UTF-8');
				$booking_fee = htmlspecialchars((string)($data['booking_fee'] ?? ''), ENT_QUOTES, 'UTF-8');
				$total_cup   = htmlspecialchars((string)($data['total_cup'] ?? ''), ENT_QUOTES, 'UTF-8');
				$amount      = htmlspecialchars((string)($data['amount'] ?? ''), ENT_QUOTES, 'UTF-8');
				$time        = htmlspecialchars((string)($data['time'] ?? ''), ENT_QUOTES, 'UTF-8');
				$hajama_time = htmlspecialchars((string)($data['hajama_time'] ?? ''), ENT_QUOTES, 'UTF-8');
				$show_time   = $time !== '' && $time !== '00:00:00' ? $time : $hajama_time;
				if ($show_time === '00:00:00') $show_time = '';
				$reg_date = '';
				if (!empty($data['reg_date'])) {
					$rts = strtotime($data['reg_date']);
					if ($rts) $reg_date = date('d-m-Y', $rts);
				}
				$detail = 'cupping_detail.php?cupping_id='.$cuppingId;

				echo '<article class="da-hj-card da-hj-card--'.$mode.'">';
				echo '<div class="da-hj-main">';
				echo '<div class="da-hj-top">';
				echo '<h3 class="da-hj-name urdu"><a class="urdu" href="'.$detail.'">'.$name.'</a></h3>';
				if ($mode === 'booking') {
					echo '<span class="da-hj-badge da-hj-badge--book urdu">بکنگ</span>';
				} else {
					echo '<span class="da-hj-badge da-hj-badge--done urdu">مکمل</span>';
				}
				echo '</div>';
				if ($reason !== '') echo '<p class="da-hj-reason urdu">'.$reason.'</p>';
				echo '<div class="da-hj-meta">';
				if ($cell !== '') echo '<span dir="ltr"><i class="fa fa-phone"></i> '.$cell.'</span>';
				if ($show_time !== '') echo '<span dir="ltr"><i class="fa fa-clock-o"></i> '.$show_time.'</span>';
				if ($mode === 'booking' && $reg_date !== '') echo '<span dir="ltr"><i class="fa fa-calendar-o"></i> '.$reg_date.'</span>';
				if ($booking_fee !== '') echo '<span class="urdu"><i class="fa fa-ticket"></i> فیس '.$booking_fee.'</span>';
				if ($mode === 'done' && $total_cup !== '' && $total_cup !== '0') echo '<span class="urdu"><i class="fa fa-circle-o"></i> کپ '.$total_cup.'</span>';
				if ($mode === 'done' && $amount !== '') echo '<span class="urdu"><i class="fa fa-money"></i> '.$amount.'</span>';
				echo '</div>';
				echo '</div>';
				echo '<div class="da-hj-actions">';
				if ($mode === 'booking') {
					echo '<a href="'.$detail.'" class="da-hj-btn da-hj-btn-done urdu">وزٹ درج کریں</a>';
				} else {
					echo '<a href="'.$detail.'" class="da-hj-btn da-hj-btn-ghost urdu">تفصیل</a>';
				}
				echo '</div>';
				echo '</article>';
			}
		}
	}

	$book_count = (!empty($hijama_booking['status']) && !empty($hijama_booking['data'])) ? count($hijama_booking['data']) : 0;
	$done_count = (!empty($hijama_done['status']) && !empty($hijama_done['data'])) ? count($hijama_done['data']) : 0;
?>

<link rel="stylesheet" type="text/css" href="css/dashboard-analytics.css?v=20261028v">

<div id="dashAnalytics" class="dash-analytics">

	<header class="da-toolbar">
		<div class="da-toolbar-left">
			<div class="da-toolbar-icon"><i class="fa fa-tachometer"></i></div>
			<div>
				<h1 class="da-toolbar-title">Dashboard</h1>
				<p class="da-toolbar-sub">Clinic analytics overview · <span id="daGeneratedAt">Loading…</span></p>
			</div>
		</div>
		<div class="da-toolbar-actions">
			<a href="reports.php" class="da-btn da-btn-primary"><i class="fa fa-bar-chart"></i><span>Reports</span></a>
			<a href="patients.php" class="da-btn da-btn-ghost"><i class="fa fa-users"></i><span>Patients</span></a>
		</div>
	</header>

	<section class="da-kpi-grid" aria-label="Key metrics">
		<article class="da-kpi da-kpi--slate">
			<span class="da-kpi-ico" aria-hidden="true"><i class="fa fa-users"></i></span>
			<div class="da-kpi-body">
				<p class="da-kpi-label">Patients</p>
				<p class="da-kpi-value" id="daKpiPatients">—</p>
				<p class="da-kpi-hint" id="daKpiPatientsSub">—</p>
			</div>
		</article>
		<article class="da-kpi da-kpi--blue">
			<span class="da-kpi-ico" aria-hidden="true"><i class="fa fa-stethoscope"></i></span>
			<div class="da-kpi-body">
				<p class="da-kpi-label">Visits today</p>
				<p class="da-kpi-value" id="daKpiVisits">—</p>
				<p class="da-kpi-hint" id="daKpiVisitsSub">—</p>
			</div>
		</article>
		<article class="da-kpi da-kpi--green">
			<span class="da-kpi-ico" aria-hidden="true"><i class="fa fa-money"></i></span>
			<div class="da-kpi-body">
				<p class="da-kpi-label">Revenue today</p>
				<p class="da-kpi-value" id="daKpiRevenue">—</p>
				<p class="da-kpi-hint" id="daKpiRevenueSub">—</p>
			</div>
		</article>
		<article class="da-kpi da-kpi--plum">
			<span class="da-kpi-ico" aria-hidden="true"><i class="fa fa-line-chart"></i></span>
			<div class="da-kpi-body">
				<p class="da-kpi-label">Revenue 30d</p>
				<p class="da-kpi-value" id="daKpiMonthRev">—</p>
				<p class="da-kpi-hint" id="daKpiMonthRevSub">—</p>
			</div>
		</article>
		<article class="da-kpi da-kpi--teal">
			<span class="da-kpi-ico" aria-hidden="true"><i class="fa fa-medkit"></i></span>
			<div class="da-kpi-body">
				<p class="da-kpi-label">Medicines</p>
				<p class="da-kpi-value" id="daKpiMeds">—</p>
				<p class="da-kpi-hint" id="daKpiMedsSub">—</p>
			</div>
		</article>
		<article class="da-kpi da-kpi--wine">
			<span class="da-kpi-ico" aria-hidden="true"><i class="fa fa-tint"></i></span>
			<div class="da-kpi-body">
				<p class="da-kpi-label">Hijama</p>
				<p class="da-kpi-value" id="daKpiCupping">—</p>
				<p class="da-kpi-hint" id="daKpiCuppingSub">—</p>
			</div>
		</article>
		<article class="da-kpi da-kpi--navy">
			<span class="da-kpi-ico" aria-hidden="true"><i class="fa fa-database"></i></span>
			<div class="da-kpi-body">
				<p class="da-kpi-label">All visits</p>
				<p class="da-kpi-value" id="daKpiTotalVisits">—</p>
				<p class="da-kpi-hint" id="daKpiTotalVisitsSub">Lifetime</p>
			</div>
		</article>
		<article class="da-kpi da-kpi--bronze">
			<span class="da-kpi-ico" aria-hidden="true"><i class="fa fa-star"></i></span>
			<div class="da-kpi-body">
				<p class="da-kpi-label">VIP 30d</p>
				<p class="da-kpi-value" id="daKpiVip">—</p>
				<p class="da-kpi-hint" id="daKpiVipSub">VIP visits</p>
			</div>
		</article>
	</section>

	<section class="da-hijama" aria-label="Hijama today">
		<div class="da-hijama-head">
			<div>
				<h2 class="urdu">آج کی حجامہ</h2>
				<p class="urdu">بکنگ بغیر وزٹ · مکمل آج</p>
			</div>
			<a href="cupping_DB.php" class="da-feed-link">All hijama <i class="fa fa-angle-right"></i></a>
		</div>
		<div class="da-hijama-grid">
			<div class="da-hijama-col da-hijama-col--book">
				<div class="da-hijama-col-head">
					<span class="da-hijama-ico" aria-hidden="true"><i class="fa fa-calendar-check-o"></i></span>
					<div class="da-hijama-col-title">
						<h3 class="urdu">حجامہ بکنگ</h3>
						<p class="urdu">اس مہینے · بغیر وزٹ</p>
					</div>
					<span class="da-hijama-count"><?php echo (int)$book_count; ?></span>
				</div>
				<div class="da-hijama-list">
					<?php da_hijama_cards(!empty($hijama_booking['data']) ? $hijama_booking['data'] : array(), 'booking'); ?>
				</div>
			</div>
			<div class="da-hijama-col da-hijama-col--done">
				<div class="da-hijama-col-head">
					<span class="da-hijama-ico" aria-hidden="true"><i class="fa fa-check-circle"></i></span>
					<div class="da-hijama-col-title">
						<h3 class="urdu">حجامہ مکمل</h3>
						<p class="urdu">آج مکمل شدہ</p>
					</div>
					<span class="da-hijama-count"><?php echo (int)$done_count; ?></span>
				</div>
				<div class="da-hijama-list">
					<?php da_hijama_cards(!empty($hijama_done['data']) ? $hijama_done['data'] : array(), 'done'); ?>
				</div>
			</div>
		</div>
	</section>

	<section class="da-charts-grid" aria-label="Charts">
		<div class="da-panel da-panel--wide">
			<div class="da-panel-head">
				<h2>Visits &amp; Revenue</h2>
				<span>Last 14 days</span>
			</div>
			<div class="da-chart-box">
				<canvas id="daChartActivity"></canvas>
			</div>
		</div>
		<div class="da-panel">
			<div class="da-panel-head da-panel-head--split">
				<div>
					<h2>New Patients &amp; Visits</h2>
					<span id="daPatientsRangeLabel">6 months</span>
				</div>
				<div class="da-range-toggle" role="group" aria-label="Patient chart range">
					<button type="button" class="da-range-btn" data-patients-range="1m" id="daPatientsRange1m" title="Current calendar month">This Month</button>
					<button type="button" class="da-range-btn is-active" data-patients-range="6m" id="daPatientsRange6m" title="Last 6 calendar months">6 Months</button>
				</div>
			</div>
			<div class="da-chart-box da-chart-box--patients">
				<canvas id="daChartPatients"></canvas>
			</div>
		</div>
		<div class="da-panel da-panel--wide da-panel--diseases">
			<div class="da-panel-head">
				<h2 class="urdu">Top بیماری</h2>
				<span>By patients</span>
			</div>
			<div class="da-chart-box da-chart-box--diseases">
				<canvas id="daChartDiseases"></canvas>
			</div>
		</div>
		<div class="da-panel">
			<div class="da-panel-head">
				<h2>Medicine Stock</h2>
				<span>Inventory</span>
			</div>
			<div class="da-chart-box da-chart-box--donut">
				<canvas id="daChartStock"></canvas>
			</div>
		</div>
	</section>

	<section class="da-lists-grid" aria-label="Lists">
		<article class="da-panel da-feed da-feed--stock">
			<div class="da-panel-head">
				<div class="da-feed-head">
					<span class="da-feed-ico" aria-hidden="true"><i class="fa fa-exclamation-triangle"></i></span>
					<div>
						<h2>Low Stock</h2>
						<p class="da-feed-sub">Needs restock soon</p>
					</div>
				</div>
				<a class="da-feed-link" href="medicines.php">View all <i class="fa fa-angle-right"></i></a>
			</div>
			<ul class="da-list" id="daListLowStock">
				<li class="da-empty">Loading…</li>
			</ul>
		</article>
		<article class="da-panel da-feed da-feed--patients">
			<div class="da-panel-head">
				<div class="da-feed-head">
					<span class="da-feed-ico" aria-hidden="true"><i class="fa fa-user-plus"></i></span>
					<div>
						<h2>Recent Patients</h2>
						<p class="da-feed-sub">Newly registered</p>
					</div>
				</div>
				<a class="da-feed-link" href="patients.php">View all <i class="fa fa-angle-right"></i></a>
			</div>
			<ul class="da-list" id="daListPatients">
				<li class="da-empty">Loading…</li>
			</ul>
		</article>
		<article class="da-panel da-feed da-feed--visits">
			<div class="da-panel-head">
				<div class="da-feed-head">
					<span class="da-feed-ico" aria-hidden="true"><i class="fa fa-stethoscope"></i></span>
					<div>
						<h2>Latest Visits</h2>
						<p class="da-feed-sub">Most recent activity</p>
					</div>
				</div>
				<a class="da-feed-link" href="reports.php">Reports <i class="fa fa-angle-right"></i></a>
			</div>
			<ul class="da-list" id="daListVisits">
				<li class="da-empty">Loading…</li>
			</ul>
		</article>
	</section>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="js/dashboard-analytics.js?v=20261028v"></script>

<?php
    include 'include/footer.php';
?>
