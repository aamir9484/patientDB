<?php
/**
 * Hijama / cupping receipt print page.
 * ?partial=1 returns only receipt HTML (fast path for PrintTracker — same as print-presc.php).
 */
ob_start();

$is_partial = isset($_GET['partial']) && (string)$_GET['partial'] === '1';

if ($is_partial) {
	require_once 'include/config.php';
	require_once 'include/functions.php';
	session();
} else {
	require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';
}

$cupping_id = isset($_GET['cupping_id']) ? (int)$_GET['cupping_id'] : 0;

$name = 'N/A';
$cell = 'N/A';
$reason = 'N/A';
$totalcup = '0';
$moonDay = '';
$hajama_time = 'N/A';
$address = 'N/A';
$booking_fee = '';
$date = 'N/A';

if (!empty($connection_database) && $cupping_id > 0) {
	$pQ = "SELECT name, cell, reason, total_cup, moon_day, hajama_time, address, booking_fee, `date`
		FROM cupping WHERE id = '$cupping_id' LIMIT 1";
	$pQR = mysqli_query($connection_database, $pQ);
	if ($pQR && mysqli_num_rows($pQR) > 0) {
		$row = mysqli_fetch_assoc($pQR);
		$name = !empty($row['name']) ? $row['name'] : 'N/A';
		$cell = !empty($row['cell']) ? $row['cell'] : 'N/A';
		$reason = !empty($row['reason']) ? $row['reason'] : 'N/A';
		$totalcup = isset($row['total_cup']) ? $row['total_cup'] : '0';
		$moonDay = isset($row['moon_day']) ? $row['moon_day'] : '';
		$hajama_raw = isset($row['hajama_time']) ? $row['hajama_time'] : '';
		$hajama_time = $hajama_raw !== '' && $hajama_raw !== '00:00:00'
			? date('h:i A', strtotime($hajama_raw))
			: 'N/A';
		$address = !empty($row['address']) ? $row['address'] : 'N/A';
		$booking_fee = isset($row['booking_fee']) ? $row['booking_fee'] : '';
		$date_raw = isset($row['date']) ? $row['date'] : '';
		$date = !empty($date_raw) ? date('d-m-Y', strtotime($date_raw)) : 'N/A';
	}
}

