@extends('admin.layouts.app')

@section('title', 'Edit Video')

@section('content')
    <div id="alertBox"></div>

    <div class="x_panel">
        <div class="x_title"><h2>Edit Video</h2><div class="clearfix"></div></div>
        <div class="x_content">
            <form id="videoForm" novalidate>
                <div class="row">
                    <div class="col-lg-5 form-group">
                        <label>Album: <span style="color:red;font-size:11px">*</span></label>
                        <select name="photo_title_id" id="albumSelect" class="form-control">
                            <option value="">----Select----</option>
                        </select>
                    </div>
                    <div class="col-lg-7 form-group">
                        <label>Youtube Link: <span style="color:red;font-size:11px">*</span></label>
                        <input type="url" name="video_gallery_link" class="form-control">
                    </div>
                    <div class="col-lg-12">
                        <button type="submit" id="submitBtn" class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.videogallery.index') }}" class="btn btn-default">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    var SHOW_URL  = "{{ route('admin.api.videogallery.show', $id) }}";
    var SAVE_URL  = "{{ route('admin.api.videogallery.update', $id) }}";
    var INDEX_URL = "{{ route('admin.videogallery.index') }}";
    var CSRF      = "{{ csrf_token() }}";
    var ALBUMS_URL = "{{ route('admin.api.photogallery.albums') }}";

    var form = document.getElementById('videoForm');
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

    Promise.all([
    fetch(ALBUMS_URL, { headers: { 'Accept': 'application/json' } }).then(function (r) { return r.json(); }),
    fetch(SHOW_URL,   { headers: { 'Accept': 'application/json' } }).then(function (r) { if (!r.ok) throw 0; return r.json(); })
])
.then(function (res) {
    var albums = res[0], v = res[1];
    form.elements['photo_title_id'].innerHTML =
        '<option value="">----Select----</option>' +
        albums.map(function (a) {
            return '<option value="' + a.photo_title_id + '">' + esc(a.photo_title) + '</option>';
        }).join('');
    form.elements['photo_title_id'].value = v.photo_title_id || '';
    form.elements['video_gallery_link'].value = v.video_gallery_link || '';
})
.catch(function () { showAlert('danger', 'Could not load this video.'); });
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        alertBox.innerHTML = '';
        btn.disabled = true;

        fetch(SAVE_URL, {
            method: 'PUT',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },
            body: JSON.stringify({
                photo_title_id: form.elements['photo_title_id'].value,
                video_gallery_link: form.elements['video_gallery_link'].value.trim()
            })
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, status: r.status, d: d }; }); })
        .then(function (res) {
            if (res.ok) {
                sessionStorage.setItem('video_flash', res.d.message);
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