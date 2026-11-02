<?php
require_once 'include/head.php';
session();
include_once 'include/navbar.php';

$status = isset($_GET['status']) ? $_GET['status'] : '';
$message = isset($_GET['message']) ? $_GET['message'] : '';

//inserting data of Patients   
if (isset($_POST['addpatient'])) {
	$name = cleanStr($_POST['name']);
	$dece = cleanStr($_POST['dece']);
	$age = cleanStr($_POST['age']);
	$cell = cleanStr($_POST['cell']);
	$address = cleanStr($_POST['address']);


	if (empty($name))
		$error[] = "Please type patient name == info-circle == danger";

	if (empty($dece))
		$error[] = "Please type patient disease == info-circle == danger";

	if (empty($error)) {
		$insert = insert_and_update_data(
			'insert',
			'info',
			array(
				'name' => $name,
				'dece' => $dece,
				'age' => $age,
				'cell' => $cell,
				'address' => $address
			),
			'',
			'picture',
			'images/patients/',
			'jpg,jpeg,png',
			'1000'
		);
		if ($insert == true) {
			$error[] = "Patient data successfully added";

			//query

			$query = "SELECT * from info order by id desc limit 1";
			$q_result = mysqli_query($connection_database, $query);
			if (mysqli_num_rows($q_result) >= 1) {

				while ($row = mysqli_fetch_assoc($q_result)) {

					$patient_id = $row['id'];

					location('patient_detail.php?paitient_id=' . $patient_id . '&show=true');
				}
			}

		} else {
			$error[] = "Something Went Wrong == exclamation-triangle  == danger";
		}
	}
	$show = "show";
}
//update data of patient
if (isset($_POST['savechanges'])) {
	$name = cleanStr($_POST['name']);
	$dece = cleanStr($_POST['dece']);
	$age = cleanStr($_POST['age']);
	$cell = cleanStr($_POST['cell']);
	$address = cleanStr($_POST['address']);
	$patientId = cleanStr($_POST['patientId']);

	if (empty($name))
		$error[] = "Please type patient name == info-circle == danger";

	if (empty($dece))
		$error[] = "Please type patient disease == info-circle == danger";

	if (empty($error)) {
		$update = insert_and_update_data(
			'update',
			'info',
			array(
				'name' => $name,
				'dece' => $dece,
				'age' => $age,
				'cell' => $cell,
				'address' => $address
			),
			"id ='$patientId'",
			'picture',
			'images/patients/',
			'jpg,jpeg,png',
			'1000'
		);
		if ($update == true) {
			$error[] = "Save Changes Successfully";
		} else {
			$error[] = "Something Went Wrong == exclamation-triangle  == danger";
		}
	}
}

?>
<?php if ($status && $message): ?>
	<div class="row mt-2 justify-content-center">
		<div class="col-md-10">
			<div class="alert alert-success text-dark alert-dismissible fade show h6 font-weight-bold shadow mt-1"
				role="alert" id="restoreAlert" style="background-color: #d4edda; color: #155724; border-color: #c3e6cb;">
				<?= urldecode($message) ?>
				<button type="button" class="close" data-dismiss="alert" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
		</div>
	</div>
<?php endif; ?>

