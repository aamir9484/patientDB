<?php
	require_once __DIR__ . '/include/config.php';
	require_once __DIR__ . '/include/functions.php';

	if(empty($_SESSION['admin_id'])){
		http_response_code(403);
		exit('Forbidden');
	}

	if(empty($connection_database)){
		http_response_code(500);
		exit('Database connection error');
	}

	@mysqli_query($connection_database, "SET NAMES utf8mb4");
	@mysqli_set_charset($connection_database, 'utf8mb4');

	$title    = '';
	$raw_html = '';
	$filename = 'note.pdf';

	if(isset($_POST['notes_pdf']) && $_POST['notes_pdf'] === '1'){
		$title    = isset($_POST['notes_pdf_title']) ? (string)$_POST['notes_pdf_title'] : 'نوٹ';
		$raw_html = isset($_POST['notes_pdf_html']) ? (string)$_POST['notes_pdf_html'] : '';
		$filename = notes_pdf_filename($title);
	} else {
		$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
		if($id <= 0){
			http_response_code(400);
			exit('Missing note id.');
		}
		$res = @mysqli_query($connection_database, "SELECT id, title, content FROM notes WHERE id='$id' LIMIT 1");
		if(!$res || !($row = mysqli_fetch_assoc($res))){
			http_response_code(404);
			exit('Note not found.');
		}
		$title    = $row['title'] !== '' ? $row['title'] : '(بلا عنوان)';
		$raw_html = $row['content'];
		$filename = notes_pdf_filename($title);
	}

	$date_line = 'تاریخ: ' . date('d-m-Y') . '  ·  وقت: ' . date('h:i A');
	$body_html = notes_pdf_body_html($raw_html);
	$print_html = notes_pdf_print_html(notes_pdf_esc($title), notes_pdf_esc($date_line), $body_html);

	try {
		$pdfBytes = notes_pdf_via_browser($print_html);
		if($pdfBytes === false || $pdfBytes === ''){
			$pdfBytes = notes_pdf_via_mpdf($print_html);
		}

		$downloadName = preg_replace('/[\r\n"]/', '', $filename);
		header('Content-Type: application/pdf');
		header('Content-Disposition: inline; filename="' . $downloadName . '"');
		header('Cache-Control: private, max-age=0, must-revalidate');
		header('Pragma: public');
		header('Content-Length: ' . strlen($pdfBytes));
		echo $pdfBytes;
		exit;
	} catch (\Throwable $e){
		http_response_code(500);
		header('Content-Type: text/plain; charset=utf-8');
		exit('PDF generation failed: ' . $e->getMessage());
	}

	function notes_pdf_esc($s){
		return htmlspecialchars((string)$s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
	}

	function notes_pdf_filename($s){
		$s = trim($s);
		if($s === ''){ return 'note.pdf'; }
		$s = preg_replace('/[\\\\\/:*?"<>|\r\n\t]+/u', ' ', $s);
		$s = preg_replace('/\s+/u', ' ', $s);
		$s = trim($s);
		if(function_exists('mb_substr') && mb_strlen($s) > 80){
			$s = mb_substr($s, 0, 80);
		} elseif(strlen($s) > 80){
			$s = substr($s, 0, 80);
		}
		return $s . '.pdf';
	}

	function notes_pdf_body_html($html){
		$clean = notes_pdf_sanitize_html($html);
		$text = trim(html_entity_decode(strip_tags(str_replace(array('<br>','<br/>','<br />'), ' ', $clean)), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
		if($text === ''){
			return '<p>' . notes_pdf_esc('(اس نوٹ کی کوئی مواد نہیں ہے)') . '</p>';
		}
		return $clean;
	}

	function notes_pdf_safe_style($attr_blob){
		if(!preg_match('/\bstyle\s*=\s*("([^"]*)"|\'([^\']*)\')/i', $attr_blob, $m)){
			return '';
		}
		$style = ($m[1][0] === '"') ? $m[2] : $m[3];
		$keep = array();
		foreach(explode(';', $style) as $part){
			$part = trim($part);
			if($part === '' || strpos($part, ':') === false){ continue; }
			$bits = explode(':', $part, 2);
			$prop = strtolower(trim($bits[0]));
			$val  = trim($bits[1]);
			if(!in_array($prop, array('font-size','font-weight','font-style','text-decoration'), true)){ continue; }
			if(preg_match('/expression|url\s*\(|javascript/i', $val)){ continue; }
			if(!preg_match('/^[a-z0-9.\s%\-]+$/i', $val)){ continue; }
			$keep[] = $prop . ':' . $val;
		}
		return implode(';', $keep);
	}

	function notes_pdf_font_size_css($n){
		$map = array(1 => '10pt', 2 => '12pt', 3 => '14pt', 4 => '16pt', 5 => '20pt', 6 => '26pt', 7 => '32pt');
		$n = (int)$n;
		return isset($map[$n]) ? $map[$n] : '';
	}

	function notes_pdf_sanitize_html($html){
		if($html === null || $html === ''){ return ''; }

		$html = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $html);
		$html = preg_replace('#<style\b[^>]*>.*?</style>#is', '', $html);
		$html = preg_replace('/<!--.*?-->/s', '', $html);
		$html = preg_replace('#\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)#i', '', $html);
		$html = strip_tags($html, '<p><div><br><b><strong><i><em><u><s><strike><h1><h2><h3><h4><h5><h6><ul><ol><li><blockquote><span><font>');

		$html = preg_replace_callback('#</?([a-z0-9]+)(\s[^>]*)?>#i', function($m){
			$full = $m[0];
			$tag  = strtolower($m[1]);
			$is_close = (isset($full[1]) && $full[1] === '/');
			if($is_close){
				return ($tag === 'font') ? '</span>' : '</' . $tag . '>';
			}
			if($tag === 'br'){ return '<br>'; }
			$attrs = isset($m[2]) ? $m[2] : '';
			$style = notes_pdf_safe_style($attrs);
			if($tag === 'font'){
				if(preg_match('/\bsize\s*=\s*["\']?([1-7])/i', $attrs, $sm)){
					$fs = notes_pdf_font_size_css($sm[1]);
					if($fs !== ''){
						$style = $style === '' ? ('font-size:' . $fs) : ('font-size:' . $fs . ';' . $style);
					}
				}
				return $style !== '' ? '<span style="' . $style . '">' : '<span>';
			}
			if($tag === 'span'){
				return $style !== '' ? '<span style="' . $style . '">' : '<span>';
			}
			return '<' . $tag . '>';
		}, $html);

		return $html;
	}

	function notes_pdf_print_html($title, $date_line, $body_html){
		$font_css = '';
		$font_file = __DIR__ . '/fonts/font-urdu.ttf';
		if(is_file($font_file)){
			$font_css = '@font-face{font-family:"font-urdu";src:url("data:font/ttf;base64,'
				. base64_encode(file_get_contents($font_file))
				. '") format("truetype");}';
		}

		return '<!DOCTYPE html>
<html lang="ur" dir="rtl">
<head>
<meta charset="utf-8">
<style>
' . $font_css . '
@page { size: A4; margin: 16mm; }
html, body { margin: 0; padding: 0; }
body {
	font-family: "font-urdu", "Jameel Noori Nastaleeq", serif;
	direction: rtl;
	text-align: right;
	font-size: 14pt;
	line-height: 2.1;
	color: #111;
}
.note-title { font-size: 22pt; margin: 0 0 8px 0; line-height: 1.8; }
.meta { font-size: 11pt; color: #444; margin: 0 0 10px 0; }
hr { border: none; border-top: 0.6pt solid #333; margin: 6px 0 14px 0; }
.note-body p, .note-body div { margin: 0 0 10px 0; }
.note-body b, .note-body strong { font-weight: 700; }
.note-body i, .note-body em { font-style: italic; }
.note-body u,
.note-body span[style*="text-decoration:underline"],
.note-body span[style*="text-decoration: underline"] {
	text-decoration: underline solid currentColor 0.7pt;
	text-decoration-skip-ink: none;
	-webkit-text-decoration-skip: none;
	text-underline-offset: 0.06em;
	text-underline-position: auto;
}
.note-body s, .note-body strike { text-decoration: line-through; }
.note-body h1, .note-body h2, .note-body h3, .note-body h4, .note-body h5, .note-body h6 {
	font-weight: 700; margin: 10px 0 6px 0; line-height: 1.8;
}
.note-body h2 { font-size: 18pt; }
.note-body h3 { font-size: 16pt; }
.note-body ul, .note-body ol { margin: 0 0 10px 0; padding-right: 22px; }
.note-body li { margin: 0 0 4px 0; }
</style>
</head>
<body>
	<div class="note-title">' . $title . '</div>
	<p class="meta">' . $date_line . '</p>
	<hr>
	<div class="note-body">' . $body_html . '</div>
</body>
</html>';
	}

	function notes_pdf_browser_bin(){
		$cands = array(
			'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
			'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
			'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
			'C:\\Program Files\\Microsoft\\Edge\\Application\\msedge.exe',
		);
		foreach($cands as $c){
			if(is_file($c)){ return $c; }
		}
		return null;
	}

	function notes_pdf_rmdir($dir){
		if(!is_dir($dir)){ return; }
		$items = @scandir($dir);
		if($items === false){ return; }
		foreach($items as $item){
			if($item === '.' || $item === '..'){ continue; }
			$path = $dir . DIRECTORY_SEPARATOR . $item;
			if(is_dir($path)){ notes_pdf_rmdir($path); }
			else { @unlink($path); }
		}
		@rmdir($dir);
	}

	function notes_pdf_via_browser($html){
		$bin = notes_pdf_browser_bin();
		if(!$bin){ return false; }

		$dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'notespdf_' . uniqid('', true);
		if(!@mkdir($dir, 0777, true)){ return false; }
		$profile = $dir . DIRECTORY_SEPARATOR . 'profile';
		@mkdir($profile, 0777, true);

		$html_file = $dir . DIRECTORY_SEPARATOR . 'note.html';
		$pdf_file  = $dir . DIRECTORY_SEPARATOR . 'note.pdf';
		file_put_contents($html_file, $html);

		$html_url = 'file:///' . str_replace('\\', '/', $html_file);
		$cmd = '"' . $bin . '"'
			. ' --headless=new --disable-gpu --no-first-run --no-default-browser-check'
			. ' --hide-scrollbars --no-pdf-header-footer'
			. ' --allow-file-access-from-files'
			. ' --virtual-time-budget=10000'
			. ' --user-data-dir="' . $profile . '"'
			. ' --print-to-pdf="' . $pdf_file . '"'
			. ' "' . $html_url . '"';

		@exec($cmd);

		$bytes = false;
		if(is_file($pdf_file) && filesize($pdf_file) > 500){
			$bytes = file_get_contents($pdf_file);
		}
		notes_pdf_rmdir($dir);
		return $bytes;
	}

	function notes_pdf_via_mpdf($print_html){
		$autoload = __DIR__ . '/libs/mpdf/vendor/autoload.php';
		if(!is_file($autoload)){
			throw new RuntimeException('mPDF autoloader not found.');
		}
		require_once $autoload;

		$defaults = (new \Mpdf\Config\ConfigVariables())->getDefaults();
		$mpdf = new \Mpdf\Mpdf([
			'mode'             => 'utf-8',
			'format'           => 'A4',
			'margin_left'      => 16,
			'margin_right'     => 16,
			'margin_top'       => 20,
			'margin_bottom'    => 20,
			'default_font'     => 'dejavusans',
			'autoScriptToLang' => false,
			'autoLangToFont'   => false,
			'autoArabic'       => true,
			'tempDir'          => sys_get_temp_dir(),
			'fontDir'          => $defaults['fontDir'],
			'fontdata'         => (new \Mpdf\Config\FontVariables())->getDefaults()['fontdata'],
		]);
		$mpdf->SetDirectionality('rtl');
		$mpdf->AddPage();
		$mpdf->WriteHTML($print_html);
		return $mpdf->Output('', 'S');
	}
