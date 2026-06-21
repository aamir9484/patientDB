<?php 
	require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';
	
	//$getUrlId = $_GET['change'];
	
	$get_patient_id = $_GET['paitient_id'];


	$show = '';
	if (isset($_GET['show'])) {
		$show = 'show';
	}
	$age_display = '';
	//getting data of patients
	$data_array_patient = selectQuery("SELECT * FROM info where id = '$get_patient_id'");
	if($data_array_patient && isset($data_array_patient['status']) && $data_array_patient['status'] == true && !empty($data_array_patient['data'])){
		foreach($data_array_patient['data'] as $sr => $data){
			$patient_id 	= 	isset($data['id']) ? $data['id'] : '';
			$name			= 	isset($data['name']) ? $data['name'] : '';
			$dece			= 	isset($data['dece']) ? $data['dece'] : '';
			$cond			= 	isset($data['cond']) ? $data['cond'] : '';
			$medicine		= 	isset($data['medicine']) ? $data['medicine'] : '';    
			$drug_dose		= 	isset($data['drug_dose']) ? $data['drug_dose'] : '';
			$age			= 	isset($data['age']) ? $data['age'] : '';
			$amount			= 	isset($data['amount']) ? $data['amount'] : '';
			$cell			= 	isset($data['cell']) ? $data['cell'] : '';
			$address		= 	isset($data['address']) ? $data['address'] : '';
			$picture		= 	isset($data['picture']) ? $data['picture'] : '';
			$short_name 	=  short_name($name);
			$next_visit_p	= 	isset($data['next_visit']) ? $data['next_visit'] : '';
			$date_p			= 	isset($data['date']) ? $data['date'] : '';
			$age_display	=	get_dynamic_patient_age($age, $date_p);
			
			// More robust date formatting
			if (!empty($next_visit_p)) {
				$nv_ts = strtotime($next_visit_p);
				$next_visit_p = $nv_ts ? date("d-m-Y", $nv_ts) : $next_visit_p;
			}
			if (!empty($date_p)) {
				$d_ts = strtotime($date_p);
				$date_p = $d_ts ? date("d-m-Y", $d_ts) : $date_p;
			}
		
		}
	} else {
		// Set defaults if patient not found
		$patient_id = '';
		$name = '';
		$dece = '';
		$cond = '';
		$medicine = '';
		$drug_dose = '';
		$age = '';
		$amount = '';
		$cell = '';
		$address = '';
		$picture = '';
		$short_name = '';
		$next_visit_p = '';
		$date_p = '';
		$age_display = '';
	}
		
	//inserting data of visit
	if(isset($_POST['addvisit'])){

		$cond       = cleanStr($_POST['cond']);
		$medicine   = cleanStr($_POST['medicine']);    
		$drug_dose  = $_POST['drug_dose'];
		$amount     = cleanStr($_POST['amount']);
		$next_visit = cleanStr($_POST['next_visit']);
		
		$next_visit_date = $next_visit;
		$next_visit_date_added = date("y-m-d", strtotime("+$next_visit_date days"));
	
		if(empty($medicine)) {
			$error[] = "Please type medicine == info-circle == danger";
		}
	
		$drug_dose_value = ""; // initialize
		foreach ($drug_dose as $drug_value){
			$drug_dose_value .= "$drug_value,";
		}
	
		// Check BEFORE inserting: does this patient already have a visit?
		$check_query = mysqli_query($GLOBALS['connection_database'], "SELECT COUNT(*) as total FROM history WHERE pat_id = '$get_patient_id'");
		$result = mysqli_fetch_assoc($check_query);
		$has_existing_visits = ($result['total'] > 0); // true if at least one visit already exists
	
		if(empty($error)){
			$insert = insert_and_update_data('insert', 'history', 
			array(
				'cond'        => $cond, 
				'medicine'    => $medicine, 
				'drug_dose'   => $drug_dose_value, 
				'amount'      => $amount, 
				'next_visit'  => $next_visit_date_added,  
				'pat_id'      => $get_patient_id
			),
			'', 'visit_picture', 'images/visit/', 'jpg,jpeg,png', '1000');
	
			if($insert == true){
				$error[] = "Visit data successfully added";

				$new_visit_id = mysqli_insert_id($GLOBALS['connection_database']);
				$print_params = "print_pending=1&visit_id=$new_visit_id&patient_name=" . urlencode($name);

				// Now redirect based on existing visit status BEFORE insert
				if($has_existing_visits){
					location("patient_detail.php?paitient_id=$get_patient_id&$print_params");
				} else {
					location("patients.php?paitient_id=$get_patient_id&$print_params");
				}
	
			} else {
				$error[] = "Something Went Wrong == exclamation-triangle == danger";
			}       
		}
	}
	

	if(isset($_POST['savechanges'])){
		$cond       = cleanStr($_POST['cond']);
		$medicine   = cleanStr($_POST['medicine']);    
		$drug_dose  = $_POST['drug_dose'];
		$amount     = cleanStr($_POST['amount']);
		$next_visit = cleanStr($_POST['next_visit']); // This is a number (e.g., 7, 14, etc.)
		$visitId    = cleanStr($_POST['visitId']);
	
		// Prepare the drug dose value
		$drug_dose_value = '';
		foreach ($drug_dose as $drug_value){
			$drug_dose_value .= "$drug_value,";
		}
	
		// Calculate the next visit date based on the number of days
		if (!empty($next_visit)) {
			$next_visit_date = date("Y-m-d", strtotime("+$next_visit days")); // Convert days to a date
		} else {
			$next_visit_date = null; // If no value is provided, set it to null
		}
	
		// Prepare the column-value array
		$column_with_value = array(
			'cond'       => $cond, 
			'medicine'   => $medicine, 
			'drug_dose'  => $drug_dose_value, 
			'amount'     => $amount,   
			'pat_id'     => $get_patient_id,
			'next_visit' => $next_visit_date // Use the calculated date
		);
	
		// Call the update function
		$update = insert_and_update_data('update', 'history', $column_with_value, "id ='$visitId'", 'visit_picture', 'images/visit/', 'jpg,jpeg,png', '1000');
	
		if($update == true){
			$error[] = "Changes updated successfully == info-circle == success";   
		}else{
			$error[] = "Something Went Wrong == exclamation-triangle  == danger";
		}
	}
	
	//searching of visit 	
	// if(isset($_GET['search'])){
		// $text 		= cleanStr($_GET['text']);
		 
		 // $visit_query = "where (name like '%$text%') or cell like '%$text%'";
	// }
	
			
		
