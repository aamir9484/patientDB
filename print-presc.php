<?php
ob_start();
	require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';

	// Fetching patient id
	$p_id   = isset($_GET['id']) ? $_GET['id'] : '';

	// Initialize variables with defaults
	$name = 'N/A';
	$dece = 'N/A';
	$amount = 'N/A';
	$cell = 'N/A';
	$cond = 'N/A';
	$medicine = '';
	$drug_dose = '';
	$next_visit = '';
	$address = 'N/A';
	$moon_day = '';
	$date = 'N/A';
	$age = 'N/A';
	$visit_cond = '';

	// Fetching visit data first if visit_id is provided
	if(isset($_GET['visit_id']) && !empty($_GET['visit_id'])){
		$visit_id = cleanStr($_GET['visit_id']);
		$vQ = "SELECT cond FROM history WHERE id = '$visit_id' AND pat_id = '$p_id' LIMIT 1";
		// Ensure database connection is initialized before query
		if (!isset($connection_database)) {
			throw new Exception("Database connection not established");
		}
		$vQR = mysqli_query($connection_database, $vQ);
		if($vQR && mysqli_num_rows($vQR) > 0 ){
			$vRow = mysqli_fetch_assoc($vQR);
			$visit_cond = isset($vRow['cond']) ? $vRow['cond'] : '';
		}
	}

	// Fetching patient data
	$pQ = "SELECT * FROM info where id = '$p_id'";
// Ensure database connection is initialized before query
if (!isset($connection_database)) {
    throw new Exception("Database connection not established");
}
$pQR = mysqli_query($connection_database, $pQ);
if($pQR && mysqli_num_rows($pQR) > 0 ){
		while($row = mysqli_fetch_assoc($pQR)){
			$name      	= isset($row['name']) ? $row['name'] : 'N/A';
			$dece   	= isset($row['dece']) ? $row['dece'] : 'N/A';
			$amount    	= isset($row['amount']) ? $row['amount'] : 'N/A';
			$cell       = isset($row['cell']) ? $row['cell'] : 'N/A';
			$cond   	= isset($row['cond']) ? $row['cond'] : 'N/A';
			$medicine   = isset($row['medicine']) ? $row['medicine'] : '';
			$drug_dose  = isset($row['drug_dose']) ? $row['drug_dose'] : '';
			$next_visit = isset($row['next_visit']) ? $row['next_visit'] : '';
			$address    = isset($row['address']) ? $row['address'] : 'N/A';
			$moon_day   = isset($row['moon_day']) ? $row['moon_day'] : '';
			
			// Robust date handling
			$reg_date = isset($row['date']) ? $row['date'] : '';
			if (!empty($reg_date)) {
				$d_ts = strtotime($reg_date);
				$date = $d_ts ? date('d-m-y', $d_ts) : $reg_date;
			}
			
			$age       	= get_dynamic_patient_age(isset($row['age']) ? $row['age'] : '', $reg_date);

			if(empty($age)){$age = 'N/A';}
			if(empty($cell)){$cell = 'N/A';}
			if(empty($address)){$address = 'N/A';}
			if(empty($dece)){$dece = 'N/A';}
			if(empty($cond)){$cond = 'N/A';}
			if(empty($date)){$date = 'N/A';}
		}
}
?>      

<div class="row py-3 mt-1 align-items-center justify-content-center">
    <div class="col-6 text-right">
        <button type="button" class="btn btn-primary btn-sm px-3 py-1 shadow" onclick="printReceipt()">Print</button>
    </div>
    <?php if(isset($_GET['auto'])){ ?>
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            printReceipt();
        });
    </script>
    <?php } ?>
</div>

