<?php
	include 'config.php';
	include 'functions.php';
	
	$drop = $_GET['drop'];
	$drop = $_GET['drop'];
	
	$noti_sale	= "Select * from sale where notification = '0'";
	$res_noti_sale	= mysqli_query($con, $noti_sale);
	$noti_total = mysqli_num_rows($res_noti_sale);
	if($drop == 'data'){
		echo '<a href="sale-management.php" class="text-left d-block border-bottom py-2 px-2">Your have a <b id="noti">'.$noti_total.'</b> new sale</a>';
	}else if($drop == 'data' and $noti_total > 0){
		echo '<a class="text-left d-block border-bottom py-2 px-2">Your have a <b id="noti">0</b> new sale</a>';
	}
	if($drop == 'num' and $noti_total > 0){
		echo '<span class="dropi">';
			if($noti_total < 99){echo $noti_total;}
			else{echo '+99';}
		echo'</span>';
	}else if($drop == 'num' and $noti_total > 0){
		echo '';
	}
?>