?>
<span id="patient-print-meta" class="d-none" data-patient-id="<?php echo htmlspecialchars($patient_id, ENT_QUOTES, 'UTF-8'); ?>" data-patient-name="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"></span>
<div class="row justify-content-between pt-3">
	<div class="col-md-6 mb-3 text-left">
		<h5 class="text-dark urdu">مریض کا پروفائل</h5>
	</div>
	<div class="col-md-6 text-right">
		<button class="btn btn-primary px-2 mb-3" data-toggle="collapse" data-target="#collapsetwo" aria-expanded="true" aria-controls="collapsetwo" id="test">
			<small class="urdu">وزٹ شامل کریں</small>
		</button>
	</div>
	<div class="col-md-12 mb-3">
		<div id="collapsetwo" class="collapse <?php echo $show ?>" aria-labelledby="headingtwo" data-parent="#accordion2">
			<div class="card card-body border-0 shadow mb-3 bg-trans">
				<form method="post" action="" class="" enctype="multipart/form-data">
					<div class="row">
						<div class="col-md-4 mb-3 text-right order-last">
							<h5 class="urdu">دوائی:</h5>
							<input type="text" value="" autofocus name="medicine" class="form-control bg-light urdu text-right">
						</div>
						<div class="col-md-4 mb-3 text-right">
							<h5 class="urdu">ایک دن میں خوراک:</h5>
							<div class="form-check form-check-inline m-0">
								<input class="form-check-input" name="drug_dose[]" type="checkbox" value="صبح" checked>
								<label class="form-check-label urdu ">صبح</label>
							</div>
							<div class="form-check form-check-inline m-0">
								<input class="form-check-input" name="drug_dose[]" type="checkbox" value="ظہر" checked>
								<label class="form-check-label urdu">ظہر</label>
							</div>
							<div class="form-check form-check-inline m-0">
								<input class="form-check-input" name="drug_dose[]" type="checkbox" value="عصر" checked>
								<label class="form-check-label urdu">عصر</label>
							</div>
							<div class="form-check form-check-inline m-0">
								<input class="form-check-input" name="drug_dose[]" type="checkbox" value="مغرب"unchecked>
								<label class="form-check-label urdu">مغرب</label>
							</div>
							<div class="form-check form-check-inline m-0">
								<input class="form-check-input" name="drug_dose[]" type="checkbox" value="عشاء" checked>
								<label class="form-check-label urdu">عشاء</label>
							</div>
						</div>
						
						<div class="col-md-4 mb-3 text-right order-first">
							<h5 class="urdu">کیفیت:</h5>
							<input type="text" value="" name="cond" class="form-control bg-light urdu text-right">
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 mb-3 text-right order-last">
							<h5 class="urdu"> داوا کے دن :</h5>
							<input type="number" value="" name="next_visit" class="form-control bg-light text-right" style="font-size:10pt; padding:5px 5px;">
						</div>
						
						<div class="col-md-4 mb-3 text-right">
							<h5 class="urdu">رقم:</h5>
							<input type="text" value="" name="amount" class="form-control bg-light text-right">
						</div>
						 <div class="col-md-4 mb-3 text-right order-first">
							<h5 class="urdu">تصویر:</h5>
							<input type="file" name="visit_picture" class="form-control bg-light" style="font-size:10pt; padding:5px 5px;">
						</div>
					</div>
					<div class="row">	
						<div class="col-md-12">
							<input type="submit" value="محفوظ کریں" name="addvisit" class="urdu btn btn-sm btn-primary px-4">
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<div class="row profile align-items-center">
	<div class="col-lg-3 d-lg-none d-block">
		<div class="card card-body p-0 shadow border-0 mb-3 bg-trans">
			<div class="m-3">
				<?php echo'<div class="head m-auto shadow-dark text-center text-white bg-properties" style="background-image:url(images/patients/'; if(!empty($picture)){echo $picture;}else{echo 'placeholder.png';}echo')"> </div>';?>
				
			</div>
			<div class="shadow-dark py-2 px-3 mb-3">
				<h5 class="font-dark font-weight-bold mb-0 text-center"><span class="urdu"><?php echo ucfirst($data_array_patient['data']['0']['name']);?></span></h5>
			</div>
		</div>
	</div>
	<div class="col-lg-9">
		<div class="card card-body shadow border-0 mb-3 bg-trans p-3 text-right">
			<table class="w-100">
				<tr class="">
					<td width="50%" class=" p-2 border-bottom bg-gray urdu" valign="top">
						<h5 class="mb-0"><?php echo $patient_id;?></h5>
					</td>
					
					<td width="50%"class="p-2 border-bottom bg-gray urdu" valign="top">
						<h5 class="m-0 urdu">مریض کی شناخت:</h5>
					</td>
				</tr>				
				<tr class="">
					<td width="50%" class=" p-2 border-bottom bg-gray urdu" valign="top">
						<h6 class="mb-0"><?php echo $date_p;?></h6>
					</td>
					
					<td width="50%"class="p-2 border-bottom bg-gray urdu" valign="top">
						<h5 class="m-0 urdu">رجسٹریشن کی تاریخ:</h5>
					</td>
				</tr>				
				<tr class="">
					<td width="50%" class=" p-2 border-bottom bg-gray urdu" valign="top">
						
						<h5 class="mb-0"><?php echo $dece;?></h5>
					</td>
					
					<td width="50%"class="p-2 border-bottom bg-gray urdu" valign="top">
						<h5 class="m-0 urdu">بیماری:</h5>
					</td>
				</tr>
				<tr class="">
					<td class=" p-2 small border-bottom urdu">
						<h5 class="mb-0"><?php echo htmlspecialchars($age_display !== '' ? $age_display : '—', ENT_QUOTES, 'UTF-8'); ?></h5>
					</td>
					
					<td class=" p-2 small border-bottom urdu">
						<h5 class="m-0 urdu">عمر:</h5>
					</td>
				</tr>	
				<tr class="">
					<td class=" p-2 small border-bottom urdu">
						<h5 class="mb-0"><?php echo $data_array_patient['data']['0']['cell'];?></h5>
					</td>
					
					<td class=" p-2 small border-bottom urdu">
						<h5 class="m-0 urdu">فون نمبر:</h5>
					</td>
				</tr>	
				<tr class="">
					<td class=" p-2 small border-bottom urdu">
						<h5 class="mb-0"><?php echo $address;?></h5>
					</td>
					
					<td class=" p-2 small border-bottom urdu">
						<h5 class="m-0 urdu">پتہ:</h5>
					</td>
				</tr>								
			</table>
		</div>
	</div>
	<div class="col-lg-3 d-lg-block d-none">
		<div class="card card-body p-0 shadow border-0 mb-3 bg-trans">
			<div class="m-3">
				<?php echo'<div class="head m-auto shadow-dark text-center text-white bg-properties" style="background-image:url(images/patients/'; if(!empty($picture)){echo $picture;}else{echo 'placeholder.png';}echo')"> </div>';?>
				
			</div>
			<div class="shadow-dark py-2 px-3 mb-3">
				<h5 class="font-dark font-weight-bold mb-0 text-center"><span class="urdu"><?php echo ucfirst($name);?></span></h5>
			</div>
		</div>
	</div>
