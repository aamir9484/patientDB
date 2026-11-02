/**
 * Client-side print status tracker (sessionStorage, no DB).
 * Tracks whether a print command was issued after saving a visit.
 */
var PrintTracker = (function () {
	var STORAGE_KEY = 'pendingPrints';
	var PRINT_STYLES =
		'@font-face{font-family:\'font-urdu\';src:url(\'fonts/font-urdu.ttf\') format(\'truetype\');font-display:swap;} ' +
		'@media print { body{margin:0;} } ' +
		'body{font-family:Arial,sans-serif;font-size:11px;width:80mm;margin:0} ' +
		'.urdu{font-family:\'font-urdu\',\'Noto Nastaliq Urdu\',serif;direction:rtl;text-align:right;font-size:11px;line-height:1.5} ' +
		'.snap,.h6{margin:0 0 10px;text-align:center;font-size:13px} ' +
		'.table{width:100%;border-collapse:collapse;margin-bottom:3px} ' +
		'.table td,.table th{padding:3px;font-size:13px;text-align:right;border:none} ' +
		'.bordered-table td,.bordered-table th{border:1px solid #000;padding:3px;text-align:center;font-size:12px} ' +
		'.bordered-table .code-col{width:18%} ' +
		'.bordered-table .code-col-value{width:18%;font-size:14px;font-weight:bold} ' +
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

	function markPending(patientId, visitId, patientName, options) {
		if (!patientId) return;
		options = options || {};
		var id = jobKey(patientId, visitId);
		var list = load().filter(function (p) { return p.id !== id; });
		list.unshift({
			id: id,
			patientId: String(patientId),
			visitId: visitId ? String(visitId) : null,
			patientName: patientName || '',
			status: 'pending',
			// Only show the action banner when explicitly needed (e.g. print failed)
			showPrompt: !!options.showPrompt,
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

	function updateStatus(patientId, visitId, status, extra) {
		var key = jobKey(patientId, visitId);
		var list = load();
		var updated = false;
		list = list.map(function (p) {
			if (p.id === key) {
				updated = true;
				return Object.assign({}, p, { status: status }, extra || {});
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
			// Printing in progress — keep tracking silent (no popup/toast yet)
			updateStatus(patientId, visitId, 'sent', { showPrompt: false });
		}
		// No interim toast: confirmation appears only after print completes
	}

	function markDone(patientId, visitId, silent, patientName) {
		var job = findJob(patientId, visitId);
		var key = jobKey(patientId, visitId);
		var list = load().filter(function (p) { return p.id !== key; });
		save(list);
		renderBanner();
		highlightPendingRows();
		if (!silent) {
			// Success confirmation — only after print dialog has closed
			if (job) {
				showToast(
					'success',
					'پرنٹ مکمل',
					'Print completed successfully',
					patientName || job.patientName || ''
				);
			} else {
				showToast(
					'reprint-done',
					'دوبارہ پرنٹ مکمل',
					'Reprint finished successfully',
					patientName || ''
				);
			}
		}
	}

	function promptRetry(patientId, visitId, patientName) {
		var job = findJob(patientId, visitId);
		if (job) {
			updateStatus(patientId, visitId, 'pending', { showPrompt: true });
		} else {
			markPending(patientId, visitId, patientName, { showPrompt: true });
		}
	}

	function getActivePending() {
		return load().find(function (p) {
			return p.status === 'pending' || p.status === 'sent';
		});
	}

	/** Banner is only for retry when print did not complete */
	function getPromptJob() {
		return load().find(function (p) {
			return p.status === 'pending' && p.showPrompt;
		}) || null;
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

	function clearEnterPrintHandler() {
		if (PrintTracker._enterPrintHandler) {
			document.removeEventListener('keydown', PrintTracker._enterPrintHandler);
			PrintTracker._enterPrintHandler = null;
		}
	}

	function bindEnterPrintHandler() {
		clearEnterPrintHandler();
		PrintTracker._enterPrintHandler = function (e) {
			var isEnter = e.key === 'Enter' || e.keyCode === 13;
			var isEsc = e.key === 'Escape' || e.key === 'Esc' || e.keyCode === 27;
			if (!isEnter && !isEsc) return;
			if (e.target && /^(INPUT|TEXTAREA|SELECT)$/i.test(e.target.tagName)) return;
			if (e.target && e.target.isContentEditable) return;
			if (document.querySelector('.modal.show')) return;
			var card = document.getElementById('print-pending-banner');
			if (!card || card.classList.contains('d-none')) return;

			if (isEsc) {
				e.preventDefault();
				e.stopPropagation();
				var dismissBtn = document.getElementById('print-dismiss-btn');
				if (dismissBtn) {
					dismissBtn.click();
				} else {
					dismissPrompt();
				}
				return;
			}

			var btn = document.getElementById('print-now-btn');
			if (!btn) return;
			// If focus is already on a banner action button, let native activation handle it
			if (e.target && e.target.id === 'print-dismiss-btn') return;
			e.preventDefault();
			e.stopPropagation();
			btn.click();
		};
		document.addEventListener('keydown', PrintTracker._enterPrintHandler);
	}

	function dismissPrompt() {
		var pending = getPromptJob() || getActivePending();
		if (pending) {
			markDone(pending.patientId, pending.visitId, true);
			return;
		}
		clearEnterPrintHandler();
		var el = document.getElementById('print-pending-banner');
		if (el) {
			el.classList.remove('print-notify-card--show');
			el.className = 'print-notify-card d-none';
			el.innerHTML = '';
		}
	}

	function renderBanner() {
		var el = document.getElementById('print-pending-banner');
		if (!el) return;

		// Only show retry/confirmation banner when print failed and user must act
		var pending = getPromptJob();
		if (!pending) {
			clearEnterPrintHandler();
			el.classList.remove('print-notify-card--show');
			el.className = 'print-notify-card d-none';
			el.innerHTML = '';
			return;
		}

		el.classList.remove('d-none');
		el.className = 'print-notify-card print-notify-card--pending';

		var statusBadge =
			'<span class="print-notify-badge print-notify-badge--warn"><i class="fa fa-exclamation"></i></span>';

		var titleUrdu = 'رسید پرنٹ نہیں ہوئی!';
		var titleEn = 'Receipt not printed yet';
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
			var trackId = String(pending.patientId || '');
			if (trackId.charAt(0) === 'h') {
				printHijamaReceipt(trackId.slice(1), pending.patientName);
			} else {
				printReceipt(pending.patientId, pending.visitId, pending.patientName);
			}
		};
		document.getElementById('print-dismiss-btn').onclick = function () {
			markDone(pending.patientId, pending.visitId, true);
		};

		bindEnterPrintHandler();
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

	function fetchWithTimeout(url, options, timeoutMs) {
		options = options || {};
		if (typeof AbortController === 'undefined') {
			return Promise.race([
				fetch(url, options),
				new Promise(function (_, reject) {
					setTimeout(function () { reject(new Error('timeout')); }, timeoutMs);
				})
			]);
		}
		var controller = new AbortController();
		var timer = setTimeout(function () { controller.abort(); }, timeoutMs);
		var opts = {};
		for (var k in options) {
			if (Object.prototype.hasOwnProperty.call(options, k)) opts[k] = options[k];
		}
		opts.signal = controller.signal;
		return fetch(url, opts).then(
			function (r) {
				clearTimeout(timer);
				return r;
			},
			function (err) {
				clearTimeout(timer);
				throw err;
			}
		);
	}

	function printWithDialog(html, patientId, visitId, patientName) {
		var iframe = document.createElement('iframe');
		iframe.setAttribute('title', 'Print');
		iframe.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden';
		document.body.appendChild(iframe);

		var doc = iframe.contentDocument || iframe.contentWindow.document;
		var baseHref = window.location.href.replace(/[^\/?#]*([?#].*)?$/, '');
		doc.open();
		doc.write('<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Print</title>');
		doc.write('<base href="' + baseHref + '">');
		doc.write('<style>' + PRINT_STYLES + '</style></head><body>');
		doc.write(html);
		doc.write('</body></html>');
		doc.close();

		return new Promise(function (resolve, reject) {
			var cleaned = false;
			var enteredPrintMode = false;
			var printDialogOpened = false;
			var printCalledAt = 0;
			var printStarted = false;

			function cleanup(showSuccessToast) {
				if (cleaned) return;
				cleaned = true;
				markDone(patientId, visitId, !showSuccessToast, patientName);
				setTimeout(function () {
					if (iframe.parentNode) iframe.parentNode.removeChild(iframe);
				}, 500);
				resolve();
			}

			function onPrintFinished() {
				if (printCalledAt && Date.now() - printCalledAt < 250) {
					return;
				}
				printDialogOpened = true;
				cleanup(true);
			}

			function triggerPrint() {
				if (printStarted || cleaned) return;
				printStarted = true;
				try {
					var win = iframe.contentWindow;
					if (!win || typeof win.print !== 'function') {
						throw new Error('Print not available');
					}

					win.addEventListener('afterprint', onPrintFinished);

					if (win.matchMedia) {
						var mql = win.matchMedia('print');
						var onPrintMediaChange = function (e) {
							if (e.matches) {
								enteredPrintMode = true;
								printDialogOpened = true;
								markSent(patientId, visitId, patientName);
							} else if (enteredPrintMode) {
								onPrintFinished();
							}
						};
						if (mql.addEventListener) {
							mql.addEventListener('change', onPrintMediaChange);
						} else if (mql.addListener) {
							mql.addListener(onPrintMediaChange);
						}
					}

					setTimeout(function () {
						if (cleaned) return;
						if (!printDialogOpened) {
							showToast('danger', 'پرنٹ ناکام', 'Print dialog did not open');
							promptRetry(patientId, visitId, patientName);
							cleanup(false);
						}
					}, 8000);

					setTimeout(function () {
						if (cleaned) return;
						cleanup(false);
					}, 120000);

					win.focus();
					printCalledAt = Date.now();
					win.print();
					setTimeout(function () {
						if (!printDialogOpened && !cleaned) {
							printDialogOpened = true;
							markSent(patientId, visitId, patientName);
						}
					}, 400);
				} catch (e) {
					showToast('danger', 'پرنٹ ناکام', 'Could not open print dialog');
					promptRetry(patientId, visitId, patientName);
					if (iframe.parentNode) iframe.parentNode.removeChild(iframe);
					reject(e);
				}
			}

			function whenReady(cb) {
				var imgs = doc.images ? Array.prototype.slice.call(doc.images) : [];
				if (!imgs.length) {
					requestAnimationFrame(function () { requestAnimationFrame(cb); });
					return;
				}
				var pending = imgs.length;
				var finished = false;
				function done() {
					if (finished) return;
					finished = true;
					cb();
				}
				imgs.forEach(function (img) {
					if (img.complete) {
						if (--pending === 0) done();
						return;
					}
					img.onload = img.onerror = function () {
						if (--pending === 0) done();
					};
				});
				// Never stall the dialog waiting on a slow logo
				setTimeout(done, 350);
			}

			whenReady(triggerPrint);
		});
	}

	function printSilent(html, patientId, visitId, patientName) {
		return fetchWithTimeout('api/silent-print.php', {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify({ html: html })
		}, 400)
			.then(function (r) {
				if (!r.ok) {
					return r.text().then(function (t) {
						throw new Error('silent endpoint HTTP ' + r.status + ': ' + (t || r.statusText));
					});
				}
				return r.json().catch(function () {
					throw new Error('silent endpoint returned invalid JSON');
				});
			})
			.then(function (data) {
				if (!data || !data.status) {
					throw new Error('silent failed: ' + ((data && data.message) || JSON.stringify(data)));
				}
				markSent(patientId, visitId, patientName);
				// Launch only — never show "print completed" without proof
				markDone(patientId, visitId, true, patientName);
			});
	}

	function printHtml(html, trackId, visitId, displayName) {
		if (!html || !String(html).trim()) {
			showToast('danger', 'پرنٹ ناکام', 'Nothing to print', displayName || '');
			return Promise.resolve();
		}

		trackId = trackId || ('ext-' + Date.now());
		visitId = visitId || null;

		var existing = findJob(trackId, visitId);
		if (existing) {
			updateStatus(trackId, visitId, existing.status === 'sent' ? 'sent' : 'pending', { showPrompt: false });
		}

		// Optional local agent only — fail fast (≤120ms) so the dialog is never delayed.
		var tryLocalAgent = function () {
			return fetchWithTimeout('http://127.0.0.1:38765/print', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({ html: html })
			}, 120)
				.then(function (r) {
					if (!r.ok) throw new Error('local agent HTTP ' + r.status);
					return r.json().catch(function () { throw new Error('local agent returned invalid JSON'); });
				})
				.then(function (data) {
					if (data && data.status) {
						markSent(trackId, visitId, displayName);
						markDone(trackId, visitId, true, displayName);
						return;
					}
					throw new Error('local agent failed');
				});
		};

		return tryLocalAgent().catch(function () {
			return printWithDialog(html, trackId, visitId, displayName);
		}).catch(function (err) {
			var msg = (err && err.message) ? err.message : 'Print command could not be sent';
			console.error('PrintTracker print error:', err);
			showToast('danger', 'پرنٹ ناکام', msg, displayName || '');
			promptRetry(trackId, visitId, displayName);
		});
	}

	function printFromUrl(url, trackId, visitId, displayName) {
		return fetch(url, { credentials: 'same-origin', cache: 'no-store' })
			.then(function (r) {
				if (!r.ok) throw new Error('fetch failed');
				return r.text();
			})
			.then(function (html) {
				if (!html || !String(html).trim()) {
					throw new Error('empty receipt');
				}
				return printHtml(html, trackId, visitId, displayName);
			})
			.catch(function (err) {
				var msg = (err && err.message) ? err.message : 'Print command could not be sent';
				console.error('PrintTracker print error:', err);
				showToast('danger', 'پرنٹ ناکام', msg, displayName || '');
				promptRetry(trackId, visitId, displayName);
			});
	}

	function printReceipt(patientId, visitId, patientName) {
		var url = 'print-presc.php?id=' + encodeURIComponent(patientId) + '&partial=1';
		if (visitId) {
			url += '&visit_id=' + encodeURIComponent(visitId);
		}
		return printFromUrl(url, patientId, visitId, patientName);
	}

	function printHijamaReceipt(cuppingId, cuppingName) {
		if (!cuppingId) return Promise.resolve();
		var url = 'print-hijama-presc.php?cupping_id=' + encodeURIComponent(cuppingId) + '&partial=1';
		// Prefix track id so hijama jobs never collide with patient ids
		return printFromUrl(url, 'h' + String(cuppingId), null, cuppingName || '');
	}

	function initFromUrl() {
		var params = new URLSearchParams(window.location.search);
		if (params.get('print_pending') !== '1') return;

		var patientId = params.get('paitient_id') || params.get('patient_id');
		var cuppingId = params.get('cupping_id');
		var visitId = params.get('visit_id');
		var patientName = params.get('patient_name') || '';

		if (!patientName) {
			var meta = document.getElementById('patient-print-meta') || document.getElementById('cupping-print-meta');
			if (meta) patientName = meta.getAttribute('data-patient-name') || '';
		}

		var name = patientName ? decodeURIComponent(String(patientName).replace(/\+/g, ' ')) : '';

		if (cuppingId && !patientId) {
			// Hijama / cupping detail — 2nd+ visit print prompt
			markPending('h' + String(cuppingId), visitId, name, { showPrompt: true });
		} else if (patientId) {
			// Show print confirmation banner — print only when user clicks or presses Enter
			markPending(patientId, visitId, name, { showPrompt: true });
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
		dismissPrompt: dismissPrompt,
		printReceipt: printReceipt,
		printHijamaReceipt: printHijamaReceipt,
		printHtml: printHtml,
		renderBanner: renderBanner,
		getActivePending: getActivePending,
		initFromUrl: initFromUrl,
		init: init
	};
})();
