<?php
// Start output buffering to prevent any unwanted output
ob_start();

session_start();
require_once '../include/config.php';
require_once '../include/functions.php';

// Clear any output buffer
ob_clean();

// Set JSON header and compression
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');

// Check session
if(!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id']) || $_SESSION['admin_id'] == false){
	echo json_encode(['status' => false, 'message' => 'Unauthorized']);
	ob_end_flush();
	exit;
}

$search_term = isset($_GET['q']) ? trim($_GET['q']) : '';
$exact_id_only = isset($_GET['exact_id']) && $_GET['exact_id'] === '1';

// Initialize variables
$total_count = 0;
$filtered_count = 0;
$where_clause = '';

// Only fetch total count if search is empty (for initial load)
if(empty($search_term)){
	$total_count_query = "SELECT COUNT(*) as total FROM info";
	$total_count_result = mysqli_query($connection_database, $total_count_query);
	if($total_count_result && $total_row = mysqli_fetch_assoc($total_count_result)){
		$total_count = (int)$total_row['total'];
		$filtered_count = $total_count;
	}
} else {
	// Build optimized WHERE clause - use prepared statement style for safety
	$search_escaped = mysqli_real_escape_string($connection_database, $search_term);
	
	// If exact ID toggle is ON, search only by exact ID match
	if($exact_id_only){
		if(is_numeric($search_term)){
			$where_clause = "WHERE id = '$search_escaped'";
		} else {
			// If toggle is ON but search is not numeric, return no results
			$where_clause = "WHERE 1=0";
		}
	} else {
		// Normal search: If search is numeric, use exact ID match + LIKE for other fields
		if(is_numeric($search_term)){
			$where_clause = "WHERE id = '$search_escaped' OR name LIKE '%$search_escaped%' OR dece LIKE '%$search_escaped%' OR cell LIKE '%$search_escaped%' OR address LIKE '%$search_escaped%'";
		} else {
			// For text searches, exclude ID check (saves query time) and include disease (dece)
			$where_clause = "WHERE name LIKE '%$search_escaped%' OR dece LIKE '%$search_escaped%' OR cell LIKE '%$search_escaped%' OR address LIKE '%$search_escaped%'";
		}
	}
	
	// Get filtered count in single optimized query
	$filtered_count_query = "SELECT COUNT(*) as total FROM info $where_clause";
	$filtered_result = mysqli_query($connection_database, $filtered_count_query);
	if($filtered_result && $filtered_row = mysqli_fetch_assoc($filtered_result)){
		$filtered_count = (int)$filtered_row['total'];
	}
	
	// Get total count only if we have filtered results (lazy loading)
	if($filtered_count > 0){
		$total_count_query = "SELECT COUNT(*) as total FROM info";
		$total_count_result = mysqli_query($connection_database, $total_count_query);
		if($total_count_result && $total_row = mysqli_fetch_assoc($total_count_result)){
			$total_count = (int)$total_row['total'];
		}
	}
}

