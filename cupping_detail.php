<?php 
	require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';
	
	
	
	$get_paitient_cup_id = $_GET['cupping_id'];
	

//getting data of patients
$data_array_patient = selectQuery("SELECT * FROM cupping where id = '$get_paitient_cup_id'");
if($data_array_patient['status'] == true){
	foreach($data_array_patient['data'] as $sr => $data){
		$cuppingId		=	$data['id'];
		$name			= 	$data['name'];
		$cell			= 	$data['cell'];
		$reason			= 	$data['reason'];
		$address		= 	$data['address'];
		$picture		= 	$data['picture'];
		
		$next_visit_p	= 	$data['next_visit'];
		$date_p			= 	$data['date'];
		
		$next_visit_p	= date("d-m-Y", strtotime($next_visit_p));
		$date_p			= date("d-m-Y", strtotime($date_p));
	
	}
}
	
//inserting data of visit
	if(isset($_POST['addcupvisit'])){
        
        $total_cup	= cleanStr($_POST['total_cup']);
        $amount		= cleanStr($_POST['amount']);
        $next_visit	= cleanStr($_POST['next_visit']);
        $moon_day	= cleanStr($_POST['moon_day']);
		$cuppingId	= cleanStr($_POST['cuppingId']);
		$time		= cleanStr($_POST['time']);

		// Check BEFORE inserting: does this cupping patient already have a visit?
		$check_query = mysqli_query($GLOBALS['connection_database'], "SELECT COUNT(*) as total FROM cupping_visit WHERE cupping_id = '$get_paitient_cup_id'");
		$check_result = mysqli_fetch_assoc($check_query);
		$has_existing_visits = ($check_result && (int)$check_result['total'] > 0);

		{
			$insert = insert_and_update_data('insert', 'cupping_visit', 
			array('total_cup'		=> $total_cup, 
				'amount'			=> $amount, 
				'next_visit'		=> $next_visit,  
				'moon_day'			=> $moon_day,  
				'time'				=> $time,  
				'cupping_id'		=> $get_paitient_cup_id),'', 'visit_picture', 'images/cupping-visit/', 'jpg,jpeg,png', '1000');
			if($insert == true){
				$error[] = "Visit data successfully added";
				// First visit: no print prompt (current behaviour). 2nd+ visits: enable print like patients.php
				if($has_existing_visits){
					$print_params = "print_pending=1&patient_name=" . urlencode($name);
					location("cupping_detail.php?cupping_id=$get_paitient_cup_id&$print_params");
				} else {
					location("cupping_detail.php?cupping_id=$get_paitient_cup_id");
				}
			}else{
				$error[] = "Something Went Wrong == exclamation-triangle  == danger";
			}
					
				
		}  
		
			
        $show = "show";
        
    }
