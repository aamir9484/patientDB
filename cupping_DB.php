<?php 
	require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';

	$page = $_GET['page'];
	
//inserting data of Patients   
    if(isset($_POST['addpatientcup'])){
        $name			= cleanStr($_POST['name']);
        $reason			= cleanStr($_POST['reason']);
        $cell			= cleanStr($_POST['cell']);
        $address		= cleanStr($_POST['address']);
		$moon_day		= cleanStr($_POST['moon_day']);
        $total_cup		= cleanStr($_POST['total_cup']);
        $hajama_time	= cleanStr($_POST['hajama_time']);
		
        if(empty($name))
            $error[] = "Please type patient name == info-circle == danger";
       
        if(empty($reason))
            $error[] = "Please type reason of cupping == info-circle == danger";
		
	
            if(empty($error)){
				$insert = insert_and_update_data('insert', 'cupping', 
				array('name'		=> $name, 
					'reason'		=> $reason, 
					'cell'			=> $cell,
					'total_cup'		=> $total_cup, 
					'hajama_time'	=> $hajama_time, 
					'moon_day'		=> $moon_day, 
					'address'		=> $address),'', 'picture', 'images/cupping/', 'jpg,jpeg,png', '1000');
				if($insert == true){
					// location('cupping_DB.php');
					
					$error[] = "Client data successfully added";   
				}else{
					$error[] = "Something Went Wrong == exclamation-triangle  == danger";
				}	
			}     
        //$show = "show"; 
    }
//update data of patient
    if(isset($_POST['savechanges'])){
		 $name			= cleanStr($_POST['name']);
        $reason			= cleanStr($_POST['reason']);
        $cell			= cleanStr($_POST['cell']);
        $address		= cleanStr($_POST['address']);
		$cuppingId		= cleanStr($_POST['cuppingId']);
		$moon_day		= cleanStr($_POST['moon_day']);
        $total_cup		= cleanStr($_POST['total_cup']);
        $hajama_time	= cleanStr($_POST['hajama_time']);
		
		if(empty($name))
			$error[] = "Please type patient name == info-circle == danger";

        if(empty($reason))
            $error[] = "Please type reason of cupping == info-circle == danger";
		

            $update = insert_and_update_data('update', 'cupping', 
            array('name'		=> $name, 
				'reason'		=> $reason, 
				'cell'			=> $cell,
				'total_cup'		=> $total_cup, 
				'hajama_time'	=> $hajama_time,
				'moon_day'		=> $moon_day,
				'address'		=> $address),"id ='$cuppingId'", 'picture', 'images/cupping/', 'jpg,jpeg,png', '1000');
            if($update == true){
                $error[] = "Updated Changes Successfully";   
            }else{
                $error[] = "Something Went Wrong == exclamation-triangle  == danger";
            }
        
    }
	
//searching of cupping
		
	if(isset($_GET['search'])){
		$text 			= cleanStr($_GET['text']);
		$option 		= cleanStr($_GET['option']);
		
		 // if($option == 'patient_id'){
			// $options	= "id ='$text'";
		// }

		if($option == 'name'){
			$options	= "name like '%$text%' ";
		}

		if($option == 'phone'){
			$options	= "cell like '%$text%'";
		}
		
		if($option == 'address'){
			$options	= "address like '%$text%'";
		}
		
		 $cupping_query = "where $options";
	}
	
?>

