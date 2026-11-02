/**
 * Reports page — fast client render from JSON API.
 */
(function (window, $) {
	'use strict';

	var state = {
		reportType: 'daily',
		dateRange: 'monthly',
		startDate: '',
		endDate: '',
		activityEnd: '',
		page: 1,
		q: '',
		reqSeq: 0
	};

	function ymd(d) {
		var y = d.getFullYear();
		var m = String(d.getMonth() + 1).padStart(2, '0');
		var day = String(d.getDate()).padStart(2, '0');
		return y + '-' + m + '-' + day;
	}

	function parseYmd(s) {
		var p = String(s || '').split('-');
		if (p.length !== 3) return new Date();
		return new Date(Number(p[0]), Number(p[1]) - 1, Number(p[2]));
	}

	function escapeHtml(str) {
		return String(str == null ? '' : str)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}

	function money(n) {
		n = Number(n) || 0;
		return n.toLocaleString('en-US', { maximumFractionDigits: 0 });
	}

	function initials(name) {
		var parts = String(name || '').trim().split(/\s+/).filter(Boolean);
		if (!parts.length) return '?';
		if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
		return (parts[0].charAt(0) + parts[1].charAt(0)).toUpperCase();
	}

	function tone(seed) {
		var tones = ['a', 'b', 'c', 'd', 'e', 'f'];
		var n = 0;
		var s = String(seed || '');
		for (var i = 0; i < s.length; i++) n = (n + s.charCodeAt(i) * (i + 1)) % 997;
		return tones[n % tones.length];
	}

	function calculateDateRange(range) {
		var end = parseYmd(state.activityEnd);
		var start = new Date(end.getTime());
		if (range === 'weekly') start.setDate(end.getDate() - 6);
		else if (range === 'fortnightly') start.setDate(end.getDate() - 13);
		else if (range === 'monthly') start.setDate(end.getDate() - 29);
		else if (range === 'today') { /* same */ }
		else return { start: state.startDate, end: state.endDate };
		return { start: ymd(start), end: ymd(end) };
	}

	function toggleDateFields() {
		var isCustom = $('#quickDateRange').val() === 'custom';
		$('#startDateContainer, #endDateContainer, #applyButtonContainer').toggleClass('d-none', !isCustom);
	}

	function skeletonHtml() {
		return '<div class="rp-skeleton"><div class="rp-skel-stats"><span></span><span></span><span></span><span></span></div><div class="rp-skel-feed"><span></span><span></span><span></span><span></span><span></span></div></div>';
	}

	function chipFor(p, type) {
		if (type === 'vip') {
			return p.paid > 0
				? '<span class="rp-chip rp-chip--money">Rs ' + money(p.paid) + '</span>'
				: '<span class="rp-chip rp-chip--vip">VIP</span>';
		}
		if (type === 'paid') {
			return '<span class="rp-chip rp-chip--money">Rs ' + money(p.paid) + '</span>';
		}
		if (p.paid > 0) return '<span class="rp-chip rp-chip--money">Rs ' + money(p.paid) + '</span>';
		if (p.vip) return '<span class="rp-chip rp-chip--vip">VIP</span>';
		return '<span class="rp-chip rp-chip--muted">—</span>';
	}

	function visitLabel(type) {
		if (type === 'vip') return 'VIP دورے';
		if (type === 'paid') return 'ادائیگیاں';
		return 'دورے';
	}

	function render(data) {
		var type = data.report_type || state.reportType;
		var stats = data.stats || [];
		var patients = data.patients || [];
		var html = '';

		html += '<div class="rp-meta-bar">';
		html += '<div class="rp-meta urdu"><i class="fa fa-calendar"></i><span>' + escapeHtml(data.range_label || '') + '</span>';
		html += '<span class="rp-meta-sep">·</span><span>' + money(data.total_count || 0) + ' نتائج</span>';
		if (data.ms != null) html += '<span class="rp-meta-sep">·</span><span class="rp-meta-fast">' + data.ms + ' ms</span>';
		html += '</div></div>';

		html += '<div class="rp-stats rp-stats--' + stats.length + '">';
		for (var i = 0; i < stats.length; i++) {
			var s = stats[i];
			html += '<article class="rp-stat rp-stat--' + escapeHtml(s.mod) + '">';
			html += '<span class="rp-stat-ico"><i class="fa ' + escapeHtml(s.ico) + '"></i></span>';
			html += '<span class="rp-stat-label">' + escapeHtml(s.label) + '</span>';
			html += '<span class="rp-stat-value">' + escapeHtml(s.value) + '</span>';
			html += '<span class="rp-stat-hint">' + escapeHtml(s.hint) + '</span>';
			html += '</article>';
		}
		html += '</div>';

		if (!patients.length) {
			html += '<div class="rp-empty"><i class="fa fa-inbox"></i><p class="urdu mb-0">اس فلٹر میں کوئی نتیجہ نہیں ملا</p></div>';
			$('#report-results-container').html(html);
			return;
		}

		html += '<div class="rp-feed">';
		html += '<div class="rp-feed-head urdu"><div><h3>' + escapeHtml(data.feed_title || 'فہرست') + '</h3>';
		html += '<p class="rp-feed-hint">تفصیل کے لیے کلک کریں</p></div>';
		html += '<span class="rp-feed-count">' + money(data.total_count) + '</span></div>';
		html += '<div class="rp-feed-body">';

		for (var j = 0; j < patients.length; j++) {
			var p = patients[j];
			var name = p.name || ('#' + p.id);
			var t = tone(p.id + name);
			var vipBadge = p.vip ? '<span class="rp-chip rp-chip--vip rp-chip--inline">VIP</span>' : '';
			html += '<button type="button" class="rp-row report-row" data-patient-id="' + p.id + '" data-patient-name="' + escapeHtml(name) + '" data-report-type="' + escapeHtml(type) + '" data-start="' + escapeHtml(data.start_date) + '" data-end="' + escapeHtml(data.end_date) + '">';
			html += '<span class="rp-avatar rp-avatar--' + t + '">' + escapeHtml(initials(name)) + '</span>';
			html += '<span class="rp-row-main">';
			html += '<span class="rp-row-top"><span class="rp-row-title urdu">' + vipBadge + escapeHtml(name) + '</span>' + chipFor(p, type) + '</span>';
			html += '<span class="rp-row-sub urdu">' + escapeHtml(p.dece || '—') + '</span>';
			html += '<span class="rp-row-meta">';
			html += '<span><i class="fa fa-phone"></i> ' + escapeHtml(p.cell || '—') + '</span>';
			html += '<span><i class="fa fa-heartbeat"></i> ' + money(p.visits) + ' ' + visitLabel(type) + '</span>';
			html += '<span><i class="fa fa-calendar-o"></i> ' + escapeHtml(p.last || '—') + '</span>';
			html += '</span></span>';
			html += '<span class="rp-row-go"><i class="fa fa-angle-left"></i></span>';
			html += '</button>';
		}
		html += '</div>';

		if (data.total_pages > 1) {
			html += '<div class="rp-pager urdu">';
			html += '<button type="button" class="rp-page-btn" data-page="' + (data.page - 1) + '"' + (data.page <= 1 ? ' disabled' : '') + '><i class="fa fa-angle-right"></i> پچھلا</button>';
			html += '<span class="rp-page-info">صفحہ ' + data.page + ' / ' + data.total_pages + '</span>';
			html += '<button type="button" class="rp-page-btn" data-page="' + (data.page + 1) + '"' + (data.page >= data.total_pages ? ' disabled' : '') + '>اگلا <i class="fa fa-angle-left"></i></button>';
			html += '</div>';
		}
		html += '</div>';

		$('#report-results-container').html(html);
	}

	function loadReportData() {
		var seq = ++state.reqSeq;
		$('#report-results-container').html(skeletonHtml());

		$.ajax({
			url: 'api/reports-data.php',
			method: 'GET',
			dataType: 'json',
			data: {
				type: state.reportType,
				range: state.dateRange,
				start: state.startDate,
				end: state.endDate,
				page: state.page,
				limit: 50,
				q: state.q
			},
			success: function (response) {
				if (seq !== state.reqSeq) return;
				if (response && response.status) {
					if (response.start_date) state.startDate = response.start_date;
					if (response.end_date) state.endDate = response.end_date;
					if (response.activity_end) state.activityEnd = response.activity_end;
					state.page = response.page || 1;
					render(response);
				} else {
					$('#report-results-container').html(
						'<div class="rp-empty rp-empty--error"><i class="fa fa-exclamation-triangle"></i><p class="urdu mb-0">' +
						escapeHtml((response && response.message) || 'خطا: ڈیٹا لوڈ نہیں ہو سکا') + '</p></div>'
					);
				}
			},
			error: function () {
				if (seq !== state.reqSeq) return;
				$('#report-results-container').html(
					'<div class="rp-empty rp-empty--error"><i class="fa fa-exclamation-triangle"></i><p class="urdu mb-0">خطا: سرور سے رابطہ قائم نہیں ہو سکا</p></div>'
				);
			}
		});
	}

	function showPatientDetails(patientId, reportType, startDate, endDate, patientName) {
		var modal = $('#patientDetailModal');
		var fallbackTitle = patientName ? (patientName + ' - مریض کی تفصیل') : 'مریض کی تفصیل';
		modal.find('.modal-title').text(fallbackTitle);
		modal.find('.modal-body').html('<div class="py-5 text-center"><i class="fa fa-spinner fa-spin fa-2x text-primary mb-3"></i><p class="urdu mb-0">تفصیل لوڈ ہو رہی ہے...</p></div>');
		modal.modal('show');

		$.ajax({
			url: 'api/report-patient-details.php',
			method: 'POST',
			dataType: 'json',
			data: {
				patient_id: patientId,
				report_type: reportType,
				start_date: startDate,
				end_date: endDate
			},
			success: function (response) {
				if (response && response.status) {
					if (response.title) modal.find('.modal-title').text(response.title);
					modal.find('.modal-body').html(response.html);
				} else {
					modal.find('.modal-body').html('<div class="alert alert-warning urdu text-center mb-0">' + escapeHtml((response && response.message) || 'تفصیل دستیاب نہیں ہے') + '</div>');
				}
			},
			error: function () {
				modal.find('.modal-body').html('<div class="alert alert-danger urdu text-center mb-0">تفصیل لوڈ کرنے میں مسئلہ آیا</div>');
			}
		});
	}

	function bind() {
		toggleDateFields();

		$('.rp-tab').on('click', function () {
			state.reportType = $(this).data('report-type');
			state.page = 1;
			$('.rp-tab').removeClass('active');
			$(this).addClass('active');
			loadReportData();
		});

		$('#quickDateRange').on('change', function () {
			state.dateRange = $(this).val();
			var dates = calculateDateRange(state.dateRange);
			state.startDate = dates.start;
			state.endDate = dates.end;
			if (state.dateRange === 'custom') {
				$('#startDate').val(state.startDate);
				$('#endDate').val(state.endDate);
			}
			toggleDateFields();
			if (state.dateRange !== 'custom') {
				state.page = 1;
				loadReportData();
			}
		});

		$('#applyFiltersBtn').on('click', function () {
			state.dateRange = 'custom';
			state.startDate = $('#startDate').val();
			state.endDate = $('#endDate').val();
			if (!state.startDate || !state.endDate) {
				alert('براہ کرم تاریخ منتخب کریں');
				return;
			}
			if (new Date(state.startDate) > new Date(state.endDate)) {
				alert('شروع کی تاریخ آخر تاریخ سے زیادہ نہیں ہونی چاہیے');
				return;
			}
			state.page = 1;
			loadReportData();
		});

		var searchTimer;
		$('#rpSearch').on('input', function () {
			var val = $(this).val();
			clearTimeout(searchTimer);
			searchTimer = setTimeout(function () {
				state.q = val;
				state.page = 1;
				loadReportData();
			}, 280);
		});

		$('#report-results-container').on('click', '.report-row', function () {
			var $row = $(this);
			var patientId = $row.data('patient-id');
			if (!patientId) return;
			showPatientDetails(
				patientId,
				$row.data('report-type') || state.reportType,
				$row.data('start') || state.startDate,
				$row.data('end') || state.endDate,
				$row.data('patient-name') || ''
			);
		});

		$('#report-results-container').on('click', '.rp-page-btn', function () {
			var p = Number($(this).data('page'));
			if (!p || $(this).prop('disabled')) return;
			state.page = p;
			loadReportData();
			$('html, body').animate({ scrollTop: $('#report-results-container').offset().top - 80 }, 200);
		});
	}

	window.ReportsPage = {
		init: function (opts) {
			state.reportType = opts.reportType || 'daily';
			state.dateRange = opts.dateRange || 'monthly';
			state.startDate = opts.startDate || '';
			state.endDate = opts.endDate || '';
			state.activityEnd = opts.activityEnd || '';
			$(function () {
				bind();
				loadReportData();
			});
		}
	};
})(window, jQuery);