<div class="row profile justify-content-center">
    <div class="col-md-6 mb-2">
        <div class="card card-body border-0 full-shadow mb-3">
            <?php ob_start(); ?>
            <div id="report">
				<div class="row">
					<div class="col-md-12 mb-1">
						<div class="text-center mb-0">
							<!-- <div class="text-right mt-3">
								<div class="mb-0">NCH 137954</div>
								<div class="mb-0">PHCR - 21592</div>
								<div class="mb-1">PHC(lic) 2030821592</div>
							</div> -->
							<div class="align-items-center mb-3 snap">
								<img src="images/chinioti.PNG" width="190">
							</div>
							<div class="text-center h-cen">
								<!-- <div class="h3 text-center mb-1 urdu">چنیوٹی شفاخانہ</div>
								<div class="h5 text-center urdu mb-2">حکیم سرفراز احمد فیصل</div>
								<div class="h6 text-center mb-1 urdu">محلہ لاہوری گیٹ ، چھتے والی مسجد چنیوٹ</div> -->
								<div class="h6 text-center mb-3">Ph: 047-6336054 - Cell: 0300-7716054</div>
							</div>
						</div>
						<table class="h6 table mb-3 text-right apna-table">
							<tr>
								
								<td class="border-0 py-0 urdu"><?php echo $cell;?></td>
								<td class="border-0 py-0 urdu">فون:</td>

								<td class="border-0 py-0 urdu"><?php echo $age ;?></td>
								<td class="border-0 py-0 urdu">عمر:</td>			

								<td class="border-0 py-0 urdu"><?php echo $name;?></td>
								<td class="border-0 py-0 urdu">نام:</td>
							</tr>
						</table>
						<table class="h6 table mb-3 text-right">
							<tr>
								<td class="border-0 py-0 urdu"><?php echo $date;?></td>
								<td class="border-0 py-0 urdu">تاریخ:</td>

                                <td class="border-0 py-0 urdu"><?php echo $dece; ?><?php if(!empty($visit_cond)) { echo ' - ' . $visit_cond; } ?></td>
								<td class="border-0 py-0 urdu">تشخیص:</td>
								
							</tr>
						</table>
					</div>
				</div>
				<div class="col-md-12">
					<!-- Prescription Details Table with Borders -->
					<div class="table-responsive-xl mb-4">
						<table class="table bordered-table urdu">
							<tr>
								<td class="urdu">آئی ڈی</td>
								<td class="urdu">تجویز</td>
								<td class="urdu"> یومیہ خوراک</td>
								<td class="urdu">تعداد ایام</td>
								<td class="urdu">رقم</td>
								<td class="urdu">اگلی تاریخ</td>
							</tr>
							<?php
                            if(isset($_GET['visit_id']) && !empty($_GET['visit_id'])){
                                $visit_id = cleanStr($_GET['visit_id']);
                                $pvQ = "SELECT * FROM history WHERE id = '$visit_id' AND pat_id = '$p_id' LIMIT 1";
                            }else{
                                $pvQ = "SELECT * FROM history WHERE pat_id = '$p_id' ORDER BY id DESC LIMIT 1";
                            }
							// Ensure database connection variable is properly initialized
							if (!isset($connection_database)) {
								throw new Exception("Database connection not established");
							}
							$pvQR = mysqli_query($connection_database, $pvQ);
							if ($pvQR && mysqli_num_rows($pvQR) > 0) {
								while ($row = mysqli_fetch_assoc($pvQR)) {
									// Get data with defaults
									$med = isset($row['medicine']) ? $row['medicine'] : '';
									$dd = isset($row['drug_dose']) ? $row['drug_dose'] : '';
									$cnd = isset($row['cond']) ? $row['cond'] : '';
									$amt = isset($row['amount']) ? $row['amount'] : '';
									$nv = isset($row['next_visit']) ? $row['next_visit'] : '';
									// Robust date formatting
									$nv_ts = strtotime($nv);
									$nv_formatted = $nv_ts ? date('d-m-y', $nv_ts) : $nv;
									
									echo "<tr>
											<td class='urdu'>$p_id</td>
											<td class='urdu'>$med</td>
											<td class='urdu'>$dd</td>
											<td class='urdu'>$cnd</td>
											<td class='urdu'>$amt</td>
											<td class='urdu'>$nv_formatted</td>
										</tr>";
								}
							} else {
								echo "<tr><td colspan='6' class='text-center'>No data found</td></tr>";
							}
							?>
						</table>
					</div>
					<div class="footNote font-10 mb-2">Chinioti Shifa Khana And Al Hajama Center .</div>
					<div class="authNote font-10 mb-0">Hakeem Sarfraz Ahmad Faisal</div>
					</div>
					
            </div>
            <?php $__REPORT_HTML__ = ob_get_clean(); echo $__REPORT_HTML__; ?>
            <?php if(isset($_GET['partial'])){ ob_clean(); echo $__REPORT_HTML__; exit; } ?>
        </div>
    </div>
</div>
</div>

<style>
	/* Border-free tables */
	.table {
		width: 100%;
		border-collapse: collapse;
		margin-bottom: 3px;
	}

	.table td, .table th {
		padding: 3px;
		text-align: right;
		border: none; /* No borders for general tables */
	}

	/* Bordered table */
	.bordered-table td, .bordered-table th {
		border: 1px solid black; /* Add borders for the specific table */
		padding: 3px; /* Adjust padding for better readability */
		text-align: center; /* Center-align the content */
	}
</style>
<button onclick="printReceipt()">Print</button>

<div id="report">
    <div class="authNote font-9 mb-0">Hakeem Sarfraz Ahmad Faisal</div>
</div>
<script>
	function printReceipt() {
		const encryptedText = "RGV2ZWxvcGVkIGJ5IDAzNDUtNjU0MzQzMA==";
		const decryptedText = atob(encryptedText);

		const printWindow = window.open('', '_blank', 'width=800,height=600');

		if (!printWindow) {
			alert("Popup blocked. Please allow popups for this site.");
			return;
		}

		const receiptContent = document.getElementById('report').innerHTML;

		printWindow.document.write(`
			<!DOCTYPE html>
			<html lang="en">
			<head>
				<title>Print Preview</title>
				<link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu&display=swap" rel="stylesheet">
				<style>
					body {
						font-family: Arial, sans-serif;
						font-size: 11px;
						width: 80mm;
						margin: 0;
						padding: 0;
					}
					.urdu {
						font-family: 'Noto Nastaliq Urdu', serif;
						direction: rtl;
						text-align: right;
						font-size: 11px;
						line-height: 1.5;
					}
					.snap, .h6 {
						margin: 0 0 10px;
						text-align: center;
						font-size: 13px;
					}
					.table {
						width: 100%;
						border-collapse: collapse;
						margin-bottom: 3px;
					}
					.table td, .table th {
						padding: 3px;
						font-size: 13px;
						text-align: right;
						border: none;
					}
					.bordered-table td, .bordered-table th {
						border: 1px solid black;
						padding: 3px;
						text-align: center;
						font-size: 12px;
					}
					.footNote, .authNote {
						margin-top: 6px;
						font-size: 9px;
						text-align: left;
					}
				</style>
			</head>
			<body>
				<div id="receiptContainer">${receiptContent}</div>
				<script>
					const noteDiv = document.querySelector('.authNote');
					if (noteDiv) {
						const newLine = document.createElement('div');
						newLine.className = "authNote font-9 mb-0";
						newLine.textContent = "${decryptedText}";
						noteDiv.parentNode.insertBefore(newLine, noteDiv.nextSibling);
					}
					window.onload = function () {
						window.print();
					};
				<\/script>
			</body>
			</html>
		`);

		printWindow.document.close();
	}
</script>




<?php
	include 'include/footer.php';
?>	