<?php
	require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';

	function convertToUrduDigits($input) {
		$western = ['0','1','2','3','4','5','6','7','8','9'];
		$urdu    = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
		return str_replace($western, $urdu, $input);
	}

	$todayUrdu = convertToUrduDigits(date('d-m-Y'));
?>

<style>
.ext-presc {
	--ext-ink: #0f172a;
	--ext-muted: #64748b;
	--ext-line: #e2e8f0;
	--ext-soft: #f8fafc;
	--ext-panel: #ffffff;
	--ext-accent: #1e40af;
	--ext-accent-soft: #eff6ff;
	--ext-success: #166534;
	--ext-danger: #b91c1c;
	max-width: 1100px;
	margin: 0 auto;
	padding: 18px 12px 36px;
}
.ext-presc-hero {
	display: flex;
	align-items: flex-end;
	justify-content: space-between;
	gap: 16px;
	margin-bottom: 18px;
	padding: 4px 2px 14px;
	border-bottom: 1px solid var(--ext-line);
}
.ext-presc-hero h1 {
	margin: 0;
	font-size: 1.55rem;
	font-weight: 600;
	color: var(--ext-ink);
	letter-spacing: -0.02em;
}
.ext-presc-hero p {
	margin: 6px 0 0;
	color: var(--ext-muted);
	font-size: 0.92rem;
}
.ext-presc-keys {
	display: flex;
	flex-wrap: wrap;
	gap: 8px;
	justify-content: flex-end;
}
.ext-presc-key {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	padding: 6px 10px;
	border: 1px solid var(--ext-line);
	border-radius: 999px;
	background: var(--ext-soft);
	color: var(--ext-muted);
	font-size: 12px;
	white-space: nowrap;
}
.ext-presc-key kbd {
	display: inline-block;
	min-width: 22px;
	padding: 2px 6px;
	border: 1px solid #cbd5e1;
	border-bottom-width: 2px;
	border-radius: 6px;
	background: #fff;
	color: var(--ext-ink);
	font-family: inherit;
	font-size: 11px;
	font-weight: 700;
	text-align: center;
}
.ext-presc-grid {
	display: grid;
	grid-template-columns: 0.95fr 1.05fr;
	gap: 18px;
	align-items: start;
	/* Writing on the right, preview on the left */
	direction: ltr;
}
.ext-presc-grid .ext-presc-panel {
	direction: rtl;
}
.ext-presc-panel {
	background: var(--ext-panel);
	border: 1px solid var(--ext-line);
	border-radius: 16px;
	box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 10px 28px rgba(15, 23, 42, 0.05);
	overflow: hidden;
}
.ext-presc-panel-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 10px;
	padding: 14px 18px;
	border-bottom: 1px solid var(--ext-line);
	background: linear-gradient(180deg, #ffffff 0%, var(--ext-soft) 100%);
}
.ext-presc-panel-head h2 {
	margin: 0;
	font-size: 1rem;
	font-weight: 600;
	color: var(--ext-ink);
}
.ext-presc-panel-head span {
	color: var(--ext-muted);
	font-size: 12px;
}
.ext-presc-panel-body {
	padding: 18px;
}
.ext-presc-label {
	display: block;
	margin-bottom: 8px;
	color: var(--ext-ink);
	font-size: 0.95rem;
}
.ext-presc-input {
	width: 100%;
	min-height: 180px;
	resize: vertical;
	border: 1px solid #cbd5e1;
	border-radius: 12px;
	background: #fff;
	padding: 14px 16px;
	font-size: 1.15rem;
	line-height: 1.7;
	color: var(--ext-ink);
	box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.03);
	transition: border-color 160ms ease, box-shadow 160ms ease;
}
.ext-presc-input:focus {
	outline: none;
	border-color: #93c5fd;
	box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.18);
}
.ext-presc-hint {
	margin: 10px 0 0;
	color: var(--ext-muted);
	font-size: 12px;
	line-height: 1.5;
}
.ext-presc-actions {
	display: flex;
	flex-wrap: wrap;
	gap: 10px;
	margin-top: 16px;
}
.ext-presc-btn {
	appearance: none;
	border: 0;
	border-radius: 10px;
	padding: 10px 18px;
	font-size: 0.95rem;
	font-weight: 600;
	cursor: pointer;
	transition: transform 120ms ease, box-shadow 160ms ease, background 160ms ease;
}
.ext-presc-btn:active {
	transform: translateY(1px);
}
.ext-presc-btn-print {
	background: var(--ext-accent);
	color: #fff;
	box-shadow: 0 8px 18px rgba(30, 64, 175, 0.22);
}
.ext-presc-btn-print:hover {
	background: #1d4ed8;
}
.ext-presc-btn-reset {
	background: #fff;
	color: var(--ext-danger);
	border: 1px solid #fecaca;
}
.ext-presc-btn-reset:hover {
	background: #fef2f2;
}
.ext-presc-preview-wrap {
	padding: 18px;
	background:
		radial-gradient(circle at top right, rgba(59, 130, 246, 0.08), transparent 42%),
		linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
}
.ext-presc-ticket {
	max-width: 320px;
	margin: 0 auto;
	background: #fff;
	border: 1px solid #dbe3ee;
	border-radius: 14px;
	padding: 16px 14px 18px;
	box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
}
.ext-presc-ticket .print-header {
	text-align: center;
	margin: 0 0 10px;
	padding: 0 0 10px;
	border-bottom: 1px solid #e5e7eb;
}
.ext-presc-ticket .print-logo {
	display: block;
	margin: 0 auto 6px;
	width: 170px;
	max-width: 78%;
	height: auto;
}
.ext-presc-ticket .clinic-contact {
	font-family: Arial, sans-serif;
	font-size: 11px;
	line-height: 1.35;
	text-align: center;
	direction: ltr;
	color: #475569;
	letter-spacing: 0.2px;
}
.ext-presc-ticket .datef {
	font-size: 14px;
	text-align: left;
	margin: 10px 0 12px;
	color: #334155;
}
.ext-presc-ticket .Nc {
	min-height: 72px;
	border-bottom: 1px dashed #cbd5e1;
	padding-bottom: 8px;
}
.ext-presc-ticket #medicineOutput {
	font-size: 18px;
	line-height: 1.7;
	color: var(--ext-ink);
	text-align: right;
}
.ext-presc-ticket #medicineOutput:empty::before {
	content: "پیش نظارہ یہاں ظاہر ہوگا";
	color: #94a3b8;
	font-size: 14px;
}
.ext-presc-empty {
	display: none;
}
html[data-theme="dark"] .ext-presc {
	--ext-ink: #e5e7eb;
	--ext-muted: #94a3b8;
	--ext-line: #263252;
	--ext-soft: #111827;
	--ext-panel: #0f172a;
	--ext-accent: #3b82f6;
	--ext-accent-soft: #172554;
	--ext-success: #86efac;
	--ext-danger: #fca5a5;
}
html[data-theme="dark"] .ext-presc-input {
	background: #0b1220;
	border-color: #334155;
	color: #e5e7eb;
}
html[data-theme="dark"] .ext-presc-key,
html[data-theme="dark"] .ext-presc-key kbd,
html[data-theme="dark"] .ext-presc-btn-reset,
html[data-theme="dark"] .ext-presc-ticket {
	background: #0b1220;
	border-color: #334155;
	color: #e5e7eb;
}
html[data-theme="dark"] .ext-presc-preview-wrap {
	background: linear-gradient(180deg, #0b1220 0%, #111827 100%);
}
html[data-theme="dark"] .ext-presc-ticket .clinic-contact,
html[data-theme="dark"] .ext-presc-ticket .datef {
	color: #cbd5e1;
}
@media (max-width: 992px) {
	.ext-presc-grid {
		grid-template-columns: 1fr;
	}
	.ext-presc-hero {
		flex-direction: column;
		align-items: flex-start;
	}
	.ext-presc-keys {
		justify-content: flex-start;
	}
}
</style>

<div class="ext-presc">
	<div class="ext-presc-hero">
		<div>
			<h1 class="urdu">بیرونی نسخہ</h1>
			<p class="urdu">لکھیں، <strong>Tab</strong> سے پیش نظارہ بنائیں، پھر <strong>Q</strong> سے پرنٹ کریں</p>
		</div>
		<div class="ext-presc-keys">
			<span class="ext-presc-key urdu"><kbd>Tab</kbd> پیش نظارہ</span>
			<span class="ext-presc-key urdu"><kbd>Q</kbd> پرنٹ</span>
		</div>
	</div>

	<div class="ext-presc-grid">
		<section class="ext-presc-panel">
			<div class="ext-presc-panel-head">
				<h2 class="urdu">پیش نظارہ</h2>
				<span><?php echo htmlspecialchars($todayUrdu, ENT_QUOTES, 'UTF-8'); ?></span>
			</div>
			<div class="ext-presc-preview-wrap">
				<div class="ext-presc-ticket" id="report">
					<div class="print-header">
						<img src="images/chinioti.PNG" alt="چنیوٹی شفاخانہ" class="print-logo">
						<div class="clinic-contact">Ph: 047-6336054 - Cell: 0300-7716054</div>
					</div>
					<div class="datef urdu">
						تاریخ: <span class="mr-3"><?php echo htmlspecialchars($todayUrdu, ENT_QUOTES, 'UTF-8'); ?></span>
					</div>
					<div class="Nc">
						<div id="medicineOutput" class="urdu"></div>
					</div>
				</div>
			</div>
		</section>

		<section class="ext-presc-panel">
			<div class="ext-presc-panel-head">
				<h2 class="urdu">تحریر</h2>
				<span class="urdu">ہر دوا الگ لائن پر</span>
			</div>
			<div class="ext-presc-panel-body">
				<label class="ext-presc-label urdu" for="extPrescInput">نسخہ لکھیں</label>
				<textarea
					id="extPrescInput"
					rows="8"
					placeholder="یہاں لکھیں۔۔۔۔۔۔"
					class="ext-presc-input urdu"
					name="m_name"
					required
					autofocus
				></textarea>
				<p class="ext-presc-hint urdu">Tab دبائیں تاکہ متن رسید کے پیش نظارے میں آجائے، پھر Q سے براہِ راست پرنٹ ڈائیلاگ کھلے گا۔</p>
				<div class="ext-presc-actions">
					<button type="button" class="ext-presc-btn ext-presc-btn-print urdu" id="extPrintBtn">
						<i class="fa fa-print ml-1"></i>پرنٹ
					</button>
					<button type="button" class="ext-presc-btn ext-presc-btn-reset urdu reset" id="extResetBtn">
						خالی کریں
					</button>
				</div>
			</div>
		</section>
	</div>
</div>

<script>
(function () {
	function buildPrintHtml() {
		var report = document.getElementById('report');
		if (!report) return '';
		var receiptContent = report.innerHTML;
		return '' +
			'<div class="ext-print-root" style="margin:0 auto;padding:6px 4px 8px;font-family:\'font-urdu\',\'Jameel Noori Nastaleeq\',Arial,sans-serif;font-size:20px;direction:rtl;width:75mm;box-sizing:border-box;">' +
				'<style>' +
					'.ext-print-root .print-header{text-align:center;margin:0 0 8px;padding:0 0 6px;border-bottom:1px solid #222;}' +
					'.ext-print-root .print-logo{display:block;margin:0 auto 4px;width:170px;max-width:88%;height:auto;}' +
					'.ext-print-root .clinic-contact{font-family:Arial,sans-serif;font-size:11px;line-height:1.3;text-align:center;direction:ltr;letter-spacing:0.2px;}' +
					'.ext-print-root .Nc{font-size:20px;margin-bottom:5px;text-align:right;}' +
					'.ext-print-root .datef{font-size:14px;text-align:left;margin:8px 0 10px;}' +
					'.ext-print-root #medicineOutput{font-size:20px;line-height:1.6;}' +
				'</style>' +
				receiptContent +
			'</div>';
	}

	function applyPreviewFromTextarea(textarea, outputDiv) {
		var lines = textarea.value.trim().split('\n').filter(function (line) {
			return line.trim() !== '';
		});
		outputDiv.innerHTML = '';
		lines.forEach(function (name) {
			var lineDiv = document.createElement('div');
			lineDiv.textContent = name.trim();
			outputDiv.appendChild(lineDiv);
		});
		return lines.length > 0;
	}

	function printReceipt() {
		var outputDiv = document.getElementById('medicineOutput');
		if (!outputDiv || !outputDiv.children.length) {
			var textarea = document.getElementById('extPrescInput');
			if (textarea) applyPreviewFromTextarea(textarea, outputDiv);
		}
		if (!outputDiv || !outputDiv.children.length) {
			alert('پہلے نسخہ لکھیں اور Tab دبائیں');
			return false;
		}

		var html = buildPrintHtml();
		if (typeof PrintTracker !== 'undefined' && typeof PrintTracker.printHtml === 'function') {
			PrintTracker.printHtml(html, 'ext-presc', null, 'بیرونی نسخہ');
			return false;
		}
		return false;
	}

	document.addEventListener('DOMContentLoaded', function () {
		var textarea = document.getElementById('extPrescInput');
		var outputDiv = document.getElementById('medicineOutput');
		var resetBtn = document.getElementById('extResetBtn');
		var printBtn = document.getElementById('extPrintBtn');

		if (!textarea || !outputDiv) return;

		textarea.addEventListener('keydown', function (e) {
			if (e.key !== 'Tab') return;
			e.preventDefault();
			applyPreviewFromTextarea(textarea, outputDiv);
			textarea.blur();
		});

		if (resetBtn) {
			resetBtn.addEventListener('click', function () {
				textarea.value = '';
				outputDiv.innerHTML = '';
				textarea.focus();
			});
		}

		if (printBtn) {
			printBtn.addEventListener('click', function (e) {
				e.preventDefault();
				printReceipt();
			});
		}

		document.addEventListener('keydown', function (e) {
			if (!(e.key === 'q' || e.key === 'Q' || e.keyCode === 81)) return;
			if (e.target && /^(INPUT|TEXTAREA|SELECT)$/i.test(e.target.tagName)) return;
			if (e.target && e.target.isContentEditable) return;
			if (document.querySelector('.modal.show')) return;
			e.preventDefault();
			printReceipt();
		});
	});

	window.printReceipt = printReceipt;
})();
</script>

<?php
	include 'include/footer.php';
?>
