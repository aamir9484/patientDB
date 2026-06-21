<?php 
	require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';
	$getUrlId = $_GET['change'];
	
	
	if(isset($_POST['change_password'])){
		$old_password	=	salt($_POST['old_password']);
		$n_password		=	$_POST['new_password'];
		
			if($dataArrayAdmin['data']['0']['password'] == $old_password){
				salt($new_password);
				if(!empty($n_password)){
						
					$new_password =	salt($n_password);
						
					$update = "update admin set password='$new_password' where id = '1'";
				
					mysqli_query($connection_database, $update);
					
					$error[] = "Your Password Successfully Changed";
					
				}else{
					$error[] = "Please Type New Password == info  == danger";
				}
			}else{
				$error[] = "Old password is invalid == exclamation-triangle  == danger";
			}
			
		}
	
?>

<section class="login1 h-100">
	<div class="container h-100">
		<div class="row  h-100 align-items-center justify-content-center">
			<div class="col-md-4 col-sm-12">
				<div class="card p-3 bg-trans">
					<h4 class=" mb-4">Change Password</h4>
					<form class="row" method="post" action="">
						<div class="col-md-12 mb-3">
							<p class="mb-1 text-uppercase font-weight-bold">Enter Old Passowrd</p>
							<input type="password" name="old_password" required placeholder="Enter Old Passowrd" class="form-control form_eng p-2">
						</div>
					
						<div class="col-md-12 mb-3">
							<p class="mb-1 text-uppercase font-weight-bold">Enter New Password</p>
							<input type="password" name="new_password" required placeholder="Enter New Password" class="form-control form_eng p-2">
						</div>
						<div class="col-md-12 text-right">
							<input type="submit" name="change_password" value="Change Password" class="btn btn-primary btn-sm">
						</div>
					</form>
				</div>
			 </div>
		</div>
	</div>
	
</section>
<?php
	include 'include/footer.php';
?>