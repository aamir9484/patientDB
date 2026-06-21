/**
 * Client-side print status tracker (sessionStorage, no DB).
 * Tracks whether a print command was issued after saving a visit.
 */
var PrintTracker = (function () {
	var STORAGE_KEY = 'pendingPrints';
	var PRINT_STYLES =
		'@media print { body{margin:0;} } ' +
		'body{font-family:Arial,sans-serif;font-size:11px;width:80mm;margin:0} ' +
		'.urdu{font-family:\'Noto Nastaliq Urdu\',serif;direction:rtl;text-align:right;font-size:11px;line-height:1.5} ' +
		'.snap,.h6{margin:0 0 10px;text-align:center;font-size:13px} ' +
		'.table{width:100%;border-collapse:collapse;margin-bottom:3px} ' +
		'.table td,.table th{padding:3px;font-size:13px;text-align:right;border:none} ' +
		'.bordered-table td,.bordered-table th{border:1px solid #000;padding:3px;text-align:center;font-size:12px} ' +
		'.footNote,.authNote{margin-top:6px;font-size:9px;text-align:left}';

	function load() {
		try {
			return JSON.parse(sessionStorage.getItem(STORAGE_KEY)) || [];
		} catch (e) {
			return [];
		}
	}

	function save(list) {
		try {
			sessionStorage.setItem(STORAGE_KEY, JSON.stringify(list));
		} catch (e) {}
	}

	function jobKey(patientId, visitId) {
		return String(patientId) + '-' + (visitId ? String(visitId) : 'latest');
	}

	function markPending(patientId, visitId, patientName) {
		if (!patientId) return;
		var id = jobKey(patientId, visitId);
		var list = load().filter(function (p) { return p.id !== id; });
		list.unshift({
			id: id,
			patientId: String(patientId),
			visitId: visitId ? String(visitId) : null,
			patientName: patientName || '',
			status: 'pending',
			createdAt: Date.now()
		});
		save(list);
		renderBanner();
		highlightPendingRows();
	}

	function findJob(patientId, visitId) {
		var key = jobKey(patientId, visitId);
		return load().find(function (p) { return p.id === key; }) || null;
	}

	function updateStatus(patientId, visitId, status) {
		var key = jobKey(patientId, visitId);
		var list = load();
		var updated = false;
		list = list.map(function (p) {
			if (p.id === key) {
				updated = true;
				return Object.assign({}, p, { status: status });
			}
			return p;
		});
		if (updated) {
			save(list);
			renderBanner();
			highlightPendingRows();
		}
	}

	function markSent(patientId, visitId, patientName) {
		var job = findJob(patientId, visitId);
		if (job) {
			updateStatus(patientId, visitId, 'sent');
			showToast(
				'info',
				'پرنٹ کمانڈ بھیج دی گئی',
				'Print dialog opened',
				patientName || (job.patientName || '')
			);
		} else {
			showToast(
				'reprint',
				'دوبارہ پرنٹ بھیج دیا گیا',
				'Reprint command sent',
				patientName || ''
			);
		}
	}

	function markDone(patientId, visitId, silent, patientName) {
		var job = findJob(patientId, visitId);
		var key = jobKey(patientId, visitId);
		var list = load().filter(function (p) { return p.id !== key; });
		save(list);
		renderBanner();
		highlightPendingRows();
		if (!silent) {
			if (job) {
				showToast(
					'success',
					'پرنٹ مکمل',
					'Print dialog closed',
					patientName || job.patientName || ''
				);
			} else {
				showToast(
					'reprint-done',
					'دوبارہ پرنٹ مکمل',
					'Reprint finished',
					patientName || ''
				);
			}
		}
	}

	function getActivePending() {
		return load().find(function (p) {
			return p.status === 'pending' || p.status === 'sent';
		});
	}

	function escapeHtml(str) {
		return String(str)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}

	function showToast(type, urduMsg, englishMsg, patientName) {
		var container = document.getElementById('print-tracker-toast');
		if (!container) {
			container = document.createElement('div');
			container.id = 'print-tracker-toast';
			container.className = 'print-tracker-toast';
			container.setAttribute('aria-live', 'polite');
			document.body.appendChild(container);
		}

		var iconMap = {
			success: 'fa-check-circle',
			info: 'fa-info-circle',
			danger: 'fa-exclamation-circle',
			warning: 'fa-exclamation-triangle',
			reprint: 'fa-print',
			'reprint-done': 'fa-check-circle'
		};

		var safeName = patientName ? escapeHtml(patientName) : '';

		var toast = document.createElement('div');
		toast.className = 'print-notify-toast print-notify-toast--' + type;
		toast.innerHTML =
			'<span class="print-notify-toast-icon"><i class="fa ' + (iconMap[type] || 'fa-print') + '"></i></span>' +
			'<div class="print-notify-toast-body">' +
				'<p class="urdu print-notify-toast-title mb-0">' + urduMsg + '</p>' +
				(safeName ? '<p class="urdu print-notify-toast-name mb-0">' + safeName + '</p>' : '') +
				'<small class="print-notify-toast-sub">' + englishMsg + '</small>' +
			'</div>';

		container.appendChild(toast);

		setTimeout(function () {
			toast.classList.add('print-notify-toast-hide');
			setTimeout(function () {
				if (toast.parentNode) toast.parentNode.removeChild(toast);
			}, 450);
		}, 3800);
	}

	function renderBanner() {
		var el = document.getElementById('print-pending-banner');
		if (!el) return;

		var pending = getActivePending();
		if (!pending) {
			el.classList.remove('print-notify-card--show');
			el.className = 'print-notify-card d-none';
			el.innerHTML = '';
			return;
		}

		el.classList.remove('d-none');
		var isSent = pending.status === 'sent';
		el.className = 'print-notify-card ' +
			(isSent ? 'print-notify-card--sent' : 'print-notify-card--pending');

		var statusBadge = isSent
			? '<span class="print-notify-badge print-notify-badge--info"><i class="fa fa-spinner fa-spin"></i></span>'
			: '<span class="print-notify-badge print-notify-badge--warn"><i class="fa fa-exclamation"></i></span>';

		var titleUrdu = isSent ? 'پرنٹ ڈائیلاگ کھلا ہے' : 'رسید پرنٹ نہیں ہوئی!';
		var titleEn = isSent ? 'Print dialog is open' : 'Receipt not printed yet';
		var safeName = pending.patientName ? escapeHtml(pending.patientName) : '';

		el.innerHTML =
			'<div class="print-notify-card-inner">' +
				'<div class="print-notify-icon-wrap">' +
					statusBadge +
					'<span class="print-notify-icon"><i class="fa fa-print"></i></span>' +
				'</div>' +
				'<div class="print-notify-content">' +
					'<p class="urdu print-notify-title mb-1">' + titleUrdu + '</p>' +
					(safeName
						? '<p class="urdu print-notify-patient mb-1">' + safeName + '</p>'
						: '') +
					'<p class="print-notify-subtitle mb-0">' + titleEn + '</p>' +
				'</div>' +
				'<div class="print-notify-actions">' +
					'<button type="button" class="btn btn-sm print-notify-btn print-notify-btn-primary urdu" id="print-now-btn">' +
						'<i class="fa fa-print ml-1"></i>اب پرنٹ کریں' +
					'</button>' +
					'<button type="button" class="btn btn-sm print-notify-btn print-notify-btn-ghost urdu" id="print-dismiss-btn">' +
						'پرنٹ ہو چکی' +
					'</button>' +
				'</div>' +
			'</div>';

		requestAnimationFrame(function () {
			el.classList.add('print-notify-card--show');
		});

		document.getElementById('print-now-btn').onclick = function () {
			printReceipt(pending.patientId, pending.visitId, pending.patientName);
		};
		document.getElementById('print-dismiss-btn').onclick = function () {
			markDone(pending.patientId, pending.visitId, true);
		};
	}

	function highlightPendingRows() {
		var pending = getActivePending();
		document.querySelectorAll('.print-pending-row').forEach(function (el) {
			el.classList.remove('print-pending-row');
		});
		if (!pending) return;

		if (pending.visitId) {
			var visitBtn = document.querySelector(
				'.print-visit-btn[data-visit-id="' + pending.visitId + '"]'
			);
			if (visitBtn) {
				var row = visitBtn.closest('tr');
				if (row) row.classList.add('print-pending-row');
			}
		}

		document.querySelectorAll('.tr-row[data-patient-id="' + pending.patientId + '"]').forEach(function (row) {
			row.classList.add('print-pending-row');
		});
	}

	function printReceipt(patientId, visitId, patientName) {
		var url = 'print-presc.php?id=' + encodeURIComponent(patientId) + '&partial=1';
		if (visitId) {
			url += '&visit_id=' + encodeURIComponent(visitId);
		}

		return fetch(url, { credentials: 'same-origin' })
			.then(function (r) {
				if (!r.ok) throw new Error('fetch failed');
				return r.text();
			})
			.then(function (html) {
				var iframe = document.createElement('iframe');
				iframe.style.cssText = 'position:fixed;top:-9999px;left:-9999px;width:800px;height:600px';
				document.body.appendChild(iframe);

				var doc = iframe.contentDocument || iframe.contentWindow.document;
				doc.open();
				doc.write('<!DOCTYPE html><html><head><title>Print</title>');
				doc.write('<link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu&display=swap" rel="stylesheet">');
				doc.write('<style>' + PRINT_STYLES + '</style></head><body>');
				doc.write(html);
				doc.write('</body></html>');
				doc.close();

				return new Promise(function (resolve, reject) {
					setTimeout(function () {
						try {
							var win = iframe.contentWindow;
							markSent(patientId, visitId, patientName);

							var cleaned = false;
							function cleanup() {
								if (cleaned) return;
								cleaned = true;
								markDone(patientId, visitId, false, patientName);
								setTimeout(function () {
									if (iframe.parentNode) iframe.parentNode.removeChild(iframe);
								}, 500);
								resolve();
							}

							if (win.matchMedia) {
								var mql = win.matchMedia('print');
								if (mql.addEventListener) {
									mql.addEventListener('change', function (e) {
										if (!e.matches) cleanup();
									});
								} else if (mql.addListener) {
									mql.addListener(function (m) {
										if (!m.matches) cleanup();
									});
								}
							}

							win.addEventListener('afterprint', cleanup);

							setTimeout(cleanup, 120000);

							win.focus();
							win.print();
						} catch (e) {
							showToast('danger', 'پرنٹ ناکام', 'Could not open print dialog');
							if (iframe.parentNode) iframe.parentNode.removeChild(iframe);
							reject(e);
						}
					}, 250);
				});
			})
			.catch(function () {
				showToast('danger', 'پرنٹ ناکام', 'Print command could not be sent');
			});
	}

	function initFromUrl() {
		var params = new URLSearchParams(window.location.search);
		if (params.get('print_pending') !== '1') return;

		var patientId = params.get('paitient_id') || params.get('patient_id');
		var visitId = params.get('visit_id');
		var patientName = params.get('patient_name') || '';

		if (!patientName) {
			var meta = document.getElementById('patient-print-meta');
			if (meta) patientName = meta.getAttribute('data-patient-name') || '';
		}

		if (patientId) {
			markPending(patientId, visitId, decodeURIComponent(patientName.replace(/\+/g, ' ')));
		}

		params.delete('print_pending');
		params.delete('visit_id');
		params.delete('patient_name');
		var clean = window.location.pathname;
		var remaining = params.toString();
		if (remaining) clean += '?' + remaining;
		history.replaceState({}, '', clean);
	}

	function init() {
		initFromUrl();
		renderBanner();
		highlightPendingRows();
	}

	return {
		markPending: markPending,
		markSent: markSent,
		markDone: markDone,
		printReceipt: printReceipt,
		renderBanner: renderBanner,
		getActivePending: getActivePending,
		initFromUrl: initFromUrl,
		init: init
	};
})();
