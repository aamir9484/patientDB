// input from history clear javescript
$(document).ready(function(){
	if (window.history.replaceState){
		window.history.replaceState( null, null, window.location.href );
	}
});


//scroll down to fixed top navbar
$(document).ready(function(){
	$(window).bind('scroll', function() {
			if ($(window).scrollTop() > 100) {
				$('.main-nav').addClass('fixed-top');
				document.getElementById("my-div").style.backgroundColor = "white";
			}
			else {
				$('.main-nav').removeClass('fixed-top');
			}
	});
});

//navigation bar
$(document).ready(function() {
	$('.menu').click(function() {
		$('.navs').toggleClass('show');
		$('.mirror').toggleClass('show');
	});
	$('.mirror').click(function() {
		$('.navs').removeClass('show');
		$('.mirror').removeClass('show');
	});
	$('.user').click(function() {
		$('.drop').toggleClass('show');
	});
	$('.show-contacts').click(function() {
		$('.res-contact').toggleClass('d-none');
	});
	$('.noti').click(function() {
		$('.dropy').toggleClass('d-none');
	});
	
	/* dropdown show on top when table responsive */
		
		// $('.table-responsive').on('show.bs.dropdown', function () {
			 // $('.table-responsive').css( "overflow", "inherit" );
		// });

		// $('.table-responsive').on('hide.bs.dropdown', function () {
			 // $('.table-responsive').css( "overflow", "auto" );
		// })
});
// <table class="table table-bordered table-responsive-collapse">
		// <tr class="main-heading">
			// <td><b>Heading 1</b></td>
			// <td><b>Heading 2</b></td>
			// <td><b>Heading 3</b></td>
			// <td class="td-removeable"><b>Heading 4</b></td>
			// <td class="td-removeable"><b>Heading 5</b></td>
			// <td class="td-removeable"><b>Heading 6</b></td>
		// </tr>
		// <tr class="tr-row">
			// <td class="td-link">value 1</td>
			// <td>value 2</td>
			// <td>value 3</td>
			// <td class="td-removeable">1000</td>
			// <td class="td-removeable">200</td>
			// <td class="td-removeable">500</td>
		// </tr>
	// </table>
// table 1 responsive collapse
$(document).ready(function(){
		
		var $main_table			= '.table-responsive-collapse';
		var $main_heading 		= '.main-heading';
		var $main_heading2 		= '.main-heading2';
		var $tr_row 			= '.tr-row';
		var $td_link 			= '.td-link';
		var $td_removeable 		= '.td-removeable';
		var $dropdown_collapse 	= '.dropdownCollapse';
		
		var $button_id = 1;
		$(''+$main_table+' '+$td_link+'').each(function(){
			$(this).html('<div class="d-flex align-items-center"><a href="#0" class="btn-collapse mr-2 d-inline-block d-md-none fa fa-arrow-down" button-id="'+$button_id+'"></a><div class="w-100">'+$(this).html()+'</div></div>');
		$button_id++;
		});
		
		var $heading_count = 0;
		$(''+$main_table+' '+$main_heading+' '+$td_removeable+'').each(function(){
			$(this).addClass('d-md-table-cell d-none');
			$heading_count++;
		});
		var $heading_count = 0;
		$(''+$main_table+' '+$main_heading2+' '+$td_removeable+'').each(function(){
			$(this).addClass('d-md-table-cell d-none');
			$heading_count++;
		});
		
		var $removeable_id = 1;
		$(''+$main_table+' '+$tr_row+' '+$td_removeable+'').each(function(){
			$(this).addClass('d-md-table-cell d-none');
			$(this).addClass('removeable-id-'+$removeable_id+'');
			
			
			if($removeable_id == $heading_count){
				$removeable_id = 1;
			}else{
				$removeable_id++;
			}
		});
		
		var $tr_row_id = 1;
		$(''+$main_table+' '+$tr_row+'').each(function(){
			$(this).addClass('tr-row-id-'+$tr_row_id+'');
		$tr_row_id++;
		});
		
		var $div_row_id = 1;
		var $div_row = '';
		$(''+$main_table+' '+$main_heading+' '+$td_removeable+'').each(function(){
			$div_row += '<div class="d-flex align-items-center bg-light row-'+$div_row_id+'" style="border-bottom:1px solid #dddddd;"><div class="w-100 text-left py-1 px-2 data-heading"></div><div class="w-100 text-right py-1 px-2 position-relative data-value"></div></div>';
			$div_row_id++;
		});
			
		var $collapse_id = 1;
		$(''+$main_table+' '+$tr_row+'').each(function(){
			$(this).closest('tr').after('<tr class="dropdownCollapse d-md-none collapse-id-'+$collapse_id+'" style="display:none;"><td colspan="50" class="p-0">'+$div_row+'</td></tr>');
		$collapse_id++;
		});
		
		
		$(''+$main_table+' .btn-collapse').click(function() {
			var $this_button 	=	$(this);
			$this_button.toggleClass('selected');
			
			var $button_id = $this_button.attr("button-id");
			
			
			var $data_row_id = 1;
			$(''+$main_table+' '+$main_heading+' '+$td_removeable+'').each(function(){
				$(''+$main_table+' .collapse-id-'+$button_id+' .row-'+$data_row_id+' .data-heading').html($(this).html());
			$data_row_id++;
			});
			
			var $data_row_id = 1;
			$(''+$main_table+' '+$tr_row+'.tr-row-id-'+$button_id+' '+$td_removeable+'').each(function(){
				$(''+$main_table+' .collapse-id-'+$button_id+' .row-'+$data_row_id+' .data-value').html($(this).html());
			$data_row_id++;
			});
		
			if ($('.collapse-id-'+$button_id+'').is(':visible')){
				$('.collapse-id-'+$button_id+'').fadeOut(500);
			}else{
				$(''+$main_table+' '+$dropdown_collapse+'').fadeOut(0);
				$('.collapse-id-'+$button_id+'').fadeIn(500);
			}
		});
		
});

