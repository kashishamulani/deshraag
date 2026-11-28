@extends('admin.layouts.app')

@section('title', 'Photo Gallery')

@push('styles')
    <link href="{{ asset('admin/css/photo-dropzone.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div id="msg"></div>

    {{-- Insert album --}}
    <div class="x_panel">
        <div class="x_title"><h2>Insert Photo Album</h2><div class="clearfix"></div></div>
        <div class="x_content">
            <form id="albumForm">
                <div class="row">
                    <div class="col-lg-6 form-group">
                        <label>Album Title: <span style="color:red;font-size:11px">*</span></label>
                        <input type="text" name="photo_title" class="form-control" required>
                    </div>
                    <div class="col-lg-6 form-group">
                        <label>Album Main Photo: <span style="color:red;font-size:11px">*</span></label>
                        <input type="file" name="imagefile" class="form-control" accept=".jpg,.jpeg,.png,.gif" required>
                    </div>
                    <div class="col-lg-12">
                        <button type="submit" class="btn btn-primary" id="albumBtn">Submit Album</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Upload album photos --}}
    <div class="x_panel">
        <div class="x_title">
            <h2>Upload Album Photos <span style="color:red;">(Max Image Limit : 2MB)</span></h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <form id="uploadForm">
                <div class="form-group">
                    <label>Select Album: <span style="color:red;font-size:11px">*</span></label>
                    <select name="sltphototitle" id="albumSelect" class="form-control" required>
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
    var ALBUMS_URL = "{{ route('admin.api.photogallery.albums') }}";
    var STORE_URL  = "{{ route('admin.api.photogallery.store') }}";
    var UPLOAD_URL = "{{ route('admin.api.photogallery.photos.upload') }}";

    var dz = PhotoDropzone({
        input: 'photos', zone: 'dzZone', hint: 'dzHint',
        previews: 'dzPreviews', names: 'dzNames', browse: 'dzBrowse'
    });

    function loadAlbums(selectId) {
        A.request(ALBUMS_URL).then(function (list) {
            var sel = document.getElementById('albumSelect');
            sel.innerHTML = '<option value="">----Select----</option>' + list.map(function (a) {
                return '<option value="' + a.photo_title_id + '">' + A.esc(a.photo_title) + '</option>';
            }).join('');
            if (selectId) sel.value = selectId;
        });
    }

    // Create album
    document.getElementById('albumForm').addEventListener('submit', function (e) {
        e.preventDefault();
        var form = this, btn = document.getElementById('albumBtn');
        btn.disabled = true;

        A.request(STORE_URL, { method: 'POST', body: new FormData(form) })
            .then(function (res) {
                A.flash('msg', res.message, 'success');
                form.reset();
                loadAlbums(res.data.photo_title_id);   // new album appears selected in the dropdown
            })
            .catch(function (err) { A.flashError('msg', err); })
            .then(function () { btn.disabled = false; });
    });

    // Upload photos
    document.getElementById('uploadForm').addEventListener('submit', function (e) {
        e.preventDefault();

        var files = dz.files();
        if (!files.length) { alert('Please select at least one photo.'); return; }

        var fd = new FormData();
        fd.append('sltphototitle', document.getElementById('albumSelect').value);
        files.forEach(function (f) { fd.append('photos[]', f); });

        var btn = document.getElementById('uploadBtn');
        btn.disabled = true;

        A.request(UPLOAD_URL, { method: 'POST', body: fd })
            .then(function (res) { A.flash('msg', res.message, 'success'); dz.clear(); })
            .catch(function (err) { A.flashError('msg', err); })
            .then(function () { btn.disabled = false; });
    });

    loadAlbums();
})();
</script>
@endpush