<div id="accordion2" class="">
	<div class="row align-items-center pt-3 sale-heading">
		<div class="col-md-12">
			<div class="card card-body border-0 shadow mb-3 bg-trans">
				<h6 class="font-weight-bold">Search Patients:</h6>
				<form method="get" action="cupping_DB.php" class="align-items-end row">
					<div class="col-md-6 mb-md-0 mb-2">
						<input type="text" value="<?php echo $text;?>" name="text" class="form-control bg-light text-left urdu" placeholder="Search with patient id, Name, Address or phone number" style="font-size:10pt; padding:5px 5px;">
					</div>
					<div class="col-md-3">
						<select name="option" class="form-control bg-light mb-md-0 mb-3" style="font-size:10pt; padding:5px 5px;">
							<option value="name" <?php if($option == 'Name'){echo ' selected ' ;} ?>>Name</option>
							<option value="phone" <?php if($option == 'Phone'){echo ' selected ' ;} ?>>Phone</option>
							<option value="address" <?php if($option == 'Address'){echo ' selected ' ;} ?>>Address</option>
						</select>
					</div>
					<div class="col-md-3">
						<input type="submit" value="Search" name="search" class="btn btn-sm btn-primary btn-block">
					</div>
				</form>
			</div>
		</div>
		<div class="col-12 text-right">
			<button class="btn btn-primary px-2 mb-3" data-toggle="collapse" data-target="#collapsetwo" aria-expanded="true" aria-controls="collapsetwo">
				<small>Add Patient</small>
			</button>
		</div>
		<div class="col-md-12 ">
			<div id="collapsetwo" class="collapse <?php if(!empty($show)){echo 'show';}?>" aria-labelledby="headingtwo" data-parent="#accordion2">
				<div class="card card-body border-0 shadow mb-3 bg-trans">
					<form method="post" action="" class="" enctype="multipart/form-data">
						<div class="row">
							<div class="col-md-4 mb-3 text-right order-last">
								<h5 class="urdu">مریض کا نام:</h5>
								<input type="text" value="" name="name" class="form-control bg-light urdu text-right">
							</div> 
							<div class="col-md-4 mb-3 text-right ">
								<h5 class="urdu">فون:</h5>
								<input type="text" value="" name="cell" class="form-control bg-light urdu text-right">
							</div>
							<div class="col-md-4 mb-3 text-right order-first">
								<h5 class="urdu">مقصد حجامہ:</h5>
								<input type="text urdu" value="" name="reason" class="form-control bg-light urdu text-right">
							</div>
						</div>
						<div class="row">
							<div class="col-md-4 mb-3 text-right order-last">
								<h5 class="urdu">وقت حجامہ:</h5>
								<input type="time" name="hajama_time" class="form-control bg-light text-right" style="height:35px;">
							</div> 
							<div class="col-md-4 mb-3 text-right">
								<h5 class="urdu">چاند کادن:</h5>
								<input type="text" value="" name="moon_day" class="form-control bg-light urdu text-right">
							</div>
							<div class="col-md-4 mb-3 text-right order-first">
								<h5 class="urdu">تعداد کپ:</h5>
								<input type="text" name="total_cup" class="form-control bg-light text-right">
							</div>
						</div>
						<div class="row">
							<div class="col-md-8 mb-3 text-right order-last">
								<h5 class="urdu">پتہ:</h5>
								<input type="text urdu" value="" name="address" class="form-control bg-light urdu text-right">
							</div>
							<div class="col-md-4 mb-3 text-right torder-first">
								<h5 class="urdu">تصویر:</h5>
								<input type="file" name="picture" class="form-control bg-light" style="font-size:10pt; padding:3px 3px;">
							</div>
						</div>
						<div class="row">		
							<div class="col-md-12">
								<input type="submit" value="Add Patient" name="addpatientcup" class="btn btn-sm btn-primary px-4">
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
		
	</div>
</div>