// Early exit if no results
if(!empty($search_term) && $filtered_count == 0){
	echo json_encode([
		'status' => true, 
		'html' => '', 
		'total_count' => $total_count, 
		'filtered_count' => 0,
		'pagination' => '',
		'mostRecentPatientId' => ''
	], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
	ob_end_flush();
	exit;
}

// Build optimized query - only select needed columns
$query_sql = "SELECT id, name, dece, cell, address, picture, date, age FROM info";
if(!empty($where_clause)){
	$query_sql .= " $where_clause";
}
$query_sql .= " ORDER BY id DESC LIMIT 30";

// Skip pagination function for search (faster) - we already have filtered_count
$searchVariable = !empty($search_term) ? 'search='.urlencode($search_term).'&' : '';
$pagination_html = '';

// Execute query directly (skip pagination overhead for first page)
$result = mysqli_query($connection_database, $query_sql);
$html = '';
$mostRecentPatientId = '';

if($result && mysqli_num_rows($result) > 0){
	$data_rows = array();
	
	// Fetch all rows efficiently
	while($row = mysqli_fetch_assoc($result)){
		$data_rows[] = $row;
	}
	
	if(!empty($data_rows)){
		$mostRecentPatientId = (int)$data_rows[0]['id'];
		
		// Batch fetch visit images for all patients at once (eliminates N+1 query problem)
		$patient_ids = array_column($data_rows, 'id');
		$visit_images_map = array();
		
		if(!empty($patient_ids)){
			$ids_str = implode(',', array_map('intval', $patient_ids));
			$visit_query = "SELECT pat_id, visit_picture FROM history WHERE pat_id IN ($ids_str)";
			$visit_result = mysqli_query($connection_database, $visit_query);
			
			if($visit_result){
				while($visit_row = mysqli_fetch_assoc($visit_result)){
					$pat_id = (int)$visit_row['pat_id'];
					if(!isset($visit_images_map[$pat_id])){
						$visit_images_map[$pat_id] = array();
					}
					if(!empty($visit_row['visit_picture'])){
						$visit_images_map[$pat_id][] = $visit_row['visit_picture'];
					}
				}
			}
		}
		
		// Build HTML efficiently using output buffering
		ob_start();
		
		foreach($data_rows as $data){
			$patientId = (int)$data['id'];
			$name = htmlspecialchars($data['name'] ?? '', ENT_QUOTES, 'UTF-8');
			$dece = htmlspecialchars($data['dece'] ?? '', ENT_QUOTES, 'UTF-8');
			$cell = htmlspecialchars($data['cell'] ?? '', ENT_QUOTES, 'UTF-8');
			$address = htmlspecialchars($data['address'] ?? '', ENT_QUOTES, 'UTF-8');
			$picture = !empty($data['picture']) ? htmlspecialchars($data['picture'], ENT_QUOTES, 'UTF-8') : 'placeholder.png';
			$date = !empty($data['date']) ? date("d-m-Y", strtotime($data['date'])) : '';
			$age = htmlspecialchars($data['age'] ?? '', ENT_QUOTES);
			
			// Get visit images from map (no query needed)
			$visit_images = isset($visit_images_map[$patientId]) ? $visit_images_map[$patientId] : array();
			$visit_images_json = htmlspecialchars(json_encode($visit_images), ENT_QUOTES, 'UTF-8');
			
			echo '<tr class="table-hover tr-row" data-patient-id="'.$patientId.'" style="cursor: pointer !important;">
			<td class="td-link p-0 small border-bottom text-center align-middle">
				<h6>'.$patientId.'</h6>
			</td>
			<td class="p-2 small border-bottom">
				<a href="patient_detail.php?paitient_id='.$patientId.'">
					<div class="image bg-properties" style="background-image:url(images/patients/'.$picture.')"></div>
				</a>
			</td>
			<td class="p-0 small border-bottom text-center align-middle">
				<a href="patient_detail.php?paitient_id='.$patientId.'" class="d-flex align-items-center p-2 urdu"><div class="w-100">'.$name.'</div></a>
			</td>
			<td class="td-removeable p-0 small border-bottom text-center">
				<a href="patient_detail.php?paitient_id='.$patientId.'" class="d-flex align-items-center p-2 urdu"><div class="w-100">'.$dece.'</div></a>
			</td>
			<td class="td-removeable p-0 small border-bottom text-center align-middle d-md-table-cell d-none">
				<a href="patient_detail.php?paitient_id='.$patientId.'" class="d-flex align-items-center p-2 urdu"><div class="w-100">'.$address.'</div></a>
			</td>
			<td class="td-removeable p-0 small border-bottom text-center align-middle">
				<a href="patient_detail.php?paitient_id='.$patientId.'" class="d-flex align-items-center p-2 h6"><div class="w-100">'.$cell.'</div></a>
			</td>
			<td class="td-removeable p-0 small border-bottom text-center align-middle">
				<a href="patient_detail.php?paitient_id='.$patientId.'" class="d-flex align-items-center p-2 h6"><div class="w-100">'.$date.'</div></a>
			</td>
			<td class="border-bottom py-2 text-center" valign="middle">
				<div class="d-flex align-items-center justify-content-center" style="gap: 8px;">
					<button class="btn btn-sm btn-success print-patient-btn" onclick="printPatient('.$patientId.'); return false;" title="Print Patient" style="width: 22px; height: 22px; padding: 0; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
						<i class="fa fa-print" style="font-size: 9px;"></i>
					</button>
					<div class="btn-group dropi">
						<button class="btn pl-0 bg-transparent border-none rounded" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 22px; height: 22px; padding: 0; display: flex; align-items: center; justify-content: center;"></button>
						<div class="dropdown-menu rounded-0 border-0 bg-transparent">
							<a href="#0" class="urdu btn shadow text-left w-100 bg-white border-top border-left border-right rounded-0 text-primary edit-patient-btn" 
								data-patient-id="'.$patientId.'" 
								data-patient-name="'.$name.'" 
								data-patient-dece="'.$dece.'" 
								data-patient-cell="'.$cell.'" 
								data-patient-age="'.$age.'" 
								data-patient-address="'.$address.'" 
								data-toggle="modal" 
								data-target="#edit-patient-modal"><small><i class="fa fa-pencil pr-2"></i>ترمیم کریں</small></a>
							<a href="#" onclick="return printPatient('.$patientId.');" class="urdu btn shadow text-left w-100 bg-white border-top border-left border-right rounded-0 text-success"><small><i class="fa fa-print pr-2"></i>پرنٹ کریں</small></a>
							<a href="#0" class="urdu btn shadow text-left text-danger bg-light border w-100 ml-0 rounded-0 delete-patient-btn" 
								data-patient-id="'.$patientId.'" 
								data-patient-name="'.$name.'" 
								data-patient-picture="'.$picture.'" 
								data-visit-images="'.$visit_images_json.'" 
								data-toggle="modal" 
								data-target="#delete-patient-modal"><small><i class="fa fa-trash pr-2"></i>حذف کریں</small></a>
						</div>
					</div>
				</div>
			</td>
		</tr>';
		}
		
		$html = ob_get_clean();
		
		// Generate pagination only if needed (more than 30 results)
		if($filtered_count > 30){
			// Use selectQuery for pagination when needed
			$query_sql_pag = "SELECT id, name, dece, cell, address, picture, date, age FROM info";
			if(!empty($where_clause)){
				$query_sql_pag .= " $where_clause";
			}
			$query_sql_pag .= " ORDER BY id DESC";
			
			$temp_data = selectQuery($query_sql_pag,[
				'dataPerPage' => '30',
				'searchVariable' => $searchVariable,
				'getVariable' => 'page',
				'PageUrl' => 'patients.php?',
			]);
			
			if(isset($temp_data['pagination'])){
				$pagination_html = $temp_data['pagination'];
			}
		}
	}
}

echo json_encode([
	'status' => true, 
	'html' => $html, 
	'total_count' => $total_count, 
	'filtered_count' => $filtered_count,
	'pagination' => $pagination_html,
	'mostRecentPatientId' => $mostRecentPatientId
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

ob_end_flush();
exit;

