{{-- Expects: $mode ('create' | 'edit'), $button, and for edit: $id --}}
<div id="msg"></div>

<form id="albumForm"
      data-mode="{{ $mode }}"
      data-load-url="{{ $mode === 'edit' ? url('admin/api/photogallery/' . $id) : '' }}"
      data-save-url="{{ $mode === 'edit' ? url('admin/api/photogallery/' . $id . '/update') : route('admin.api.photogallery.store') }}">
    <div class="row">
        <div class="col-lg-6 form-group">
            <label>Album Title: <span style="color:red;font-size:11px">*</span></label>
            <input type="text" name="photo_title" class="form-control" required>
        </div>

        <div class="col-lg-6 form-group">
            <label>Album Main Photo:
                @if ($mode === 'create') <span style="color:red;font-size:11px">*</span> @endif
            </label>
            <input type="file" name="imagefile" class="form-control" accept=".jpg,.jpeg,.png,.gif"
                   @if ($mode === 'create') required @endif>
            @if ($mode === 'edit')
                <small>Leave empty to keep the current photo.</small><br>
                <img id="currentImg" width="120" alt=""
                     style="margin-top:8px;border:1px solid #ddd;display:none">
            @endif
        </div>

        <div class="col-lg-12">
            <button type="submit" class="btn btn-primary" id="saveBtn">{{ $button }}</button>
            <a href="{{ route('admin.photogallery.index') }}" class="btn btn-default">Cancel</a>
        </div>
    </div>
</form>

@push('scripts')
<script src="{{ asset('admin/js/admin-api.js') }}"></script>
<script>
(function () {
    var A        = AdminApi;
    var form     = document.getElementById('albumForm');
    var btn      = document.getElementById('saveBtn');
    var mode     = form.dataset.mode;
    var IMG_BASE = "{{ asset('uploads/photo_gallery') }}";

    // EDIT: load album and fill the form
    if (mode === 'edit') {
        btn.disabled = true;

        A.request(form.dataset.loadUrl).then(function (res) {
            form.elements['photo_title'].value = res.album.photo_title;

            var img = document.getElementById('currentImg');
            img.src = IMG_BASE + '/' + res.album.image;
            img.style.display = 'block';

            btn.disabled = false;
        }).catch(function (e) { A.flashError('msg', e); });
    }

    // SAVE: create and edit both use POST (see note below)
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        btn.disabled = true;

        A.request(form.dataset.saveUrl, { method: 'POST', body: new FormData(form) })
            .then(function (res) {
                sessionStorage.setItem('albumMsg', res.message);
                window.location = "{{ route('admin.photogallery.index') }}";
            })
            .catch(function (err) { A.flashError('msg', err); btn.disabled = false; });
    });
})();
</script>
@endpush