<div id="accordion2" class="">
	<div class="row align-items-center pt-3 sale-heading">
		<div class="col-md-12">
			<div class="card border-0 shadow-sm mb-3"
				style="background: linear-gradient(135deg,rgb(177, 188, 238) 0%,rgb(75, 128, 234) 100%); border-radius: 12px; overflow: hidden;">
				<div class="card-body p-3">
					<h6 class="urdu text-right mb-3" style="color: #fff; font-size: 16px;">
						<i class="fa fa-search mr-2"></i>مریض تلاش کریں
					</h6>
					<div class="row">
						<div class="col-md-12 mb-md-0">
							<div class="position-relative" id="search-container">
								<input type="text" id="live-search-input" class="form-control urdu"
									placeholder="مریض کا ID، نام، بیماری، پتہ یا فون نمبر تلاش کریں"
									style="font-size: 16px; padding: 12px 45px 12px 45px; border: 2px solid rgba(255,255,255,0.3); border-radius: 8px; background: rgba(255,255,255,0.95); transition: all 0.3s ease; text-align: right; direction: rtl;"
									autocomplete="off">
								<i class="fa fa-search position-absolute"
									style="left: 18px; top: 50%; transform: translateY(-50%); color: #667eea; pointer-events: none; font-size: 16px; transition: color 0.3s ease;"></i>
								<span id="search-clear" class="position-absolute urdu"
									style="right: 18px; top: 50%; transform: translateY(-50%); color: #dc3545; cursor: pointer; font-size: 16px; font-weight: bold; transition: all 0.2s ease; width: 24px; height: 24px; border-radius: 50%; background: rgba(220, 53, 69, 0.1); display: none; line-height: 24px; text-align: center;"
									title="تلاش صاف کریں">×</span>
							</div>
							<div class="d-flex align-items-center justify-content-between mt-3"
								style="gap: 15px; direction: rtl;">
								<div id="search-info" class="flex-grow-1 alert mb-0"
									style="display: none; padding: 10px 15px; margin-top: 0 !important; margin-bottom: 0 !important; border-radius: 8px; border: none; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); direction: rtl; text-align: right;">
									<span class="urdu font-weight-normal"
										style="font-size: 13px; line-height: 1.6;"></span>
								</div>
								<div class="d-flex align-items-center"
									style="flex-shrink: 0; gap: 10px; direction: ltr;">
									<label class="urdu text-white mb-0" style="direction: rtl; font-size: 16px;"
										for="exact-id-toggle">ID کے عین مطابق تلاش کریں</label>
									<label class="toggle-switch mb-0" style="margin: 0; cursor: pointer;">
										<input type="checkbox" id="exact-id-toggle" style="display: none;">
										<span class="toggle-slider"></span>
									</label>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<style>
			/* Light mode — search input readable on white field */
			html:not([data-theme="dark"]) #search-container #live-search-input {
				color: #1e293b !important;
				-webkit-text-fill-color: #1e293b;
				caret-color: #4f46e5;
			}

			html:not([data-theme="dark"]) #search-container #live-search-input::placeholder {
				color: #64748b !important;
				opacity: 1;
			}

			html:not([data-theme="dark"]) #search-container #live-search-input:focus {
				color: #0f172a !important;
				-webkit-text-fill-color: #0f172a;
			}

			html:not([data-theme="dark"]) #search-info .urdu {
				color: inherit !important;
			}

			#live-search-input:focus {
				outline: none;
				border-color: rgba(255, 255, 255, 0.6) !important;
				background: #fff !important;
				box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
				transform: translateY(-1px);
			}

			#live-search-input::placeholder {
				color: #64748b;
				opacity: 1;
			}

			#search-clear {
				display: none !important;
				align-items: center;
				justify-content: center;
			}

			#search-clear.show {
				display: block !important;
			}

			#search-clear:hover {
				background: rgba(220, 53, 69, 0.2) !important;
				color: #dc3545 !important;
				transform: translateY(-50%) scale(1.15);
			}

			#search-info.alert-info {
				background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
				color: #1565c0;
				border-left: 4px solid #2196f3;
			}

			#search-info.alert-warning {
				background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
				color: #e65100;
				border-left: 4px solid #ff9800;
			}

			#patients-table-body tr {
				transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
				animation: fadeInRow 0.4s ease-out;
			}

			@keyframes fadeInRow {
				from {
					opacity: 0;
					transform: translateY(-10px);
				}

				to {
					opacity: 1;
					transform: translateY(0);
				}
			}

			#search-info {
				animation: slideDown 0.4s cubic-bezier(0.4, 0, 0.2, 1);
			}

			@keyframes slideDown {
				from {
					opacity: 0;
					max-height: 0;
					padding-top: 0;
					padding-bottom: 0;
					margin-top: 0 !important;
				}

				to {
					opacity: 1;
					max-height: 100px;
					padding-top: 10px;
					padding-bottom: 10px;
					margin-top: 12px !important;
				}
			}

			/* Dark mode styles for search section */
			html[data-theme="dark"] .sale-heading .card {
				background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important;
				border: 1px solid #334155 !important;
			}

			html[data-theme="dark"] .sale-heading .card-body h6.urdu {
				color: #e5e7eb !important;
				text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
			}

			html[data-theme="dark"] .sale-heading .card-body h6 i.fa-search {
				color: #60a5fa !important;
			}

			html[data-theme="dark"] #search-container #live-search-input {
				background: #1e293b !important;
				color: #f3f4f6 !important;
				border-color: #475569 !important;
			}

			html[data-theme="dark"] #search-container #live-search-input::placeholder {
				color: #94a3b8 !important;
				opacity: 0.9;
			}

			html[data-theme="dark"] #search-container #live-search-input:focus {
				background: #0f172a !important;
				border-color: #60a5fa !important;
				color: #ffffff !important;
				box-shadow: 0 4px 12px rgba(96, 165, 250, 0.25), 0 0 0 3px rgba(96, 165, 250, 0.15) !important;
			}

			html[data-theme="dark"] #search-container i.fa-search.position-absolute {
				color: #60a5fa !important;
			}

			html[data-theme="dark"] #search-container #live-search-input:focus~i.fa-search.position-absolute {
				color: #93c5fd !important;
			}

			html[data-theme="dark"] #search-container #search-clear {
				color: #f87171 !important;
				background: rgba(248, 113, 113, 0.15) !important;
			}

			html[data-theme="dark"] #search-container #search-clear:hover {
				background: rgba(248, 113, 113, 0.3) !important;
				color: #fca5a5 !important;
			}

			html[data-theme="dark"] #search-info.alert-info {
				background: linear-gradient(135deg, #1e3a5f 0%, #1e40af 100%) !important;
				color: #dbeafe !important;
				border-left: 4px solid #60a5fa !important;
			}

			html[data-theme="dark"] #search-info.alert-warning {
				background: linear-gradient(135deg, #78350f 0%, #92400e 100%) !important;
				color: #fed7aa !important;
				border-left: 4px solid #f59e0b !important;
			}

			html[data-theme="dark"] #search-info span {
				color: inherit !important;
			}

			html[data-theme="dark"] #search-info strong {
				color: #ffffff !important;
				font-weight: 600;
			}

			/* Professional Toggle Switch Styles - Enhanced Visibility */
			.toggle-switch {
				position: relative;
				display: inline-block;
				width: 50px;
				height: 26px;
			}

			.toggle-slider {
				position: absolute;
				cursor: pointer;
				top: 0;
				left: 0;
				right: 0;
				bottom: 0;
				background-color: rgba(255, 255, 255, 0.4);
				transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
				border-radius: 26px;
				border: 2px solid rgba(255, 255, 255, 0.6);
				box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
			}

			.toggle-slider:before {
				position: absolute;
				content: "";
				height: 20px;
				width: 20px;
				left: 2px;
				bottom: 2px;
				background-color: #fff;
				transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
				border-radius: 50%;
				box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3), 0 1px 2px rgba(0, 0, 0, 0.2);
			}

			/* ON State - Bright and Vibrant */
			#exact-id-toggle:checked+.toggle-slider {
				background: linear-gradient(135deg, #10b981 0%, #059669 100%);
				border-color: rgba(255, 255, 255, 0.9);
				box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.3), inset 0 2px 4px rgba(0, 0, 0, 0.1);
			}

			#exact-id-toggle:checked+.toggle-slider:before {
				transform: translateX(22px);
				background-color: #ffffff;
				box-shadow: 0 3px 8px rgba(16, 185, 129, 0.5), 0 2px 4px rgba(0, 0, 0, 0.2);
			}

			.toggle-switch:hover .toggle-slider {
				border-color: rgba(255, 255, 255, 0.8);
			}

			.toggle-switch:hover #exact-id-toggle:checked+.toggle-slider {
				background: linear-gradient(135deg, #34d399 0%, #10b981 100%);
				box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.4), inset 0 2px 4px rgba(0, 0, 0, 0.1);
			}

			/* Dark mode toggle styles - Enhanced Visibility */
			html[data-theme="dark"] .toggle-slider {
				background-color: #475569;
				border-color: #64748b;
				box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3);
			}

			html[data-theme="dark"] .toggle-slider:before {
				background-color: #e5e7eb;
				box-shadow: 0 2px 6px rgba(0, 0, 0, 0.4), 0 1px 2px rgba(0, 0, 0, 0.3);
			}

			html[data-theme="dark"] #exact-id-toggle:checked+.toggle-slider {
				background: linear-gradient(135deg, #10b981 0%, #059669 100%);
				border-color: #10b981;
				box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.4), inset 0 2px 4px rgba(0, 0, 0, 0.2);
			}

			html[data-theme="dark"] #exact-id-toggle:checked+.toggle-slider:before {
				background-color: #ffffff;
				box-shadow: 0 3px 8px rgba(16, 185, 129, 0.6), 0 2px 4px rgba(0, 0, 0, 0.3);
			}

			html[data-theme="dark"] .toggle-switch:hover .toggle-slider {
				border-color: #94a3b8;
			}

			html[data-theme="dark"] .toggle-switch:hover #exact-id-toggle:checked+.toggle-slider {
				background: linear-gradient(135deg, #34d399 0%, #10b981 100%);
				box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.5), inset 0 2px 4px rgba(0, 0, 0, 0.2);
			}

			html[data-theme="dark"] label[for="exact-id-toggle"] {
				color: #e5e7eb !important;
			}
		</style>

		<div class="col-md-12">
			<div id="backupSuccess" class="alert alert-danger alert-dismissible fade show" role="alert"
				style="opacity: 0; transition: opacity 1s ease-in-out; display: none;">
				<h6 class="mb-0 urdu text-right">ڈیٹا بیک آپ کو کھولا ہے! ڈاؤن لوڈ کرنے کے بعد، اپنے ڈاؤن لوڈ فولڈر چیک کریں۔</h6>
				<button type="button" class="close" onclick="hideAlert()">
					<span>&times;</span>
				</button>
			</div>
		</div>
		<div class="col-3 text-left">
			<form id="backupForm" action="export.php" method="post" target="downloadFrame">
				<button type="submit" class="urdu btn btn-sm btn-dark px-4 mb-3 border border-dark patients-faisal-btn">فیصل</button>
			</form>
			<iframe id="downloadFrame" name="downloadFrame" style="display: none;"></iframe>
		</div>
		<div class="col-6">
			<form method="post" action="restore.php" enctype="multipart/form-data">
				<div class="row mb-3">
					<div class="col-9">
						<input type="file" name="restore_db" class="form-control bg-light border border-success"
							required accept=".sql" style="height: 33px; padding: 3px 1px 1px 6px; font-size: 14px;">
					</div>
					<div class="col-3">
						<button type="submit" class="urdu btn btn-sm btn-success border border-success px-4 urdu">بیک اپ
							ریسٹور کریں</button>
					</div>
				</div>
			</form>
		</div>
		<div class="col-3 text-right">
			<button class="urdu btn btn-sm btn-primary px-2 mb-3 border border-primary" data-toggle="collapse"
				data-target="#collapsetwo" aria-expanded="true" aria-controls="collapsetwo">
				مریض شامل کریں
			</button>
		</div>
		<div class="col-md-12 ">
			<div id="collapsetwo" class="collapse <?php if (!empty($show)) {
				echo 'show';
			} ?>" aria-labelledby="headingtwo" data-parent="#accordion2">
				<div class="card card-body border-0 shadow mb-3 bg-trans">
					<form method="post" action="" class="row" enctype="multipart/form-data" dir="rtl">
						<div class="col-md-5 mb-3 text-right">
							<h5 class="urdu">مریض کا نام:</h5>
							<input type="text" value="<?php echo $name; ?>" name="name"
								class="form-control bg-light urdu text-right">
						</div>
						<div class="col-md-7 mb-3 text-right">
							<h5 class="urdu">بیماری:</h5>
							<input type="text urdu" value="<?php echo $dece; ?>" name="dece"
								class="form-control bg-light urdu text-right">
						</div>

						<div class="col-md-4 mb-3 text-right">
							<h5 class="urdu">عمر:</h5>
							<input type="text" value="<?php echo $age; ?>" name="age"
								class="form-control bg-light urdu text-right">
						</div>
						<div class="col-md-8 mb-3 text-right">
							<h5 class="urdu">پتہ:</h5>
							<input type="text" value="<?php echo $address; ?>" name="address"
								class="form-control bg-light urdu">
						</div>
						<div class="col-md-6 mb-3 text-right">
							<h5 class="urdu">فون نمبر:</h5>
							<input type="text" value="<?php echo $cell; ?>" name="cell" class="form-control bg-light">
						</div>

						<div class="col-md-6 mb-3 text-right">
							<h5 class="urdu">تصویر:</h5>
							<input type="file" name="picture" class="form-control bg-light"
								style="font-size:10pt; padding:3px 3px;">
						</div>
						<div class="col-md-12">
							<input type="submit" value="محفوظ کریں" name="addpatient"
								class="urdu btn btn-sm btn-primary px-4">
						</div>
					</form>
				</div>
			</div>
		</div>

	</div>
