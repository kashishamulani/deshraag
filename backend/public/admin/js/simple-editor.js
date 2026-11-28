(function () {
    'use strict';

    var BUTTONS = [
        { cmd: 'bold',          label: '<b>B</b>',          title: 'Bold' },
        { cmd: 'italic',        label: '<i>I</i>',          title: 'Italic' },
        { cmd: 'underline',     label: '<u>U</u>',          title: 'Underline' },
        { cmd: 'strikeThrough', label: '<s>S</s>',          title: 'Strikethrough' },
        { cmd: 'superscript',   label: 'x<sup>2</sup>',     title: 'Superscript' },
        { cmd: 'subscript',     label: 'x<sub>2</sub>',     title: 'Subscript' },
        'sep',
        { cmd: 'insertUnorderedList', label: '&bull; List', title: 'Bullet list' },
        { cmd: 'insertOrderedList',   label: '1. List',     title: 'Numbered list' },
        'sep',
        { cmd: 'justifyLeft',   label: '&#8676;',           title: 'Align left' },
        { cmd: 'justifyCenter', label: '&#8596;',           title: 'Align center' },
        { cmd: 'justifyRight',  label: '&#8677;',           title: 'Align right' },
        'sep',
        { cmd: 'undo', label: '&#8630;', title: 'Undo' },
        { cmd: 'redo', label: '&#8631;', title: 'Redo' }
    ];

    function csrfToken() {
        var m = document.querySelector('meta[name="csrf-token"]');
        return m ? m.content : '';
    }

    function createEditor(textarea) {
        var uploadUrl = textarea.getAttribute('data-upload-url');
        var savedRange = null;
        var sourceMode = false;

        // Wrapper
        var wrap = document.createElement('div');
        wrap.className = 'se-wrap';

        var toolbar = document.createElement('div');
        toolbar.className = 'se-toolbar';

        var area = document.createElement('div');
        area.className = 'se-area';
        area.contentEditable = 'true';
        area.innerHTML = textarea.value;

        var source = document.createElement('textarea');
        source.className = 'se-source';

        // Selection helpers (keep selection while using color pickers / dialogs)
        function saveRange() {
            var sel = window.getSelection();
            if (sel.rangeCount && area.contains(sel.anchorNode)) {
                savedRange = sel.getRangeAt(0).cloneRange();
            }
        }
        function restoreRange() {
            area.focus();
            if (savedRange) {
                var sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(savedRange);
            }
        }
        area.addEventListener('keyup', saveRange);
        area.addEventListener('mouseup', saveRange);
        area.addEventListener('blur', saveRange);

        function exec(cmd, value) {
            restoreRange();
            document.execCommand(cmd, false, value || null);
            saveRange();
        }

        function makeButton(html, title, onClick) {
            var b = document.createElement('button');
            b.type = 'button';
            b.innerHTML = html;
            b.title = title;
            b.addEventListener('mousedown', function (e) { e.preventDefault(); }); // keep selection
            b.addEventListener('click', onClick);
            toolbar.appendChild(b);
            return b;
        }

        function addSep() {
            var s = document.createElement('span');
            s.className = 'se-sep';
            toolbar.appendChild(s);
        }

        // Basic buttons
        BUTTONS.forEach(function (item) {
            if (item === 'sep') { addSep(); return; }
            makeButton(item.label, item.title, function () { exec(item.cmd); });
        });

        addSep();

        // Text color
        var fore = document.createElement('input');
        fore.type = 'color'; fore.value = '#000000'; fore.title = 'Text color';
        fore.addEventListener('input', function () { exec('foreColor', fore.value); });
        toolbar.appendChild(fore);

        // Background color
        var back = document.createElement('input');
        back.type = 'color'; back.value = '#ffff00'; back.title = 'Highlight color';
        back.addEventListener('input', function () { exec('hiliteColor', back.value); });
        toolbar.appendChild(back);

        addSep();

        // Link
        makeButton('Link', 'Insert link', function () {
            saveRange();
            var url = prompt('Enter URL (https://...)');
            if (url) { exec('createLink', url); }
        });
        makeButton('Unlink', 'Remove link', function () { exec('unlink'); });

        // Image upload
        if (uploadUrl) {
            var fileInput = document.createElement('input');
            fileInput.type = 'file';
            fileInput.accept = 'image/png,image/jpeg,image/gif';
            fileInput.style.display = 'none';
            toolbar.appendChild(fileInput);

            makeButton('Image', 'Upload image', function () { saveRange(); fileInput.click(); });

            fileInput.addEventListener('change', function () {
                var file = fileInput.files[0];
                if (!file) return;

                var fd = new FormData();
                fd.append('file', file);
                wrap.classList.add('se-uploading');

                fetch(uploadUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken(), 'Accept': 'application/json' },
                    body: fd
                })
                .then(function (r) { if (!r.ok) throw new Error('Upload failed (' + r.status + ')'); return r.json(); })
                .then(function (data) { exec('insertImage', data.location); })
                .catch(function (err) { alert(err.message); })
                .finally(function () { wrap.classList.remove('se-uploading'); fileInput.value = ''; });
            });
        }

        addSep();

        makeButton('Clear', 'Remove formatting', function () { exec('removeFormat'); });

        // HTML source toggle
        var srcBtn = makeButton('&lt;/&gt;', 'View / edit HTML', function () {
            sourceMode = !sourceMode;
            if (sourceMode) {
                source.value = area.innerHTML;
                area.style.display = 'none';
                source.style.display = 'block';
            } else {
                area.innerHTML = source.value;
                source.style.display = 'none';
                area.style.display = 'block';
            }
            srcBtn.classList.toggle('active', sourceMode);
        });

        // Build DOM
        wrap.appendChild(toolbar);
        wrap.appendChild(area);
        wrap.appendChild(source);
        textarea.style.display = 'none';
        textarea.parentNode.insertBefore(wrap, textarea);

        // Paste as plain text to avoid messy Word/website HTML
        area.addEventListener('paste', function (e) {
            e.preventDefault();
            var text = (e.clipboardData || window.clipboardData).getData('text/plain');
            document.execCommand('insertText', false, text);
        });

        // Sync back to the real textarea
        function sync() {
            var html = sourceMode ? source.value : area.innerHTML;
            var plain = area.textContent.trim();
            var hasMedia = /<img|<iframe|<video/i.test(html);
            textarea.value = (!sourceMode && plain === '' && !hasMedia) ? '' : html;
        }
        area.addEventListener('input', sync);
        source.addEventListener('input', sync);

        var form = textarea.closest('form');
        if (form) { form.addEventListener('submit', sync); }

        sync();
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('textarea.rich-editor').forEach(createEditor);
    });
})();