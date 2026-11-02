(function(){
	'use strict';

	function ready(fn){
		if(document.readyState !== 'loading'){fn();}
		else{document.addEventListener('DOMContentLoaded', fn);}
	}

	ready(function(){
		var editor    = document.getElementById('notesEditor');
		var titleEl   = document.getElementById('notesTitle');
		var form      = document.getElementById('notesForm');
		var mirror    = document.getElementById('notesContentMirror');
		var noteId    = document.getElementById('noteIdField');
		var saveBtn   = document.getElementById('notesSaveBtn');
		var newBtns   = document.querySelectorAll('#notesNewBtn, #notesNewBtnSidebar');
		var pdfBtn    = document.getElementById('notesPdfBtn');
		var deleteBtn = document.getElementById('notesDeleteBtn');
		var searchEl  = document.getElementById('notesSearch');
		var listEl    = document.getElementById('notesList');
		var wordCount = document.getElementById('notesWordCount');
		var charCount = document.getElementById('notesCharCount');
		var savedAtEl = document.getElementById('notesSavedAt');
		var deleteForm= document.getElementById('notesDeleteForm');
		var deleteIdField = document.getElementById('notesDeleteId');
		var pdfLiveForm    = document.getElementById('notesPdfLiveForm');
		var pdfLiveTitle   = document.getElementById('notesPdfLiveTitle');
		var pdfLiveHtml    = document.getElementById('notesPdfLiveHtml');

		if(!editor || !form){return;}

		function syncMirror(){
			if(mirror){ mirror.value = editor.innerHTML; }
		}

		function updateWordCount(){
			var text = (editor.innerText || '').trim();
			var words = text ? text.split(/\s+/).length : 0;
			var chars = text.length;
			if(wordCount){ wordCount.textContent = words + ' لفظ'; }
			if(charCount){ charCount.textContent = chars + ' حروف'; }
		}

		function getNoteId(){
			return noteId && noteId.value ? parseInt(noteId.value, 10) : 0;
		}

		function hasDirtyContent(){
			var t = (titleEl.value || '').trim();
			var c = (editor.innerText || '').trim();
			return t.length > 0 || c.length > 0;
		}

		// ---------- Toolbar (rich text) ----------
		function ensureRtl(){
			// Walk immediate block children and normalize direction to RTL.
			// execCommand('formatBlock') can introduce elements without
			// our direction attribute; this keeps the editor consistently RTL.
			if(!editor){return;}
			editor.setAttribute('dir','rtl');
			var blocks = editor.querySelectorAll('p, div, h1, h2, h3, h4, h5, h6, li, blockquote, pre');
			blocks.forEach(function(el){
				var cur = (el.getAttribute('dir') || '').toLowerCase();
				if(cur !== 'rtl'){ el.setAttribute('dir','rtl'); }
			});
		}

		document.querySelectorAll('.ne-btn[data-cmd]').forEach(function(btn){
			btn.addEventListener('mousedown', function(e){
				e.preventDefault();
				var cmd = btn.getAttribute('data-cmd');
				var arg = btn.getAttribute('data-arg') || null;
				try{
					document.execCommand(cmd, false, arg);
				}catch(err){}
				ensureRtl();
				editor.focus();
				updateWordCount();
				markDirty();
			});
		});

		var fontSizeEl = document.getElementById('neFontSize');
		if(fontSizeEl){
			fontSizeEl.addEventListener('change', function(){
				try{ document.execCommand('fontSize', false, fontSizeEl.value); }catch(e){}
				editor.focus();
				markDirty();
			});
		}

		var clearBtn = document.getElementById('neClearBtn');
		if(clearBtn){
			clearBtn.addEventListener('mousedown', function(e){
				e.preventDefault();
				try{ document.execCommand('removeFormat'); }catch(err){}
				editor.focus();
				markDirty();
			});
		}

		// ---------- Save ----------
		function doSave(){
			if(!titleEl.value.trim()){
				titleEl.focus();
				titleEl.classList.add('is-invalid');
				setTimeout(function(){ titleEl.classList.remove('is-invalid'); }, 1500);
				return;
			}
			syncMirror();
			form.submit();
		}

		if(saveBtn){ saveBtn.addEventListener('click', doSave); }

		function bindCtrlSave(el){
			el.addEventListener('keydown', function(e){
				if((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's'){
					e.preventDefault();
					doSave();
				}
			});
		}
		bindCtrlSave(editor);
		bindCtrlSave(titleEl);

		// Tab from title → focus editor (place caret at end of content)
		titleEl.addEventListener('keydown', function(e){
			if(e.key === 'Tab' && !e.shiftKey && !e.ctrlKey && !e.metaKey && !e.altKey){
				e.preventDefault();
				editor.focus();
				try{
					var range = document.createRange();
					range.selectNodeContents(editor);
					range.collapse(false); // end of content
					var sel = window.getSelection();
					sel.removeAllRanges();
					sel.addRange(range);
				}catch(err){}
			}
		});

		// Shift+Tab from editor → focus title (caret at end of title)
		editor.addEventListener('keydown', function(e){
			if(e.key === 'Tab' && e.shiftKey && !e.ctrlKey && !e.metaKey && !e.altKey){
				e.preventDefault();
				titleEl.focus();
				try{
					var v = titleEl.value;
					titleEl.setSelectionRange(v.length, v.length);
				}catch(err){}
			}
		});

		// ---------- New note ----------
		newBtns.forEach(function(btn){
			btn.addEventListener('click', function(e){
				e.preventDefault();
				window.location.href = 'notes.php';
			});
		});

		// ---------- Delete (custom toast confirmation) ----------
		var confirmEl   = document.getElementById('notesConfirm');
		var confirmOk   = document.getElementById('notesConfirmOk');
		var confirmCancel = document.getElementById('notesConfirmCancel');
		var confirmTitle = document.getElementById('notesConfirmTitle');
		var confirmMsg   = document.getElementById('notesConfirmMsg');
		var confirmCard  = confirmEl ? confirmEl.querySelector('.notes-confirm-card') : null;
		var lastFocus    = null;
		var pendingDeleteId = null;

		function openConfirm(id, label){
			if(!confirmEl || !confirmOk){ return; }
			pendingDeleteId = id;
			lastFocus = document.activeElement;

			if(label && confirmMsg){
				confirmMsg.innerHTML = 'کیا آپ واقعی <strong style="color:var(--notes-text);">' +
					escapeHtml(label) + '</strong> حذف کرنا چاہتے ہیں؟ یہ واپس نہیں آئے گا۔';
			} else if(confirmMsg){
				confirmMsg.textContent = 'کیا آپ واقعی یہ نوٹ حذف کرنا چاہتے ہیں؟ یہ واپس نہیں آئے گا۔';
			}

			confirmEl.classList.add('is-open');
			confirmEl.setAttribute('aria-hidden', 'false');
			// small shake on the card for visual punch
			confirmEl.classList.add('is-shake');
			setTimeout(function(){ confirmEl.classList.remove('is-shake'); }, 600);

			setTimeout(function(){ confirmOk.focus(); }, 60);
		}

		function closeConfirm(){
			if(!confirmEl){ return; }
			confirmEl.classList.remove('is-open');
			confirmEl.setAttribute('aria-hidden', 'true');
			pendingDeleteId = null;
			if(lastFocus && typeof lastFocus.focus === 'function'){
				try{ lastFocus.focus(); }catch(e){}
			}
		}

		function performDelete(id){
			if(!id){ return; }
			if(deleteForm && deleteIdField){
				deleteIdField.value = id;
				deleteForm.submit();
			}
		}

		function doDelete(id, label){
			if(!id){ return; }
			if(confirmEl && confirmOk){
				openConfirm(id, label);
			} else {
				// graceful fallback
				if(window.confirm('کیا آپ واقعی یہ نوٹ حذف کرنا چاہتے ہیں؟ یہ واپس نہیں آئے گا۔')){
					performDelete(id);
				}
			}
		}

		function escapeHtml(s){
			return String(s).replace(/[&<>"']/g, function(c){
				return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
			});
		}

		if(confirmOk){
			confirmOk.addEventListener('click', function(){
				var id = pendingDeleteId;
				closeConfirm();
				if(id){ performDelete(id); }
			});
		}
		if(confirmCancel){
			confirmCancel.addEventListener('click', closeConfirm);
		}
		if(confirmEl){
			confirmEl.addEventListener('click', function(e){
				if(e.target === confirmEl || e.target.classList.contains('notes-confirm-backdrop')){
					closeConfirm();
				}
			});
		}
		document.addEventListener('keydown', function(e){
			if(!confirmEl || !confirmEl.classList.contains('is-open')){ return; }
			if(e.key === 'Escape'){
				e.preventDefault();
				closeConfirm();
			} else if(e.key === 'Enter' && document.activeElement === confirmOk){
				e.preventDefault();
				confirmOk.click();
			}
		});

		if(deleteBtn){
			deleteBtn.addEventListener('click', function(){
				var id = getNoteId();
				var label = (titleEl && titleEl.value.trim()) || '';
				doDelete(id, label);
			});
		}

		// Sidebar per-note delete buttons
		if(listEl){
			listEl.addEventListener('click', function(e){
				var btn = e.target.closest('.notes-action-delete');
				if(btn){
					e.preventDefault();
					e.stopPropagation();
					var li = btn.closest('.notes-list-item');
					var label = li ? (li.getAttribute('data-title') || '') : '';
					doDelete(btn.getAttribute('data-id'), label);
					return;
				}
				// Edit buttons just navigate to ?id=... — let the <a> work normally
			});
		}

		// ---------- PDF ----------
		function doPdf(){
			var title = (titleEl.value || '').trim() || 'نوٹ';
			var liveText = (editor.innerText || '').trim();

			if(!liveText){
				alert('پہلے کچھ لکھیں۔');
				return;
			}
			if(pdfLiveForm && pdfLiveTitle && pdfLiveHtml){
				pdfLiveTitle.value = title;
				pdfLiveHtml.value = editor.innerHTML || '';
				pdfLiveForm.submit();
				return;
			}
			var id = getNoteId();
			if(id > 0){
				window.open('notes-pdf.php?id=' + id + '&_=' + Date.now(), '_blank');
			}
		}

		if(pdfBtn){
			pdfBtn.addEventListener('click', doPdf);
		}

		// ---------- Search ----------
		if(searchEl && listEl){
			searchEl.addEventListener('input', function(){
				var q = searchEl.value.trim().toLowerCase();
				var items = listEl.querySelectorAll('.notes-list-item');
				var visible = 0;
				items.forEach(function(li){
					var t = (li.getAttribute('data-title') || '').toLowerCase();
					var show = (!q || t.indexOf(q) !== -1);
					li.style.display = show ? '' : 'none';
					if(show){ visible++; }
				});
				var meta = document.querySelector('.notes-list-meta');
				if(meta){
					var pill = meta.querySelector('.notes-count-pill');
					var label = meta.querySelector('span:last-child');
					var total = items.length;
					if(pill){
						pill.textContent = (q && visible !== total) ? (visible + '/' + total) : String(total);
					}
					if(label && label !== pill){
						label.textContent = (q && visible !== total) ? 'ملے' : 'محفوظ شدہ نوٹس';
					}
				}
			});
		}

		// ---------- Dirty indicator ----------
		var dirty = false;
		function markDirty(){
			if(!dirty && savedAtEl){
				dirty = true;
				savedAtEl.dataset.original = savedAtEl.textContent;
				savedAtEl.textContent = 'تبدیلیاں ہوئی ہیں — محفوظ کریں';
				savedAtEl.classList.add('is-dirty');
			}
		}
		editor.addEventListener('input', function(){ updateWordCount(); markDirty(); });
		titleEl.addEventListener('input', markDirty);

		updateWordCount();

		// ---------- Focus ----------
		setTimeout(function(){
			if(titleEl && !titleEl.value){
				titleEl.focus();
			} else {
				editor.focus();
				try{
					var range = document.createRange();
					range.selectNodeContents(editor);
					range.collapse(false);
					var sel = window.getSelection();
					sel.removeAllRanges();
					sel.addRange(range);
				}catch(e){}
			}
		}, 50);
	});
})();