</div>

<?php
// Handle search filtering
$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';
$where_clause = '';

if (!empty($search_term)) {
	$search_escaped = mysqli_real_escape_string($connection_database, $search_term);

	// If search is numeric, use exact ID match only (no LIKE search for ID)
	if (is_numeric($search_term)) {
		$where_clause = "WHERE (
				id = '$search_escaped' OR 
				name LIKE '%$search_escaped%' OR 
				dece LIKE '%$search_escaped%' OR 
				cell LIKE '%$search_escaped%' OR 
				address LIKE '%$search_escaped%'
			)";
	} else {
		// For text searches, exclude ID check and include disease (dece)
		$where_clause = "WHERE (
				name LIKE '%$search_escaped%' OR 
				dece LIKE '%$search_escaped%' OR 
				cell LIKE '%$search_escaped%' OR 
				address LIKE '%$search_escaped%'
			)";
	}
}

$patient_query = isset($patient_query) ? $patient_query : '';
$searchVariable = !empty($search_term) ? 'search=' . urlencode($search_term) . '&' : '';

// Build the complete query
$query_sql = "SELECT * FROM info";
if (!empty($where_clause)) {
	$query_sql .= " $where_clause";
}
if (!empty($patient_query)) {
	// If there's already a WHERE clause, use AND; otherwise use WHERE
	$query_sql .= (strpos($query_sql, 'WHERE') !== false) ? " AND " . ltrim($patient_query, "WHERE ") : " $patient_query";
}
$query_sql .= " order by id desc";

