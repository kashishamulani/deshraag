@extends('admin.layouts.app')

@section('title', 'Album Photos')

@push('styles')
    <link href="{{ asset('admin/css/photo-dropzone.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div id="msg"></div>

    <div class="x_panel">
        <div class="x_title">
            <h2>Upload Photos to: <span id="albumName">...</span>
                <small style="color:red">(Max 2MB each, up to 10 at a time)</small>
            </h2>
            <a href="{{ route('admin.photogallery.index') }}" class="btn btn-default pull-right">
                <i class="fa fa-arrow-left"></i> Back
            </a>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <form id="uploadForm">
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

    <div class="x_panel">
        <div class="x_title"><h2>Album Photos (<span id="photoCount">0</span>)</h2><div class="clearfix"></div></div>
        <div class="x_content">
            <div class="row" id="photoGrid"></div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('admin/js/admin-api.js') }}"></script>
<script src="{{ asset('admin/js/photo-dropzone.js') }}"></script>
<script>
(function () {
    var A = AdminApi;
    var API     = "{{ url('admin/api/photogallery/' . $id) }}";
    var PHOTO   = "{{ url('admin/api/gallery-photo') }}";
    var FILE_BASE = "{{ url('/') }}/";

    var dz = PhotoDropzone({
        input: 'photos', zone: 'dzZone', hint: 'dzHint',
        previews: 'dzPreviews', names: 'dzNames', browse: 'dzBrowse'
    });

    function load() {
        A.request(API).then(function (res) {
            document.getElementById('albumName').textContent = res.album.photo_title;
            document.getElementById('photoCount').textContent = res.photos.length;

            document.getElementById('photoGrid').innerHTML = res.photos.length
                ? res.photos.map(function (p) {
                    var src = FILE_BASE + A.esc(p.image);
                    return '<div class="col-md-2 col-sm-3 col-xs-6" style="margin-bottom:20px;text-align:center">' +
                        '<a href="' + src + '" target="_blank">' +
                        '<img src="' + src + '" alt="" style="width:100%;height:120px;object-fit:cover;border:1px solid #ddd;border-radius:4px"></a>' +
                        '<button class="btn btn-danger btn-xs btn-del" style="margin-top:6px" data-id="' + p.gallery_photo_id + '">' +
                        '<i class="fa fa-trash"></i> Delete</button></div>';
                }).join('')
                : '<p class="text-center">No photos in this album yet.</p>';
        }).catch(function (e) { A.flashError('msg', e); });
    }

    document.getElementById('uploadForm').addEventListener('submit', function (e) {
        e.preventDefault();

        var files = dz.files();
        if (!files.length) { alert('Please select at least one photo.'); return; }

        var fd = new FormData();
        files.forEach(function (f) { fd.append('photos[]', f); });

        var btn = document.getElementById('uploadBtn');
        btn.disabled = true;

        A.request(API + '/photos', { method: 'POST', body: fd })
            .then(function (res) { A.flash('msg', res.message, 'success'); dz.clear(); load(); })
            .catch(function (err) { A.flashError('msg', err); })
            .then(function () { btn.disabled = false; });
    });

    document.getElementById('photoGrid').addEventListener('click', function (e) {
        var btn = e.target.closest('.btn-del');
        if (!btn || !confirm('Delete this photo?')) return;

        A.request(PHOTO + '/' + btn.dataset.id, { method: 'DELETE' })
            .then(function (res) { A.flash('msg', res.message, 'danger'); load(); })
            .catch(function (err) { A.flashError('msg', err); });
    });

    load();
})();
</script>
@endpush