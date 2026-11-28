@extends('admin.layouts.app')

@section('title', 'Insert Video Album')

@section('content')
    <div id="alertBox"></div>

    <div class="x_panel">
        <div class="x_title"><h2>Insert Video Album</h2><div class="clearfix"></div></div>
        <div class="x_content">
            <form id="videoForm" novalidate>
    <div class="form-group">
        <label>Select Album: <span style="color:red;font-size:11px">*</span></label>
        <select name="photo_title_id" id="albumSelect" class="form-control">
            <option value="">----Select----</option>
        </select>
    </div>

    <div id="rows">
        <div class="row video-row" style="margin-bottom:15px">
            <div class="col-lg-11">
                <label>Youtube Link: <span style="color:red;font-size:11px">*</span></label>
                <input type="url" name="txtlink[]" class="form-control" placeholder="https://youtube.com/...">
            </div>
                        <div class="col-lg-1" style="padding-top:25px">
                            <button type="button" class="btn btn-danger btn-remove" style="display:none">
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="button" id="addRow" class="btn btn-default">
                    <i class="fa fa-plus"></i> Add another video
                </button>
                <hr>
                <button type="submit" id="submitBtn" class="btn btn-primary">Submit</button>
                <a href="{{ route('admin.videogallery.index') }}" class="btn btn-default">Cancel</a>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    var MAX = 10;
    var SAVE_URL  = "{{ route('admin.api.videogallery.store') }}";
    var INDEX_URL = "{{ route('admin.videogallery.index') }}";
    var CSRF      = "{{ csrf_token() }}";
    var ALBUMS_URL = "{{ route('admin.api.photogallery.albums') }}";

    var form = document.getElementById('videoForm');
    var rows = document.getElementById('rows');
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

    function refresh() {
        var all = rows.querySelectorAll('.video-row');
        all.forEach(function (r) {
            r.querySelector('.btn-remove').style.display = all.length > 1 ? '' : 'none';
        });
        document.getElementById('addRow').style.display = all.length >= MAX ? 'none' : '';
    }

    document.getElementById('addRow').addEventListener('click', function () {
        var copy = rows.querySelector('.video-row').cloneNode(true);
        copy.querySelectorAll('input').forEach(function (i) { i.value = ''; });
        rows.appendChild(copy);
        refresh();
    });

    rows.addEventListener('click', function (e) {
        var b = e.target.closest('.btn-remove');
        if (b) { b.closest('.video-row').remove(); refresh(); }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        alertBox.innerHTML = '';
        btn.disabled = true;

        var payload = {
            photo_title_id: document.getElementById('albumSelect').value,
            txtlink: Array.from(form.querySelectorAll('input[name="txtlink[]"]')).map(function (i) { return i.value.trim(); })
        };

        fetch(SAVE_URL, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },
            body: JSON.stringify(payload)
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
                showAlert('danger', msgs.filter(function (m, i) { return msgs.indexOf(m) === i; }));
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

    fetch(ALBUMS_URL, { headers: { 'Accept': 'application/json' } })
    .then(function (r) { return r.json(); })
    .then(function (list) {
        document.getElementById('albumSelect').innerHTML =
            '<option value="">----Select----</option>' +
            list.map(function (a) {
                return '<option value="' + a.photo_title_id + '">' + esc(a.photo_title) + '</option>';
            }).join('');
    });

    refresh();
})();
</script>
@endpush