<?php
	$data_array = selectQuery("SELECT * FROM cupping $cupping_query order by id desc",[
								'dataPerPage'		=>	'100',
								//'searchVariable'	=>	'text='.$searchText.'&',
								'getVariable'		=>	'page',
								'PageUrl'			=>	'cupping_DB.php?'
							]);
		
		if($data_array['status'] == true){
		echo'<div class="cupping row">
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
									<td width="15%" class=" p-3 border-bottom bg-gray text-md-center text-left" valign="top">
										<p class="m-0 font-weight-bold">Name</p>
									</td>
									<td width="15%" class="td-removeable p-3 border-bottom bg-gray text-md-center text-left" valign="top">
										<p class="m-0 font-weight-bold">Reason</p>
									</td>
									<td width="25%" class="td-removeable p-3 border-bottom bg-gray text-center d-md-table-cell d-none" valign="top">
										<p class="m-0 font-weight-bold">Address</p>
									</td>
									<td width="15%" class="td-removeable p-3 border-bottom bg-gray text-center " valign="top">
										<p class="m-0 font-weight-bold">Phone No</p>
									</td>
									<td width="15%" class="td-removeable p-3 border-bottom bg-gray text-center " valign="top">
										<p class="m-0 font-weight-bold">Date</p>
									</td>
									<td width="15%" class="td-removeable p-3 border-bottom bg-gray text-center " valign="top">
										<p class="m-0 font-weight-bold">Total Cup</p>
									</td>
									<td width="1%"class="p-3 border-bottom bg-gray text-center " valign="top">
										<p class="m-0 font-weight-bold">Action</p>
									</td>
								</tr>';
								
								foreach($data_array['data'] as $sr => $data){
									$cuppingId		= $data['id'];
									$name			= $data['name'];
									$cell			= $data['cell'];
									$reason			= $data['reason'];
									$totalcup		= $data['total_cup'];
									$moonDay		= $data['moon_day'];
									$hajama_time	= $data['hajama_time'];
									$address		= $data['address'];
									$picture		= $data['picture'];
									$date			= $data['date'];
											
									$date		= date("d-m-Y", strtotime($date));
									//getting the visit date
									$total_cup = 0;
										$data_cupping_image = selectQuery("SELECT * FROM cupping_visit where cupping_id = '$cuppingId'");
										if($data_cupping_image['status'] == true){	
											foreach($data_cupping_image['data'] as $sr => $cupimg){
												$cup_img		= 	$cupimg['visit_picture'];
												$total_cup		+= 	$cupimg['total_cup'];
												
											$del_cup_img_data .= '<input type="hidden" name="table[]" value="cupping_visit">
																	<input type="hidden" name="column[]" value="cupping_id">
																	<input type="hidden" name="value[]" value="'.$cuppingId.'">
																	<input type="hidden" name="file[]" value="images/cupping-visit/'.$cup_img.'">';
												
											}
											
										}
									echo'
									<tr class="table-hover tr-row ">
										<td class="td-link p-0 small border-bottom text-center align-middle ">
											<h6>'.$cuppingId.'<h6>
										</td>
										<td class="p-2 small border-bottom">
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
										<td class="td-removeable p-0 small border-bottom text-center position-relative align-middle">
											<a href="cupping_detail.php?cupping_id='.$cuppingId.'" class="position-absolute d-flex align-items-center p-2 h5" style="top:0;left:0;right:0;bottom:0;">
												<div class="w-100 h6">'.$date.'</div>
											</a>
										</td>
										<td class="td-removeable p-0 small border-bottom text-center position-relative align-middle">
											<a href="cupping_detail.php?cupping_id='.$cuppingId.'" class="position-absolute d-flex align-items-center p-2 h5" style="top:0;left:0;right:0;bottom:0;">
												<div class="w-100 h6">'.$totalcup.'</div>
											</a>
										</td>
										
										<td class="border-bottom py-2 text-center" valign="middle">
											<div class="btn-group dropi">
												<button class="btn pl-0  bg-transparent border-none rounded" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button>
                                                <div class="dropdown-menu rounded-0 border-0 bg-transparent">
                                                    <a href="#0" class="btn shadow text-left w-100 bg-white border-top border-left border-right rounded-0 text-primary" data-toggle="modal" data-target="#edit-Modal'.$cuppingId.'"><small class="urdu"><i class="fa fa-pencil pr-2"></i>ترمیم</small></a>
                                                    <a href="#0" class="btn shadow text-left text-danger bg-light  border w-100 ml-0 rounded-0" data-toggle="modal" data-target="#trash-Modal'.$cuppingId.'"><small class="urdu"><i class="fa fa-trash pr-2"></i>حذف</small></a>
                                                    <a href="print-hijama-presc?cupping_id='.$cuppingId.'" class="btn shadow text-left text-success bg-light  border w-100 ml-0 rounded-0"><small class="urdu"><i class="fa fa-print pr-2"></i>پرنٹ</small></a>
													
												</div>
											</div>
											
											<div class="modal fade bd-example-modal-md" id="trash-Modal'.$cuppingId.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
												<div class="modal-dialog  modal-md" role="document">
													<form method="post" action="" enctype="multipart/form-data">
														<div class="modal-content">
															<div class="modal-header urdu">
																<h5 class="modal-title" id="exampleModalLabel">'.$name.':</h5>
															</div>
															<div class="modal-body row">
																<div class="col-md-12 mb-3">
																	Do you want to delete this client?
																</div>
															</div>
															<div class="modal-footer">
																<button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">No</button>
																<form method="POST" action="" class="d-inline-block ">	
																	
																	<input type="hidden" name="table[]" value="cupping">
																	<input type="hidden" name="column[]" value="id">
																	<input type="hidden" name="value[]" value="'.$cuppingId.'">
																	<input type="hidden" name="file[]" value="images/cupping/'.$picture.'">
																	'.$del_cup_img_data.'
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
															<div class="modal-header urdu">
																<h5 class="modal-title" id="exampleModalLabel">'.$name.':</h5>
															</div>
															<div class="modal-body ">
																<div class="row">
																	<div class="col-md-4 mb-3 text-right order-last">
																		<h5 class="urdu">مریض کا نام:</h5>
																		<input type="text" value="'.$name.'" name="name" class="form-control bg-light urdu text-right">
																	</div> 
																	<div class="col-md-4 mb-3 text-right ">
																		<h5 class="urdu">فون:</h5>
																		<input type="text" value="'.$cell.'" name="cell" class="form-control bg-light urdu text-right">
																	</div>
																	<div class="col-md-4 mb-3 text-right order-first">
																		<h5 class="urdu">مقصد حجامہ:</h5>
																		<input type="text urdu" value="'.$reason.'" name="reason" class="form-control bg-light urdu text-right">
																	</div>
																</div>
																<div class="row">
																	<div class="col-md-4 mb-3 text-right order-last">
																		<h5 class="urdu">وقت حجامہ:</h5>
																		<input type="time" name="hajama_time" value="'.$hajama_time.'" class="form-control bg-light text-right" style="height:35px;">
																	</div> 
																	<div class="col-md-4 mb-3 text-right">
																		<h5 class="urdu">چاند کادن:</h5>
																		<input type="text" value="'.$moonDay.'" name="moon_day" class="form-control bg-light urdu text-right">
																	</div>
																	<div class="col-md-4 mb-3 text-right order-first">
																		<h5 class="urdu">تعداد کپ:</h5>
																		<input type="text" value="'.$totalcup.'" name="total_cup" class="form-control bg-light text-right">
																	</div>
																</div>
																<div class="row">
																	<div class="col-md-4 mb-3 text-right order-last">
																		<h5 class="urdu">تصویر:</h5>
																		<input type="file" name="picture" class="form-control bg-light" style="font-size:10pt; padding:3px 3px;">
																	</div>				
																	<div class="col-md-8 mb-3 text-right order-first">
																		<h5 class="urdu">پتہ:</h5>
																		<input type="text urdu" value="'.$address.'" name="address" class="form-control bg-light urdu text-right">
																		<input type="hidden" name="cuppingId" value="'.$cuppingId.'" class="form-control bg-light">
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
									</tr>';	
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