ob_start();
?>
<div id="report">
	<div class="row">
		<div class="col-md-12 mb-1">
			<div class="text-center mb-0">
				<div class="align-items-center mb-3 snap">
					<img src="images/chinioti.PNG" width="190" alt="">
				</div>
				<div class="text-center h-cen">
					<div class="h6 text-center mb-3">Ph: 047-6336054 - Cell: 0300-7716054</div>
				</div>
			</div>
			<table class="h6 table mb-3 text-right apna-table">
				<tr>
					<td class="border-0 py-0 urdu"><?php echo htmlspecialchars($cell, ENT_QUOTES, 'UTF-8'); ?></td>
					<td class="border-0 py-0 urdu">فون:</td>
					<td class="border-0 py-0 urdu"><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></td>
					<td class="border-0 py-0 urdu">نام:</td>
				</tr>
			</table>
			<table class="h6 table mb-3 text-right">
				<tr>
					<td class="border-0 py-0 urdu"><?php echo htmlspecialchars($hajama_time, ENT_QUOTES, 'UTF-8'); ?></td>
					<td class="border-0 py-0 urdu">وقت حجامہ:</td>
					<td class="border-0 py-0 urdu"><?php echo htmlspecialchars($date, ENT_QUOTES, 'UTF-8'); ?></td>
					<td class="border-0 py-0 urdu">تاریخ:</td>
					<td class="border-0 py-0 urdu"><?php echo htmlspecialchars($reason, ENT_QUOTES, 'UTF-8'); ?></td>
					<td class="border-0 py-0 urdu">مقصد حجامہ:</td>
				</tr>
			</table>
		</div>
	</div>
	<div class="col-md-12">
		<div class="table-responsive-xl mb-4">
			<table class="table bordered-table urdu">
				<tr>
					<td class="urdu">آئی ڈی</td>
					<td class="urdu">تعداد کپ</td>
					<td class="urdu">رقم</td>
					<td class="urdu">بکنگ فیس</td>
					<td class="urdu">اگلی تاریخ</td>
				</tr>
				<?php
				$printed_visit = false;
				if (!empty($connection_database) && $cupping_id > 0) {
					$pvQ = "SELECT total_cup, amount, next_visit FROM cupping_visit WHERE cupping_id = '$cupping_id' ORDER BY id DESC LIMIT 1";
					$pvQR = mysqli_query($connection_database, $pvQ);
					if ($pvQR && mysqli_num_rows($pvQR) > 0) {
						$visitR = mysqli_fetch_assoc($pvQR);
						$tCup = isset($visitR['total_cup']) ? $visitR['total_cup'] : '0';
						$visitAmount = isset($visitR['amount']) ? $visitR['amount'] : '';
						$nextVisit = isset($visitR['next_visit']) ? $visitR['next_visit'] : '--';
						$nv_ts = strtotime($nextVisit);
						$nextVisitFmt = ($nv_ts && $nextVisit !== '0000-00-00') ? date('d-m-Y', $nv_ts) : '--';
						echo '<tr>
							<td class="urdu">' . (int)$cupping_id . '</td>
							<td class="urdu">' . htmlspecialchars((string)$tCup, ENT_QUOTES, 'UTF-8') . '</td>
							<td class="urdu">' . htmlspecialchars((string)$visitAmount, ENT_QUOTES, 'UTF-8') . '</td>
							<td class="urdu">' . htmlspecialchars((string)$booking_fee, ENT_QUOTES, 'UTF-8') . '</td>
							<td class="urdu">' . htmlspecialchars($nextVisitFmt, ENT_QUOTES, 'UTF-8') . '</td>
						</tr>';
						$printed_visit = true;
					}
				}
				if (!$printed_visit) {
					echo '<tr>
						<td class="urdu">' . (int)$cupping_id . '</td>
						<td class="urdu">' . htmlspecialchars((string)$totalcup, ENT_QUOTES, 'UTF-8') . '</td>
						<td class="urdu">0</td>
						<td class="urdu">' . htmlspecialchars((string)$booking_fee, ENT_QUOTES, 'UTF-8') . '</td>
						<td class="urdu">--</td>
					</tr>';
				}
				?>
			</table>
		</div>
		<div class="footNote font-10 mb-2">Chinioti Shifa Khana And Al-Hajama Center .</div>
		<div class="authNote font-10 mb-0">Hakeem Sarfraz Ahmad Faisal</div>
	</div>
</div>
<?php
$__REPORT_HTML__ = ob_get_clean();

if ($is_partial) {
	ob_end_clean();
	header('Content-Type: text/html; charset=UTF-8');
	header('Cache-Control: no-store, no-cache, must-revalidate');
	echo $__REPORT_HTML__;
	exit;
}
?>

<div class="row py-3 mt-1 align-items-center justify-content-center">
	<div class="col-6 text-right">
		<button type="button" class="btn btn-primary btn-sm px-3 py-1 shadow" onclick="printReceipt()">Print</button>
	</div>
</div>

<div class="row profile justify-content-center">
	<div class="col-md-6 mb-2">
		<div class="card card-body border-0 full-shadow mb-3">
			<?php echo $__REPORT_HTML__; ?>
		</div>
	</div>
</div>

<style>
	.table { width: 100%; border-collapse: collapse; margin-bottom: 3px; }
	.table td, .table th { padding: 3px; text-align: right; border: none; }
	.bordered-table td, .bordered-table th {
		border: 1px solid black;
		padding: 3px;
		text-align: center;
	}
</style>

<script>
	function printReceipt() {
		if (typeof PrintTracker !== 'undefined' && typeof PrintTracker.printHijamaReceipt === 'function') {
			PrintTracker.printHijamaReceipt(<?php echo (int)$cupping_id; ?>, <?php echo json_encode($name, JSON_UNESCAPED_UNICODE); ?>);
			return;
		}
		window.print();
	}
</script>

<?php
	include 'include/footer.php';
?>
