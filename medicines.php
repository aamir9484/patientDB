<?php 
	require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';
	
//inserting data of Mediciens   
    if(isset($_POST['addmedicines'])){
        $name		= cleanStr($_POST['name']);
        $qty		= cleanStr($_POST['qty']);
        $used_in	= cleanStr($_POST['used_in']);    
       
        if(empty($name))
            $error[] = "Please type medicines name == info-circle == danger";
       
        if(empty($qty))
            $error[] = "Please type medicines quantity == info-circle == danger";
		
		
            if(empty($error)){
				$insert = insert_and_update_data('insert', 'med', 
				array('name'		=> $name, 
					'qty'			=> $qty, 
					'used_in'		=> $used_in),'', 'pic', 'images/med/', 'jpg,jpeg,png', '1000');
				if($insert == true){
					location('medicines.php');
					$error[] = "Medicine data successfully added";   
				}else{
					$error[] = "Something Went Wrong == exclamation-triangle  == danger";
				}	
			}     
        $show = "show"; 
    }
//update data of medicines
    if(isset($_POST['savechanges'])){
		$name		= cleanStr($_POST['name']);
        $qty		= cleanStr($_POST['qty']);
        $used_in	= cleanStr($_POST['used_in']);
        
		$medicinesId	= cleanStr($_POST['id']);
		
        if(empty($name))
            $error[] = "Please type medicines name == info-circle == danger";
       
        if(empty($qty))
            $error[] = "Please type medicines quantity == info-circle == danger";
		

            $update = insert_and_update_data('update', 'med', 
            array('name'		=> $name, 
				'qty'			=> $qty, 
				'used_in'		=> $used_in),"id ='$medicinesId'", 'pic', 'images/med/', 'jpg,jpeg,png', '1000');
            if($update == true){
				
                $error[] = "Save Changes Successfully";   
            }else{
                $error[] = "Something Went Wrong == exclamation-triangle  == danger";
            }
        
    }
//update data of Qty
    if(isset($_POST['saveqty'])){
        $qty		= cleanStr($_POST['qty']);
        $last_qty12	= cleanStr($_POST['last_qty']);
        
		$medicinesId	= cleanStr($_POST['id']);
		
		$last_qty = $qty - $last_qty12;
		
			
		$date			= date("Y-m-d H:i");
		
            $update = insert_and_update_data('update', 'med', 
            array('qty'			=> $last_qty,
				'date'			=> $date, 
				'last_qty'		=> $last_qty12),"id ='$medicinesId'");
            if($update == true){
                $error[] = "Save Changes Successfully";   
            }else{
                $error[] = "Something Went Wrong == exclamation-triangle  == danger";
            }
        
    }
	if(isset($_GET['search'])){
		$text 		= cleanStr($_GET['text']);
		$search_query = "name like '%$text%' and";
	}

?>

<div id="accordion2" class="">
	<div class="row align-items-center pt-3 sale-heading">
		<div class="col-md-12">
			<div class="card card-body border-0 shadow mb-3 bg-trans">
				<h6 class="font-weight-bold">Search Medicines:</h6>
				<form method="get" action="medicines.php" class="align-items-end row">
					<div class="col-md-9 mb-md-0 mb-2">
						<input type="text" value="<?php echo $text;?>" name="text" class="form-control bg-light" placeholder="Search with medicines name" style="font-size:10pt; padding:5px 5px;">
					</div>
					<div class="col-md-3">
						<input type="submit" value="Search" name="search" class="btn btn-sm btn-primary btn-block">
					</div>
				</form>
			</div>
		</div>
		<div class="col-12 text-right justify-content-between d-flex">
			<a href="<?php echo $url_domain;?>/empty_medicines.php" class="btn btn-primary px-2 mb-3">
				<small>Empty Medicines</small>
			</a>
			<button class="btn btn-primary px-2 mb-3" data-toggle="collapse" data-target="#collapsetwo" aria-expanded="true" aria-controls="collapsetwo">
				<small>Add Medicines</small>
			</button>
		</div>
		<div class="col-md-12 ">
			<div id="collapsetwo" class="collapse <?php if(!empty($show)){echo 'show';}?>" aria-labelledby="headingtwo" data-parent="#accordion2">
				<div class="card card-body border-0 shadow mb-3 bg-trans">
					<form method="post" action="" class="" enctype="multipart/form-data">
						<div class="row">
							<div class="col-md-4 mb-3 text-right order-last">
								<h5 class="urdu">دوائی کا نام:</h5>
								<input type="text" value="" name="name" class="form-control bg-light urdu text-right">
							</div> 
							<div class="col-md-4 mb-3 text-right">
								<h5 class="urdu">مقدار:</h5>
								<input type="text urdu" value="" name="qty" class="form-control bg-light urdu text-right">
							</div>
							<div class="col-md-4 mb-3 text-right order-first">
								<h5 class="urdu">استعمال بیماری:</h5>
								<input type="text" value="" name="used_in" class="form-control bg-light urdu text-right">
							</div>
						</div>
						<div class="row">	
							<div class="col-md-12 mb-3 text-right order-first">
								<h5 class="urdu">تصویر:</h5>
								<input type="file" name="pic" class="form-control bg-light" style="font-size:10pt; padding:5px 5px;">
							</div>
						</div>
						<div class="row">		
							<div class="col-md-12">
								<input type="submit" value="Add Medicines" name="addmedicines" class="btn btn-sm btn-primary px-4">
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
		
	</div>
