<form id="blogForm" enctype="multipart/form-data" novalidate>
    <div class="row">
        <div class="col-lg-6 form-group">
            <label>Story Title: <span style="color:red;font-size:11px">*</span></label>
            <input type="text" name="txtNoticeTitle" id="title" class="form-control">
        </div>

        <div class="col-lg-6 form-group">
            <label>Story Cover Pic:
                @if ($mode === 'create') <span style="color:red;font-size:11px">*</span> @endif
            </label>
            <input type="file" name="cover_pic" class="form-control" accept=".jpg,.jpeg,.png">
            @if ($mode === 'edit')
                <small>Leave empty to keep the current cover.</small><br>
                <img id="currentCover" src="" width="120" style="margin-top:8px;border:1px solid #ddd;display:none" alt="">
            @endif
        </div>

        <div class="col-lg-12 form-group">
            <label>Story Description: <span style="color:red;font-size:11px">*</span></label>
            <textarea name="textAreaDescription" id="description" class="form-control rich-editor"
                      data-upload-url="{{ route('admin.upload.image') }}"></textarea>
        </div>

        @if ($mode === 'edit')
            <div class="col-lg-12 form-group">
                <label>Current Images:</label>
                <div id="existingImages" style="display:flex;flex-wrap:wrap;gap:10px"></div>
            </div>
        @endif

        <div class="col-lg-12 form-group">
            <label>{{ $mode === 'create' ? 'Story Images' : 'Add More Images' }} (optional, up to 10, max 2MB each):</label>
            <input type="file" id="images" name="images[]" class="form-control"
                   accept=".jpg,.jpeg,.png,.gif" multiple>
            <div id="preview" style="display:flex;flex-wrap:wrap;gap:10px;margin-top:12px"></div>
        </div>

        <div class="col-lg-12">
            <button type="submit" id="submitBtn" class="btn btn-primary">{{ $button }}</button>
            <a href="{{ route('admin.blog.index') }}" class="btn btn-default">Cancel</a>
        </div>
    </div>
</form>

@push('styles')
    <link href="{{ asset('admin/css/simple-editor.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script>
        (function () {
            var MODE = "{{ $mode }}";
            @if ($mode === 'edit')
            var SHOW_URL   = "{{ route('admin.api.blog.show', $id) }}";
            var SAVE_URL   = "{{ route('admin.api.blog.update', $id) }}";
            @else
            var SAVE_URL   = "{{ route('admin.api.blog.store') }}";
            @endif
            var IMG_DEL_URL = "{{ route('admin.api.blog.image.destroy', ':id') }}";
            var COVER_BASE  = "{{ asset('uploads/blogs/blog_cover') }}/";
            var ASSET_BASE  = "{{ asset('') }}";
            var INDEX_URL   = "{{ route('admin.blog.index') }}";
            var CSRF        = "{{ csrf_token() }}";

            var form = document.getElementById('blogForm');
            var alertBox = document.getElementById('alertBox');
            var btn = document.getElementById('submitBtn');

            function esc(s) {
                var d = document.createElement('div');
                d.textContent = s == null ? '' : s;
                return d.innerHTML;
            }

            function showAlert(type, messages) {
                messages = [].concat(messages);
                alertBox.innerHTML = '<div class="alert alert-' + type + '"><ul style="margin:0;padding-left:18px">' +
                    messages.map(function (m) { return '<li>' + esc(m) + '</li>'; }).join('') + '</ul></div>';
                window.scrollTo(0, 0);
            }

            // load the rich editor AFTER the textarea has its content
            function loadEditor() {
                var s = document.createElement('script');
                s.src = "{{ asset('admin/js/simple-editor.js') }}";
                document.body.appendChild(s);
            }

            /* ---------- edit mode: fill form from API ---------- */
            @if ($mode === 'edit')
            function addExistingImage(img) {
                var wrap = document.createElement('div');
                wrap.style.cssText = 'position:relative';
                wrap.innerHTML =
                    '<img src="' + ASSET_BASE + img.images + '" style="width:100px;height:100px;object-fit:cover;border:1px solid #ddd;border-radius:4px">' +
                    '<button type="button" class="btn btn-danger btn-xs" data-id="' + img.id_placeholder + '" ' +
                    'style="position:absolute;top:2px;right:2px">&times;</button>';
                return wrap;
            }

            fetch(SHOW_URL, { headers: { 'Accept': 'application/json' } })
                .then(function (r) { if (!r.ok) throw 0; return r.json(); })
                .then(function (b) {
                    document.getElementById('title').value = b.blog_title || '';
                    document.getElementById('description').value = b.blog_description || '';

                    var cover = document.getElementById('currentCover');
                    cover.src = COVER_BASE + encodeURIComponent(b.blog_pic);
                    cover.style.display = 'inline-block';

                    var box = document.getElementById('existingImages');
                    if (!b.images.length) box.innerHTML = '<small>No extra images.</small>';

                    b.images.forEach(function (img) {
                        var id = img.id || img.blog_image_id; // <-- see note below
                        var wrap = document.createElement('div');
                        wrap.style.cssText = 'position:relative';
                        wrap.innerHTML =
                            '<img src="' + ASSET_BASE + esc(img.images) + '" style="width:100px;height:100px;object-fit:cover;border:1px solid #ddd;border-radius:4px">' +
                            '<button type="button" class="btn btn-danger btn-xs" data-id="' + id + '" style="position:absolute;top:2px;right:2px">&times;</button>';
                        box.appendChild(wrap);
                    });

                    loadEditor();
                })
                .catch(function () { showAlert('danger', 'Could not load this story.'); });

            document.getElementById('existingImages').addEventListener('click', function (e) {
                var b = e.target.closest('button[data-id]');
                if (!b || !confirm('Delete this image?')) return;

                fetch(IMG_DEL_URL.replace(':id', b.dataset.id), {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
                })
                .then(function (r) { if (!r.ok) throw 0; return r.json(); })
                .then(function () { b.parentNode.remove(); })
                .catch(function () { showAlert('danger', 'Image delete failed.'); });
            });
            @else
            loadEditor();
            @endif

            /* ---------- new image previews ---------- */
            document.getElementById('images').addEventListener('change', function () {
                var box = document.getElementById('preview');
                box.innerHTML = '';

                if (this.files.length > 10) {
                    alert('You can upload a maximum of 10 images at a time.');
                    this.value = '';
                    return;
                }

                Array.from(this.files).forEach(function (file) {
                    if (file.size > 2 * 1024 * 1024) { alert(file.name + ' is larger than 2MB.'); return; }
                    var img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    img.style.cssText = 'width:100px;height:100px;object-fit:cover;border:1px solid #ddd;border-radius:4px';
                    box.appendChild(img);
                });
            });

            /* ---------- submit via API ---------- */
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                alertBox.innerHTML = '';
                btn.disabled = true;

                fetch(SAVE_URL, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                    body: new FormData(form)
                })
                .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, status: r.status, d: d }; }); })
                .then(function (res) {
                    if (res.ok) {
                        sessionStorage.setItem('blog_flash', res.d.message);
                        window.location.href = INDEX_URL;
                        return;
                    }
                    if (res.status === 422) {
                        var msgs = [];
                        Object.keys(res.d.errors).forEach(function (k) { msgs = msgs.concat(res.d.errors[k]); });
                        showAlert('danger', msgs);
                    } else {
                        showAlert('danger', res.d.message || 'Something went wrong.');
                    }
                    btn.disabled = false;
                })
                .catch(function () {
                    showAlert('danger', 'Network error. Please try again.');
                    btn.disabled = false;
                });
            });
        })();
    </script>
@endpush