// Theme: 7 PM dark / 7 AM light schedule + manual override until next boundary
(function(){
  function applyThemeIcon(){
    var btn = document.getElementById('themeToggle');
    if(!btn) return;
    var dark = document.documentElement.getAttribute('data-theme') === 'dark';
    btn.innerHTML = dark ? '<i class="fa fa-sun-o" aria-hidden="true"></i>'
                         : '<i class="fa fa-moon-o" aria-hidden="true"></i>';
  }
  document.addEventListener('click', function(e){
    if(e.target.closest && e.target.closest('#themeToggle')){
      var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
      var next = isDark ? 'light' : 'dark';
      if (window.AppTheme) window.AppTheme.setManual(next);
      applyThemeIcon();
    }
  });
  document.addEventListener('DOMContentLoaded', applyThemeIcon);
  setInterval(function(){
    if (window.AppTheme && window.AppTheme.tickBoundary()) applyThemeIcon();
  }, 60000);
})();

// Theme schedule modal handling
(function(){
	function _getSchedule(){
		try{ var raw = localStorage.getItem('themeSchedule'); if(raw) return JSON.parse(raw);}catch(e){}
		return { light: '07:00', dark: '19:00' };
	}
	function _setSchedule(obj){
		try{ localStorage.setItem('themeSchedule', JSON.stringify(obj)); }catch(e){}
	}

	document.addEventListener('DOMContentLoaded', function(){
		var btn = document.getElementById('themeScheduleBtn');
		if (!btn) return;
		btn.addEventListener('click', function(){
			var sched = _getSchedule();
			var $modal = $('#themeScheduleModal');
			$modal.find('#lightTime').val(sched.light);
			$modal.find('#darkTime').val(sched.dark);
			$modal.find('#applyNow').prop('checked', false);
			$modal.modal('show');
		});

		$('#saveThemeSchedule').on('click', function(){
			var $modal = $('#themeScheduleModal');
			var light = $modal.find('#lightTime').val() || '07:00';
			var dark = $modal.find('#darkTime').val() || '19:00';
			_setSchedule({ light: light, dark: dark });
			if ($modal.find('#applyNow').is(':checked')){
				if (window.AppTheme) window.AppTheme.clearManualAndApplySchedule();
			}
			$modal.modal('hide');
			// update theme toggle icon to reflect current theme
			var tbtn = document.getElementById('themeToggle');
			if (tbtn){
				var darkNow = document.documentElement.getAttribute('data-theme') === 'dark';
				tbtn.innerHTML = darkNow ? '<i class="fa fa-sun-o" aria-hidden="true"></i>' : '<i class="fa fa-moon-o" aria-hidden="true"></i>';
			}
		});
	});
})();


