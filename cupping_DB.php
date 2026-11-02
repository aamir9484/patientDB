<?php 
	require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';

	$page = isset($_GET['page']) ? $_GET['page'] : 1;
	$cupping_query = '';
	$text = '';
	$option = '';
	
//inserting data of Patients   
    if(isset($_POST['addpatientcup'])){
        $name			= cleanStr($_POST['name']);
        $reason			= cleanStr($_POST['reason']);
        $cell			= cleanStr($_POST['cell']);
        $address		= cleanStr($_POST['address']);
		$booking_fee	= isset($_POST['booking_fee']) ? cleanStr($_POST['booking_fee']) : '';
		$moon_day		= cleanStr($_POST['moon_day']);
        $hajama_time	= cleanStr($_POST['hajama_time']);
		$reg_date_raw	= isset($_POST['reg_date']) ? trim($_POST['reg_date']) : '';
		$reg_date		= preg_match('/^\d{4}-\d{2}-\d{2}$/', $reg_date_raw)
			? $reg_date_raw . ' ' . date('H:i:s')
			: date('Y-m-d H:i:s');
		
        if(empty($name))
            $error[] = "Please type patient name == info-circle == danger";
       
        if(empty($reason))
            $error[] = "Please type reason of cupping == info-circle == danger";
		
	
            if(empty($error)){
				$insert = insert_and_update_data('insert', 'cupping', 
				array('name'		=> $name, 
					'reason'		=> $reason, 
					'cell'			=> $cell,
					'total_cup'		=> '0',
					'hajama_time'	=> $hajama_time, 
					'moon_day'		=> $moon_day,
					'booking_fee'	=> $booking_fee,
					'address'		=> $address,
					'date'			=> $reg_date),'', 'picture', 'images/cupping/', 'jpg,jpeg,png', '1000');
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
		$booking_fee	= isset($_POST['booking_fee']) ? cleanStr($_POST['booking_fee']) : '';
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
				'booking_fee'	=> $booking_fee,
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
			<div class="card border-0 shadow-sm mb-3"
				style="background: linear-gradient(135deg,rgb(177, 188, 238) 0%,rgb(75, 128, 234) 100%); border-radius: 12px; overflow: hidden;">
				<div class="card-body p-3">
					<h6 class="urdu text-right mb-3" style="color: #fff; font-size: 16px;">
						<i class="fa fa-search mr-2"></i>حجامہ مریض تلاش کریں
					</h6>
					<div class="row">
						<div class="col-md-12 mb-md-0">
							<div class="position-relative" id="search-container">
								<input type="text" id="live-search-input" class="form-control urdu"
									placeholder="حجامہ مریض کا ID، نام، مقصد، پتہ یا فون نمبر تلاش کریں"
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
			#cupping-table-body tr {
				transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
				animation: fadeInRowCup 0.4s ease-out;
			}
			@keyframes fadeInRowCup {
				from { opacity: 0; transform: translateY(-10px); }
				to { opacity: 1; transform: translateY(0); }
			}
			#search-info {
				animation: slideDownCup 0.4s cubic-bezier(0.4, 0, 0.2, 1);
			}
			@keyframes slideDownCup {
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

		<div class="col-12 text-right">
			<button class="urdu btn btn-sm btn-primary px-2 mb-3 border border-primary" data-toggle="collapse" data-target="#collapsetwo" aria-expanded="true" aria-controls="collapsetwo">
				حجامہ مریض شامل کریں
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
								<h5 class="urdu">تاریخ:</h5>
								<input type="date" name="reg_date" value="<?php echo date('Y-m-d'); ?>" class="form-control bg-light text-right" style="height:35px;">
							</div>
						</div>
						<div class="row">
							<div class="col-md-2 mb-3 text-right order-last">
								<h5 class="urdu">بکنگ فیس:</h5>
								<input type="text" value="" name="booking_fee" inputmode="numeric" class="form-control bg-light urdu text-right">
							</div>
							<div class="col-md-7 mb-3 text-right">
								<h5 class="urdu">پتہ:</h5>
								<input type="text" value="" name="address" class="form-control bg-light urdu text-right">
							</div>
							<div class="col-md-3 mb-3 text-right order-first">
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
								</tr>
								<tbody id="cupping-table-body">';
								
		if($data_array['status'] == true){
								// Batch-load cupping visits (avoids N+1 queries)
								$cupping_visit_map = array();
								$cupping_ids = array();
								foreach($data_array['data'] as $row_data){
									if(!empty($row_data['id'])){
										$cupping_ids[] = (int)$row_data['id'];
									}
								}
								if(!empty($cupping_ids)){
									$ids_str = implode(',', $cupping_ids);
									$visit_batch = mysqli_query($connection_database, "SELECT cupping_id, visit_picture, total_cup FROM cupping_visit WHERE cupping_id IN ($ids_str)");
									if($visit_batch){
										while($vrow = mysqli_fetch_assoc($visit_batch)){
											$cid = (int)$vrow['cupping_id'];
											if(!isset($cupping_visit_map[$cid])){
												$cupping_visit_map[$cid] = array('total' => 0, 'del_html' => '');
											}
											$cupping_visit_map[$cid]['total'] += (int)$vrow['total_cup'];
											if(!empty($vrow['visit_picture'])){
												$cup_img = $vrow['visit_picture'];
												$cupping_visit_map[$cid]['del_html'] .= '<input type="hidden" name="table[]" value="cupping_visit">
																	<input type="hidden" name="column[]" value="cupping_id">
																	<input type="hidden" name="value[]" value="'.$cid.'">
																	<input type="hidden" name="file[]" value="images/cupping-visit/'.$cup_img.'">';
											}
										}
									}
								}

								foreach($data_array['data'] as $sr => $data){
									$cuppingId		= $data['id'];
									$name			= $data['name'];
									$cell			= $data['cell'];
									$reason			= $data['reason'];
									$totalcup		= $data['total_cup'];
									$moonDay		= $data['moon_day'];
									$hajama_time	= $data['hajama_time'];
									$booking_fee	= isset($data['booking_fee']) ? $data['booking_fee'] : '';
									$address		= $data['address'];
									$picture		= $data['picture'];
									$date			= $data['date'];
											
									$date		= date("d-m-Y", strtotime($date));
									$del_cup_img_data = '';
									$total_cup = 0;
									if(isset($cupping_visit_map[(int)$cuppingId])){
										$total_cup = $cupping_visit_map[(int)$cuppingId]['total'];
										$del_cup_img_data = $cupping_visit_map[(int)$cuppingId]['del_html'];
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
											<div class="d-flex align-items-center justify-content-center" style="gap: 8px;">
												<button type="button" class="btn btn-sm btn-success print-cupping-btn" onclick="printCupping('.$cuppingId.'); return false;" title="Print" style="width: 22px; height: 22px; padding: 0; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
													<i class="fa fa-print" style="font-size: 9px;"></i>
												</button>
												<div class="btn-group dropi">
													<button class="btn pl-0 bg-transparent border-none rounded" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 22px; height: 22px; padding: 0; display: flex; align-items: center; justify-content: center;"></button>
													<div class="dropdown-menu rounded-0 border-0 bg-transparent">
														<a href="#0" class="btn shadow text-left w-100 bg-white border-top border-left border-right rounded-0 text-primary" data-toggle="modal" data-target="#edit-Modal'.$cuppingId.'"><small class="urdu"><i class="fa fa-pencil pr-2"></i>ترمیم</small></a>
														<a href="#0" class="btn shadow text-left text-danger bg-light border w-100 ml-0 rounded-0" data-toggle="modal" data-target="#trash-Modal'.$cuppingId.'"><small class="urdu"><i class="fa fa-trash pr-2"></i>حذف</small></a>
													</div>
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
																	<div class="col-md-2 mb-3 text-right order-last">
																		<h5 class="urdu">بکنگ فیس:</h5>
																		<input type="text" value="'.htmlspecialchars($booking_fee, ENT_QUOTES, 'UTF-8').'" name="booking_fee" inputmode="numeric" class="form-control bg-light urdu text-right">
																		<input type="hidden" name="cuppingId" value="'.$cuppingId.'" class="form-control bg-light">
																	</div>
																	<div class="col-md-7 mb-3 text-right">
																		<h5 class="urdu">پتہ:</h5>
																		<input type="text" value="'.htmlspecialchars($address, ENT_QUOTES, 'UTF-8').'" name="address" class="form-control bg-light urdu text-right">
																	</div>
																	<div class="col-md-3 mb-3 text-right order-first">
																		<h5 class="urdu">تصویر:</h5>
																		<input type="file" name="picture" class="form-control bg-light" style="font-size:10pt; padding:3px 3px;">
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
		} else {
			echo '<tr><td colspan="9" class="text-center p-4 urdu text-muted">کوئی حجامہ مریض نہیں ملا</td></tr>';
		}
							echo'	
								</tbody>
							</table>
						
						</div>
					</div>
				</div>
			</div>';	
			
			
?>

<div class="row py-3">
	<div class="col-md-12 text-center">
	<?php
		if (!empty($data_array['pagination'])) {
			echo $data_array['pagination'];
		}
	?>
	</div>
</div>			
				
<script>
(function () {
	var lastCtrlTap = 0;
	var CTRL_DOUBLE_MS = 450;

	$(document).on('keyup', function (e) {
		if (!window.location.pathname.includes('cupping_DB.php')) return;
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

$(document).ready(function () {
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
			if (searchIcon) searchIcon.style.setProperty('color', '#60a5fa', 'important');
			if (searchClear) {
				searchClear.style.setProperty('color', '#f87171', 'important');
				searchClear.style.setProperty('background', 'rgba(248, 113, 113, 0.15)', 'important');
			}
			if (searchHeader) searchHeader.style.setProperty('color', '#e5e7eb', 'important');
		} else {
			searchInput.style.removeProperty('background-color');
			searchInput.style.removeProperty('color');
			searchInput.style.removeProperty('-webkit-text-fill-color');
			searchInput.style.removeProperty('border-color');
			if (searchIcon) searchIcon.style.removeProperty('color');
			if (searchClear) {
				searchClear.style.removeProperty('color');
				searchClear.style.removeProperty('background');
			}
			if (searchHeader) searchHeader.style.removeProperty('color');
		}
	}

	applySearchThemeStyles();

	var searchInputEl = document.getElementById('live-search-input');
	var searchIconEl = document.querySelector('#search-container i.fa-search.position-absolute');
	if (searchInputEl) {
		searchInputEl.addEventListener('focus', function () {
			if (document.documentElement.getAttribute('data-theme') === 'dark') {
				this.style.setProperty('background-color', '#0f172a', 'important');
				this.style.setProperty('border-color', '#60a5fa', 'important');
				this.style.setProperty('color', '#ffffff', 'important');
				if (searchIconEl) searchIconEl.style.setProperty('color', '#93c5fd', 'important');
			}
		});
		searchInputEl.addEventListener('blur', function () {
			applySearchThemeStyles();
		});
	}

	var themeObserver = new MutationObserver(function (mutations) {
		mutations.forEach(function (mutation) {
			if (mutation.attributeName === 'data-theme') {
				setTimeout(applySearchThemeStyles, 50);
			}
		});
	});
	themeObserver.observe(document.documentElement, { attributes: true });

	var searchTimeout;
	var currentRequest = null;
	var searchInput = $('#live-search-input');
	var searchInfo = $('#search-info');
	var searchClear = $('#search-clear');
	var cuppingTableBody = $('#cupping-table-body');
	var paginationContainer = $('.row.py-3');
	var originalTableHtml = null;
	var originalPaginationHtml = null;

	setTimeout(function () {
		if (cuppingTableBody.length > 0) {
			originalTableHtml = cuppingTableBody.html();
		}
		if (paginationContainer.length > 0) {
			originalPaginationHtml = paginationContainer.html();
		}
	}, 50);

	function performSearch(query) {
		if (currentRequest && currentRequest.readyState !== 4) {
			currentRequest.abort();
		}

		if (query.length < 1) {
			searchInfo.stop(true, true).slideUp(200);
			searchClear.removeClass('show').fadeOut(150);
			if (originalTableHtml && cuppingTableBody.length > 0) {
				cuppingTableBody.stop(true, true).fadeOut(150, function () {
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

		cuppingTableBody.stop(true, true).fadeOut(150, function () {
			$(this).html('<tr><td colspan="9" class="text-center p-4"><i class="fa fa-spinner fa-spin" style="color: #667eea;"></i> <span class="urdu">تلاش کر رہے ہیں...</span></td></tr>').fadeIn(150);
		});
		searchInfo.stop(true, true).slideUp(200);

		var exactIdOnly = $('#exact-id-toggle').is(':checked');

		currentRequest = $.ajax({
			url: 'api/search-cupping-table.php',
			method: 'GET',
			data: { q: query, exact_id: exactIdOnly ? '1' : '0' },
			dataType: 'json',
			cache: false,
			timeout: 10000,
			success: function (response) {
				var currentQuery = searchInput.val().trim();
				if (currentQuery !== query) return;

				currentRequest = null;

				if (response.status) {
					if (!response.html || response.html.length === 0) {
						var totalCountEmpty = response.total_count || 0;
						cuppingTableBody.stop(true, true).fadeOut(150, function () {
							$(this).html('<tr><td colspan="9" class="text-center p-4 urdu text-muted">کوئی نتیجہ نہیں ملا</td></tr>').fadeIn(200);
						});
						searchInfo.find('span').text('کل ' + totalCountEmpty + ' میں سے کوئی نتیجہ نہیں ملا');
						searchInfo.removeClass('alert-info').addClass('alert-warning').stop(true, true).slideDown(300);
						paginationContainer.html('');
						return;
					}

					var filteredCount = response.filtered_count || 0;
					var totalCount = response.total_count || 0;

					cuppingTableBody.stop(true, true).fadeOut(150, function () {
						$(this).html(response.html).fadeIn(200);
					});

					if (response.pagination) {
						paginationContainer.stop(true, true).fadeOut(100, function () {
							$(this).html(response.pagination).fadeIn(150);
						});
					} else {
						paginationContainer.fadeOut(100);
					}

					if (filteredCount > 0) {
						searchInfo.find('span').html('کل <strong>' + totalCount + '</strong> میں سے <strong>' + filteredCount + '</strong> حجامہ مریض دکھائے جا رہے ہیں');
						searchInfo.removeClass('alert-warning').addClass('alert-info').stop(true, true).slideDown(300);
					} else {
						searchInfo.find('span').text('کل ' + totalCount + ' میں سے کوئی نتیجہ نہیں ملا');
						searchInfo.removeClass('alert-info').addClass('alert-warning').stop(true, true).slideDown(300);
					}
				}
			},
			error: function (xhr, status, error) {
				if (status !== 'abort') {
					console.error('Search error:', error);
					cuppingTableBody.stop(true, true).fadeOut(150, function () {
						$(this).html('<tr><td colspan="9" class="text-center p-4 text-danger urdu">خطا: تلاش ناکام ہو گئی</td></tr>').fadeIn(200);
					});
					searchInfo.hide();
				}
				currentRequest = null;
			}
		});
	}

	searchInput.on('input', function () {
		var query = $(this).val().trim();
		clearTimeout(searchTimeout);

		if (currentRequest && currentRequest.readyState !== 4) {
			currentRequest.abort();
			currentRequest = null;
		}

		if (query.length >= 1) {
			searchClear.addClass('show').stop(true, true).fadeIn(150);
			var debounceTime = query.length <= 2 ? 100 : (query.length <= 4 ? 150 : 200);
			searchTimeout = setTimeout(function () {
				performSearch(query);
			}, debounceTime);
		} else {
			searchClear.removeClass('show').fadeOut(150);
			searchInfo.stop(true, true).slideUp(200);
			if (originalTableHtml && cuppingTableBody.length > 0) {
				cuppingTableBody.stop(true, true).fadeOut(150, function () {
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

	searchClear.on('click', function () {
		searchInput.val('').focus();
		clearTimeout(searchTimeout);

		if (currentRequest && currentRequest.readyState !== 4) {
			currentRequest.abort();
			currentRequest = null;
		}

		searchClear.removeClass('show').fadeOut(150);
		searchInfo.stop(true, true).slideUp(200);
		if (originalTableHtml && cuppingTableBody.length > 0) {
			cuppingTableBody.stop(true, true).fadeOut(150, function () {
				$(this).html(originalTableHtml).fadeIn(200);
			});
		}
		if (originalPaginationHtml && paginationContainer.length > 0) {
			paginationContainer.stop(true, true).fadeOut(100, function () {
				$(this).html(originalPaginationHtml).fadeIn(150);
			});
		}
	});

	$('#exact-id-toggle').on('change', function () {
		var query = searchInput.val().trim();
		if (query.length >= 1) {
			clearTimeout(searchTimeout);
			if (currentRequest && currentRequest.readyState !== 4) {
				currentRequest.abort();
				currentRequest = null;
			}
			performSearch(query);
		}
	});
});

function printCupping(id, name) {
	if (!id) return false;
	if (typeof PrintTracker !== 'undefined' && typeof PrintTracker.printHijamaReceipt === 'function') {
		PrintTracker.printHijamaReceipt(id, name || '');
	}
	return false;
}
</script>
	
<?php
	include 'include/footer.php';
?>