$data_array = selectQuery($query_sql, [
	'dataPerPage' => '30',
	'searchVariable' => $searchVariable,
	'getVariable' => 'page',
	'PageUrl' => 'patients.php?',
]);

// Get the most recent patient ID (first in the list) - declared outside if block
$mostRecentPatientId = '';

if ($data_array['status'] == true) {
	// Get the most recent patient ID (first in the list)
	$mostRecentPatientId = !empty($data_array['data']) ? $data_array['data'][0]['id'] : '';

	// Batch-load visit images for all rows (avoids N+1 queries on page load)
	$visit_images_map = array();
	$patient_ids = array();
	foreach ($data_array['data'] as $row_data) {
		if (!empty($row_data['id'])) {
			$patient_ids[] = (int) $row_data['id'];
		}
	}
	if (!empty($patient_ids)) {
		$ids_str = implode(',', $patient_ids);
		$visit_result = mysqli_query($connection_database, "SELECT pat_id, visit_picture FROM history WHERE pat_id IN ($ids_str) AND visit_picture IS NOT NULL AND visit_picture != ''");
		if ($visit_result) {
			while ($visit_row = mysqli_fetch_assoc($visit_result)) {
				$pat_id = (int) $visit_row['pat_id'];
				if (!isset($visit_images_map[$pat_id])) {
					$visit_images_map[$pat_id] = array();
				}
				if (!empty($visit_row['visit_picture'])) {
					$visit_images_map[$pat_id][] = $visit_row['visit_picture'];
				}
			}
		}
	}

	echo '<div class="patients row" id="patients-table-container">
				<div class="col-md-12 mb-3">
				
					<div class="card border-0 shadow bg-trans border border-danger">
						<div class="card-body p-2">
							<table class="w-100 table-responsive-collapse" dir="rtl">
								<tr class="main-heading">
									<td width="5%" class="p-3 bg-gray text-center border-bottom" valign="top">
										<p class="font-weight-bold m-0">ID</p>
									</td>
									<td width="1%" class="p-3 bg-gray text-center border-bottom" valign="top">
										<p class="font-weight-bold m-0">Image</p>
									</td>
									<td width="15%" class="p-3 border-bottom bg-gray text-center" valign="top">
										<p class="m-0 font-weight-bold">Name</p>
									</td>
									<td width="25%" class="td-removeable p-3 bg-gray text-center border-bottom" valign="top">
										<p class="font-weight-bold m-0">Disease</p>
									</td>
									<td width="20%" class="td-removeable p-3 border-bottom bg-gray text-center d-md-table-cell d-none" valign="top">
										<p class="m-0 font-weight-bold">Address</p>
									</td>
									<td width="20%" class="td-removeable p-3 border-bottom bg-gray text-center" valign="top">
										<p class="m-0 font-weight-bold">Phone No</p>
									</td>
									<td width="20%" class="td-removeable p-3 border-bottom bg-gray text-center" valign="top">
										<p class="m-0 font-weight-bold">Date</p>
									</td>
									<td width="1%" class="p-3 border-bottom bg-gray text-center" valign="top">
										<p class="m-0 font-weight-bold">Action</p>
									</td>
								</tr>';

	// Table body wrapper for AJAX updates
	echo '<tbody id="patients-table-body">';

	foreach ($data_array['data'] as $sr => $data) {
		$patientId = $data['id'];

		$name = $data['name'];
		$dece = $data['dece'];
		$cond = $data['cond'];
		$medicine = $data['medicine'];
		$drug_dose = $data['drug_dose'];
		$age = $data['age'];
		$amount = $data['amount'];
		$next_visit = $data['next_visit'];
		$cell = $data['cell'];
		$address = $data['address'];

		$picture = $data['picture'];
		$date = $data['date'];
		$date = date("d-m-Y", strtotime($date));
		$visit_images = isset($visit_images_map[(int) $patientId]) ? $visit_images_map[(int) $patientId] : array();
		$visit_images_json = htmlspecialchars(json_encode($visit_images), ENT_QUOTES, 'UTF-8');
		$drug_dose_array = explode(',', $drug_dose);

		echo '
									
									<tr class="table-hover tr-row" data-patient-id="' . $patientId . '">
										<td class="td-link p-0 small border-bottom text-center align-middle ">
											<h6>' . $patientId . '<h6>
										</td>
										<td class="p-2 small border-bottom">
											<a href="patient_detail.php?paitient_id=' . $patientId . '">
												<div class="image bg-properties" style="background-image:url(images/patients/';
		if (!empty($picture)) {
			echo $picture;
		} else {
			echo 'placeholder.png';
		}
		echo ')"></div>
											</a>
										</td>
										<td class="p-0 small border-bottom text-center align-middle">
											 <a href="patient_detail.php?paitient_id=' . $patientId . '" class="d-flex align-items-center p-2 urdu"><div class="w-100">' . $name . '</div></a>
										</td>
										
										<td class="td-removeable p-0 small border-bottom text-center">
											 <a href="patient_detail.php?paitient_id=' . $patientId . '" class="d-flex align-items-center p-2 urdu"><div class="w-100">' . $dece . '</div></a>
										</td>
										<td class="td-removeable p-0 small border-bottom text-center align-middle d-md-table-cell d-none">
											 <a href="patient_detail.php?paitient_id=' . $patientId . '" class="d-flex align-items-center p-2 urdu"><div class="w-100">' . $address . '</div></a>
										</td>
										<td class="td-removeable p-0 small border-bottom text-center align-middle">
											 <a href="patient_detail.php?paitient_id=' . $patientId . '" class="d-flex align-items-center p-2 h6"><div class="w-100">' . $cell . '</div></a>
										</td>
										<td class="td-removeable p-0 small border-bottom text-center align-middle">
											 <a href="patient_detail.php?paitient_id=' . $patientId . '" class="d-flex align-items-center p-2 h6"><div class="w-100">' . $date . '</div></a>
										</td>
										
										<td class="border-bottom py-2 text-center" valign="middle">
											<div class="d-flex align-items-center justify-content-center" style="gap: 8px;">
												<button class="btn btn-sm btn-success print-patient-btn" onclick="printPatient(' . $patientId . '); return false;" title="Print Patient" style="width: 22px; height: 22px; padding: 0; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
													<i class="fa fa-print" style="font-size: 9px;"></i>
												</button>
												<div class="btn-group dropi">
													<button class="btn pl-0 bg-transparent border-none rounded" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 22px; height: 22px; padding: 0; display: flex; align-items: center; justify-content: center;"></button>
													<div class="dropdown-menu rounded-0 border-0 bg-transparent">
														<a href="#0" class="urdu btn shadow text-left w-100 bg-white border-top border-left border-right rounded-0 text-primary edit-patient-btn" 
															data-patient-id="' . $patientId . '" 
															data-patient-name="' . htmlspecialchars($name, ENT_QUOTES) . '" 
															data-patient-dece="' . htmlspecialchars($dece, ENT_QUOTES) . '" 
															data-patient-cell="' . htmlspecialchars($cell, ENT_QUOTES) . '" 
															data-patient-age="' . htmlspecialchars($age, ENT_QUOTES) . '" 
															data-patient-address="' . htmlspecialchars($address, ENT_QUOTES) . '" 
															data-toggle="modal" 
															data-target="#edit-patient-modal"><small><i class="fa fa-pencil pr-2"></i>ترمیم کریں</small></a>
	                                                    <a href="#" onclick="return printPatient(' . $patientId . ');" class="urdu btn shadow text-left w-100 bg-white border-top border-left border-right rounded-0 text-success"><small><i class="fa fa-print pr-2"></i>پرنٹ کریں</small></a>
														<a href="#0" class="urdu btn shadow text-left text-danger bg-light  border w-100 ml-0 rounded-0 delete-patient-btn" 
															data-patient-id="' . $patientId . '" 
															data-patient-name="' . htmlspecialchars($name, ENT_QUOTES) . '" 
															data-patient-picture="' . htmlspecialchars($picture, ENT_QUOTES) . '" 
															data-visit-images="' . $visit_images_json . '" 
															data-toggle="modal" 
															data-target="#delete-patient-modal"><small><i class="fa fa-trash pr-2"></i>حذف کریں</small></a>
													</div>
												</div>
											</div>
										</td>
									</tr>
										';
	}
	echo '	
							</tbody>
							</table>
						
						</div>
					</div>
				</div>
			</div>';
} else {
	echo '
				<div class="card card-body shadow border-0 ">
					<div class="alert alert-info mb-0 py-2">
						Patients not found...
					</div>
				</div>
			';
}