</div>
	<?php
	$data_array = selectQuery("SELECT * FROM history where pat_id = '$get_patient_id' order by id desc",[
								'dataPerPage'		=>	'100',
								//'searchVariable'	=>	'text='.$searchText.'&',
								'getVariable'		=>	'page',
								'PageUrl'			=>	'patient_detail.php?paitient_id='.$get_patient_id.'&',
							]);
		
		if($data_array && isset($data_array['status']) && $data_array['status'] == true && !empty($data_array['data'])){
			echo'<div class="patient row">
				<div class="col-md-12 mb-3">
					<div class="mt-3">
						<div class="card border-0 shadow bg-trans">
							
							<div class="card-body p-2">
								<table class="w-100 table-responsive-collapse" dir="rtl">
									<tr class="main-heading">
										<td width="1%" class="p-2 bg-gray text-center border-bottom" valign="top">
											<p class="font-weight-bold m-0">Image</p>
										</td>
										<td width="15%" class="p-2 border-bottom bg-gray text-center" valign="top">
                                            <p class="m-0 font-weight-bold">Description</p>
                                        </td>
										<td width="20%" class="td-removeable p-2 bg-gray text-center border-bottom" valign="top">
											<p class="font-weight-bold m-0">Medicine</p>
										</td>
                                        <td width="20%" class="td-removeable p-2 border-bottom bg-gray text-center d-md-table-cell d-none" valign="top">
                                            <p class="m-0 font-weight-bold">Drug Dose</p>
                                        </td>
                                        <td width="15%" class="td-removeable p-2 border-bottom bg-gray text-center" valign="top">
											<p class="m-0 font-weight-bold">Amount</p>
										</td>
                                        <td width="30%" class="td-removeable p-2 border-bottom bg-gray text-center" valign="top">
                                            <p class="m-0 font-weight-bold">Next visit</p>
                                        </td>
										
                                        <td width="1%" class="p-2 border-bottom bg-gray text-center" valign="top">
                                            <p class="m-0 font-weight-bold">Action</p>
                                        </td>
									</tr>';
									
									foreach($data_array['data'] as $sr => $data){
									 	$visitId		=	isset($data['id']) ? $data['id'] : '';
										$cond			= 	isset($data['cond']) ? $data['cond'] : '';
										$medicine		= 	isset($data['medicine']) ? $data['medicine'] : '';    
										$drug_dose		= 	isset($data['drug_dose']) ? $data['drug_dose'] : '';
										
										$amount			= 	isset($data['amount']) ? $data['amount'] : '';
										$next_visit		= 	isset($data['next_visit']) ? $data['next_visit'] : '';
										
									$visit_picture		= 	isset($data['visit_picture']) ? $data['visit_picture'] : '';
									// Calculate days from today to next_visit for edit modal
									$next_visit_days = '';
									if (!empty($next_visit) && $next_visit != '0000-00-00') {
										$today = date('Y-m-d');
										$nv_ts = strtotime($next_visit);
										if ($nv_ts) {
											$next_visit_date = date('Y-m-d', $nv_ts);
											if ($next_visit_date > $today) {
												$days_diff = (strtotime($next_visit_date) - strtotime($today)) / (60 * 60 * 24);
												$next_visit_days = round($days_diff);
											}
										}
									}
									// More robust next visit date formatting
									$nv_ts = strtotime($next_visit);
									$next_visit = $nv_ts ? date("d-M-y", $nv_ts) : $next_visit;
									// if ($next_visit == '30-11--0001'){
									// 	$next_visit = '';
									// }
									$drug_dose_array = explode(',', $drug_dose);
									// Prepare drug dose as JSON for data attribute
									$drug_dose_json = htmlspecialchars(json_encode($drug_dose_array), ENT_QUOTES, 'UTF-8');
										echo'
										<tr class="table-hover tr-row">
											<td class="td-link p-2 small border-bottom">
												<div class="content "> 
													<a href="images/visit/'.$visit_picture.'" class="view-visit-image"
														data-visit-image="'; if(!empty($visit_picture)){echo htmlspecialchars($visit_picture, ENT_QUOTES);}else{echo 'placeholder.png';}echo'" 
														data-toggle="modal" 
														data-target="#view-visit-image-modal">
													
													<div class="content-overlay"></div> 
													<div class="image bg-properties" style="background-image:url(images/visit/'; if(!empty($visit_picture)){echo $visit_picture;}else{echo 'placeholder.png';}echo')" </div>
														<div class="content-details fadeIn-bottom">
															<div class="content-text icon"><i class="fa fa-search"></i></div>
														</div>
													</a> 
												</div>
												 
											</td>
											<td class="p-2 small border-bottom text-center align-middle urdu">
												 '.$cond.'
											</td>
											<td class="td-removeable  p-2 small border-bottom text-center align-middle urdu">
												 '.$medicine.'
											</td>
                                            <td class="td-removeable p-2 small border-bottom text-center align-middle urdu">
												'.$drug_dose.'
											</td>
                                            <td class="td-removeable p-2 small border-bottom text-center align-middle">
												<h6 class="mb-0">'.$amount.'</h6>
											</td>
                                            <td class="td-removeable p-2  border-bottom text-center align-middle ">
												<h6 class="mb-0">'.$next_visit.'</h6>
											</td>
											
											<td class="border-bottom py-2 text-center" valign="middle">
												<div class="d-flex align-items-center justify-content-center" style="gap: 8px;">
													<button class="btn btn-sm btn-success print-visit-btn" data-visit-id="'.$visitId.'" onclick="printVisit('.$get_patient_id.','.$visitId.'); return false;" title="Print Visit" style="width: 22px; height: 22px; padding: 0; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
														<i class="fa fa-print" style="font-size: 9px;"></i>
													</button>
													<div class="btn-group dropi">
														<button class="btn pl-0  bg-transparent border-none rounded" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 22px; height: 22px; padding: 0; display: flex; align-items: center; justify-content: center;"></button>
														<div class="dropdown-menu border-0 bg-transparent rounded-0">
	                                                    <a href="#0" class="btn shadow text-left w-100 rounded bg-white border-top border-left border-right rounded-0 text-primary edit-visit-btn" 
	                                                    	data-visit-id="'.$visitId.'" 
	                                                    	data-visit-cond="'.htmlspecialchars($cond, ENT_QUOTES).'" 
	                                                    	data-visit-medicine="'.htmlspecialchars($medicine, ENT_QUOTES).'" 
	                                                    	data-visit-drug-dose="'.$drug_dose_json.'" 
	                                                    	data-visit-amount="'.htmlspecialchars($amount, ENT_QUOTES).'" 
	                                                    	data-visit-next-visit="'.htmlspecialchars($next_visit_days, ENT_QUOTES).'" 
	                                                    	data-toggle="modal" 
	                                                    	data-target="#edit-visit-modal"><small class="urdu"><i class="fa fa-pencil pr-2"></i>ترمیم</small></a>
	                                                        <a href="#" onclick="return printVisit('.$get_patient_id.','.$visitId.');" class="btn shadow text-left w-100 bg-white border-top border-left border-right rounded-0 text-success"><small class="urdu"><i class="fa fa-print pr-2"></i>پرنٹ</small></a>
	                                                        <a href="#0" class="btn shadow text-left text-danger bg-light  border w-100 ml-0 rounded-0 delete-visit-btn" 
	                                                        	data-visit-id="'.$visitId.'" 
	                                                        	data-visit-cond="'.htmlspecialchars($cond, ENT_QUOTES).'" 
	                                                        	data-visit-picture="'.htmlspecialchars($visit_picture, ENT_QUOTES).'" 
	                                                        	data-toggle="modal" 
	                                                        	data-target="#delete-visit-modal"><small class="urdu"><i class="fa fa-trash pr-2"></i>حذف</small></a>
														</div>
													</div>
												</div>
											</td>
										</tr>
											';	
									}
								echo'	
								</table>
							
							</div>
						</div>
					</div>
				</div>
			</div>';	
		}else{
			echo '
				<div class="card card-body shadow border-0 bg-trans">
					<div class="alert alert-info mb-0 py-2">
						visits not found...
					</div>
				</div>
			';
		}
			
			
