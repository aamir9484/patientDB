<?php
	require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';

	// Fetching patient id
	$cupping_id = $_GET['cupping_id'];
?>      

<div class="row py-3 mt-1 align-items-center justify-content-center">
	<div class="col-6 text-right">
		<button type="button" class="btn btn-primary btn-sm px-3 py-1 shadow" onclick="printReceipt()">Print</button>
	</div>
</div>

<div class="row profile justify-content-center">
	<div class="col-md-6 mb-2">
		<div class="card card-body border-0 full-shadow mb-3">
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
						<?php
							// Fetching patient data
							$pQ = "SELECT * FROM cupping where id = '$cupping_id'";
							$pQR = mysqli_query($connection_database, $pQ);
							if(mysqli_num_rows($pQR) > 0 ){
								while($row = mysqli_fetch_assoc($pQR)){
									$name			= $row['name'];
									$cell			= $row['cell'];
									$reason			= $row['reason'];
									$totalcup		= $row['total_cup'];
									$moonDay		= $row['moon_day'];
									$hajama_time	= date('h:i:s', strtotime($row['hajama_time']));
									$address		= $row['address'];
									$date			= date('d-m-Y', strtotime($row['date']));


									if(empty($age)){$age = 'N/A';}
									if(empty($cell)){$cell = 'N/A';}
									if(empty($address)){$address = 'N/A';}
									if(empty($cond)){$cond = 'N/A';}
									if(empty($date)){$date = 'N/A';}
								}
							}
						?>
						<table class="h6 table mb-3 text-right apna-table">
							<tr>
								
								<td class="border-0 py-0 urdu"><?php echo $cell;?></td>
								<td class="border-0 py-0 urdu">فون:</td>	

								<td class="border-0 py-0 urdu"><?php echo $name;?></td>
								<td class="border-0 py-0 urdu">نام:</td>
							</tr>
						</table>
						<table class="h6 table mb-3 text-right">
							<tr>
								<td class="border-0 py-0 urdu"><?php echo $hajama_time;?></td>
								<td class="border-0 py-0 urdu">وقت حجامہ:</td>
								
								<td class="border-0 py-0 urdu"><?php echo $date;?></td>
								<td class="border-0 py-0 urdu">تاریخ:</td>

								<td class="border-0 py-0 urdu"><?php echo $reason;?></td>
								<td class="border-0 py-0 urdu">مقصد حجامہ:</td>
								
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
								<td class="urdu">تعداد کپ</td>
								<td class="urdu">رقم</td>
								<td class="urdu">اگلی تاریخ</td>
							</tr>
							<?php
							
							// Fetching prescription data
							$pvQ = "SELECT * FROM cupping_visit WHERE cupping_id = '$cupping_id' ORDER BY id DESC LIMIT 1";
							$pvQR = mysqli_query($connection_database, $pvQ);
							if (mysqli_num_rows($pvQR) > 0) {
								while ($visitR = mysqli_fetch_assoc($pvQR)) {
									$tCup 			= $visitR['total_cup'];
									$visitAmount	= $visitR['amount'];
									$nextVisit 		= $visitR['next_visit'];
									
									echo '<tr>
										<td class="urdu">'.$cupping_id.'</td>
										<td class="urdu">'.$tCup.'</td>
										<td class="urdu">'.$visitAmount.'</td>
										<td class="urdu">'.$nextVisit.'</td>
									</tr>';
								}
							} else {
								// Fallback to data from cupping table
								echo '<tr>
									<td class="urdu">'.$cupping_id.'</td>
									<td class="urdu">'.$totalcup.'</td>
									<td class="urdu">0</td>
									<td class="urdu">--</td>
								</tr>';
							}

							?>
						</table>
					</div>
					<div class="footNote font-10 mb-2">Chinioti Shifa Khana And Al-Hajama Center .</div>
					<div class="authNote font-10 mb-0">Hakeem Sarfraz Ahmad Faisal</div>
					</div>
				</div>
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
    <div class="authNote font-10 mb-0">Hakeem Sarfraz Ahmad Faisal</div>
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