//update data of patient
    if(isset($_POST['savechanges'])){
		$total_cup	= cleanStr($_POST['total_cup']);
        $amount		= cleanStr($_POST['amount']);
		$next_visit	= cleanStr($_POST['next_visit']);
        $moon_day	= cleanStr($_POST['moon_day']);
		$cuppingId	= cleanStr($_POST['cuppingId']);
		$time		= cleanStr($_POST['time']);
		
		$date_array = array();
		if(!empty($next_visit)){
		 	$date_array = array('next_visit'	=> $next_visit);
		}
		
            $update = insert_and_update_data('update', 'cupping_visit', 
            array('total_cup'		=> $total_cup, 
				'amount'			=> $amount, 
				'moon_day'			=> $moon_day,  
				'time'				=> $time,  
				'time'				=> $time,  
				'cupping_id'		=> $get_paitient_cup_id)+ $date_array,"id ='$cuppingId'", 'visit_picture', 'images/cupping-visit/', 'jpg,jpeg,png', '1000');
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
	//Cupping task is done
	if(isset($_POST['done'])){
		
		$cupping_id 	= cleanStr($_POST['cupping_id']);
		
		$update = insert_and_update_data('update', 'cupping_visit', 
		array('thumbnail'		=> '1'),"id ='$cupping_id'" );
		if($update == true){
			$error[] = "Cupping is done";   
		}else{
			$error[] = "Something Went Wrong == exclamation-triangle  == danger";
		}
		
		
	}
	
	//Cupping task is done
	if(isset($_POST['undo'])){
		$cupping_id 	= cleanStr($_POST['cupping_id']);
		
		$update = insert_and_update_data('update', 'cupping_visit', 
		array('thumbnail'		=> '0'),"id ='$cupping_id'" );
		if($update == true){
			$error[] = "Undo cupping";   
		}else{
			$error[] = "Something Went Wrong == exclamation-triangle  == danger";
		}
		
		
	}
			
		
?>
<div class="row align-items-center pt-3">
	<div class="col-6 mb-3">
		<h5 class="font-dark">Patient Profile</h5>
	</div>
	<div class="col-6 text-right">
		<button class="btn btn-primary px-2 mb-3" data-toggle="collapse" data-target="#collapsetwo" aria-expanded="true" aria-controls="collapsetwo">
			<small >Add visit</small>
		</button>
	</div>
	<div class="col-md-12">
		<div id="collapsetwo" class="collapse <?php if(!empty($show)){echo 'show';}?>" aria-labelledby="headingtwo" data-parent="#accordion2">
			<div class="card card-body border-0 shadow mb-3 bg-trans">
				<form method="post" action="" class="" enctype="multipart/form-data">
					<div class="row">
						<div class="col-md-4 mb-3 text-right order-last">
							<h5 class="urdu">وقت حجامہ:</h5>
							<input type="text" value="" name="time" class="form-control bg-light urdu text-right">
						</div>
						<div class="col-md-4 mb-3 text-right ">
							<h5 class="urdu">آمد:</h5>
							<input type="date" value="" name="next_visit" class="form-control bg-light" style="font-size:10pt; padding:5px 5px;">
						</div>
						 <div class="col-md-4 mb-3 text-right order-first">
							<h5 class="urdu">چاند کا دن:</h5>
							<input type="text" value="" name="moon_day" class="form-control bg-light text-right">
						</div>
					
					</div>
					<hr>
					<div class="row">
						<div class="col-md-3 mb-3 text-right order-last">
							<h5 class="urdu">تعداد کپ:</h5>
							<input type="text" value="" name="total_cup" class="form-control bg-light urdu text-right">
						</div>
						<div class="col-md-3 mb-3 text-right ">
							<h5 class="urdu">رقم:</h5>
							<input type="text" value="" name="amount" class="form-control bg-light text-right">
						</div>
						
						 <div class="col-md-6 mb-3 text-right order-first">
							<h5 class="urdu">تصویر:</h5>
							<input type="file" name="visit_picture" class="form-control bg-light" style="font-size:10pt; padding:5px 5px;">
						</div>
					</div>
					<div class="row">	
						<div class="col-md-12">
							<input type="submit" value="Add Visit" name="addcupvisit" class="btn btn-sm btn-primary px-4">
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<div class="row profile">
	<div class="col-lg-3">
		<div class="card card-body p-0 shadow border-0 bg-trans">
			<div class="m-2">
				<?php echo'<div class="head m-auto shadow-dark text-center text-white bg-properties" style="background-image:url(images/cupping/'; if(!empty($picture)){echo $picture;}else{echo 'placeholder.png';}echo')"> </div>';?>
				
			</div>
			<div class="shadow-dark py-2 px-3 mb-3">
				<h5 class="font-dark font-weight-bold mb-0 text-center"><span class="urdu"><?php echo ucfirst($data_array_patient['data']['0']['name']);?></span></h5>
			</div>
		</div>
	</div>
	<div class="col-lg-9">
		<div class="card card-body shadow border-0 mb-3 bg-trans p-3 text-right h-100">
			<table class="w-100">
				<tr class="">
					<td width="50%" class=" p-2 border-bottom bg-gray urdu" valign="top">
						<h5 class="m-0 urdu">مقصد حجامہ:</h5>
					</td>
					
					<td width="50%"class="p-2 border-bottom bg-gray urdu" valign="top">
						<h5 class="m-0 urdu">مریض کی شناخت:</h5>
					</td>
				</tr>
				<tr class="">
					<td class=" p-2 small border-bottom urdu">
						<h5 class="mb-0"><?php echo $reason;?></h5>
					</td>
					
					<td class=" p-2 small border-bottom ">
						<h6 class="mb-0 text-right"><?php echo $cuppingId;?></h6>
					</td>
				</tr>
				<tr class="">
					<td width="50%" class=" p-2 border-bottom bg-gray urdu" valign="top">
						<h5 class="m-0 urdu ">فون:</h5>
					</td>
					
					<td width="50%"class="p-2 border-bottom bg-gray urdu" valign="top">
						<h5 class="m-0 urdu">پتہ:</h5>
					</td>
				</tr>
				<tr class="">
					<td class=" p-2 small border-bottom">
						<h6 class="mb-0 text-right "><?php echo $cell;?></h6>
					</td>
					
					<td class=" p-2 small border-bottom ">
						<h5 class="mb-0 urdu"><?php echo $address;?></h5>
					</td>
				</tr>
			</table>
		</div>
	</div>
</div>
<span id="cupping-print-meta" class="d-none" data-cupping-id="<?php echo htmlspecialchars($get_paitient_cup_id, ENT_QUOTES, 'UTF-8'); ?>" data-patient-name="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"></span>
<?php
	$first_visit_id = null;
	$first_visit_q = mysqli_query($GLOBALS['connection_database'], "SELECT MIN(id) AS first_id FROM cupping_visit WHERE cupping_id = '$get_paitient_cup_id'");
	if ($first_visit_q && ($first_visit_row = mysqli_fetch_assoc($first_visit_q))) {
		$first_visit_id = $first_visit_row['first_id'] !== null ? (int)$first_visit_row['first_id'] : null;
	}

	$data_array = selectQuery("SELECT * FROM cupping_visit where cupping_id = '$get_paitient_cup_id' order by id desc",[
								'dataPerPage'		=>	'30',
								//'searchVariable'	=>	'text='.$searchText.'&',
								'getVariable'		=>	'page',
								'PageUrl'			=>	'cupping_detail.php?',
							]);
		
		if($data_array['status'] == true){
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
										<td width="15%" class=" p-2 border-bottom bg-gray text-md-center text-left" valign="top">
                                            <p class="m-0 font-weight-bold">Total cup</p>
                                        </td>
                                        <td width="15%" class="td-removeable p-2 border-bottom bg-gray text-center " valign="top">
											<p class="m-0 font-weight-bold">Ammount</p>
										</td>
										<td width="15%" class="td-removeable p-2 border-bottom bg-gray text-center " valign="top">
											<p class="m-0 font-weight-bold">Moon day</p>
										</td>
										<td width="15%" class="td-removeable p-2 border-bottom bg-gray text-center " valign="top">
											<p class="m-0 font-weight-bold">visit date</p>
										</td>
                                        <td width="30%" class="td-removeable p-2 border-bottom bg-gray text-center " valign="top">
                                            <p class="m-0 font-weight-bold">Next visit</p>
                                        </td> 
										<td width="30%" class="td-removeable p-2 border-bottom bg-gray text-center " valign="top">
                                            <p class="m-0 font-weight-bold">Time</p>
                                        </td>
                                        <td width="1%"class="p-2 border-bottom bg-gray text-center " valign="top">
                                            <p class="m-0 font-weight-bold">Action</p>
                                        </td>
									</tr>';
									
									foreach($data_array['data'] as $sr => $data){
									 	$cuppingId		=	$data['id'];
										$total_cup			= 	$data['total_cup'];
										
										$amount			= 	$data['amount'];
										$next_visit		= 	$data['next_visit'];
										$date			= 	$data['date'];
										$moon_day		= 	$data['moon_day'];
										$thumbnail		= 	$data['thumbnail'];
										$time			= 	$data['time'];
										
										$visit_picture		= 	$data['visit_picture'];
										
										$date		= date("d-m-Y", strtotime($date));
										$next_visit	= date("d-m-Y", strtotime($next_visit));
										if ($next_visit == '30-11--0001'){
											$next_visit = '';
										}
										if ($thumbnail == 1){
											$bg_color = 'bg-green-light';
										}else{
											$bg_color = '';
										}
										echo'
										<tr class="table-hover tr-row '.$bg_color.'">
											<td class="td-link p-2 small border-bottom">
												<div class="content "> 
													<a href="'.$url_domain.'/images/cupping-visit/'.$visit_picture.'" data-toggle="modal" data-target="#image-Modal'.$cuppingId.'">
													<div class="content-overlay"></div> 
													<div class="image bg-properties" style="background-image:url(images/cupping-visit/'; if(!empty($visit_picture)){echo $visit_picture;}else{echo 'placeholder.png';}echo')" </div>
														<div class="content-details fadeIn-bottom">
															<div class="content-text icon"><i class="fa fa-search"></i></div>
														</div>
													</a> 
												</div>
													
												<div class="modal fade bd-example-modal-lg" id="image-Modal'.$cuppingId.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
													<div class="modal-dialog  modal-lg image-Modal position-relative" style="max-width:fit-content !important;">
														<div class="modal-content align-items-center w-auto d-flex bg-transparent  border-0">
															 
															<button type="button" class="close position-absolute py-1 px-2 bg-danger text-white d-md-none d-block" style=";right:10px; top:10px;" data-dismiss="modal" aria-label="Close">
															  <span class="" aria-hidden="true">&times;</span>
															</button>
															<img src="images/cupping-visit/'; if(!empty($visit_picture)){echo $visit_picture;}else{echo 'placeholder.png';}echo'" style="width: auto; height: auto; max-width: 100%; max-height: 580px;">	
														</div>	
													</div>
												</div>
												 
											</td>
											<td class=" p-2 small border-bottom  text-md-center text-leftalign-middle">
												 <h6>'.$total_cup.'</h6>
											</td>
											<td class="td-removeable  p-2 small border-bottom text-center align-middle">
												<h6> '.$amount.'</h6>
											</td>
											<td class="td-removeable  p-2 small border-bottom text-center align-middle">
												 <h6>'.$moon_day.'</h6>
											</td>
                                            <td class="td-removeable p-2 small border-bottom text-center align-middle ">
												<h6>'.$date.'</h6>
											</td>
                                            <td class="td-removeable p-2 small border-bottom text-center align-middle">
												<h6>'.$next_visit.'</h6>
											</td>
											<td class="td-removeable p-2 small border-bottom text-center align-middle">
												<h6>'.$time.'</h6>
											</td>
											
											<td class="border-bottom py-2 text-center" valign="middle">
												<div class="d-flex align-items-center justify-content-center" style="gap: 8px;">';
													// Print only on 2nd+ visits (not the patient's first visit)
													$is_followup_visit = ($first_visit_id !== null && (int)$cuppingId !== (int)$first_visit_id);
													if ($is_followup_visit) {
														echo '<button type="button" class="btn btn-sm btn-success print-visit-btn" onclick="printCuppingVisit('.(int)$get_paitient_cup_id.'); return false;" title="Print" style="width: 22px; height: 22px; padding: 0; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
															<i class="fa fa-print" style="font-size: 9px;"></i>
														</button>';
													}
													echo '
												<div class="btn-group dropi">
													<button class="btn pl-0  bg-transparent border-none rounded" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 22px; height: 22px; padding: 0; display: flex; align-items: center; justify-content: center;"></button>
														<div class="dropdown-menu rounded-0 border-0 bg-transparent">
														<a href="#0" class="btn text-left w-100 bg-white border-bottom border-left border-right border-top rounded-0 text-primary" data-toggle="modal" data-target="#edit-Modal'.$cuppingId.'"><small><i class="fa fa-pencil pr-2"></i>Edit</small></a>
														<a href="#0" class="btn text-left w-100 bg-white border-bottom border-left border-right rounded-0 text-danger" data-toggle="modal" data-target="#trash-Modal'.$cuppingId.'" style="margin-left:0px;"><small><i class="fa fa-trash pr-2"></i>Trash</small></a>';
															if ($thumbnail == 1){
																echo'<a href="#0" class="btn text-left w-100 bg-light border-bottom border-left border-right rounded-0 text-success" data-toggle="modal" data-target="#undo-Modal'.$cuppingId.'" style="margin-left:0px;"><small><i class="fa fa-check pr-2"></i>Undo Cupping</small></a>';
															
															}else{
																echo'<a href="#0" class="btn text-left w-100 bg-light border-bottom border-left border-right rounded-0 text-success" data-toggle="modal" data-target="#done-Modal'.$cuppingId.'" style="margin-left:0px;"><small><i class="fa fa-check pr-2"></i>Cupping Done</small></a>';
															}
															echo'
													</div>
												</div>
												</div>
												
												<div class="modal fade bd-example-modal-md" id="undo-Modal'.$cuppingId.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
													<div class="modal-dialog  modal-md" role="document">
														<form method="post" action="" enctype="multipart/form-data">
															<div class="modal-content">
																<div class="modal-header urdu">
																	<h5 class="modal-title" id="exampleModalLabel">'.$name.':</h5>
																</div>
																<div class="modal-body row">
																	<div class="col-md-12 mb-3">
																		Undo cupping?
																	</div>
																</div>
																<div class="modal-footer">
																	<button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">No</button>
																	<form method="post" action="" class="d-inline-block">
																		<input type="hidden" name="cupping_id" value="'.$cuppingId.'">
																		<input type="submit" name="undo" value="Yes" class="btn btn-sm btn-primary">
																	</form>
																</div>
															</div>
														</form>
													</div>
												</div>
												<div class="modal fade bd-example-modal-md" id="done-Modal'.$cuppingId.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
													<div class="modal-dialog  modal-md" role="document">
														<form method="post" action="" enctype="multipart/form-data">
															<div class="modal-content">
																<div class="modal-header urdu">
																	<h5 class="modal-title" id="exampleModalLabel">'.$name.':</h5>
																</div>
																<div class="modal-body row">
																	<div class="col-md-12 mb-3">
																		Cupping is done?
																	</div>
																</div>
																<div class="modal-footer">
																	<button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">No</button>
																	<form method="post" action="" class="d-inline-block">
																		<input type="hidden" name="cupping_id" value="'.$cuppingId.'">
																		<input type="submit" name="done" value="Yes" class="btn btn-sm btn-primary">
																	</form>
																</div>
															</div>
														</form>
													</div>
												</div>
												
												<div class="modal fade bd-example-modal-md" id="trash-Modal'.$cuppingId.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
													<div class="modal-dialog  modal-md" role="document">
														<form method="post" action="" enctype="multipart/form-data">
															<div class="modal-content">
																
																<div class="modal-body row">
																	<div class="col-md-12 mb-3">
																		Do you want to delete this visit?
																	</div>
																</div>
																<div class="modal-footer">
																	<button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">No</button>
																	<form method="POST" action="" class="d-inline-block ">	
																		<input type="hidden" name="table[]" value="cupping_visit">
																		<input type="hidden" name="column[]" value="id">
																		<input type="hidden" name="value[]" value="'.$cuppingId.'">
																		<input type="hidden" name="file[]" value="images/cupping-visit/'.$visit_picture.'">
																		
																		<input type="submit" name="deleted" value="Yes" class="btn btn-sm btn-primary">
																	</form>  
																</div>
															</div>
														</form>
													</div>
												</div>

											
												 <div class="modal fade bd-example-modal-lg" id="edit-Modal'.$cuppingId.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
													<div class="modal-dialog  modal-lg" role="document">
														<form method="post" action="" enctype="multipart/form-data">
															<div class="modal-content">
																
																<div class="modal-body">
																	<div class="row">
																		<div class="col-md-4 mb-3 text-right order-last">
																			<h5 class="urdu">وقت حجامہ:</h5>
																			<input type="text" value="'.$time.'" name="time" class="form-control bg-light urdu text-right">
																		</div>
																		<div class="col-md-4 mb-3 text-right">
																			<h5 class="urdu">آمد:</h5>
																			<input type="date" value="" name="next_visit" class="form-control bg-light" style="font-size:10pt; padding:5px 5px;">
																			<span>'.$next_visit.'</span>
																			<input type="hidden" name="cuppingId" value="'.$cuppingId.'" class="form-control bg-light">
																		</div>
																		<div class="col-md-4 mb-3 text-right order-first">
																			<h5 class="urdu">چاند کا دن:</h5>
																			<input type="text" value="'.$moon_day.'" name="moon_day" class="form-control text-right bg-light">
																		</div>
																	</div>
																	<div class="border-bottom mb-3"></div>
																	<div class="row">
																		<div class="col-md-3 mb-3 text-right order-last">
																			<h5 class="urdu">تعداد کپ:</h5>
																			<input type="text" value="'.$total_cup.'" name="total_cup" class="form-control bg-light urdu text-right">
																		</div>
																		<div class="col-md-3 mb-3 text-right">
																			<h5 class="urdu">رقم:</h5>
																			<input type="text" value="'.$amount.'" name="amount" class="form-control text-right bg-light">
																		</div>
																		
																		<div class="col-md-6 mb-3 text-right order-first">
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
				<div class="card card-body shadow border-0 bg-trans mt-3">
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
<script>
function printCuppingVisit(cuppingId) {
	if (!cuppingId) return false;
	var name = '';
	var meta = document.getElementById('cupping-print-meta');
	if (meta) name = meta.getAttribute('data-patient-name') || '';
	if (typeof PrintTracker !== 'undefined' && typeof PrintTracker.printHijamaReceipt === 'function') {
		PrintTracker.printHijamaReceipt(cuppingId, name);
	}
	return false;
}
</script>
<?php
	include 'include/footer.php';
?>