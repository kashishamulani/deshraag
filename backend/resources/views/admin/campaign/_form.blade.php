<form id="campaignForm" enctype="multipart/form-data" novalidate>
    <div class="row">
        <div class="col-lg-6 form-group">
            <label>Campaign Title: <span style="color:red;font-size:11px">*</span></label>
            <input type="text" name="txttitle" class="form-control">
        </div>

        <div class="col-lg-3 form-group">
            <label>Start Date: <span style="color:red;font-size:11px">*</span></label>
            <div class="input-group date dt-picker">
                <input type="text" name="txtstartDate" class="form-control">
                <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
            </div>
        </div>

        <div class="col-lg-3 form-group">
            <label>End Date: <span style="color:red;font-size:11px">*</span></label>
            <div class="input-group date dt-picker">
                <input type="text" name="txtendDate" class="form-control">
                <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
            </div>
        </div>

        <div class="col-lg-4 form-group">
            <label>Campaign Location: <span style="color:red;font-size:11px">*</span></label>
            <input type="text" name="txtLocation" class="form-control">
        </div>

        <div class="col-lg-4 form-group">
            <label>Campaign Cover Pic:
                @if ($mode === 'create') <span style="color:red;font-size:11px">*</span> @endif
            </label>
            <input type="file" name="cover_pic" class="form-control" accept=".jpg,.jpeg,.png">
            @if ($mode === 'edit')
                <small>Leave empty to keep the current cover.</small><br>
                <img id="currentCover" src="" width="120" style="margin-top:8px;border:1px solid #ddd;display:none" alt="">
            @endif
        </div>

        <div class="col-lg-4 form-group">
            <label>Campaign Category: <span style="color:red;font-size:11px">*</span></label>
            <select name="category" class="form-control">
                <option value="">--Select--</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->category_id }}">{{ $cat->category_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-lg-6 form-group">
            <label>Short Description: <span style="color:red;font-size:11px">*</span></label>
            <textarea name="textshortDescription" class="form-control rich-editor"
                      data-upload-url="{{ route('admin.upload.image') }}"></textarea>
        </div>

        <div class="col-lg-6 form-group">
            <label>Full Description: <span style="color:red;font-size:11px">*</span></label>
            <textarea name="textfullDescription" class="form-control rich-editor"
                      data-upload-url="{{ route('admin.upload.image') }}"></textarea>
        </div>

        <div class="col-lg-4 form-group">
            <label>Goal (INR): <span style="color:red;font-size:11px">*</span></label>
            <input type="number" step="any" min="0" name="txtgoal" class="form-control">
        </div>

        <div class="col-lg-4 form-group">
            <label>Pre Amount (INR): <span style="color:red;font-size:11px">*</span></label>
            <input type="number" step="any" min="0" name="txtpreamount" class="form-control">
        </div>

        <div class="col-lg-4 form-group">
            <label>Status: <span style="color:red;font-size:11px">*</span></label>
            <select name="txtstatus" class="form-control">
                <option value="1" selected>Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <div class="col-lg-6 form-group">
            <label>Video Link (if any):</label>
            <input type="url" name="txtvideolink" class="form-control" placeholder="https://...">
        </div>

        <div class="col-lg-12 form-group">
            <label>{{ $mode === 'create' ? 'Campaign Images' : 'Add More Images' }} (optional, up to 10, max 2MB each):</label>
            <input type="file" id="images" name="images[]" class="form-control"
                   accept=".jpg,.jpeg,.png,.gif" multiple>
            <div id="preview" style="display:flex;flex-wrap:wrap;gap:10px;margin-top:12px"></div>
        </div>

        <div class="col-lg-12">
            <button type="submit" id="submitBtn" class="btn btn-primary">{{ $button }}</button>
            <a href="{{ route('admin.campaign.index') }}" class="btn btn-default">Cancel</a>
        </div>
    </div>
</form>

@push('styles')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
    <link href="{{ asset('admin/css/simple-editor.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
    <script>
        (function () {
            var MODE = "{{ $mode }}";
            @if ($mode === 'edit')
            var SHOW_URL = "{{ route('admin.api.campaign.show', $id) }}";
            var SAVE_URL = "{{ route('admin.api.campaign.update', $id) }}";
            @else
            var SAVE_URL = "{{ route('admin.api.campaign.store') }}";
            @endif
            var COVER_BASE = "{{ asset('uploads/campaign/cover') }}/";
            var INDEX_URL  = "{{ route('admin.campaign.index') }}";
            var CSRF       = "{{ csrf_token() }}";

            var form = document.getElementById('campaignForm');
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

            function setVal(name, value) {
                form.elements[name].value = value == null ? '' : value;
            }

            function initPickers() {
                $('.dt-picker').datetimepicker({
                    ignoreReadonly: true,
                    allowInputToggle: true,
                    format: 'YYYY-MM-DD'
                });
            }

            // load the rich editor AFTER the textareas have their content
            function loadEditor() {
                var s = document.createElement('script');
                s.src = "{{ asset('admin/js/simple-editor.js') }}";
                document.body.appendChild(s);
            }

            /* ---------- edit mode: fill form from API ---------- */
            @if ($mode === 'edit')
            fetch(SHOW_URL, { headers: { 'Accept': 'application/json' } })
                .then(function (r) { if (!r.ok) throw 0; return r.json(); })
                .then(function (c) {
                    setVal('txttitle', c.title);
                    setVal('txtstartDate', c.startdate);
                    setVal('txtendDate', c.enddate);
                    setVal('txtLocation', c.clocation);
                    setVal('category', c.category_id);
                    setVal('textshortDescription', c.short_desc);
                    setVal('textfullDescription', c.full_desc);
                    setVal('txtgoal', c.goal);
                    setVal('txtpreamount', c.pre_amount);
                    setVal('txtstatus', c.cstatus);
                    setVal('txtvideolink', c.video_link);

                    var cover = document.getElementById('currentCover');
                    cover.src = COVER_BASE + encodeURIComponent(c.main_image);
                    cover.style.display = 'inline-block';

                    initPickers();
                    document.dispatchEvent(new CustomEvent('campaign:loaded', { detail: c }));
                    loadEditor();
                })
                .catch(function () { showAlert('danger', 'Could not load this campaign.'); });
            @else
            initPickers();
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
                        sessionStorage.setItem('campaign_flash', res.d.message);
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