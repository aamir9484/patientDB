
<script>
	//other tooltip
	$(function () {
	  $('[data-toggle="tooltip"]').tooltip()
	})

	//model show on top
	$(document).on('show.bs.modal', '.modal', function () {
		$(this).appendTo('body');
	});

	// Autofocus patient name when add patient modal opens
	$('#patientModal').on('shown.bs.modal', function () {
		var $input = $('#patientNameInput');
		if ($input.length) {
			$input.trigger('focus');
		}
	});

	// Autofocus first input inside any shown collapse
	$(document).on('shown.bs.collapse', '.collapse', function () {
		var $first = $(this).find('input, textarea, select').filter(':visible').first();
		if ($first.length) {
			$first.trigger('focus');
		}
	});

	// ESC closes: print banner, patient modal, add-patient collapse; also blurs search
	document.addEventListener('keydown', function (e) {
		var isEsc = e.key === 'Escape' || e.keyCode === 27;
		if (!isEsc) return;

		var closedSomething = false;

		// 1) Print confirmation popup
		var printBanner = document.getElementById('print-pending-banner');
		if (printBanner && !printBanner.classList.contains('d-none') && printBanner.querySelector('#print-dismiss-btn, #print-now-btn')) {
			e.preventDefault();
			if (typeof PrintTracker !== 'undefined' && typeof PrintTracker.dismissPrompt === 'function') {
				PrintTracker.dismissPrompt();
			} else {
				var dismissBtn = document.getElementById('print-dismiss-btn');
				if (dismissBtn) dismissBtn.click();
				else {
					printBanner.classList.add('d-none');
					printBanner.innerHTML = '';
				}
			}
			closedSomething = true;
		}

		// 2) Add new patient modal
		if (typeof jQuery !== 'undefined' && jQuery('#patientModal').hasClass('show')) {
			e.preventDefault();
			jQuery('#patientModal').modal('hide');
			closedSomething = true;
		}

		// 3) Deactivate search bar (blur) when it is focused
		var searchInput = document.getElementById('live-search-input');
		if (searchInput && document.activeElement === searchInput) {
			e.preventDefault();
			searchInput.blur();
			closedSomething = true;
		}

		// 4) Close add new patient / visit collapse (works even when focus is inside its inputs)
		var collapseEl = document.getElementById('collapsetwo');
		if (collapseEl && collapseEl.classList.contains('show')) {
			e.preventDefault();
			if (typeof jQuery !== 'undefined' && jQuery.fn.collapse) {
				jQuery(collapseEl).collapse('hide');
			} else {
				collapseEl.classList.remove('show');
			}
			// Blur any focused field inside the collapse so it fully deactivates
			if (collapseEl.contains(document.activeElement) && document.activeElement.blur) {
				document.activeElement.blur();
			}
			closedSomething = true;
		}

		if (closedSomething) {
			e.stopPropagation();
		}
	}, true);

	$(function () {
		if (typeof PrintTracker !== 'undefined') {
			PrintTracker.init();
		}
	});
</script>
