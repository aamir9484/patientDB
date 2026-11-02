<?php
/**
 * Live search for cupping_DB.php — mirrors patients search UX.
 * Read-only SELECT; returns table row HTML for #cupping-table-body.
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

$search_term = isset($_GET['q']) ? trim($_GET['q']) : '';
$exact_id_only = isset($_GET['exact_id']) && $_GET['exact_id'] === '1';

$total_count = 0;
$filtered_count = 0;
$where_clause = '';

if ($search_term === '') {
	$r = mysqli_query($connection_database, "SELECT COUNT(*) AS total FROM cupping");
	if ($r && ($row = mysqli_fetch_assoc($r))) {
		$total_count = (int)$row['total'];
		$filtered_count = $total_count;
	}
} else {
	$search_escaped = mysqli_real_escape_string($connection_database, $search_term);

	if ($exact_id_only) {
		$where_clause = is_numeric($search_term)
			? "WHERE id = '{$search_escaped}'"
			: "WHERE 1=0";
	} elseif (is_numeric($search_term)) {
		$where_clause = "WHERE id = '{$search_escaped}'
			OR name LIKE '%{$search_escaped}%'
			OR reason LIKE '%{$search_escaped}%'
			OR cell LIKE '%{$search_escaped}%'
			OR address LIKE '%{$search_escaped}%'";
	} else {
		$where_clause = "WHERE name LIKE '%{$search_escaped}%'
			OR reason LIKE '%{$search_escaped}%'
			OR cell LIKE '%{$search_escaped}%'
			OR address LIKE '%{$search_escaped}%'";
	}

	$r = mysqli_query($connection_database, "SELECT COUNT(*) AS total FROM cupping {$where_clause}");
	if ($r && ($row = mysqli_fetch_assoc($r))) {
		$filtered_count = (int)$row['total'];
	}
	if (empty($_SESSION['cupping_total_count']) || (time() - (int)($_SESSION['cupping_total_at'] ?? 0)) > 120) {
		$r2 = mysqli_query($connection_database, "SELECT COUNT(*) AS total FROM cupping");
		if ($r2 && ($row2 = mysqli_fetch_assoc($r2))) {
			$_SESSION['cupping_total_count'] = (int)$row2['total'];
			$_SESSION['cupping_total_at'] = time();
		}
	}
	$total_count = (int)($_SESSION['cupping_total_count'] ?? $filtered_count);
}

if ($search_term !== '' && $filtered_count === 0) {
	echo json_encode(array(
		'status' => true,
		'html' => '',
		'total_count' => $total_count,
		'filtered_count' => 0,
		'pagination' => ''
	), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
	ob_end_flush();
	exit;
}

$query_sql = "SELECT id, name, reason, cell, address, booking_fee, picture, date, total_cup, moon_day, hajama_time FROM cupping";
if ($where_clause !== '') {
	$query_sql .= " {$where_clause}";
}
$query_sql .= " ORDER BY id DESC LIMIT 30";

$result = mysqli_query($connection_database, $query_sql);
$html = '';
$pagination_html = '';

if ($result && mysqli_num_rows($result) > 0) {
	$data_rows = array();
	while ($data = mysqli_fetch_assoc($result)) {
		$data_rows[] = $data;
	}

	// Batch-load visit pictures (avoids N+1)
	$visit_del_map = array();
	$cupping_ids = array_map(function ($r) { return (int)$r['id']; }, $data_rows);
	if (!empty($cupping_ids)) {
		$ids_str = implode(',', $cupping_ids);
		$visit_batch = mysqli_query($connection_database, "SELECT cupping_id, visit_picture FROM cupping_visit WHERE cupping_id IN ($ids_str)");
		if ($visit_batch) {
			while ($cupimg = mysqli_fetch_assoc($visit_batch)) {
				$cid = (int)$cupimg['cupping_id'];
				if (!isset($visit_del_map[$cid])) {
					$visit_del_map[$cid] = '';
				}
				$cup_img = htmlspecialchars($cupimg['visit_picture'] ?? '', ENT_QUOTES, 'UTF-8');
				if ($cup_img !== '') {
					$visit_del_map[$cid] .= '<input type="hidden" name="table[]" value="cupping_visit">'
						. '<input type="hidden" name="column[]" value="cupping_id">'
						. '<input type="hidden" name="value[]" value="' . $cid . '">'
						. '<input type="hidden" name="file[]" value="images/cupping-visit/' . $cup_img . '">';
				}
			}
		}
	}

	ob_start();
	foreach ($data_rows as $data) {
		$cuppingId = (int)$data['id'];
		$name = htmlspecialchars($data['name'] ?? '', ENT_QUOTES, 'UTF-8');
		$cell = htmlspecialchars($data['cell'] ?? '', ENT_QUOTES, 'UTF-8');
		$reason = htmlspecialchars($data['reason'] ?? '', ENT_QUOTES, 'UTF-8');
		$totalcup = htmlspecialchars($data['total_cup'] ?? '', ENT_QUOTES, 'UTF-8');
		$moonDay = htmlspecialchars($data['moon_day'] ?? '', ENT_QUOTES, 'UTF-8');
		$hajama_time = htmlspecialchars($data['hajama_time'] ?? '', ENT_QUOTES, 'UTF-8');
		$booking_fee = htmlspecialchars($data['booking_fee'] ?? '', ENT_QUOTES, 'UTF-8');
		$address = htmlspecialchars($data['address'] ?? '', ENT_QUOTES, 'UTF-8');
		$picture = !empty($data['picture']) ? htmlspecialchars($data['picture'], ENT_QUOTES, 'UTF-8') : 'placeholder.png';
		$date = !empty($data['date']) ? date('d-m-Y', strtotime($data['date'])) : '';

		$del_cup_img_data = isset($visit_del_map[$cuppingId]) ? $visit_del_map[$cuppingId] : '';

		echo '<tr class="table-hover tr-row" data-cupping-id="' . $cuppingId . '">
	<td class="td-link p-0 small border-bottom text-center align-middle"><h6>' . $cuppingId . '</h6></td>
	<td class="p-2 small border-bottom">
		<a href="cupping_detail.php?cupping_id=' . $cuppingId . '">
			<div class="image bg-properties" style="background-image:url(images/cupping/' . $picture . ')"></div>
		</a>
	</td>
	<td class="p-0 small border-bottom text-md-center text-left position-relative align-middle urdu">
		<a href="cupping_detail.php?cupping_id=' . $cuppingId . '" class="position-absolute d-flex align-items-center p-2 urdu" style="top:0;left:0;right:0;bottom:0;"><div class="w-100">' . $name . '</div></a>
	</td>
	<td class="td-removeable p-0 small border-bottom text-center position-relative align-middle">
		<a href="cupping_detail.php?cupping_id=' . $cuppingId . '" class="position-absolute d-flex align-items-center p-2 urdu" style="top:0;left:0;right:0;bottom:0;"><div class="w-100">' . $reason . '</div></a>
	</td>
	<td class="td-removeable p-0 small border-bottom text-center position-relative align-middle urdu">
		<a href="cupping_detail.php?cupping_id=' . $cuppingId . '" class="position-absolute d-flex align-items-center p-2 urdu" style="top:0;left:0;right:0;bottom:0;"><div class="w-100">' . $address . '</div></a>
	</td>
	<td class="td-removeable p-0 small border-bottom text-center position-relative align-middle">
		<a href="cupping_detail.php?cupping_id=' . $cuppingId . '" class="position-absolute d-flex align-items-center p-2 h5" style="top:0;left:0;right:0;bottom:0;"><div class="w-100 h6">' . $cell . '</div></a>
	</td>
	<td class="td-removeable p-0 small border-bottom text-center position-relative align-middle">
		<a href="cupping_detail.php?cupping_id=' . $cuppingId . '" class="position-absolute d-flex align-items-center p-2 h5" style="top:0;left:0;right:0;bottom:0;"><div class="w-100 h6">' . $date . '</div></a>
	</td>
	<td class="td-removeable p-0 small border-bottom text-center position-relative align-middle">
		<a href="cupping_detail.php?cupping_id=' . $cuppingId . '" class="position-absolute d-flex align-items-center p-2 h5" style="top:0;left:0;right:0;bottom:0;"><div class="w-100 h6">' . $totalcup . '</div></a>
	</td>
	<td class="border-bottom py-2 text-center" valign="middle">
		<div class="d-flex align-items-center justify-content-center" style="gap: 8px;">
			<button type="button" class="btn btn-sm btn-success print-cupping-btn" onclick="printCupping(' . $cuppingId . '); return false;" title="Print" style="width: 22px; height: 22px; padding: 0; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
				<i class="fa fa-print" style="font-size: 9px;"></i>
			</button>
			<div class="btn-group dropi">
				<button class="btn pl-0 bg-transparent border-none rounded" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 22px; height: 22px; padding: 0; display: flex; align-items: center; justify-content: center;"></button>
				<div class="dropdown-menu rounded-0 border-0 bg-transparent">
					<a href="#0" class="btn shadow text-left w-100 bg-white border-top border-left border-right rounded-0 text-primary" data-toggle="modal" data-target="#edit-Modal' . $cuppingId . '"><small class="urdu"><i class="fa fa-pencil pr-2"></i>ترمیم</small></a>
					<a href="#0" class="btn shadow text-left text-danger bg-light border w-100 ml-0 rounded-0" data-toggle="modal" data-target="#trash-Modal' . $cuppingId . '"><small class="urdu"><i class="fa fa-trash pr-2"></i>حذف</small></a>
				</div>
			</div>
		</div>
		<div class="modal fade bd-example-modal-md" id="trash-Modal' . $cuppingId . '" tabindex="-1" role="dialog">
			<div class="modal-dialog modal-md" role="document">
				<form method="post" action="" enctype="multipart/form-data">
					<div class="modal-content">
						<div class="modal-header urdu"><h5 class="modal-title">' . $name . ':</h5></div>
						<div class="modal-body row"><div class="col-md-12 mb-3">Do you want to delete this client?</div></div>
						<div class="modal-footer">
							<button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">No</button>
							<input type="hidden" name="table[]" value="cupping">
							<input type="hidden" name="column[]" value="id">
							<input type="hidden" name="value[]" value="' . $cuppingId . '">
							<input type="hidden" name="file[]" value="images/cupping/' . $picture . '">
							' . $del_cup_img_data . '
							<input type="submit" name="deleted" value="Yes" class="btn btn-sm btn-primary">
						</div>
					</div>
				</form>
			</div>
		</div>
		<div class="modal fade bd-example-modal-lg" id="edit-Modal' . $cuppingId . '" tabindex="-1" role="dialog">
			<div class="modal-dialog modal-lg" role="document">
				<form method="post" action="" enctype="multipart/form-data">
					<div class="modal-content">
						<div class="modal-header urdu"><h5 class="modal-title">' . $name . ':</h5></div>
						<div class="modal-body">
							<div class="row">
								<div class="col-md-4 mb-3 text-right order-last"><h5 class="urdu">مریض کا نام:</h5><input type="text" value="' . $name . '" name="name" class="form-control bg-light urdu text-right"></div>
								<div class="col-md-4 mb-3 text-right"><h5 class="urdu">فون:</h5><input type="text" value="' . $cell . '" name="cell" class="form-control bg-light urdu text-right"></div>
								<div class="col-md-4 mb-3 text-right order-first"><h5 class="urdu">مقصد حجامہ:</h5><input type="text" value="' . $reason . '" name="reason" class="form-control bg-light urdu text-right"></div>
							</div>
							<div class="row">
								<div class="col-md-4 mb-3 text-right order-last"><h5 class="urdu">وقت حجامہ:</h5><input type="time" name="hajama_time" value="' . $hajama_time . '" class="form-control bg-light text-right" style="height:35px;"></div>
								<div class="col-md-4 mb-3 text-right"><h5 class="urdu">چاند کادن:</h5><input type="text" value="' . $moonDay . '" name="moon_day" class="form-control bg-light urdu text-right"></div>
								<div class="col-md-4 mb-3 text-right order-first"><h5 class="urdu">تعداد کپ:</h5><input type="text" value="' . $totalcup . '" name="total_cup" class="form-control bg-light text-right"></div>
							</div>
							<div class="row">
								<div class="col-md-2 mb-3 text-right order-last"><h5 class="urdu">بکنگ فیس:</h5><input type="text" value="' . $booking_fee . '" name="booking_fee" inputmode="numeric" class="form-control bg-light urdu text-right"><input type="hidden" name="cuppingId" value="' . $cuppingId . '"></div>
								<div class="col-md-7 mb-3 text-right"><h5 class="urdu">پتہ:</h5><input type="text" value="' . $address . '" name="address" class="form-control bg-light urdu text-right"></div>
								<div class="col-md-3 mb-3 text-right order-first"><h5 class="urdu">تصویر:</h5><input type="file" name="picture" class="form-control bg-light" style="font-size:10pt; padding:3px 3px;"></div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
								<input type="submit" name="savechanges" value="Save Changes" class="btn btn-sm btn-primary">
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</td>
</tr>';
	}
	$html = ob_get_clean();

	if ($filtered_count > 30) {
		$searchVariable = $search_term !== '' ? 'search=' . urlencode($search_term) . '&' : '';
		$pag = pagination(
			"SELECT id FROM cupping",
			'cupping_DB.php?' . $searchVariable . 'page=',
			30,
			'page',
			$filtered_count
		);
		if (isset($pag['pagination'])) {
			$pagination_html = $pag['pagination'];
		}
	}
}

echo json_encode(array(
	'status' => true,
	'html' => $html,
	'total_count' => $total_count,
	'filtered_count' => $filtered_count,
	'pagination' => $pagination_html
), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

ob_end_flush();
exit;
