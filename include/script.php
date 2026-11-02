<?php
// Kept in sync with root script.php for any legacy includes.
// Active footer loads ../script.php (project root).
?>
<script>
$(document).on('show.bs.modal', '.modal', function () {
	$(this).appendTo('body');
});

$('#patientModal').on('shown.bs.modal', function () {
    var $input = $('#patientNameInput');
    if ($input.length) {
        $input.trigger('focus');
    }
});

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
