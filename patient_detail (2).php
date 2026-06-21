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
//getting data of patients
$data_array_patient = selectQuery("SELECT * FROM info where id = '$get_patient_id'");
if($data_array_patient['status'] == true){
	foreach($data_array_patient['data'] as $sr => $data){
		$patient_id 	= 	$data['id'];
		$name			= 	$data['name'];
		$dece			= 	$data['dece'];
		$cond			= 	$data['cond'];
		$medicine		= 	$data['medicine'];    
		$drug_dose		= 	$data['drug_dose'];
		$age			= 	$data['age'];
		$amount			= 	$data['amount'];
		$cell			= 	$data['cell'];
		$address		= 	$data['address'];
		$picture		= 	$data['picture'];
		
		$short_name 	=  short_name($name);
		
		$next_visit_p	= 	$data['next_visit'];

		$date_p			= 	$data['date'];
		
		$next_visit_p	= date("d-m-Y", strtotime($next_visit_p));
		$date_p			= date("d-m-Y", strtotime($date_p));
	
	}
}
	
//inserting data of visit
	if(isset($_POST['addvisit'])){
        
        $cond		= cleanStr($_POST['cond']);
        $medicine	= cleanStr($_POST['medicine']);    
		$drug_dose	= $_POST['drug_dose'];
        $amount		= cleanStr($_POST['amount']);
        $next_visit	= cleanStr($_POST['next_visit']);

		$next_visit_date = $next_visit; // Number of days to add


		// Adding  days to the current date
		$next_visit_date_added = date("y-m-d", strtotime("+$next_visit_date days"));

        
        if(empty($medicine))
            $error[] = "Please type medicine == info-circle == danger";
       
			
		foreach ($drug_dose as $drug_value){
		  $drug_dose_value .= "$drug_value,";
			
		}
		if(empty($error)){
			$insert = insert_and_update_data('insert', 'history', 
			array('cond'		=> $cond, 
				'medicine'		=> $medicine, 
				'drug_dose'		=> $drug_dose_value, 
				'amount'		=> $amount, 
				'next_visit'	=> $next_visit_date_added,  
				'pat_id'		=> $get_patient_id),'', 'visit_picture', 'images/visit/', 'jpg,jpeg,png', '1000');
			if($insert == true){;
				$error[] = "Visit data successfully added"; 
				location('patients.php'); 
			}else{
				$error[] = "Something Went Wrong == exclamation-triangle  == danger";
			}
					
				
		}  
		
            
        // $show = 'show';
        
    }
