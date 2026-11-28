@extends('admin.layouts.app')

@section('title', 'Upload Project Photos')

@push('styles')
    <link href="{{ asset('admin/css/photo-dropzone.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div id="msg"></div>

    <div class="x_panel">
        <div class="x_title">
            <h2>Upload Photos <span style="color:red;">(Max Image Limit : 2MB)</span></h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <form id="uploadForm">
                <div class="form-group">
                    <label style="margin-right:15px">
                        <input type="radio" name="type" value="1" checked> Project
                    </label>
                    <label>
                        <input type="radio" name="type" value="2"> Activity
                    </label>
                </div>

                <div class="form-group">
                    <label>Select: <span style="color:red;font-size:11px">*</span></label>
                    <select id="projectSelect" class="form-control" required>
                        <option value="">----Select----</option>
                    </select>
                </div>

                <input type="file" id="photos" accept=".jpg,.jpeg,.png,.gif" multiple style="display:none">

                <div class="dz-zone" id="dzZone">
                    <div id="dzHint">Click here to select files ...<br><small>or drag and drop images here</small></div>
                    <div class="dz-previews" id="dzPreviews"></div>
                </div>

                <div class="dz-bar">
                    <div class="dz-names" id="dzNames">Select files...</div>
                    <button type="button" class="btn btn-primary dz-browse" id="dzBrowse">
                        <i class="fa fa-folder-open"></i> Browse ...
                    </button>
                </div>

                <button type="submit" class="btn btn-primary" id="uploadBtn" style="margin-top:12px">Upload Photos</button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('admin/js/admin-api.js') }}"></script>
<script src="{{ asset('admin/js/photo-dropzone.js') }}"></script>
<script>
(function () {
    var A = AdminApi;
    var PROJECTS_URL = "{{ route('admin.api.project.photos.projects') }}";
    var UPLOAD_URL   = "{{ route('admin.api.project.photos.store') }}";
    var select = document.getElementById('projectSelect');

    var dz = PhotoDropzone({
        input: 'photos', zone: 'dzZone', hint: 'dzHint',
        previews: 'dzPreviews', names: 'dzNames', browse: 'dzBrowse'
    });

    function currentType() {
        return document.querySelector('input[name="type"]:checked').value;
    }

    function loadProjects() {
        select.innerHTML = '<option value="">Loading...</option>';

        A.request(PROJECTS_URL + '?type=' + currentType()).then(function (list) {
            select.innerHTML = '<option value="">----Select----</option>' + list.map(function (p) {
                return '<option value="' + p.project_id + '">' + A.esc(p.project_name) + '</option>';
            }).join('');
        }).catch(function (e) { A.flashError('msg', e); });
    }

    document.querySelectorAll('input[name="type"]').forEach(function (r) {
        r.addEventListener('change', loadProjects);
    });

    document.getElementById('uploadForm').addEventListener('submit', function (e) {
        e.preventDefault();

        if (!select.value) { alert('Please select a project or activity.'); return; }

        var files = dz.files();
        if (!files.length) { alert('Please select at least one photo.'); return; }

        var fd = new FormData();
        fd.append('sltphototitle', select.value);
        files.forEach(function (f) { fd.append('photos[]', f); });

        var btn = document.getElementById('uploadBtn');
        btn.disabled = true;

        A.request(UPLOAD_URL, { method: 'POST', body: fd })
            .then(function (res) { A.flash('msg', res.message, 'success'); dz.clear(); })
            .catch(function (err) { A.flashError('msg', err); })
            .then(function () { btn.disabled = false; });
    });

    loadProjects();
})();
</script>
@endpush