?>

<!-- Single View Visit Image Modal -->
<div class="modal fade bd-example-modal-lg" id="view-visit-image-modal" tabindex="-1" role="dialog" aria-labelledby="viewImageModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg image-Modal position-relative" style="max-width:fit-content !important;">
		<div class="modal-content align-items-center w-auto d-flex bg-transparent border-0">
			<div class="modal-header d-md-none d-block">
				<button type="button" class="close position-absolute py-1 px-2 bg-danger text-white" style="right:20px; top:53px;" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<img id="visit-image-display" src="" style="width: auto; height: auto; max-width: 100%; max-height: 580px;">
		</div>
	</div>
</div>

<!-- Single Edit Visit Modal -->
<div class="modal fade bd-example-modal-lg" id="edit-visit-modal" tabindex="-1" role="dialog" aria-labelledby="editVisitModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<form method="post" action="" enctype="multipart/form-data">
			<div class="modal-content">
				<div class="modal-header urdu">
					<h5 class="modal-title" id="editVisitModalLabel"></h5>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-4 mb-3 text-right order-last">
							<h5 class="urdu">دوائی:</h5>
							<input type="text" name="medicine" class="form-control bg-light urdu text-right" required>
						</div>
						<div class="col-md-4 mb-3 text-right">
							<h5 class="urdu">ایک دن میں خوراک:</h5>
							<div class="form-check form-check-inline m-0">
								<input class="form-check-input" name="drug_dose[]" type="checkbox" value="صبح" id="drug-dose-subah">
								<label class="form-check-label urdu" for="drug-dose-subah">صبح</label>
							</div>
							<div class="form-check form-check-inline m-0">
								<input class="form-check-input" name="drug_dose[]" type="checkbox" value="ظہر" id="drug-dose-zohar">
								<label class="form-check-label urdu" for="drug-dose-zohar">ظہر</label>
							</div>
							<div class="form-check form-check-inline m-0">
								<input class="form-check-input" name="drug_dose[]" type="checkbox" value="عصر" id="drug-dose-asr">
								<label class="form-check-label urdu" for="drug-dose-asr">عصر</label>
							</div>
							<div class="form-check form-check-inline m-0">
								<input class="form-check-input" name="drug_dose[]" type="checkbox" value="مغرب" id="drug-dose-maghrib">
								<label class="form-check-label urdu" for="drug-dose-maghrib">مغرب</label>
							</div>
							<div class="form-check form-check-inline m-0">
								<input class="form-check-input" name="drug_dose[]" type="checkbox" value="عشاء" id="drug-dose-ishaa">
								<label class="form-check-label urdu" for="drug-dose-ishaa">عشاء</label>
							</div>
						</div>
						<div class="col-md-4 mb-3 text-right order-first">
							<h5 class="urdu">کیفیت:</h5>
							<input type="text" name="cond" class="form-control bg-light urdu text-right">
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 mb-3 text-right order-last">
							<h5 class="urdu">داوا کے دن:</h5>
							<input type="number" name="next_visit" class="form-control bg-light text-right" style="font-size:10pt; padding:5px 5px;">
							<input type="hidden" name="visitId" id="edit-visit-id" value="">
						</div>
						<div class="col-md-4 mb-3 text-right">
							<h5 class="urdu">رقم:</h5>
							<input type="text" name="amount" class="form-control text-right bg-light">
						</div>
						<div class="col-md-4 mb-3 text-right order-first">
							<h5 class="urdu">تصویر:</h5>
							<input type="file" name="visit_picture" class="form-control bg-light" style="font-size:10pt; padding:5px 5px;">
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

