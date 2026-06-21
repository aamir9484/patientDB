<?php

	$admin_user_id = $_SESSION['admin_id'];
	$dataArrayAdmin = selectQuery("SELECT * FROM admin where id = $admin_user_id");
	$short_name =  short_name($dataArrayAdmin['data']['0']['name']);

	if(isset($_POST['submitPatient']))
	{
        $name		= cleanStr($_POST['name']);
        $dece		= cleanStr($_POST['dece']);
        $age		= cleanStr($_POST['age']);
        $amount		= cleanStr($_POST['amount']);
        $cell		= cleanStr($_POST['cell']);
        $address	= cleanStr($_POST['address']);

        if(empty($name))
        $error[] = "Please type patient name == info-circle == danger";
       
        if(empty($dece))
		$error[] = "Please type patient disease == info-circle == danger";
	

		if(empty($error)){
			$insert = insert_and_update_data('insert', 'info', 
			array('name'		=> $name, 
				'dece'			=> $dece, 
				'age'			=> $age, 
				'cell'			=> $cell,				
				'address'		=> $address),'', 'picture', 'images/patients/', 'jpg,jpeg,png', '1000');
			if($insert == true){				
				$error[] = "Patient data successfully added";   
				//query
						 
				$query = "SELECT * from info order by id desc limit 1";
				$q_result = mysqli_query($connection_database, $query);
				if(mysqli_num_rows($q_result) >= 1){
	
					while($row= mysqli_fetch_assoc($q_result)){

						$patient_id = $row ['id'];
						
						location('patient_detail.php?paitient_id='.$patient_id.'&show=true');
					}
				}	
			}else{
				$error[] = "Something Went Wrong == exclamation-triangle  == danger";
			}	
		}
    }
?>