?>

<!-- Single Edit Patient Modal -->
<div class="modal fade bd-example-modal-lg" id="edit-patient-modal" tabindex="-1" role="dialog"
	aria-labelledby="editPatientModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<form method="post" action="" enctype="multipart/form-data">
			<div class="modal-content">
				<div class="modal-header urdu">
					<h5 class="modal-title" id="editPatientModalLabel"></h5>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-6 mb-3 text-right order-last">
							<h5 class="urdu">مریض کا نام:</h5>
							<input type="text" name="name" class="form-control bg-light urdu text-right" required>
						</div>
						<div class="col-md-6 mb-3 text-right">
							<h5 class="urdu">بیماری:</h5>
							<input type="text" name="dece" class="form-control bg-light urdu text-right" required>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 mb-3 text-right order-first">
							<h5 class="urdu">فون نمبر:</h5>
							<input type="text" name="cell" class="form-control bg-light">
						</div>
						<div class="col-md-6 mb-3 text-right order-first">
							<h5 class="urdu">عمر:</h5>
							<input type="text" name="age" class="form-control bg-light">
						</div>
					</div>
					<div class="row">
						<div class="col-md-8 mb-3 text-right order-last urdu">
							<h5 class="urdu">پتہ:</h5>
							<input type="text" name="address" class="form-control bg-light">
						</div>
						<div class="col-md-4 mb-3 text-right order-first">
							<h5 class="urdu">تصویر:</h5>
							<input type="file" name="picture" class="form-control bg-light"
								style="font-size:10pt; padding:3px 3px;">
							<input type="hidden" name="patientId" id="edit-patient-id" value="">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
					<input type="submit" name="savechanges" value="Save Changes" class="btn btn-sm btn-primary">
				</div>
			</div>
		</form>
	</div>
</div>

<!-- Single Delete Patient Modal -->
<div class="modal fade bd-example-modal-md" id="delete-patient-modal" tabindex="-1" role="dialog"
	aria-labelledby="deletePatientModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-md" role="document">
		<form method="post" action="" enctype="multipart/form-data">
			<div class="modal-content">
				<div class="modal-header urdu">
					<h5 class="modal-title" id="deletePatientModalLabel"></h5>
				</div>
				<div class="modal-body row">
					<div class="col-md-12 mb-3">
						Do you want to delete this client?
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">No</button>
					<div id="delete-patient-form-fields"></div>
					<input type="submit" name="deleted" value="Yes" class="btn btn-sm btn-primary">
				</div>
			</div>
		</form>
	</div>
</div>