</div>

<?php
//searching of mediciens 	
	
	
	$data_array = selectQuery("SELECT * FROM med  where $search_query qty != '0' order by id desc",[
								'dataPerPage'		=>	'10',
								//'searchVariable'	=>	'text='.$searchText.'&',
								'getVariable'		=>	'page',
								'PageUrl'			=>	'medicines.php?',
							]);
		
		if($data_array['status'] == true){
			echo'<div class="medicines row">
				<div class="col-md-12 mb-3">
					<div class="card border-0 shadow bg-trans border border-danger">
						<div class="card-body p-2">
							<table class="w-100 table-responsive-collapse" dir="rtl">
								<tr class="main-heading">
									<td width="1%" class="p-3 bg-gray text-center border-bottom" valign="top">
										<p class="font-weight-bold m-0">Image</p>
									</td>
									<td width="15%" class=" p-3 border-bottom bg-gray text-md-center text-left" valign="top">
										<p class="m-0 font-weight-bold">Name</p>
									</td>
									<td width="20%" class="td-removeable p-3 bg-gray text-center border-bottom" valign="top">
										<p class="font-weight-bold m-0">Available Qty (gm)</p>
									</td>
									<td width="20%" class="td-removeable p-3 border-bottom bg-gray text-center d-md-table-cell d-none" valign="top">
										<p class="m-0 font-weight-bold">Last Used Qty (gm)</p>
									</td>
									<td width="15%" class="td-removeable p-3 border-bottom bg-gray text-center " valign="top">
										<p class="m-0 font-weight-bold">Date</p>
									</td>
									<td width="30%" class="td-removeable p-3 border-bottom bg-gray text-center " valign="top">
										<p class="m-0 font-weight-bold">Used in</p>
									</td>
									<td width="1%"class="p-3 border-bottom bg-gray text-center " valign="top">
										<p class="m-0 font-weight-bold">Action</p>
									</td>
								</tr>';
								
								foreach($data_array['data'] as $sr => $data){
									$medicinesId		=	$data['id'];
										
									$name			= 	$data['name'];
									$qty			= 	$data['qty'];
									$used_in		= 	$data['used_in'];
									$last_qty		= 	$data['last_qty'];
									
									$pic			= 	$data['pic'];
									$date			= 	$data['date'];
									$date			= date("d-m-Y", strtotime($date));
									
									
									echo'
									
									<tr class="table-hover tr-row ">
										<td class="td-link p-2 small border-bottom">
											<div class="image bg-properties" style="background-image:url(images/med/'; if(!empty($pic)){echo $pic;}else{echo 'placeholder.png';}echo')"></div>
										</td>
										<td class="p-0 small border-bottom text-md-center text-left align-middle urdu">
											 '.$name.'
										</td>
										
										<td class="td-removeable p-0 small border-bottom text-center ">
											 <h6>'.$qty.'</h6>
										</td>
										<td class="td-removeable p-0 small border-bottom text-center align-middle d-md-table-cell d-none">
											<h6> '.$last_qty.'</h6>
										</td>
										<td class="td-removeable p-0 small border-bottom text-center align-middle">
											 <h6>'.$date.'</h6>
										</td>
										<td class="td-removeable p-0 small border-bottom text-center urdu align-middle">
											 '.$used_in.'	
										</td>
										
										<td class="border-bottom py-2 text-center" valign="middle">
											<div class="btn-group dropi">
												<button class="btn pl-0  bg-transparent border-none rounded" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button>
												<div class="dropdown-menu rounded-0 border-0 bg-transparent">
													<a href="#0" class="btn text-left w-100 bg-white border-bottom border-left border-right border-top rounded-0 text-primary" data-toggle="modal" data-target="#edit_Modal'.$medicinesId.'"><small><i class="fa fa-pencil pr-2"></i>Edit</small></a>
													<a href="#0" class="btn text-left w-100 bg-white border-bottom border-left border-right rounded-0 text-success" data-toggle="modal" data-target="#edit_med_Modal'.$medicinesId.'"style="margin-left:0px;"><small><i class="fa fa-pencil pr-2"></i>Update Quentity</small></a>
													<a href="#0" class="btn text-left w-100 bg-light border-bottom border-left border-right rounded-0 text-danger" data-toggle="modal" data-target="#trash_Modal'.$medicinesId.'"style="margin-left:0px;"><small><i class="fa fa-trash pr-2"></i>Trash</small></a>
												</div>
											</div>
											
											<div class="modal fade bd-example-modal-md" id="trash_Modal'.$medicinesId.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
												<div class="modal-dialog  modal-md" role="document">
													<form method="post" action="" enctype="multipart/form-data">
														<div class="modal-content">
															<div class="modal-header urdu">
																<h5 class="modal-title" id="exampleModalLabel">'.$name.':</h5>
															</div>
															<div class="modal-body row">
																<div class="col-md-12 mb-3">
																	Do you want to delete this medicien?
																</div>
															</div>
															<div class="modal-footer">
																<button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">No</button>
																<form method="POST" action="" class="d-inline-block ">	
																	<input type="hidden" name="table[]" value="med">
																	<input type="hidden" name="column[]" value="id">
																	<input type="hidden" name="value[]" value="'.$medicinesId.'">
																	<input type="hidden" name="file[]" value="images/med/'.$pic.'">
																	
																	<input type="submit" name="deleted" value="Yes" class="btn btn-sm btn-primary">
																</form>  
															</div>
														</div>
													</form>
												</div>
											</div>

										
											 <div class="modal fade bd-example-modal-lg" id="edit_Modal'.$medicinesId.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
												<div class="modal-dialog  modal-lg" role="document">
													
													<form method="post" action="" enctype="multipart/form-data">
														<div class="modal-content">
															<div class="modal-header urdu">
																<h5 class="modal-title" id="exampleModalLabel">'.$name.':</h5>
															</div>
															<div class="modal-body">
																<div class="row">
																	<div class="col-md-4 mb-3 text-right order-last">
																		<h5 class="urdu">دوائی کا نام:</h5>
																		<input type="text" value="'.$name.'" name="name" class="form-control bg-light urdu text-right">
																	</div> 
																	<div class="col-md-4 mb-3 text-right">
																		<h5 class="urdu">مقدار:</h5>
																		<input type="text" value="'.$qty.'" name="qty" class="form-control bg-light urdu text-right">
																		
																	</div>
																	<div class="col-md-4 mb-3 text-right order-first">
																		<h5 class="urdu">استعمال بیماری:</h5>
																		<input type="text" value="'.$used_in.'" name="used_in" class="form-control bg-light urdu text-right">
																	</div>
																</div>
																<div class="row">	
																	<div class="col-md-12 mb-3 text-right order-first">
																		<h5 class="urdu">تصویر:</h5>
																		<input type="file" name="pic" class="form-control bg-light" style="font-size:10pt; padding:5px 5px;">
																		<input type="hidden" name="id" value="'.$medicinesId.'" class="form-control bg-light">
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
											<div class="modal fade bd-example-modal-lg" id="edit_med_Modal'.$medicinesId.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
												<div class="modal-dialog  modal-lg" role="document">
													
													<form method="post" action="" enctype="multipart/form-data">
														<div class="modal-content">
															<div class="modal-header urdu">
																<h5 class="modal-title" id="exampleModalLabel">'.$name.':</h5>
															</div>
															<div class="modal-body">
																<div class="row">
																	<div class="col-md-6 mb-3 text-right">
																		<h5 class="urdu">مقدار:</h5>
																		<input type="text" value="'.$qty.'" disabled name="qty" class="form-control bg-light urdu text-right">
																		<input type="text" value="'.$qty.'" hidden name="qty" class="form-control bg-light urdu text-right">
																	</div>
																	<div class="col-md-6 mb-3 text-right order-first">
																		<h5 class="urdu">استعمال شدہ:</h5>
																		<input type="text" value="" name="last_qty"  class="form-control bg-light urdu text-right">
																	</div>
																</div>
																
																<input type="hidden" name="id" value="'.$medicinesId.'" class="form-control bg-light">
																	
															</div>
															<div class="modal-footer">
																<button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
																<input type="submit" name="saveqty" value="Update" class="btn btn-sm btn-primary">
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
			</div>';	
		}else{
			echo '
				<div class="card card-body shadow border-0 ">
					<div class="alert alert-info mb-0 py-2">
						Mediciens not found...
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