<div class="modal fade" id="patientModal" tabindex="-1" role="dialog" aria-labelledby="patientModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title urdu" id="patientModalLabel">مریض شامل کریں</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<form method="post" action="" class="row" enctype="multipart/form-data" dir="rtl">
                    <div class="col-lg-5 mb-3 text-right">
						<h5 class="urdu">مریض کا نام:</h5>
                        <input type="text" value="<?php echo $name;?>" name="name" id="patientNameInput" class="form-control bg-light urdu text-right">
					</div> 
					<div class="col-lg-7 mb-3 text-right">
						<h5 class="urdu">بیماری:</h5>
						<input type="text urdu" value="<?php echo $dece;?>" name="dece" class="form-control bg-light urdu text-right">
					</div>
					<div class="col-lg-4 mb-3 text-right">
						<h5 class="urdu">عمر:</h5>
						<input type="text" value="<?php echo $age;?>" name="age" class="form-control bg-light urdu text-right">
					</div>
					<div class="col-lg-8 mb-3 text-right">
						<h5 class="urdu">پتہ:</h5>
						<input type="text" value="<?php echo $address;?>" name="address" class="form-control bg-light urdu">
					</div>
					<div class="col-lg-6 mb-3 text-right">
						<h5 class="urdu">فون نمبر:</h5>
						<input type="text" value="<?php echo $cell;?>" name="cell" class="form-control bg-light">
					</div>
					
					<div class="col-lg-6 mb-3 text-right">
						<h5 class="urdu">تصویر:</h5>
						<input type="file" name="picture" class="form-control bg-light" style="font-size:10pt; padding:3px 3px;">
					</div>
					<div class="col-lg-12">
						<input type="submit" value="محفوظ کریں" name="submitPatient" class="urdu btn btn-sm btn-primary px-4">
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<ul class="header ">
	<li class="topbar">
		<div class="container">
			
			<div class="row pr-3 align-items-center">
				<div class="col-4">
					<button type="button"  class="btn menu d-md-none d-inline-block bg-primary text-white mt-3 mb-0" title="Backup"><i class="fa fa-bars"></i> </button>
				</div>
				
			</div>
					
		</div>
	</li>
	<li class="navs full-shadow" style="border-radius: 10px 10px 10px 10px;">
		<div class="w-100 px-3">
			<div class="logo text-center mt-3 position-relative">
				<img src="images/logo2.png" width="200">
            <div class="mt-3 d-flex justify-content-center" style="gap:8px;">
					<button id="themeToggle" class="theme-toggle" title="Toggle theme" style="position:static; box-shadow:none;">
						<i class="fa fa-moon-o" aria-hidden="true"></i>
					</button>
					<!-- Theme schedule settings button -->
					<button id="themeScheduleBtn" class="theme-schedule btn btn-light" title="Theme schedule settings" style="position:static; box-shadow:none;">
						<i class="fa fa-cog" aria-hidden="true"></i>
					</button>
					<button id="lockToggle" class="lock-toggle" title="Lock Application" onclick="lockApp()">
						<i class="fa fa-lock" aria-hidden="true"></i>
					</button>
				</div>
			</div>
			<div class="links">
				<a href="dashboard.php" class="mt-2 urdu font-16<?php if($url_file_name == 'dashboard.php'){echo ' active';}?> "><i class="fa fa-home pl-2"></i>ہوم</a>
				<a href="patients.php" class="urdu <?php if($url_file_name == 'patients.php' or $url_file_name == 'patient_detail.php' or $url_file_name == 'print-presc.php'){echo 'active';}?> "><i class="fa fa-users pl-2"></i>مریضوں کی ڈیٹابیس</a>
				<a href="#0" class="urdu" data-toggle="modal" data-target="#patientModal"><i class="fa fa-plus pl-2"></i>نیا مریض شامل کریں</a>
				<a href="medicines.php" class="urdu <?php if($url_file_name == 'medicines.php' or $url_file_name == 'empty_medicines.php' ){echo 'active';}?> "><i class="fa fa-medkit pl-2"></i>دوا کی ڈیٹابیس</a>
				<a href="cupping_DB.php" class="urdu <?php if($url_file_name == 'cupping_db.php' or $url_file_name == 'cupping_detail.php' or $url_file_name == 'print-hijama-presc.php'){echo 'active';}?> "><i class="fa fa-database pl-2"></i>کپنگ کی ڈیٹابیس</a>
				<a href="reports.php" class="urdu <?php if($url_file_name == 'reports.php'){echo 'active';}?> "><i class="fa fa-file-text pl-2"></i>رپورٹس</a>
				<a href="pirnt-external-presc.php" class="urdu <?php if($url_file_name == 'pirnt-external-presc.php'){echo 'active';}?> "><i class="fa fa-user pl-2"></i>مریض کا نام</a>
				<a href="profile.php" class="urdu <?php if($url_file_name == 'profile.php' ){echo 'active';}?> "><i class="fa fa-unlock pl-2"></i>پاس ورڈ تبدیل کریں</a>							
				<a href="logout.php" class="urdu <?php if($url_file_name == 'logout.php'){echo 'active';}?> text-warning"><i class="fa fa-sign-out pl-2 text-warning"></i>لاگ آؤٹ</a>
			</div>
		</div>
	</li>
	<li class="body" style="background: linear-gradient(45deg, #e0e7ff 25%, #a5b4fc 75%); width: 100%;">
	<div class="container h-100">

<!-- Theme Schedule Modal -->
<div class="modal fade" id="themeScheduleModal" tabindex="-1" role="dialog" aria-labelledby="themeScheduleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="themeScheduleModalLabel">Theme Schedule</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="themeScheduleForm">
					<div class="form-group">
						<label for="lightTime">Light mode starts at</label>
						<input type="time" class="form-control" id="lightTime" name="lightTime" required>
					</div>
					<div class="form-group">
						<label for="darkTime">Dark mode starts at</label>
						<input type="time" class="form-control" id="darkTime" name="darkTime" required>
					</div>
					<div class="form-group form-check">
						<input type="checkbox" class="form-check-input" id="applyNow">
						<label class="form-check-label" for="applyNow">Apply schedule now (clears manual override)</label>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<button type="button" id="saveThemeSchedule" class="btn btn-primary">Save</button>
			</div>
		</div>
	</div>
</div>
	
	