//update data of patient
    if(isset($_POST['savechanges'])){
		$cond		= cleanStr($_POST['cond']);
        $medicine	= cleanStr($_POST['medicine']);    
		$drug_dose	= $_POST['drug_dose'];
        $amount		= cleanStr($_POST['amount']);
        $next_visit	= cleanStr($_POST['next_visit']);
		$visitId	= cleanStr($_POST['visitId']);
		
		$date_array = array();
		if(!empty($next_visit)){
		 	$date_array = array('next_visit'	=> $next_visit);
		}
		foreach ($drug_dose as $drug_value){
		  $drug_dose_value .= "$drug_value,";
			
		}

            $update = insert_and_update_data('update', 'history', 
            array('cond'		=> $cond, 
				'medicine'		=> $medicine, 
				'drug_dose'		=> $drug_dose_value, 
				'amount'		=> $amount,   
				'pat_id'		=> $get_patient_id)+ $date_array,"id ='$visitId'", 'visit_picture', 'images/visit/', 'jpg,jpeg,png', '1000');
            if($update == true){
                $error[] = "Save Changes Successfully";   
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
<div class="row align-items-center pt-3">
	<div class="col-6 mb-3">
		<h5 class="text-white">Patient Profile</h5>
	</div>
	<div class="col-6 text-right">
		<button class="btn btn-primary px-2 mb-3" data-toggle="collapse" data-target="#collapsetwo" aria-expanded="true" aria-controls="collapsetwo" id="test">
			<small >Add visit</small>
		</button>
	</div>
	<div class="col-md-12">
		<div id="collapsetwo" class="collapse <?php echo $show ?>" aria-labelledby="headingtwo" data-parent="#accordion2">
			<div class="card card-body border-0 shadow mb-3 bg-trans">
				<form method="post" action="" class="" enctype="multipart/form-data">
					<div class="row">
						<div class="col-md-4 mb-3 text-right order-last">
							<h5 class="urdu">دوائی:</h5>
							<input type="text" value="" name="medicine" class="form-control bg-light urdu text-right">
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
							<input type="submit" value="Add Visit" name="addvisit" class="btn btn-sm btn-primary px-4">
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<div class="row profile align-items-center ">
	<div class="col-lg-3 h-100  ">
		<div class="card card-body p-0 m-lg-0 mb-3 shadow bg-trans h-100 ">
			<div class="m-3">
				<?php echo'<div class="head m-auto shadow-dark text-center text-white bg-properties" style="background-image:url(images/patients/'; if(!empty($picture)){echo $picture;}else{echo 'placeholder.png';}echo')"> </div>';?>
				
			</div>
			<div class="shadow-dark py-2 px-3">
				<h5 class="font-dark font-weight-bold mb-0 text-center"><span class="urdu"><?php echo ucfirst($data_array_patient['data']['0']['name']);?></span></h5>
			</div>
			<div class="text-center">
				<h6 class="my-3 urdu"><?php echo $data_array_patient['data']['0']['address'];?></h6>
			</div>				
		</div>
	</div>
	<div class="col-lg-9 ">
		<div class="card card-body shadow  bg-trans text-right h-100 " style="padding:34px 20px;">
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
						<h5 class="mb-0"><?php echo $data_array_patient['data']['0']['age'];?></h5>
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
			</table>
		</div>
	</div>
</div>
<?php

	$data_array = selectQuery("
		SELECT 
			id,
			cond,
			medicine,
			drug_dose,
			amount,
			next_visit,
			picture AS visit_picture
		FROM info
		WHERE id = '$get_patient_id' AND medicine != ''

		UNION ALL

		SELECT 
			id,
			cond,
			medicine,
			drug_dose,
			amount,
			next_visit,
			visit_picture AS picture
		FROM history
		WHERE pat_id = '$get_patient_id'

		ORDER BY next_visit DESC
	", [
		'dataPerPage' => '100',
		'getVariable' => 'page',
		'PageUrl'     => 'patient_detail.php?paitient_id='.$get_patient_id.'&',
	]);

		if($data_array['status'] == true){
			echo'<div class="patient row">
				<div class="col-md-12 mb-3">
					<div class="mt-3">
						<div class="card border-0 shadow bg-trans">
							
							<div class="card-body p-2">
								<table class="w-100 table-responsive-collapse">
									<tr class="main-heading">
										<td width="1%" class="p-2 bg-gray text-center border-bottom" valign="top">
											<p class="font-weight-bold m-0">Image</p>
										</td>
										<td width="15%" class=" p-2 border-bottom bg-gray text-md-center text-left" valign="top">
                                            <p class="m-0 font-weight-bold">Description</p>
                                        </td>
										<td width="20%" class="td-removeable p-2 bg-gray text-center border-bottom" valign="top">
											<p class="font-weight-bold m-0">Medicine</p>
										</td>
                                        <td width="20%" class="td-removeable p-2 border-bottom bg-gray text-center d-md-table-cell d-none" valign="top">
                                            <p class="m-0 font-weight-bold">Drug Dose</p>
                                        </td>
                                        <td width="15%" class="td-removeable p-2 border-bottom bg-gray text-center " valign="top">
											<p class="m-0 font-weight-bold">Ammount</p>
										</td>
                                        <td width="30%" class="td-removeable p-2 border-bottom bg-gray text-center " valign="top">
                                            <p class="m-0 font-weight-bold">Next visit</p>
                                        </td>
										
                                        <td width="1%"class="p-2 border-bottom bg-gray text-center " valign="top">
                                            <p class="m-0 font-weight-bold">Action</p>
                                        </td>
									</tr>';
									
									foreach($data_array['data'] as $sr => $data){
									 	$visitId		=	$data['id'];
										$cond			= 	$data['cond'];
										$medicine		= 	$data['medicine'];    
										$drug_dose		= 	$data['drug_dose'];
										$amount			= 	$data['amount'];
										$next_visit		= 	$data['next_visit'];
										$visit_picture		= 	$data['visit_picture'];
										
										$next_visit_popup	= date("Y-m-d", strtotime($next_visit));

										$next_visit	= date("d-M-y", strtotime($next_visit));
										if ($next_visit == '30-11--0001'){
											$next_visit = '';
										}

										

										$drug_dose_array = explode(',', $drug_dose);
										echo'
										<tr class="table-hover tr-row">
											<td class="td-link p-2 small border-bottom">
												<div class="content "> 
													<a href="'.$url_domain.'/images/visit/'.$visit_picture.'" data-toggle="modal" data-target="#image-Modal'.$visitId.'">
													
													<div class="content-overlay"></div> 
													<div class="image bg-properties" style="background-image:url(images/visit/'; if(!empty($visit_picture)){echo $visit_picture;}else{echo 'placeholder.png';}echo')" </div>
														<div class="content-details fadeIn-bottom">
															<div class="content-text icon"><i class="fa fa-search"></i></div>
														</div>
													</a> 
												</div>
													
												<div class="modal fade bd-example-modal-lg" id="image-Modal'.$visitId.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
													<div class="modal-dialog  modal-lg image-Modal position-relative" style="max-width:fit-content !important;">
														<div class="modal-content align-items-center w-auto d-flex bg-transparent  border-0">
															 <div class="modal-header d-md-none d-block">
																<button type="button" class="close position-absolute py-1 px-2 bg-danger text-white" style=";right:20px; top:53px;" data-dismiss="modal" aria-label="Close">
																  <span class="" aria-hidden="true">&times;</span>
																</button>
															  </div>
															<img src="images/visit/'; if(!empty($visit_picture)){echo $visit_picture;}else{echo 'placeholder.png';}echo'" style="width: auto; height: auto; max-width: 100%; max-height: 580px;">	
														</div>	
													</div>
												</div>
												 
											</td>
											<td class=" p-2 small border-bottom  text-md-center text-leftalign-middle urdu ">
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
												<div class="btn-group dropi">
													<button class="btn pl-0  bg-transparent border-none rounded" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button>
													<div class="dropdown-menu border-0 bg-transparent rounded-0">
														<a href="#0" class="btn shadow text-left w-100 rounded bg-white border-top border-left border-right rounded-0 text-primary" data-toggle="modal" data-target="#blog_cat-Modal'.$visitId.'"><small><i class="fa fa-pencil pr-2"></i>Edit</small></a>
														<a href="#0" class="btn shadow text-left text-danger bg-light  border w-100 ml-0 rounded-0" data-toggle="modal" data-target="#trash-Modal'.$visitId.'"><small><i class="fa fa-trash pr-2"></i>Trash</small></a>
													</div>
												</div>
												<div class="modal fade bd-example-modal-md" id="trash-Modal'.$visitId.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
													<div class="modal-dialog  modal-md" role="document">
														<form method="post" action="" enctype="multipart/form-data">
															<div class="modal-content">
																<div class="modal-header urdu">
																	<h5 class="modal-title" id="exampleModalLabel">'.$cond.':</h5>
																</div>
																<div class="modal-body row">
																	<div class="col-md-12 mb-3">
																		Do you want to delete this visit?
																	</div>
																</div>
																<div class="modal-footer">
																	<button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">No</button>
																	<form method="POST" action="" class="d-inline-block ">	
																		<input type="hidden" name="table[]" value="history">
																		<input type="hidden" name="column[]" value="id">
																		<input type="hidden" name="value[]" value="'.$visitId.'">
																		<input type="hidden" name="file[]" value="images/visit/'.$visit_picture.'">
																		
																		<input type="submit" name="deleted" value="Yes" class="btn btn-sm btn-primary">
																	</form>  
																</div>
															</div>
														</form>
													</div>
												</div>

											
												<div class="modal fade bd-example-modal-lg" id="blog_cat-Modal'.$visitId.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
													<div class="modal-dialog  modal-lg" role="document">
														<form method="post" action="" enctype="multipart/form-data">
															<div class="modal-content">
																<div class="modal-header urdu">
																	<h5 class="modal-title" id="exampleModalLabel">'.$cond.':</h5>
																</div>
																<div class="modal-body">
																	<div class="row">
																		<div class="col-md-4 mb-3 text-right order-last">
																			<h5 class="urdu">دوائی:</h5>
																			<input type="text" value="'.$medicine.'" name="medicine" class="form-control bg-light urdu text-right">
																		</div>
																		<div class="col-md-4 mb-3 text-right">
																			<h5 class="urdu">ایک دن میں خوراک:</h5>
																			<div class="form-check form-check-inline m-0">
																				<input class="form-check-input" name="drug_dose[]" type="checkbox" value="صبح" '; if (in_array("صبح", $drug_dose_array)) echo'checked'; echo'>
																				<label class="form-check-label urdu ">صبح</label>
																			</div>
																			<div class="form-check form-check-inline m-0">
																				<input class="form-check-input" name="drug_dose[]" type="checkbox" value="ظہر" '; if (in_array("ظہر", $drug_dose_array)) echo'checked'; echo'>
																				<label class="form-check-label urdu">ظہر</label>
																			</div>
																			<div class="form-check form-check-inline m-0">
																				<input class="form-check-input" name="drug_dose[]" type="checkbox" value="عصر" '; if (in_array("عصر", $drug_dose_array)) echo'checked'; echo'>
																				<label class="form-check-label urdu">عصر</label>
																			</div>
																			<div class="form-check form-check-inline m-0">
																				<input class="form-check-input" name="drug_dose[]" type="checkbox" value="مغرب" '; if (in_array("مغرب", $drug_dose_array)) echo'checked'; echo'>
																				<label class="form-check-label urdu">مغرب</label>
																			</div>
																			<div class="form-check form-check-inline m-0">
																				<input class="form-check-input" name="drug_dose[]" type="checkbox" value="عشاء" '; if (in_array("عشاء", $drug_dose_array)) echo'checked'; echo'>
																				<label class="form-check-label urdu">عشاء</label>
																			</div>
																		</div>
																		
																		<div class="col-md-4 mb-3 text-right order-first">
																			<h5 class="urdu">کیفیت:</h5>
																			<input type="text" value="'.$cond.'" name="cond" class="form-control bg-light urdu text-right">
																		</div>
																	</div>
																	<div class="row">
																		<div class="col-md-4 mb-3 text-right order-last">
																			<h5 class="urdu">داوا کے دن:</h5>
																			<input type="date" value="'.$next_visit_popup.'" name="next_visit" class="form-control bg-light text-right" style="font-size:10pt; padding:5px 5px;">																			
																			<input type="hidden" name="visitId" value="'.$visitId.'" class="form-control bg-light">
																		</div>
																		
																		<div class="col-md-4 mb-3 text-right">
																			<h5 class="urdu">رقم:</h5>
																			<input type="text" value="'.$amount.'" name="amount" class="form-control text-right bg-light">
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