<!-- Single Delete Visit Modal -->
<div class="modal fade bd-example-modal-md" id="delete-visit-modal" tabindex="-1" role="dialog" aria-labelledby="deleteVisitModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-md" role="document">
		<form method="post" action="" enctype="multipart/form-data">
			<div class="modal-content">
				<div class="modal-header urdu">
					<h5 class="modal-title" id="deleteVisitModalLabel"></h5>
				</div>
				<div class="modal-body row">
					<div class="col-md-12 mb-3">
						Do you want to delete this visit?
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">No</button>
					<div id="delete-visit-form-fields"></div>
					<input type="submit" name="deleted" value="Yes" class="btn btn-sm btn-primary">
				</div>
			</div>
		</form>
	</div>
</div>

<script>
$(document).ready(function() {
	// Handle view visit image click
	$(document).on('click', '.view-visit-image', function() {
		var imageSrc = $(this).data('visit-image');
		var imagePath = imageSrc ? 'images/visit/' + imageSrc : 'images/visit/placeholder.png';
		$('#visit-image-display').attr('src', imagePath);
	});
	
	// Handle edit visit button click
	$(document).on('click', '.edit-visit-btn', function() {
		var visitId = $(this).data('visit-id');
		var visitCond = $(this).data('visit-cond');
		var visitMedicine = $(this).data('visit-medicine');
		var visitDrugDose = $(this).data('visit-drug-dose');
		var visitAmount = $(this).data('visit-amount');
		var visitNextVisit = $(this).data('visit-next-visit');
		
		// Populate modal
		$('#editVisitModalLabel').text(visitCond + ':');
		$('#edit-visit-modal input[name="medicine"]').val(visitMedicine);
		$('#edit-visit-modal input[name="cond"]').val(visitCond);
		$('#edit-visit-modal input[name="amount"]').val(visitAmount);
		$('#edit-visit-modal input[name="next_visit"]').val(visitNextVisit);
		$('#edit-visit-id').val(visitId);
		
		// Reset checkboxes
		$('#edit-visit-modal input[name="drug_dose[]"]').prop('checked', false);
		
		// Set drug dose checkboxes
		if (visitDrugDose) {
			try {
				var drugDoseArray = typeof visitDrugDose === 'string' ? JSON.parse(visitDrugDose) : visitDrugDose;
				if (Array.isArray(drugDoseArray)) {
					drugDoseArray.forEach(function(dose) {
						dose = dose.trim();
						if (dose === 'صبح') $('#drug-dose-subah').prop('checked', true);
						if (dose === 'ظہر') $('#drug-dose-zohar').prop('checked', true);
						if (dose === 'عصر') $('#drug-dose-asr').prop('checked', true);
						if (dose === 'مغرب') $('#drug-dose-maghrib').prop('checked', true);
						if (dose === 'عشاء') $('#drug-dose-ishaa').prop('checked', true);
					});
				}
			} catch(e) {
				console.error('Error parsing drug dose:', e);
			}
		}
	});
	
	// Handle delete visit button click
	$(document).on('click', '.delete-visit-btn', function() {
		var visitId = $(this).data('visit-id');
		var visitCond = $(this).data('visit-cond');
		var visitPicture = $(this).data('visit-picture');
		
		// Populate modal
		$('#deleteVisitModalLabel').text(visitCond + ':');
		
		// Build form fields
		var formFields = '<input type="hidden" name="table[]" value="history">' +
			'<input type="hidden" name="column[]" value="id">' +
			'<input type="hidden" name="value[]" value="' + visitId + '">' +
			'<input type="hidden" name="file[]" value="images/visit/' + visitPicture + '">';
		
		$('#delete-visit-form-fields').html(formFields);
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
		

<?php
	include 'include/footer.php';
?>

<script>
function printVisit(patientId, visitId){
    var patientName = '';
    var meta = document.getElementById('patient-print-meta');
    if (meta) patientName = meta.getAttribute('data-patient-name') || '';
    if (typeof PrintTracker !== 'undefined') {
        PrintTracker.printReceipt(patientId, visitId, patientName);
    }
    return false;
}

// 'x' key to trigger print dialog for first visit in table
$(document).on('keydown', function(e) {
    // Only trigger on patient_detail.php page
    if (window.location.pathname.includes('patient_detail.php')) {
        // Check if 'x' key (keyCode 88) is pressed and no input/textarea is focused
        if (e.keyCode === 88 && !$(e.target).is('input, textarea, select, [contenteditable="true"]')) {
            e.preventDefault();
            // Find the first print button in the visits table and trigger it
            var $firstPrintBtn = $('.print-visit-btn').first();
            if ($firstPrintBtn.length > 0) {
                $firstPrintBtn.click();
            }
        }
        // Check if 'W' key (keyCode 87) is pressed and no input/textarea is focused
        if (e.keyCode === 87 && !$(e.target).is('input, textarea, select, [contenteditable="true"]')) {
            e.preventDefault();
            // Click the 'وزٹ شامل کریں' button to open the collapse
            $('#test').click();
        }
    }
});
</script>