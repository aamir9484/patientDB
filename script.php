
	<script type="text/javascript" src="<?php echo $url_domain;?>/js/lightcase.js"></script>
	<script type="text/javascript" src="<?php echo $url_domain;?>/js/jquery.events.touch.js"></script>
	<script type="text/javascript" src="<?php echo $url_domain;?>/js/owl.carousel.js"></script>
	<script type="text/javascript" src="<?php echo $url_domain;?>/js/customize.js"></script>
	
<script>
	//other tooltip

	$(function () {
	  $('[data-toggle="tooltip"]').tooltip()
	})

	//model show on top
	$(document).on('show.bs.modal', '.modal', function () {
		$(this).appendTo('body');
	});

</script>
