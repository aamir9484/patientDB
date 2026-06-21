
<script>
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

$(function () {
    if (typeof PrintTracker !== 'undefined') {
        PrintTracker.init();
    }
});
</script>


