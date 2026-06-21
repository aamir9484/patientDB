	
<?php
    include_once 'script.php';
?>

		</div>
	</li>
<ul>
<?php
	echo error_msg($error);
?>


<div class="mirror"><i class="fa fa-close p-3 text-danger fa-2x"></i></div>

<div id="print-pending-banner" class="print-notify-card d-none" role="alert" aria-live="polite"></div>
<div id="print-tracker-toast" class="print-tracker-toast" aria-live="polite"></div>

<?php include 'include/lock-screen.php'; ?>
</body>
</html>