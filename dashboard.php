<?php
	require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';

	//getting patients data
	$patients = "SELECT * FROM info order by id desc";
	$result_p = mysqli_query($connection_database,$patients);
	$total_patients = mysqli_num_rows($result_p);
	if(empty($total_patients)){
		$total_patients = '0';
	}
	//getting Medicines data
	$medicines = "SELECT * FROM med where qty != '0' order by id desc";
	$result_m = mysqli_query($connection_database,$medicines);
	$total_medicines = mysqli_num_rows($result_m);
	if(empty($total_medicines)){
		$total_medicines = '0';
	}
	//getting Empty Medicines data
	$emp_medicines = "SELECT * FROM med where qty = '0' order by id desc";
	$result_e = mysqli_query($connection_database,$emp_medicines);
	$total_emp_medicines = mysqli_num_rows($result_e);
	if(empty($total_emp_medicines)){
		$total_emp_medicines = '0';
	}
	//getting Empty Medicines data
	$cupping = "SELECT * FROM cupping order by id desc";
	$result_c = mysqli_query($connection_database,$cupping);
	$total_cupping = mysqli_num_rows($result_c);
	if(empty($total_cupping)){
		$total_cupping = '0';
	}
		
	//Cupping task is done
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
?>

<!-- Modern Dashboard Info Cards -->
<div class="dashboard-cards-container py-4">
	<div class="row">
		<!-- Total Patients Card -->
		<div class="col-lg-3 col-md-6 mb-3">
			<div class="modern-stat-card modern-card-red">
				<div class="modern-card-icon">
					<i class="fa fa-user"></i>
				</div>
				<div class="modern-card-content">
					<p class="modern-card-label">Total Patients</p>
					<h3 class="modern-card-number"><?php echo $total_patients;?></h3>
				</div>
			</div>
		</div>
		
		<!-- Total Medicines Card -->
		<div class="col-lg-3 col-md-6 mb-3">
			<div class="modern-stat-card modern-card-blue">
				<div class="modern-card-icon">
					<i class="fa fa-flask"></i>
				</div>
				<div class="modern-card-content">
					<p class="modern-card-label">Total Medicines</p>
					<h3 class="modern-card-number"><?php echo $total_medicines;?></h3>
				</div>
			</div>
		</div>
		
		<!-- Empty Medicines Card -->
		<div class="col-lg-3 col-md-6 mb-3">
			<div class="modern-stat-card modern-card-orange">
				<div class="modern-card-icon">
					<i class="fa fa-flag-o"></i>
				</div>
				<div class="modern-card-content">
					<p class="modern-card-label">Empty Medicines</p>
					<h3 class="modern-card-number"><?php echo $total_emp_medicines;?></h3>
				</div>
			</div>
		</div>
		
		<!-- Total Patients In Cupping Card -->
		<div class="col-lg-3 col-md-6 mb-3">
			<div class="modern-stat-card modern-card-purple">
				<div class="modern-card-icon">
					<i class="fa fa-database"></i>
				</div>
				<div class="modern-card-content">
					<p class="modern-card-label">Patients In Cupping</p>
					<h3 class="modern-card-number"><?php echo $total_cupping;?></h3>
				</div>
			</div>
		</div>
	</div>
</div>

