@extends('admin.layouts.app')

@section('title', 'View Photo Albums')

@section('content')
    <div id="alertBox"></div>

    <div class="x_panel">
        <form id="searchForm" class="form-inline" style="margin-bottom:15px">
            <input type="text" id="q" class="form-control" placeholder="Search album title">
            <button class="btn btn-primary">Search</button>
            <button type="button" id="resetBtn" class="btn btn-default" style="display:none">Reset</button>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr><th>Sr.No.</th><th>Album Title</th><th>Cover</th><th>Photos</th><th>Action</th></tr>
                </thead>
                <tbody id="rows">
                    <tr><td colspan="5" class="text-center">Loading...</td></tr>
                </tbody>
            </table>
        </div>
        <div id="pager" style="display:flex;gap:10px;align-items:center"></div>
    </div>

    <div class="modal fade" id="photoModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" id="photoTitle">Photos</h4>
                </div>
                <div class="modal-body">
                    <div id="modalAlert"></div>
                    <div class="row" id="photoGrid"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    // Adjust these to your real routes
    var LIST_URL   = "{{ url('admin/api/photogallery') }}";            // list()
    var ALBUM_URL  = "{{ url('admin/api/photogallery/:id') }}";        // showAlbum()  (also used by edit)
    var DELETE_URL = "{{ url('admin/api/photogallery/:id') }}";        // destroy()  (DELETE)
    var PHOTO_DEL  = "{{ url('admin/api/photogallery/photo/:id') }}";  // destroyPhoto() (DELETE)
    var EDIT_URL   = "{{ url('admin/photogallery/:id/edit') }}";
    var COVER_BASE = "{{ asset('uploads/photo_gallery') }}";
    var ASSET_BASE = "{{ asset('') }}";
    var CSRF       = "{{ csrf_token() }}";

    var rows = document.getElementById('rows'), pager = document.getElementById('pager');
    var alertBox = document.getElementById('alertBox'), q = document.getElementById('q');
    var resetBtn = document.getElementById('resetBtn'), grid = document.getElementById('photoGrid');
    var modalAlert = document.getElementById('modalAlert');
    var page = 1, openAlbum = null;

    function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : s; return d.innerHTML; }
    function flash(t, m) { alertBox.innerHTML = '<div class="alert alert-' + t + '">' + esc(m) + '</div>'; }

    // message coming from create/edit form
    var m = sessionStorage.getItem('albumMsg');
    if (m) { flash('success', m); sessionStorage.removeItem('albumMsg'); }

    function load() {
        var term = q.value.trim();
        resetBtn.style.display = term ? 'inline-block' : 'none';

        fetch(LIST_URL + '?page=' + page + '&q=' + encodeURIComponent(term), { headers: { 'Accept': 'application/json' } })
            .then(function (r) { if (!r.ok) throw 0; return r.json(); })
            .then(render)
            .catch(function () {
                rows.innerHTML = '<tr><td colspan="5" class="text-center text-danger">Failed to load data.</td></tr>';
            });
    }

    function render(res) {
        if (!res.data.length) {
            rows.innerHTML = '<tr><td colspan="5" class="text-center">No records found.</td></tr>';
        } else {
            rows.innerHTML = res.data.map(function (a, i) {
                return '<tr>' +
                    '<td>' + (res.from + i) + '</td>' +
                    '<td>' + esc(a.photo_title) + '</td>' +
                    '<td><img src="' + COVER_BASE + '/' + esc(a.image) + '" width="70" alt="" style="border:1px solid #ddd"></td>' +
                    '<td><button type="button" class="btn btn-success btn-sm btn-photos" data-id="' + a.photo_title_id +
                        '" data-name="' + esc(a.photo_title) + '"><i class="fa fa-eye"></i> Photos (' + a.photos_count + ')</button></td>' +
                    '<td style="white-space:nowrap">' +
                        '<a class="btn btn-info btn-sm" href="' + EDIT_URL.replace(':id', a.photo_title_id) + '"><i class="fa fa-pencil"></i></a> ' +
                        '<button type="button" class="btn btn-danger btn-sm btn-del" data-id="' + a.photo_title_id + '"><i class="fa fa-trash"></i></button>' +
                    '</td></tr>';
            }).join('');
        }

        pager.innerHTML = res.last_page > 1
            ? '<button type="button" class="btn btn-default btn-sm" id="prev"' + (res.current_page <= 1 ? ' disabled' : '') + '>&laquo; Prev</button>' +
              '<span>Page ' + res.current_page + ' of ' + res.last_page + '</span>' +
              '<button type="button" class="btn btn-default btn-sm" id="next"' + (res.current_page >= res.last_page ? ' disabled' : '') + '>Next &raquo;</button>'
            : '';
        if (res.last_page > 1) {
            document.getElementById('prev').onclick = function () { page--; load(); };
            document.getElementById('next').onclick = function () { page++; load(); };
        }
    }

    function loadPhotos(id) {
        grid.innerHTML = '<div class="col-xs-12 text-center">Loading...</div>';
        fetch(ALBUM_URL.replace(':id', id), { headers: { 'Accept': 'application/json' } })
            .then(function (r) { if (!r.ok) throw 0; return r.json(); })
            .then(function (res) {
                document.getElementById('photoTitle').textContent =
                    res.album.photo_title + ' (' + res.photos.length + ' photos)';
                if (!res.photos.length) {
                    grid.innerHTML = '<div class="col-xs-12 text-center">No photos uploaded yet.</div>';
                    return;
                }
                grid.innerHTML = res.photos.map(function (ph) {
                    var url = ASSET_BASE + esc(ph.image).replace(/^\/+/, '');
                    return '<div class="col-md-3 col-sm-4 col-xs-6" style="margin-bottom:20px;text-align:center">' +
                        '<a href="' + url + '" target="_blank"><img src="' + url + '" alt="" style="width:100%;height:120px;object-fit:cover;border:1px solid #ddd;border-radius:4px"></a>' +
                        '<button type="button" class="btn btn-danger btn-xs btn-del-photo" data-id="' + ph.gallery_photo_id + '" style="margin-top:6px"><i class="fa fa-trash"></i> Delete</button>' +
                        '</div>';
                }).join('');
            })
            .catch(function () { grid.innerHTML = '<div class="col-xs-12 text-center text-danger">Could not load photos.</div>'; });
    }

    rows.addEventListener('click', function (e) {
        var pb = e.target.closest('.btn-photos');
        if (pb) {
            openAlbum = pb.dataset.id;
            modalAlert.innerHTML = '';
            document.getElementById('photoTitle').textContent = pb.dataset.name;
            $('#photoModal').modal('show');
            loadPhotos(openAlbum);
            return;
        }
        var db = e.target.closest('.btn-del');
        if (!db || !confirm('Delete this album and all its photos?')) return;

        fetch(DELETE_URL.replace(':id', db.dataset.id), {
            method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
        })
        .then(function (r) { if (!r.ok) throw 0; return r.json(); })
        .then(function (d) {
            flash('success', d.message);
            if (rows.querySelectorAll('tr').length === 1 && page > 1) page--;
            load();
        })
        .catch(function () { flash('danger', 'Delete failed.'); });
    });

    grid.addEventListener('click', function (e) {
        var b = e.target.closest('.btn-del-photo');
        if (!b || !confirm('Delete this photo?')) return;

        fetch(PHOTO_DEL.replace(':id', b.dataset.id), {
            method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
        })
        .then(function (r) { if (!r.ok) throw 0; return r.json(); })
        .then(function (d) {
            modalAlert.innerHTML = '<div class="alert alert-success">' + esc(d.message) + '</div>';
            loadPhotos(openAlbum);
            load();
        })
        .catch(function () { modalAlert.innerHTML = '<div class="alert alert-danger">Photo delete failed.</div>'; });
    });

    document.getElementById('searchForm').addEventListener('submit', function (e) { e.preventDefault(); page = 1; load(); });
    resetBtn.addEventListener('click', function () { q.value = ''; page = 1; load(); });

    load();
})();
</script>
@endpush