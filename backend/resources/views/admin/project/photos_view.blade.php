@extends('admin.layouts.app')

@section('title', 'Project Photos')

@section('content')
    <div id="alertBox"></div>

    <div class="x_panel">
        <div class="x_title">
            <h2 id="pageTitle">Photos</h2>
            <a href="{{ route('admin.project.index') }}" class="btn btn-default pull-right">
                <i class="fa fa-arrow-left"></i> Back
            </a>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <form id="uploadForm" class="form-inline" style="margin-bottom:10px">
                <input type="file" id="photos" class="form-control" accept=".jpg,.jpeg,.png,.gif" multiple>
                <button type="submit" id="uploadBtn" class="btn btn-primary">
                    <i class="fa fa-upload"></i> Upload Photos
                </button>
                <small class="text-muted">Up to 10 at a time, max 2MB each.</small>
            </form>
            <div id="preview" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px"></div>

            <div class="row" id="photoGrid">
                <div class="col-xs-12 text-center">Loading...</div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var PHOTOS_URL = "{{ route('admin.api.project.photos.index', $id) }}";
            var UPLOAD_URL = "{{ route('admin.api.project.photos.store') }}";
            var PHOTO_DEL  = "{{ route('admin.api.project.photos.destroy', ':id') }}";
            var ASSET_BASE = "{{ asset('') }}";
            var PROJECT_ID = "{{ $id }}";
            var CSRF       = "{{ csrf_token() }}";

            var grid = document.getElementById('photoGrid');
            var alertBox = document.getElementById('alertBox');
            var input = document.getElementById('photos');
            var preview = document.getElementById('preview');
            var btn = document.getElementById('uploadBtn');

            function esc(s) {
                var d = document.createElement('div');
                d.textContent = s == null ? '' : s;
                return d.innerHTML;
            }

            function flash(type, messages) {
                messages = [].concat(messages);
                alertBox.innerHTML = '<div class="alert alert-' + type + '"><ul style="margin:0;padding-left:18px">' +
                    messages.map(function (m) { return '<li>' + esc(m) + '</li>'; }).join('') + '</ul></div>';
                window.scrollTo(0, 0);
            }

            function load() {
                fetch(PHOTOS_URL, { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { if (!r.ok) throw 0; return r.json(); })
                    .then(function (res) {
                        var kind = res.project.p_type == 1 ? 'Project' : 'Activity';
                        document.getElementById('pageTitle').textContent =
                            kind + ': ' + res.project.project_name + ' (' + res.photos.length + ' photos)';

                        if (!res.photos.length) {
                            grid.innerHTML = '<div class="col-xs-12 text-center">No photos uploaded yet.</div>';
                            return;
                        }

                        grid.innerHTML = res.photos.map(function (ph) {
                            var url = ASSET_BASE + esc(ph.image);
                            return '<div class="col-md-2 col-sm-3 col-xs-6" style="margin-bottom:20px;text-align:center">' +
                                '<a href="' + url + '" target="_blank">' +
                                    '<img src="' + url + '" alt="" style="width:100%;height:110px;object-fit:cover;border:1px solid #ddd;border-radius:4px">' +
                                '</a>' +
                                '<button type="button" class="btn btn-danger btn-xs btn-del-photo" data-id="' + ph.key_id + '" style="margin-top:6px">' +
                                    '<i class="fa fa-trash"></i> Delete</button>' +
                                '</div>';
                        }).join('');
                    })
                    .catch(function () {
                        grid.innerHTML = '<div class="col-xs-12 text-center text-danger">Could not load photos.</div>';
                    });
            }

            /* ---------- previews of files chosen for upload ---------- */
            input.addEventListener('change', function () {
                preview.innerHTML = '';

                if (this.files.length > 10) {
                    alert('You can upload a maximum of 10 photos at a time.');
                    this.value = '';
                    return;
                }

                Array.from(this.files).forEach(function (file) {
                    if (file.size > 2 * 1024 * 1024) { alert(file.name + ' is larger than 2MB.'); return; }
                    var img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    img.style.cssText = 'width:80px;height:80px;object-fit:cover;border:1px solid #ddd;border-radius:4px';
                    preview.appendChild(img);
                });
            });

            /* ---------- upload ---------- */
            document.getElementById('uploadForm').addEventListener('submit', function (e) {
                e.preventDefault();
                alertBox.innerHTML = '';

                if (!input.files.length) { alert('Please select at least one photo.'); return; }

                var fd = new FormData();
                fd.append('sltphototitle', PROJECT_ID);
                Array.from(input.files).forEach(function (f) { fd.append('photos[]', f); });

                btn.disabled = true;

                fetch(UPLOAD_URL, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                    body: fd
                })
                .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, status: r.status, d: d }; }); })
                .then(function (res) {
                    if (res.ok) {
                        flash('success', res.d.message);
                        input.value = '';
                        preview.innerHTML = '';
                        load();
                    } else if (res.status === 422) {
                        var msgs = [];
                        Object.keys(res.d.errors).forEach(function (k) { msgs = msgs.concat(res.d.errors[k]); });
                        flash('danger', msgs.filter(function (m, i) { return msgs.indexOf(m) === i; }));
                    } else {
                        flash('danger', res.d.message || 'Upload failed.');
                    }
                })
                .catch(function () { flash('danger', 'Network error. Please try again.'); })
                .then(function () { btn.disabled = false; });
            });

            /* ---------- delete ---------- */
            grid.addEventListener('click', function (e) {
                var b = e.target.closest('.btn-del-photo');
                if (!b || !confirm('Delete this photo?')) return;

                fetch(PHOTO_DEL.replace(':id', b.dataset.id), {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
                })
                .then(function (r) { if (!r.ok) throw 0; return r.json(); })
                .then(function (d) { flash('success', d.message); load(); })
                .catch(function () { flash('danger', 'Photo delete failed.'); });
            });

            load();
        })();
    </script>
@endpush