<script>
	$(document).ready(function () {
		// Handle edit patient button click
		$(document).on('click', '.edit-patient-btn', function () {
			var patientId = $(this).data('patient-id');
			var patientName = $(this).data('patient-name');
			var patientDece = $(this).data('patient-dece');
			var patientCell = $(this).data('patient-cell');
			var patientAge = $(this).data('patient-age');
			var patientAddress = $(this).data('patient-address');

			// Populate modal
			$('#editPatientModalLabel').text(patientName + ':');
			$('#edit-patient-modal input[name="name"]').val(patientName);
			$('#edit-patient-modal input[name="dece"]').val(patientDece);
			$('#edit-patient-modal input[name="cell"]').val(patientCell);
			$('#edit-patient-modal input[name="age"]').val(patientAge);
			$('#edit-patient-modal input[name="address"]').val(patientAddress);
			$('#edit-patient-id').val(patientId);
		});

		// Handle delete patient button click
		$(document).on('click', '.delete-patient-btn', function () {
			var patientId = $(this).data('patient-id');
			var patientName = $(this).data('patient-name');
			var patientPicture = $(this).data('patient-picture');
			var visitImages = $(this).data('visit-images');

			// Populate modal
			$('#deletePatientModalLabel').text(patientName + ':');

			// Build form fields
			var formFields = '<input type="hidden" name="table[]" value="info">' +
				'<input type="hidden" name="column[]" value="id">' +
				'<input type="hidden" name="value[]" value="' + patientId + '">' +
				'<input type="hidden" name="file[]" value="images/patients/' + patientPicture + '">';

			// Add visit images if exist
			if (visitImages && visitImages.length > 0) {
				try {
					var images = typeof visitImages === 'string' ? JSON.parse(visitImages) : visitImages;
					if (Array.isArray(images) && images.length > 0) {
						images.forEach(function (image) {
							formFields += '<input type="hidden" name="table[]" value="history">' +
								'<input type="hidden" name="column[]" value="pat_id">' +
								'<input type="hidden" name="value[]" value="' + patientId + '">' +
								'<input type="hidden" name="file[]" value="images/visit/' + image + '">';
						});
					}
				} catch (e) {
					console.error('Error parsing visit images:', e);
				}
			}

			$('#delete-patient-form-fields').html(formFields);
		});
	});
</script>

<div class="row py-3">
	<div class="col-md-12 text-center">
		<?php
		echo $data_array['pagination'];
		?>
	</div>
</div>

<!-- Hidden element to store most recent patient ID -->
<?php if (isset($mostRecentPatientId) && !empty($mostRecentPatientId)): ?>
	<div id="mostRecentPatientId" data-patient-id="<?php echo $mostRecentPatientId; ?>" style="display: none;"></div>
<?php endif; ?>

