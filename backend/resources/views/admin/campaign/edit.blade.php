@extends('admin.layouts.app')

@section('title', 'Edit Campaign')

@section('content')
    <div id="alertBox"></div>

    <div class="x_panel">
        <div class="x_title"><h2>Edit Campaign</h2><div class="clearfix"></div></div>
        <div class="x_content">
            @include('admin.campaign._form', [
                'mode'   => 'edit',
                'id'     => $id,
                'button' => 'Update Campaign',
            ])
        </div>
    </div>

    <div class="x_panel">
        <div class="x_title"><h2>Existing Images (<span id="imgCount">0</span>)</h2><div class="clearfix"></div></div>
        <div class="x_content">
            <div class="row" id="existingImages">
                <p class="text-center">Loading...</p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var IMG_DEL_URL = "{{ route('admin.api.campaign.image.destroy', ':id') }}";
            var ASSET_BASE  = "{{ asset('') }}";
            var CSRF        = "{{ csrf_token() }}";

            var box = document.getElementById('existingImages');
            var count = document.getElementById('imgCount');
            var alertBox = document.getElementById('alertBox');

            function esc(s) {
                var d = document.createElement('div');
                d.textContent = s == null ? '' : s;
                return d.innerHTML;
            }

            function refreshCount() {
                var n = box.querySelectorAll('[data-wrap]').length;
                count.textContent = n;
                if (!n) box.innerHTML = '<p class="text-center">No extra images.</p>';
            }

            // the form (_form.blade.php) fires this once the campaign has loaded
            document.addEventListener('campaign:loaded', function (e) {
                var images = e.detail.images || [];
                box.innerHTML = images.map(function (img) {
                    var url = ASSET_BASE + esc(img.images);
                    return '<div class="col-md-2 col-sm-3 col-xs-6" data-wrap style="margin-bottom:20px;text-align:center">' +
                        '<a href="' + url + '" target="_blank">' +
                            '<img src="' + url + '" alt="" style="width:100%;height:110px;object-fit:cover;border:1px solid #ddd;border-radius:4px">' +
                        '</a>' +
                        '<button type="button" class="btn btn-danger btn-xs btn-del-img" data-id="' + img.key_id + '" style="margin-top:6px">' +
                            '<i class="fa fa-trash"></i> Delete</button>' +
                        '</div>';
                }).join('');
                refreshCount();
            });

            box.addEventListener('click', function (e) {
                var btn = e.target.closest('.btn-del-img');
                if (!btn || !confirm('Delete this image?')) return;

                fetch(IMG_DEL_URL.replace(':id', btn.dataset.id), {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
                })
                .then(function (r) { if (!r.ok) throw 0; return r.json(); })
                .then(function (d) {
                    btn.closest('[data-wrap]').remove();
                    refreshCount();
                    alertBox.innerHTML = '<div class="alert alert-success">' + esc(d.message) + '</div>';
                })
                .catch(function () {
                    alertBox.innerHTML = '<div class="alert alert-danger">Image delete failed.</div>';
                });
            });
        })();
    </script>
@endpush