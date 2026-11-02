/**
 * Dashboard analytics charts & lists (dashboard.php only).
 */
(function () {
	'use strict';

	var charts = {};
	var isDark = function () {
		return document.documentElement.getAttribute('data-theme') === 'dark';
	};

	function money(n, compact) {
		n = Number(n) || 0;
		if (compact && Math.abs(n) >= 1000) {
			if (Math.abs(n) >= 1000000) {
				return (n / 1000000).toFixed(1).replace(/\.0$/, '') + 'M';
			}
			return (n / 1000).toFixed(1).replace(/\.0$/, '') + 'k';
		}
		try {
			return n.toLocaleString('en-PK', { maximumFractionDigits: 0 });
		} catch (e) {
			return String(Math.round(n));
		}
	}

	function isMobile() {
		return window.matchMedia && window.matchMedia('(max-width: 767px)').matches;
	}

	function setText(id, value) {
		var el = document.getElementById(id);
		if (el) el.textContent = value;
	}

	function chartColors() {
		var dark = isDark();
		return {
			text: dark ? '#cbd5e1' : '#475569',
			grid: dark ? 'rgba(148,163,184,0.12)' : 'rgba(15,23,42,0.06)',
			blue: '#3b82f6',
			green: '#10b981',
			orange: '#f59e0b',
			violet: '#8b5cf6',
			rose: '#f43f5e',
			cyan: '#06b6d4'
		};
	}

	function destroyChart(key) {
		if (charts[key]) {
			charts[key].destroy();
			charts[key] = null;
		}
	}

	function baseOptions() {
		var c = chartColors();
		return {
			responsive: true,
			maintainAspectRatio: false,
			animation: { duration: 0 },
			transitions: {
				active: { animation: { duration: 120 } },
				resize: { animation: { duration: 0 } }
			},
			plugins: {
				legend: {
					labels: { color: c.text, boxWidth: 10, font: { size: 10 }, padding: 8 }
				},
				tooltip: {
					backgroundColor: isDark() ? '#0f172a' : '#111827',
					titleFont: { size: 11 },
					bodyFont: { size: 10 },
					padding: 8,
					cornerRadius: 6
				}
			},
			scales: {
				x: {
					ticks: { color: c.text, maxRotation: 0, autoSkip: true, maxTicksLimit: isMobile() ? 4 : 6, font: { size: 9 } },
					grid: { color: c.grid, drawBorder: false }
				},
				y: {
					beginAtZero: true,
					ticks: { color: c.text, font: { size: 9 }, maxTicksLimit: isMobile() ? 4 : 6 },
					grid: { color: c.grid, drawBorder: false }
				}
			}
		};
	}

	function renderActivity(data) {
		var ctx = document.getElementById('daChartActivity');
		if (!ctx || typeof Chart === 'undefined') return;
		destroyChart('activity');
		var c = chartColors();
		var opts = baseOptions();
		opts.plugins.legend.position = 'top';
		opts.plugins.legend.labels.padding = isMobile() ? 4 : 8;
		charts.activity = new Chart(ctx, {
			type: 'line',
			data: {
				labels: data.labels || [],
				datasets: [
					{
						label: 'Visits',
						data: data.visits || [],
						borderColor: c.blue,
						backgroundColor: 'rgba(59,130,246,0.12)',
						tension: 0.4,
						fill: true,
						pointRadius: isMobile() ? 2 : 3,
						pointHoverRadius: 5,
						borderWidth: 2.25
					},
					{
						label: 'Revenue',
						data: data.revenue || [],
						borderColor: c.green,
						backgroundColor: 'transparent',
						tension: 0.4,
						fill: false,
						pointRadius: isMobile() ? 2 : 3,
						borderWidth: 2.25,
						yAxisID: 'y1'
					}
				]
			},
			options: Object.assign({}, opts, {
				scales: {
					x: opts.scales.x,
					y: Object.assign({}, opts.scales.y, { position: 'left', title: { display: false } }),
					y1: {
						position: 'right',
						beginAtZero: true,
						grid: { drawOnChartArea: false },
						ticks: { color: c.text }
					}
				}
			})
		});
	}

	var patientsChartCache = { '6m': null, '1m': null };
	var patientsRange = '6m';

	function updatePatientsRangeLabel(data, range) {
		var label = document.getElementById('daPatientsRangeLabel');
		if (!label) return;
		var useRange = range || patientsRange;
		var totalNew = Number(data && data.total_new != null ? data.total_new : 0);
		var totalVisits = Number(data && data.total_visits != null ? data.total_visits : 0);
		if (!(totalNew > 0) && data && data.counts) {
			totalNew = (data.counts || []).reduce(function (a, b) { return a + (Number(b) || 0); }, 0);
		}
		if (!(totalVisits > 0) && data && data.visits) {
			totalVisits = (data.visits || []).reduce(function (a, b) { return a + (Number(b) || 0); }, 0);
		}
		var span = useRange === '1m'
			? ((data && data.range_start && data.range_end)
				? (data.range_start === data.range_end ? data.range_end : (data.range_start.slice(8) + '–' + data.range_end.slice(8) + ' ' + data.range_end.slice(5, 7) + '/' + data.range_end.slice(0, 4)))
				: 'This month')
			: '6 months';
		if (useRange === '1m' && data && data.range_end) {
			try {
				var end = new Date(data.range_end + 'T12:00:00');
				span = end.toLocaleString('en', { month: 'short', year: 'numeric' }) + ' (1–' + end.getDate() + ')';
			} catch (e) {
				span = 'This month';
			}
		}
		label.textContent = span + ' · ' + money(totalNew) + ' new · ' + money(totalVisits) + ' visits';
	}

	function renderPatientsMonthly(data, range) {
		var ctx = document.getElementById('daChartPatients');
		if (!ctx || typeof Chart === 'undefined') return;
		destroyChart('patients');
		var c = chartColors();
		var dark = isDark();
		var mobile = isMobile();
		var opts = baseOptions();
		var useRange = range || patientsRange;
		data = data || { labels: [], counts: [], visits: [] };
		updatePatientsRangeLabel(data, useRange);

		var barTop = useRange === '1m' ? (dark ? '#38bdf8' : '#0ea5e9') : (dark ? '#818cf8' : '#6366f1');
		var barBottom = useRange === '1m' ? (dark ? '#0284c7' : '#0369a1') : (dark ? '#4f46e5' : '#4f46e5');
		var lineColor = dark ? '#fbbf24' : '#f59e0b';
		var lineColorSoft = dark ? '#fcd34d' : '#fb923c';
		var lineFill = dark ? 'rgba(251,191,36,0.14)' : 'rgba(245,158,11,0.12)';
		var maxBar = useRange === '1m' ? (mobile ? 8 : 14) : 28;

		opts.plugins.legend.display = true;
		opts.plugins.legend.position = 'top';
		opts.plugins.legend.align = 'end';
		opts.plugins.legend.labels.padding = mobile ? 8 : 12;
		opts.plugins.legend.labels.usePointStyle = true;
		opts.plugins.legend.labels.pointStyleWidth = 10;
		opts.plugins.legend.labels.font = { size: 11, weight: '600' };
		opts.plugins.tooltip.callbacks = {
			label: function (item) {
				var v = item.parsed.y;
				return ' ' + item.dataset.label + ': ' + (v == null ? 0 : money(v));
			}
		};
		opts.animation = { duration: 0 };
		opts.interaction = { mode: 'index', intersect: false };
		opts.layout = { padding: { top: 8, bottom: 2, left: 2, right: 6 } };

		/* Separate Y axes — shared scale crushed new-patient bars vs visits */
		opts.scales = {
			x: {
				ticks: {
					color: c.text,
					maxRotation: 0,
					autoSkip: true,
					maxTicksLimit: useRange === '1m' ? (mobile ? 6 : 10) : (mobile ? 4 : 6),
					font: { size: 9 }
				},
				grid: { display: false, drawBorder: false },
				border: { display: false }
			},
			y: {
				position: 'left',
				beginAtZero: true,
				grace: '8%',
				ticks: {
					color: barTop,
					font: { size: 9 },
					maxTicksLimit: mobile ? 4 : 5,
					callback: function (v) { return money(v, true); }
				},
				grid: { color: c.grid, drawBorder: false },
				border: { display: false },
				title: {
					display: !mobile,
					text: 'New',
					color: barTop,
					font: { size: 10, weight: '600' }
				}
			},
			y1: {
				position: 'right',
				beginAtZero: true,
				grace: '8%',
				grid: { drawOnChartArea: false, drawBorder: false },
				border: { display: false },
				ticks: {
					color: lineColor,
					font: { size: 9 },
					maxTicksLimit: mobile ? 4 : 5,
					callback: function (v) { return money(v, true); }
				},
				title: {
					display: !mobile,
					text: 'Visits',
					color: lineColor,
					font: { size: 10, weight: '600' }
				}
			}
		};

		var barGradient = null;
		try {
			var area = ctx.getContext('2d');
			if (area) {
				barGradient = area.createLinearGradient(0, 0, 0, (ctx.parentElement && ctx.parentElement.clientHeight) || 180);
				barGradient.addColorStop(0, barTop);
				barGradient.addColorStop(1, barBottom);
			}
		} catch (e) {}

		var counts = data.counts || [];
		var visits = data.visits || [];
		/* Guard length mismatch so Chart.js never shifts series */
		var n = (data.labels || []).length;
		if (counts.length !== n) counts = counts.slice(0, n);
		while (counts.length < n) counts.push(0);
		if (visits.length !== n) visits = visits.slice(0, n);
		while (visits.length < n) visits.push(0);

		charts.patients = new Chart(ctx, {
			type: 'bar',
			data: {
				labels: data.labels || [],
				datasets: [
					{
						type: 'bar',
						label: 'New patients',
						data: counts,
						yAxisID: 'y',
						backgroundColor: barGradient || barTop,
						hoverBackgroundColor: barTop,
						borderRadius: { topLeft: 8, topRight: 8, bottomLeft: 4, bottomRight: 4 },
						borderSkipped: false,
						maxBarThickness: maxBar,
						order: 2
					},
					{
						type: 'line',
						label: 'All visits',
						data: visits,
						yAxisID: 'y1',
						borderColor: lineColor,
						backgroundColor: lineFill,
						borderWidth: 3,
						tension: 0.35,
						fill: true,
						pointRadius: mobile ? 2 : 3.5,
						pointHoverRadius: 7,
						pointBackgroundColor: dark ? '#1c1917' : '#fff7ed',
						pointBorderColor: lineColorSoft,
						pointBorderWidth: 2,
						pointHoverBackgroundColor: lineColor,
						pointHoverBorderColor: '#fff',
						pointHoverBorderWidth: 2,
						pointHitRadius: 12,
						cubicInterpolationMode: 'monotone',
						order: 1
					}
				]
			},
			options: opts
		});
	}

	function setPatientsRange(range) {
		patientsRange = range === '1m' ? '1m' : '6m';
		document.querySelectorAll('.da-range-btn').forEach(function (btn) {
			btn.classList.toggle('is-active', btn.getAttribute('data-patients-range') === patientsRange);
		});
		var data = patientsChartCache[patientsRange] || { labels: [], counts: [], visits: [] };
		renderPatientsMonthly(data, patientsRange);
	}

	function bindPatientsRangeToggle() {
		document.querySelectorAll('.da-range-btn').forEach(function (btn) {
			btn.addEventListener('click', function () {
				setPatientsRange(btn.getAttribute('data-patients-range'));
			});
		});
	}

	function renderStock(data) {
		var ctx = document.getElementById('daChartStock');
		if (!ctx || typeof Chart === 'undefined') return;
		destroyChart('stock');
		var c = chartColors();
		charts.stock = new Chart(ctx, {
			type: 'doughnut',
			data: {
				labels: data.labels || [],
				datasets: [{
					data: data.values || [],
					backgroundColor: [c.cyan, c.rose],
					borderWidth: 0,
					hoverOffset: 6
				}]
			},
			options: {
				responsive: true,
				maintainAspectRatio: false,
				animation: { duration: 0 },
				cutout: '68%',
				plugins: {
					legend: {
						position: 'bottom',
						labels: { color: c.text, boxWidth: 12, font: { size: 11 } }
					}
				}
			}
		});
	}

	function renderDiseases(data) {
		var ctx = document.getElementById('daChartDiseases');
		if (!ctx || typeof Chart === 'undefined') return;
		destroyChart('diseases');
		var c = chartColors();
		var dark = isDark();
		var mobile = isMobile();
		/* Canvas text ignores CSS .urdu — set Nastaleeq family explicitly */
		var urduFont = "'font-urdu', 'Jameel Noori Nastaleeq', 'Jameel Noori Nastaliq', 'Mehr Nastaliq Web', serif";

		var rawLabels = data.labels || [];
		var values = (data.values || []).map(function (v) { return Number(v) || 0; });
		var total = values.reduce(function (a, b) { return a + b; }, 0) || 1;

		var palette = dark
			? ['#818cf8', '#a78bfa', '#f472b6', '#fb7185', '#fbbf24', '#34d399', '#22d3ee', '#60a5fa']
			: ['#4f46e5', '#7c3aed', '#db2777', '#e11d48', '#d97706', '#059669', '#0891b2', '#2563eb'];

		var labels = rawLabels.map(function (label) {
			var s = String(label || '');
			if (mobile && s.length > 16) return s.slice(0, 16) + '…';
			if (s.length > 24) return s.slice(0, 24) + '…';
			return s;
		});

		var colors = values.map(function (_, i) {
			return palette[i % palette.length];
		});

		charts.diseases = new Chart(ctx, {
			type: 'doughnut',
			data: {
				labels: labels,
				datasets: [{
					data: values,
					backgroundColor: colors,
					borderColor: dark ? '#151a2d' : '#ffffff',
					borderWidth: 3,
					hoverOffset: 8,
					hoverBorderWidth: 0
				}]
			},
			options: {
				responsive: true,
				maintainAspectRatio: false,
				animation: { duration: 0 },
				cutout: mobile ? '58%' : '62%',
				layout: {
					padding: { top: 4, bottom: 4 }
				},
				plugins: {
					legend: {
						position: mobile ? 'bottom' : 'right',
						rtl: true,
						labels: {
							color: c.text,
							boxWidth: 12,
							boxHeight: 12,
							padding: mobile ? 8 : 12,
							font: {
								family: urduFont,
								size: mobile ? 11 : 13,
								weight: 'normal'
							},
							usePointStyle: true,
							pointStyle: 'circle',
							generateLabels: function (chart) {
								var ds = chart.data.datasets[0] || {};
								var vals = ds.data || [];
								return (chart.data.labels || []).map(function (label, i) {
									var v = Number(vals[i]) || 0;
									var pct = ((v / total) * 100).toFixed(0);
									return {
										text: label + ' (' + pct + '%)',
										fillStyle: (ds.backgroundColor || [])[i],
										strokeStyle: (ds.backgroundColor || [])[i],
										lineWidth: 0,
										hidden: false,
										index: i,
										fontColor: c.text
									};
								});
							}
						}
					},
					tooltip: {
						backgroundColor: dark ? '#0f172a' : '#111827',
						titleFont: {
							family: urduFont,
							size: 13,
							weight: 'normal'
						},
						bodyFont: { size: 11 },
						padding: 10,
						cornerRadius: 8,
						rtl: true,
						callbacks: {
							title: function (items) {
								var i = items[0] && items[0].dataIndex;
								return rawLabels[i] != null ? String(rawLabels[i]) : '';
							},
							label: function (item) {
								var v = Number(item.raw) || 0;
								var pct = ((v / total) * 100).toFixed(1);
								return ' ' + v.toLocaleString() + ' patients  ·  ' + pct + '%';
							}
						}
					}
				}
			}
		});

		/* Re-paint legend once Nastaleeq is loaded (canvas may draw before @font-face) */
		if (document.fonts && document.fonts.load) {
			document.fonts.load("13px font-urdu").then(function () {
				if (charts.diseases) charts.diseases.update('none');
			}).catch(function () {});
		}
	}

	function renderList(id, items, mapper) {
		var el = document.getElementById(id);
		if (!el) return;
		if (!items || !items.length) {
			el.innerHTML = '<li class="da-empty">No data available</li>';
			return;
		}
		el.innerHTML = items.map(mapper).join('');
	}

	function escapeHtml(str) {
		return String(str == null ? '' : str)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}

	function initials(name) {
		var parts = String(name || '').trim().split(/\s+/).filter(Boolean);
		if (!parts.length) return '?';
		if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
		return (parts[0].charAt(0) + parts[1].charAt(0)).toUpperCase();
	}

	function avatarTone(seed) {
		var tones = ['a', 'b', 'c', 'd', 'e', 'f'];
		var n = 0;
		var s = String(seed || '');
		for (var i = 0; i < s.length; i++) n = (n + s.charCodeAt(i) * (i + 1)) % 997;
		return tones[n % tones.length];
	}

	function isVipAmount(amount) {
		var a = String(amount || '');
		return /vip|آئی پی|آئی پی/i.test(a);
	}

	function formatAmountBadge(amount) {
		var raw = String(amount == null ? '' : amount).trim();
		if (!raw || raw === '—') return '<span class="da-chip da-chip--muted">—</span>';
		if (isVipAmount(raw)) return '<span class="da-chip da-chip--vip">VIP</span>';
		var numeric = raw.replace(/[* ]/g, '');
		if (/^[0-9]+(\.[0-9]+)?$/.test(numeric)) {
			return '<span class="da-chip da-chip--money">Rs ' + money(Number(numeric), true) + '</span>';
		}
		return '<span class="da-chip">' + escapeHtml(raw) + '</span>';
	}

	function applyData(payload) {
		var k = payload.kpis || {};
		var compact = isMobile();
		setText('daKpiPatients', money(k.total_patients, compact));
		setText('daKpiPatientsSub', '+' + money(k.today_patients) + ' new today');
		setText('daKpiVisits', money(k.today_visits, compact));
		setText('daKpiVisitsSub', money(k.week_visits, compact) + ' in 7d');
		setText('daKpiRevenue', 'Rs ' + money(k.today_revenue, compact));
		setText('daKpiRevenueSub', 'Rs ' + money(k.week_revenue, compact) + ' / 7d');
		setText('daKpiMonthRev', 'Rs ' + money(k.month_revenue, compact));
		setText('daKpiMonthRevSub', money(k.month_visits, compact) + ' visits');
		setText('daKpiMeds', money(k.total_medicines, compact));
		setText('daKpiMedsSub', money(k.empty_medicines) + ' empty stock');
		/* Primary = awaiting first visit; secondary = total hijama patients */
		setText('daKpiCupping', money(k.cupping_due_today, compact));
		setText('daKpiCuppingSub', money(k.total_cupping, compact) + ' total');
		setText('daKpiTotalVisits', money(k.total_visits, compact));
		setText('daKpiTotalVisitsSub', 'lifetime');
		setText('daKpiVip', money(k.vip_visits_month, compact));
		setText('daKpiVipSub', 'last 30 days');
		setText('daGeneratedAt', payload.generated_at || '');

		var chartsData = payload.charts || {};
		patientsChartCache['6m'] = chartsData.patients_monthly || { labels: [], counts: [] };
		patientsChartCache['1m'] = chartsData.patients_1m || { labels: [], counts: [] };
		renderActivity(chartsData.activity || {});
		renderPatientsMonthly(patientsChartCache[patientsRange] || patientsChartCache['6m'], patientsRange);
		renderStock(chartsData.medicine_stock || {});
		renderDiseases(chartsData.top_diseases || {});

		var lists = payload.lists || {};
		renderList('daListLowStock', lists.low_stock, function (item) {
			var qty = Number(item.qty) || 0;
			var level = qty <= 3 ? 'critical' : (qty <= 6 ? 'low' : 'warn');
			var pct = Math.max(6, Math.min(100, Math.round((qty / 10) * 100)));
			return '<li class="da-row da-row--stock da-row--' + level + '">' +
				'<div class="da-row-ico da-row-ico--med"><i class="fa fa-medkit"></i></div>' +
				'<div class="da-list-main">' +
					'<div class="da-row-top">' +
						'<p class="da-list-title urdu">' + escapeHtml(item.name) + '</p>' +
						'<span class="da-chip da-chip--' + level + '">' + qty + ' left</span>' +
					'</div>' +
					'<div class="da-meter" aria-hidden="true"><span style="width:' + pct + '%"></span></div>' +
					'<p class="da-list-sub">ID #' + escapeHtml(item.id) + ' · max alert 10</p>' +
				'</div></li>';
		});

		renderList('daListPatients', lists.recent_patients, function (item) {
			var name = item.name || ('#' + item.id);
			var tone = avatarTone(item.id || name);
			var phone = item.cell ? '<span class="da-meta"><i class="fa fa-phone"></i> ' + escapeHtml(item.cell) + '</span>' : '';
			return '<li class="da-row da-row--patient">' +
				'<div class="da-avatar da-avatar--' + tone + '" aria-hidden="true">' + escapeHtml(initials(name)) + '</div>' +
				'<div class="da-list-main">' +
					'<div class="da-row-top">' +
						'<p class="da-list-title urdu">' + escapeHtml(name) + '</p>' +
						'<a class="da-row-action" href="patient_detail.php?paitient_id=' + encodeURIComponent(item.id) + '">Open</a>' +
					'</div>' +
					'<p class="da-list-sub urdu">' + escapeHtml(item.dece || '—') + '</p>' +
					'<div class="da-row-meta">' +
						'<span class="da-meta"><i class="fa fa-calendar-o"></i> ' + escapeHtml(item.reg_date || '—') + '</span>' +
						phone +
					'</div>' +
				'</div></li>';
		});

		renderList('daListVisits', lists.recent_visits, function (item) {
			var name = item.patient_name || ('#' + item.pat_id);
			var tone = avatarTone(item.pat_id || name);
			var detail = item.cond || item.medicine || '—';
			var href = item.pat_id
				? ('patient_detail.php?paitient_id=' + encodeURIComponent(item.pat_id))
				: '#';
			return '<li class="da-row da-row--visit">' +
				'<a class="da-row-link" href="' + href + '">' +
					'<div class="da-avatar da-avatar--' + tone + '" aria-hidden="true">' + escapeHtml(initials(name)) + '</div>' +
					'<div class="da-list-main">' +
						'<div class="da-row-top">' +
							'<p class="da-list-title urdu">' + escapeHtml(name) + '</p>' +
							formatAmountBadge(item.amount) +
						'</div>' +
						'<p class="da-list-sub urdu">' + escapeHtml(detail) + '</p>' +
						'<div class="da-row-meta">' +
							'<span class="da-meta"><i class="fa fa-clock-o"></i> ' + escapeHtml(item.visit_date || '—') + '</span>' +
						'</div>' +
					'</div>' +
				'</a></li>';
		});
	}

	var loadInFlight = null;

	function loadDashboard() {
		var root = document.getElementById('dashAnalytics');
		if (!root) return;
		if (loadInFlight) return loadInFlight;
		root.classList.add('da-loading');
		loadInFlight = fetch('api/dashboard-data.php', { credentials: 'same-origin' })
			.then(function (r) {
				if (!r.ok) throw new Error('network');
				return r.json();
			})
			.then(function (data) {
				if (!data || !data.status) throw new Error('bad');
				applyData(data);
			})
			.catch(function () {
				setText('daGeneratedAt', 'Could not refresh analytics');
			})
			.finally(function () {
				root.classList.remove('da-loading');
				loadInFlight = null;
			});
		return loadInFlight;
	}

	function resizeCharts() {
		Object.keys(charts).forEach(function (key) {
			if (charts[key] && typeof charts[key].resize === 'function') {
				charts[key].resize();
			}
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		bindPatientsRangeToggle();
		loadDashboard();
	});
	document.addEventListener('appthemechange', function () {
		loadDashboard();
	});
	var resizeTimer;
	window.addEventListener('resize', function () {
		clearTimeout(resizeTimer);
		resizeTimer = setTimeout(function () {
			if (document.getElementById('dashAnalytics')) resizeCharts();
		}, 150);
	});
})();