<?php 
	//getting the cupping date
	$current_date = date("Y-m-d");
	
	$data_arrays = selectQuery("SELECT * FROM cupping_visit where  thumbnail = '0' and next_visit = '$current_date'");
		
		if($data_arrays['status'] == true){
			echo'<div class="cupping row">
					<div class="col-md-12">
						<div class="card border-0 shadow bg-trans border border-danger">
							<div class="card-body p-2">
								<table class="w-100 table-responsive-collapse" dir="rtl">
									<tr class="main-heading">
										
										<td width="1%" class="p-3 bg-gray text-center border-bottom" valign="top">
											<p class="font-weight-bold m-0">Image</p>
										</td>
										<td width="20%" class=" p-3 border-bottom bg-gray text-md-center text-left" valign="top">
											<p class="m-0 font-weight-bold">Name</p>
										</td>
										<td width="20%" class="td-removeable p-3 border-bottom bg-gray text-md-center text-left" valign="top">
											<p class="m-0 font-weight-bold">Reason</p>
										</td>
										<td width="40%" class="td-removeable p-3 border-bottom bg-gray text-center d-md-table-cell d-none" valign="top">
											<p class="m-0 font-weight-bold">Address</p>
										</td>
										<td width="20%" class="td-removeable p-3 border-bottom bg-gray text-center " valign="top">
											<p class="m-0 font-weight-bold">Phone No</p>
										</td>
										<td width="20%" class="td-removeable p-3 border-bottom bg-gray text-center " valign="top">
											<p class="m-0 font-weight-bold">Action</p>
										</td>
										
									</tr>';
								foreach($data_arrays['data'] as $sr => $data){
								$visiter_id		=	$data['id'];
								$cupping_id		=	$data['cupping_id'];
								
									$data_array_cuping = selectQuery("SELECT * FROM cupping where id = '$cupping_id' order by id desc");
								
								if($data_array_cuping['status'] == true){
				
										
										foreach($data_array_cuping['data'] as $sr => $data){
											$cuppingId		=	$data['id'];
											$name			= 	$data['name'];
											$cell			= 	$data['cell'];
											$reason			= 	$data['reason'];
											$address		= 	$data['address'];
											$picture		= 	$data['picture'];
											$date			= 	$data['date'];
													
											$date		= date("d-m-Y", strtotime($date));
											echo'
											<tr class="table-hover tr-row">
												<td class="td-link p-2 small border-bottom">
													<a href="cupping_detail.php?cupping_id='.$cuppingId.'">
														<div class="image bg-properties" style="background-image:url(images/cupping/'; if(!empty($picture)){echo $picture;}else{echo 'placeholder.png';}echo')"></div>
													</a>
												</td>
												<td class="p-0 small border-bottom text-md-center text-left position-relative align-middle urdu">
													<a href="cupping_detail.php?cupping_id='.$cuppingId.'" class="position-absolute d-flex align-items-center p-2 urdu" style="top:0;left:0;right:0;bottom:0;">
														<div class="w-100">'.$name.'</div>
													</a>
												</td>
												<td class="td-removeable p-0 small border-bottom text-center position-relative align-middle">
													<a href="cupping_detail.php?cupping_id='.$cuppingId.'" class="position-absolute d-flex align-items-center p-2 urdu" style="top:0;left:0;right:0;bottom:0;">
														<div class="w-100">'.$reason.'</div>
													</a>
												</td>
												<td class="td-removeable p-0 small border-bottom text-center position-relative align-middle urdu">
													<a href="cupping_detail.php?cupping_id='.$cuppingId.'" class="position-absolute d-flex align-items-center p-2 urdu" style="top:0;left:0;right:0;bottom:0;">
														<div class="w-100">'.$address.'</div>
													</a>
												</td>
												
												<td class="td-removeable p-0 small border-bottom text-center position-relative align-middle">
													<a href="cupping_detail.php?cupping_id='.$cuppingId.'" class="position-absolute d-flex align-items-center p-2 h5" style="top:0;left:0;right:0;bottom:0;">
														<div class="w-100 h6">'.$cell.'</div>
													</a>
												</td>
												<td class="td-removeable p-0 small border-bottom position-relative align-middle">
													<a href="#0" class="btn btn-sm bg-success text-white" data-toggle="modal" data-target="#done-Modal'.$cuppingId.'" style="margin-left:0px;"><small>Cupping Done</small></a>
												</td>
												
												
											</tr>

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
																	<input type="hidden" name="visiter_id" value="'.$visiter_id.'">
																	<input type="hidden" name="cupping_id" value="'.$cupping_id.'">
																	<input type="submit" name="done" value="Yes" class="btn btn-sm btn-primary">
																</form>
															</div>
														</div>
													</form>
												</div>
											</div>	';
										}
									
				}
 	
			}
								echo'	
									</table>
								
								</div>
							</div>
						</div>
					</div>';	
		}else{
			echo '
				<div class="card card-body shadow border-0 ">
					<div class="alert alert-info mb-0 py-2">
						Patients not found...
					</div>
				</div>
			';
		}
?>

<?php
    include 'include/footer.php';
?> 