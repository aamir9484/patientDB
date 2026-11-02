<?php
	require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';

	if(!isset($connection_database) || !$connection_database){
		die('Database connection error');
	}

	// Ensure utf8mb4 so Urdu (and emoji) content round-trips safely.
	@mysqli_query($connection_database, "SET NAMES utf8mb4");
	@mysqli_set_charset($connection_database, 'utf8mb4');

	// Lightweight auto-create if the user hasn't re-imported the SQL dump yet.
	$check = @mysqli_query($connection_database, "SHOW TABLES LIKE 'notes'");
	if(!$check || mysqli_num_rows($check) === 0){
		@mysqli_query($connection_database, "CREATE TABLE IF NOT EXISTS `notes` (
			`id` int(11) NOT NULL AUTO_INCREMENT,
			`title` varchar(500) NOT NULL,
			`content` longtext NOT NULL,
			`created_at` datetime NOT NULL DEFAULT current_timestamp(),
			`updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			PRIMARY KEY (`id`),
			KEY `updated_at` (`updated_at`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
	}

	$action = isset($_POST['notes_action']) ? $_POST['notes_action'] : (isset($_GET['action']) ? $_GET['action'] : '');

	if($action === 'save' && isset($_POST['notes_title'])){
		$title   = cleanStr($_POST['notes_title']);
		$content = isset($_POST['notes_content']) ? $_POST['notes_content'] : '';
		// content is HTML produced by the rich editor; sanitize script/style + inline event handlers
		$content = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $content);
		$content = preg_replace('#<style(.*?)>(.*?)</style>#is', '', $content);
		$content = preg_replace('#\son[a-z]+="[^"]*"#i', '', $content);
		$content = preg_replace("#\son[a-z]+='[^']*'#i", '', $content);
		$safe_content = mysqli_real_escape_string($connection_database, $content);

		if(isset($_POST['note_id']) && (int)$_POST['note_id'] > 0){
			$note_id = (int)$_POST['note_id'];
			$q = "UPDATE notes SET title='$title', content='$safe_content' WHERE id='$note_id'";
		} else {
			$q = "INSERT INTO notes (title, content) VALUES ('$title', '$safe_content')";
		}
		if(mysqli_query($connection_database, $q)){
			$new_id = isset($note_id) ? $note_id : mysqli_insert_id($connection_database);
			$error[] = "Added Successfully == check == success";
			$_GET['id'] = (string)$new_id;
		} else {
			$error[] = "Something went wrong == exclamation-triangle == danger";
		}
	}

	if($action === 'delete' && isset($_POST['note_id']) && (int)$_POST['note_id'] > 0){
		$note_id = (int)$_POST['note_id'];
		if(mysqli_query($connection_database, "DELETE FROM notes WHERE id='$note_id'")){
			$error[] = "Deleted Successfully == trash == danger";
		} else {
			$error[] = "Something went wrong == exclamation-triangle == danger";
		}
	}

	// Load list
	$list_q = "SELECT id, title, updated_at FROM notes ORDER BY updated_at DESC, id DESC";
	$list_res = @mysqli_query($connection_database, $list_q);
	$notes_list = array();
	if($list_res){
		while($row = mysqli_fetch_assoc($list_res)){
			$notes_list[] = $row;
		}
	}

	// Load selected note
	$current_note = null;
	$open_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
	if($open_id > 0){
		$open_id_esc = (int)$open_id;
		$r = @mysqli_query($connection_database, "SELECT id, title, content, updated_at FROM notes WHERE id='$open_id_esc' LIMIT 1");
		if($r && $row = mysqli_fetch_assoc($r)){
			$current_note = $row;
		}
	}

	$is_editing = $current_note ? true : false;
?>

<link rel="stylesheet" type="text/css" href="css/notes.css?v=20260905c">

<div class="notes-app" data-state="<?php echo $is_editing ? 'editing' : 'fresh'; ?>">

	<aside class="notes-sidebar">
		<div class="notes-sidebar-head">
			<div class="notes-sidebar-title urdu">
				<i class="fa fa-sticky-note"></i>
				<span>نوٹس</span>
			</div>
			<button type="button" id="notesNewBtnSidebar" class="notes-sidebar-new urdu" title="نیا نوٹ">
				<i class="fa fa-plus"></i>
			</button>
		</div>

		<div class="notes-search-wrap">
			<i class="fa fa-search notes-search-icon"></i>
			<input type="text" id="notesSearch" class="notes-search-input urdu" placeholder="نوٹ تلاش کریں...">
		</div>

		<div class="notes-list-meta urdu">
			<span class="notes-count-pill"><?php echo count($notes_list); ?></span>
			<span>محفوظ شدہ نوٹس</span>
		</div>

		<ul class="notes-list" id="notesList">
			<?php if(empty($notes_list)): ?>
				<li class="notes-list-empty urdu">
					<i class="fa fa-file-text-o"></i>
					<span>ابھی تک کوئی نوٹ محفوظ نہیں ہوا</span>
					<small class="urdu">نیا نوٹ شروع کرنے کے لیے اوپر + بٹن دبائیں</small>
				</li>
			<?php else: ?>
				<?php foreach($notes_list as $n):
					$is_active = ($open_id === (int)$n['id']) ? 'active' : '';
					$ts = !empty($n['updated_at']) ? date('d-m-Y · h:i A', strtotime($n['updated_at'])) : '';
				?>
					<li class="notes-list-item <?php echo $is_active; ?>" data-id="<?php echo (int)$n['id']; ?>" data-title="<?php echo htmlspecialchars($n['title'], ENT_QUOTES); ?>">
						<a href="notes.php?id=<?php echo (int)$n['id']; ?>" class="notes-list-text urdu" title="کھولیں">
							<span class="notes-list-title"><?php echo htmlspecialchars($n['title'] !== '' ? $n['title'] : '(بلا عنوان)'); ?></span>
							<span class="notes-list-date"><?php echo htmlspecialchars($ts); ?></span>
						</a>
						<div class="notes-list-actions">
							<a href="notes.php?id=<?php echo (int)$n['id']; ?>" class="notes-list-action notes-action-edit" title="ترمیم کریں" aria-label="Edit">
								<i class="fa fa-pencil"></i>
							</a>
							<button type="button" class="notes-list-action notes-action-delete" data-id="<?php echo (int)$n['id']; ?>" title="حذف کریں" aria-label="Delete">
								<i class="fa fa-trash"></i>
							</button>
						</div>
					</li>
				<?php endforeach; ?>
			<?php endif; ?>
		</ul>
	</aside>

	<main class="notes-main">
		<div class="notes-main-inner">

			<header class="notes-header">
				<div class="notes-header-left">
					<div class="notes-header-icon">
						<i class="fa fa-<?php echo $is_editing ? 'edit' : 'file-text-o'; ?>"></i>
					</div>
					<div class="notes-header-text">
						<h1 class="notes-header-title urdu">
							<?php echo $is_editing ? 'نوٹ میں ترمیم' : 'نیا نوٹ'; ?>
						</h1>
						<p class="notes-header-sub urdu" id="notesSavedAt">
							<?php if($current_note && !empty($current_note['updated_at'])){
								echo 'آخری اپ ڈیٹ: ' . htmlspecialchars(date('d-m-Y h:i A', strtotime($current_note['updated_at'])));
							} else {
								echo 'لکھنا شروع کریں اور محفوظ کریں';
							} ?>
						</p>
					</div>
				</div>
				<div class="notes-header-actions">
					<button type="button" id="notesNewBtn" class="notes-btn notes-btn-ghost urdu" title="نیا نوٹ">
						<i class="fa fa-plus-circle"></i><span>نیا</span>
					</button>
					<button type="button" id="notesSaveBtn" class="notes-btn notes-btn-success urdu" title="محفوظ کریں (Ctrl+S)">
						<i class="fa fa-save"></i><span>محفوظ کریں</span>
					</button>
					<button type="button" id="notesPdfBtn" class="notes-btn notes-btn-danger urdu" title="PDF بنائیں">
						<i class="fa fa-file-pdf-o"></i><span>PDF بنائیں</span>
					</button>
					<button type="button" id="notesDeleteBtn" class="notes-btn notes-btn-outline-danger urdu <?php echo $is_editing ? '' : 'd-none'; ?>" title="حذف کریں">
						<i class="fa fa-trash"></i><span>حذف</span>
					</button>
				</div>
			</header>

			<form id="notesForm" method="post" action="notes.php" class="notes-form">
				<input type="hidden" name="notes_action" value="save">
				<input type="hidden" name="note_id" id="noteIdField" value="<?php echo $current_note ? (int)$current_note['id'] : ''; ?>">

				<div class="notes-title-wrap">
					<input
						type="text"
						name="notes_title"
						id="notesTitle"
						class="notes-title-input urdu"
						placeholder="نوٹ کا عنوان یہاں لکھیں..."
						value="<?php echo $current_note ? htmlspecialchars($current_note['title'], ENT_QUOTES) : ''; ?>"
					>
				</div>

				<div class="notes-editor-shell">
					<div class="notes-editor-toolbar urdu" role="toolbar" aria-label="Editor toolbar">
						<div class="ne-group">
							<button type="button" class="ne-btn" data-cmd="bold" title="Bold"><i class="fa fa-bold"></i></button>
							<button type="button" class="ne-btn" data-cmd="italic" title="Italic"><i class="fa fa-italic"></i></button>
							<button type="button" class="ne-btn" data-cmd="underline" title="Underline"><i class="fa fa-underline"></i></button>
						</div>
						<span class="ne-sep"></span>
						<div class="ne-group">
							<button type="button" class="ne-btn" data-cmd="insertUnorderedList" title="Bullet list"><i class="fa fa-list-ul"></i></button>
							<button type="button" class="ne-btn" data-cmd="insertOrderedList" title="Numbered list"><i class="fa fa-list-ol"></i></button>
						</div>
						<span class="ne-sep"></span>
						<div class="ne-group">
							<button type="button" class="ne-btn" data-cmd="justifyRight" title="Right"><i class="fa fa-align-right"></i></button>
							<button type="button" class="ne-btn" data-cmd="justifyCenter" title="Center"><i class="fa fa-align-center"></i></button>
							<button type="button" class="ne-btn" data-cmd="justifyLeft" title="Left"><i class="fa fa-align-left"></i></button>
						</div>
						<span class="ne-sep"></span>
						<div class="ne-group">
							<button type="button" class="ne-btn" data-cmd="formatBlock" data-arg="H2" title="Heading"><i class="fa fa-header"></i></button>
							<button type="button" class="ne-btn" data-cmd="formatBlock" data-arg="P" title="Paragraph"><i class="fa fa-paragraph"></i></button>
						</div>
						<span class="ne-sep"></span>
						<div class="ne-group">
							<select class="ne-select" id="neFontSize" title="Font size" aria-label="Font size">
								<option value="3">عمومی سائز</option>
								<option value="1">چھوٹا</option>
								<option value="2">درمیانہ</option>
								<option value="4">بڑا</option>
								<option value="5">بہت بڑا</option>
								<option value="6">سب سے بڑا</option>
							</select>
							<button type="button" class="ne-btn" id="neClearBtn" title="فارمیٹنگ صاف کریں"><i class="fa fa-eraser"></i></button>
						</div>
					</div>

					<div
						id="notesEditor"
						class="notes-editor urdu"
						contenteditable="true"
						spellcheck="false"
						dir="rtl"
						data-placeholder="یہاں لکھنا شروع کریں..."
					><?php echo $current_note ? $current_note['content'] : ''; ?></div>
				</div>

				<textarea name="notes_content" id="notesContentMirror" class="d-none"></textarea>

				<footer class="notes-footer urdu">
					<div class="notes-footer-stat">
						<i class="fa fa-pencil"></i>
						<span id="notesWordCount">0 لفظ</span>
					</div>
					<div class="notes-footer-stat">
						<i class="fa fa-clock-o"></i>
						<span id="notesCharCount">0 حروف</span>
					</div>
					<?php if($is_editing): ?>
						<div class="notes-footer-stat">
							<i class="fa fa-bookmark"></i>
							<span>ID #<?php echo (int)$current_note['id']; ?></span>
						</div>
					<?php endif; ?>
				</footer>
			</form>
		</div>
	</main>
</div>

<form id="notesDeleteForm" method="post" action="notes.php" class="d-none">
	<input type="hidden" name="notes_action" value="delete">
	<input type="hidden" name="note_id" id="notesDeleteId" value="">
</form>

<div id="notesConfirm" class="notes-confirm" aria-hidden="true" role="alertdialog" aria-labelledby="notesConfirmTitle" aria-describedby="notesConfirmMsg">
	<div class="notes-confirm-backdrop"></div>
	<div class="notes-confirm-card" role="document">
		<div class="notes-confirm-icon">
			<i class="fa fa-trash-o"></i>
		</div>
		<div class="notes-confirm-body">
			<h3 id="notesConfirmTitle" class="notes-confirm-title urdu">نوٹ حذف کریں؟</h3>
			<p id="notesConfirmMsg" class="notes-confirm-msg urdu">کیا آپ واقعی یہ نوٹ حذف کرنا چاہتے ہیں؟ یہ واپس نہیں آئے گا۔</p>
		</div>
		<div class="notes-confirm-actions">
			<button type="button" id="notesConfirmCancel" class="notes-confirm-btn notes-confirm-cancel urdu">
				<i class="fa fa-times"></i><span>منسوخ</span>
			</button>
			<button type="button" id="notesConfirmOk" class="notes-confirm-btn notes-confirm-danger urdu">
				<i class="fa fa-trash"></i><span>ہاں، حذف کریں</span>
			</button>
		</div>
	</div>
</div>

<form id="notesPdfLiveForm" method="post" action="notes-pdf.php" target="_blank" class="d-none">
	<input type="hidden" name="notes_pdf" value="1">
	<input type="hidden" name="notes_pdf_title" id="notesPdfLiveTitle" value="">
	<input type="hidden" name="notes_pdf_html" id="notesPdfLiveHtml" value="">
</form>

<script src="js/notes.js?v=20260905d"></script>

<?php
	include 'include/footer.php';
?>