<script>
	document.getElementById('backupForm').addEventListener('submit', function () {
		setTimeout(function () {
			let alertBox = document.getElementById('backupSuccess');
			alertBox.style.display = 'block';  // Show alert box
			setTimeout(() => {
				alertBox.style.opacity = "1";  // Fade in
			}, 10);

			// Smoothly fade out after 5 seconds
			setTimeout(function () {
				alertBox.style.opacity = "0";  // Fade out
				setTimeout(() => {
					alertBox.style.display = 'none'; // Hide after fade-out completes
				}, 1000);
			}, 5000);
		}, 2000);
	});

	function hideAlert() {
		let alertBox = document.getElementById('backupSuccess');
		alertBox.style.opacity = "0";  // Fade out when closing manually
		setTimeout(() => {
			alertBox.style.display = 'none';  // Hide after fade-out
		}, 1000);
	}

	function hideAlert() {
		let alertBox = document.getElementById('backupSuccess');
		alertBox.style.opacity = "0"; // Fade out when closing manually
		setTimeout(() => {
			alertBox.style.display = 'none'; // Hide after fade-out
		}, 2000);
	}

	$(document).ready(function () {
		setTimeout(function () {
			$('#restoreAlert').fadeTo(500, 0).slideUp(500, function () {
				$(this).remove();
			});

			// Clean URL
			if (window.history.replaceState) {
				window.history.replaceState(null, null, window.location.pathname);
			}
		}, 4000); // 4 seconds delay
	});

	// S key to print most recent patient from visible table
	$(document).on('keydown', function (e) {
		// Only trigger on patients.php page
		if (window.location.pathname.includes('patients.php')) {
			// Check if S key is pressed (83 for S, 115 for s) and no input/textarea is focused
			if ((e.keyCode === 83 || e.keyCode === 115) && !$(e.target).is('input, textarea, select, [contenteditable="true"]')) {
				e.preventDefault();
				// Get the most recent patient ID from the first visible row in table (most recent from current view)
				var firstRow = $('.tr-row:visible').first();
				if (firstRow.length > 0) {
					var patientId = firstRow.data('patient-id');
					if (patientId) {
						printPatient(patientId);
					}
				} else {
					// Fallback to hidden element if no visible rows
					var mostRecentIdElement = document.getElementById('mostRecentPatientId');
					if (mostRecentIdElement) {
						var patientId = mostRecentIdElement.getAttribute('data-patient-id');
						if (patientId) {
							printPatient(patientId);
						}
					}
				}
			}
		}
	});

	// P key to toggle add new patient collapse
	$(document).on('keydown', function (e) {
		// Only trigger on patients.php page
		if (window.location.pathname.includes('patients.php')) {
			// Check if P key is pressed (80 for P, 112 for p) and no input/textarea is focused
			if ((e.keyCode === 80 || e.keyCode === 112) && !$(e.target).is('input, textarea, select, [contenteditable="true"]')) {
				e.preventDefault();
				// Toggle the add patient collapse
				$('#collapsetwo').collapse('toggle');
			}
		}
	});

	// X key to open add new patient modal
	$(document).on('keydown', function (e) {
		// Only trigger on patients.php page
		if (window.location.pathname.includes('patients.php')) {
			// Check if X key is pressed (88 for X, 120 for x) and no input/textarea is focused
			if ((e.keyCode === 88 || e.keyCode === 120) && !$(e.target).is('input, textarea, select, [contenteditable="true"]')) {
				e.preventDefault();
				// Open the add patient modal
				$('#patientModal').modal('show');
			}
		}
	});

	// F key to print most recent patient from visible table
	$(document).on('keydown', function (e) {
		// Only trigger on patients.php page
		if (window.location.pathname.includes('patients.php')) {
			// Check if F key is pressed (70 for F) and user is not typing in an input
			if ((e.keyCode === 70 || e.keyCode === 102) && !$(e.target).is('input, textarea, select, [contenteditable="true"]')) {
				e.preventDefault();
				// Get the most recent patient ID from the first visible row in table (most recent from current view)
				var firstRow = $('.tr-row:visible').first();
				if (firstRow.length > 0) {
					var patientId = firstRow.data('patient-id');
					if (patientId) {
						printPatient(patientId);
					}
				} else {
					// Fallback to hidden element if no visible rows
					var mostRecentIdElement = document.getElementById('mostRecentPatientId');
					if (mostRecentIdElement) {
						var patientId = mostRecentIdElement.getAttribute('data-patient-id');
						if (patientId) {
							printPatient(patientId);
						}
					}
				}
			}
		}
	});

	// Double-tap Ctrl → focus live search bar
	(function () {
		var lastCtrlTap = 0;
		var CTRL_DOUBLE_MS = 450;

		$(document).on('keydown', function (e) {
			if (!window.location.pathname.includes('patients.php')) return;
			// Any non-Ctrl key resets the double-tap sequence
			if (!(e.key === 'Control' || e.keyCode === 17)) {
				if (!e.ctrlKey) lastCtrlTap = 0;
				return;
			}
		});

		$(document).on('keyup', function (e) {
			if (!window.location.pathname.includes('patients.php')) return;
			if (!(e.key === 'Control' || e.keyCode === 17)) return;

			var now = Date.now();
			if (lastCtrlTap && (now - lastCtrlTap) <= CTRL_DOUBLE_MS) {
				lastCtrlTap = 0;
				e.preventDefault();
				var input = document.getElementById('live-search-input');
				if (input) {
					input.focus();
					if (typeof input.select === 'function') {
						try { input.select(); } catch (err) {}
					}
				}
			} else {
				lastCtrlTap = now;
			}
		});
	})();

	// Live Server-Side Search Functionality - Optimized for Speed
	$(document).ready(function () {
		// Sync search field colors when theme changes (light ↔ dark)
		function applySearchThemeStyles() {
			var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
			var searchInput = document.getElementById('live-search-input');
			var searchIcon = document.querySelector('#search-container i.fa-search.position-absolute');
			var searchClear = document.getElementById('search-clear');
			var searchHeader = document.querySelector('.sale-heading .card-body h6.urdu');

			if (!searchInput) return;

			if (isDark) {
				searchInput.style.setProperty('background-color', '#1e293b', 'important');
				searchInput.style.setProperty('color', '#f3f4f6', 'important');
				searchInput.style.setProperty('-webkit-text-fill-color', '#f3f4f6', 'important');
				searchInput.style.setProperty('border-color', '#475569', 'important');
				if (searchIcon) {
					searchIcon.style.setProperty('color', '#60a5fa', 'important');
				}
				if (searchClear) {
					searchClear.style.setProperty('color', '#f87171', 'important');
					searchClear.style.setProperty('background', 'rgba(248, 113, 113, 0.15)', 'important');
				}
				if (searchHeader) {
					searchHeader.style.setProperty('color', '#e5e7eb', 'important');
				}
			} else {
				searchInput.style.removeProperty('background-color');
				searchInput.style.removeProperty('color');
				searchInput.style.removeProperty('-webkit-text-fill-color');
				searchInput.style.removeProperty('border-color');
				if (searchIcon) {
					searchIcon.style.removeProperty('color');
				}
				if (searchClear) {
					searchClear.style.removeProperty('color');
					searchClear.style.removeProperty('background');
				}
				if (searchHeader) {
					searchHeader.style.removeProperty('color');
				}
			}
		}

		// Apply on load and when theme changes
		applySearchThemeStyles();

		// Handle focus states for dark mode
		var searchInputEl = document.getElementById('live-search-input');
		var searchIconEl = document.querySelector('#search-container i.fa-search.position-absolute');
		if (searchInputEl) {
			searchInputEl.addEventListener('focus', function () {
				if (document.documentElement.getAttribute('data-theme') === 'dark') {
					this.style.setProperty('background-color', '#0f172a', 'important');
					this.style.setProperty('border-color', '#60a5fa', 'important');
					this.style.setProperty('color', '#ffffff', 'important');
					if (searchIconEl) {
						searchIconEl.style.setProperty('color', '#93c5fd', 'important');
					}
				}
			});
			searchInputEl.addEventListener('blur', function () {
				applySearchThemeStyles();
			});
		}

		// Observe theme changes
		var themeObserver = new MutationObserver(function (mutations) {
			mutations.forEach(function (mutation) {
				if (mutation.attributeName === 'data-theme') {
					setTimeout(applySearchThemeStyles, 50);
				}
			});
		});
		themeObserver.observe(document.documentElement, { attributes: true });

		var searchTimeout;
		var currentRequest = null; // Track current AJAX request for cancellation
		var searchInput = $('#live-search-input');
		var searchInfo = $('#search-info');
		var searchClear = $('#search-clear');
		var patientsTableBody = $('#patients-table-body');
		var paginationContainer = $('.row.py-3');
		var originalTableHtml = null;
		var originalPaginationHtml = null;

		// Cache DOM elements and original content
		setTimeout(function () {
			if (patientsTableBody.length > 0) {
				originalTableHtml = patientsTableBody.html();
			}
			if (paginationContainer.length > 0) {
				originalPaginationHtml = paginationContainer.html();
			}
		}, 50);

		// Optimized search function with request cancellation
		function performSearch(query) {
			// Cancel previous request if still pending
			if (currentRequest && currentRequest.readyState !== 4) {
				currentRequest.abort();
			}

			if (query.length < 1) {
				searchInfo.stop(true, true).slideUp(200);
				searchClear.removeClass('show').fadeOut(150);
				// Restore original table with smooth transition
				if (originalTableHtml && patientsTableBody.length > 0) {
					patientsTableBody.stop(true, true).fadeOut(150, function () {
						$(this).html(originalTableHtml).fadeIn(200);
					});
				}
				if (originalPaginationHtml && paginationContainer.length > 0) {
					paginationContainer.stop(true, true).fadeOut(100, function () {
						$(this).html(originalPaginationHtml).fadeIn(150);
					});
				}
				return;
			}

			// Show loading state with smooth transition
			patientsTableBody.stop(true, true).fadeOut(150, function () {
				$(this).html('<tr><td colspan="8" class="text-center p-4"><i class="fa fa-spinner fa-spin" style="color: #667eea;"></i> <span class="urdu">تلاش کر رہے ہیں...</span></td></tr>').fadeIn(150);
			});
			searchInfo.stop(true, true).slideUp(200);

			// Get exact ID toggle state
			var exactIdOnly = $('#exact-id-toggle').is(':checked');

			// Make AJAX request with optimized settings
			currentRequest = $.ajax({
				url: 'api/search-patients-table.php',
				method: 'GET',
				data: { q: query, exact_id: exactIdOnly ? '1' : '0' },
				dataType: 'json',
				cache: false,
				timeout: 10000, // 10 second timeout
				success: function (response) {
					// Verify this response is for current query (handle race conditions)
					var currentQuery = searchInput.val().trim();
					if (currentQuery !== query) {
						return; // Ignore stale responses
					}

					currentRequest = null;

					if (response.status) {
						// Early exit if no results
						if (!response.html || response.html.length === 0) {
							var totalCount = response.total_count || 0;
							patientsTableBody.stop(true, true).fadeOut(150, function () {
								$(this).html('<tr><td colspan="8" class="text-center p-4 urdu text-muted">کوئی نتیجہ نہیں ملا</td></tr>').fadeIn(200);
							});
							searchInfo.find('span').text('کل ' + totalCount + ' میں سے کوئی نتیجہ نہیں ملا');
							searchInfo.removeClass('alert-info').addClass('alert-warning').stop(true, true).slideDown(300);
							paginationContainer.html('');
							return;
						}

						// Batch DOM updates for better performance
						var filteredCount = response.filtered_count || 0;
						var totalCount = response.total_count || 0;

						// Update table body with smooth fade transition
						patientsTableBody.stop(true, true).fadeOut(150, function () {
							$(this).html(response.html).fadeIn(200);
						});

						// Update pagination with fade (only if exists)
						if (response.pagination) {
							paginationContainer.stop(true, true).fadeOut(100, function () {
								$(this).html(response.pagination).fadeIn(150);
							});
						} else {
							paginationContainer.fadeOut(100);
						}

						// Don't update mostRecentPatientId during search - keep it as actual most recent from DB
						// The mostRecentPatientId should always refer to the truly most recent patient,
						// not the first filtered result

						// Update info bar with smooth transitions
						if (filteredCount > 0) {
							searchInfo.find('span').html('کل <strong>' + totalCount + '</strong> میں سے <strong>' + filteredCount + '</strong> مریض دکھائے جا رہے ہیں');
							searchInfo.removeClass('alert-warning').addClass('alert-info').stop(true, true).slideDown(300);
						} else {
							searchInfo.find('span').text('کل ' + totalCount + ' میں سے کوئی نتیجہ نہیں ملا');
							searchInfo.removeClass('alert-info').addClass('alert-warning').stop(true, true).slideDown(300);
						}
					}
				},
				error: function (xhr, status, error) {
					// Only show error if request wasn't aborted
					if (status !== 'abort') {
						console.error('Search error:', error);
						patientsTableBody.stop(true, true).fadeOut(150, function () {
							$(this).html('<tr><td colspan="8" class="text-center p-4 text-danger urdu">خطا: تلاش ناکام ہو گئی</td></tr>').fadeIn(200);
						});
						searchInfo.hide();
					}
					currentRequest = null;
				}
			});
		}

		// Optimized input handler with adaptive debounce
		searchInput.on('input', function () {
			var query = $(this).val().trim();
			clearTimeout(searchTimeout);

			// Cancel pending request immediately
			if (currentRequest && currentRequest.readyState !== 4) {
				currentRequest.abort();
				currentRequest = null;
			}

			if (query.length >= 1) {
				searchClear.addClass('show').stop(true, true).fadeIn(150);
				// Optimized adaptive debounce: faster response for better UX
				var debounceTime = query.length <= 2 ? 100 : (query.length <= 4 ? 150 : 200);
				searchTimeout = setTimeout(function () {
					performSearch(query);
				}, debounceTime);
			} else {
				searchClear.removeClass('show').fadeOut(150);
				searchInfo.stop(true, true).slideUp(200);
				// Smooth restore for empty search
				if (originalTableHtml && patientsTableBody.length > 0) {
					patientsTableBody.stop(true, true).fadeOut(150, function () {
						$(this).html(originalTableHtml).fadeIn(200);
					});
				}
				if (originalPaginationHtml && paginationContainer.length > 0) {
					paginationContainer.stop(true, true).fadeOut(100, function () {
						$(this).html(originalPaginationHtml).fadeIn(150);
					});
				}
			}
		});

		// Clear search button - smooth restore
		searchClear.on('click', function () {
			searchInput.val('').focus();
			clearTimeout(searchTimeout);

			// Cancel pending request
			if (currentRequest && currentRequest.readyState !== 4) {
				currentRequest.abort();
				currentRequest = null;
			}

			searchClear.removeClass('show').fadeOut(150);
			searchInfo.stop(true, true).slideUp(200);
			if (originalTableHtml && patientsTableBody.length > 0) {
				patientsTableBody.stop(true, true).fadeOut(150, function () {
					$(this).html(originalTableHtml).fadeIn(200);
				});
			}
			if (originalPaginationHtml && paginationContainer.length > 0) {
				paginationContainer.stop(true, true).fadeOut(100, function () {
					$(this).html(originalPaginationHtml).fadeIn(150);
				});
			}
		});

		// Handle exact ID toggle change - trigger search if query exists
		$('#exact-id-toggle').on('change', function () {
			var query = searchInput.val().trim();
			if (query.length >= 1) {
				clearTimeout(searchTimeout);
				// Cancel pending request
				if (currentRequest && currentRequest.readyState !== 4) {
					currentRequest.abort();
					currentRequest = null;
				}
				performSearch(query);
			}
		});
	});

</script>

<?php
include 'include/footer.php';
?>

<script>
	function printPatient(id) {
		if (typeof PrintTracker !== 'undefined') {
			PrintTracker.printReceipt(id, null);
		}
		return false;
	}
</script>