{{-- Expects: $mode ('create' | 'edit'), $button, $years, and for edit: $id --}}
<div id="formErrors"></div>

<form id="projectForm" data-mode="{{ $mode }}"
      data-url="{{ $mode === 'edit' ? url('admin/api/project/' . $id) : route('admin.api.project.store') }}">
    <div class="row">
        <div class="col-lg-2 form-group">
            <label>Type: <span style="color:red;font-size:11px">*</span></label>
            <select class="form-control" name="type" required>
                <option value="">Select</option>
                <option value="1">Project</option>
                <option value="2">Activity</option>
            </select>
        </div>

        <div class="col-lg-3 form-group">
            <label>Title: <span style="color:red;font-size:11px">*</span></label>
            <input type="text" name="project_name" class="form-control" required>
        </div>

        <div class="col-lg-4 form-group">
            <label>Date: <span style="color:red;font-size:11px">*</span></label>
            <div class="input-group date" id="myDatepicker1">
                <input type="text" name="project_time" class="form-control" required>
                <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
            </div>
        </div>

        <div class="col-lg-3 form-group">
            <label>Year: <span style="color:red;font-size:11px">*</span></label>
            <select class="form-control" name="project_year" required>
                <option value="">Select</option>
                @foreach ($years as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-lg-12 form-group">
            <label>Description:</label>
            <textarea name="project_desc" class="form-control rich-editor"
                      data-upload-url="{{ route('admin.api.upload.image') }}"></textarea>
        </div>

                <div class="col-lg-6 form-group">
            <label>Cover Image (shown on website):</label>
            <input type="file" name="cover_pic" class="form-control" accept=".jpg,.jpeg,.png">
            <div id="coverPreview" style="margin-top:8px"></div>
        </div>

        <div class="col-lg-12">
            <button type="submit" class="btn btn-primary" id="saveBtn">{{ $button }}</button>
            <a href="{{ route('admin.project.index') }}" class="btn btn-default">Cancel</a>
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
    <script src="{{ asset('admin/js/simple-editor.js') }}"></script>

    <script>
    (function () {
        var form = document.getElementById('projectForm');
        var mode = form.dataset.mode;
        var url  = form.dataset.url;
        var CSRF = document.querySelector('meta[name="csrf-token"]').content;
        var box  = document.getElementById('formErrors');
        var btn  = document.getElementById('saveBtn');
        var FIELDS = ['type', 'project_name', 'project_time', 'project_year', 'project_desc'];

        $('#myDatepicker1').datetimepicker({
            ignoreReadonly: true,
            allowInputToggle: true,
            format: 'YYYY-MM-DD'
        });

        function showErrors(list) {
            box.innerHTML = '<div class="alert alert-danger alert-dismissible fade in">' +
                '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                list.map(function (m) { return '<strong>' + $('<div>').text(m).html() + '</strong>'; }).join('<br>') +
                '</div>';
            window.scrollTo(0, 0);
        }

        function request(method, body) {
            var opts = {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            };

            if (body instanceof FormData) {
                // files cannot go in a real PUT, so PUT is sent as POST + _method
                if (method === 'PUT') body.append('_method', 'PUT');
                opts.method = (method === 'PUT') ? 'POST' : method;
                opts.body = body;
            } else {
                opts.method = method;
            }

            return fetch(url, opts).then(function (r) {
                return r.json().catch(function () { return {}; }).then(function (data) {
                    return { ok: r.ok, status: r.status, data: data };
                });
            });
        }

        // EDIT: load the record and fill the form
        if (mode === 'edit') {
            btn.disabled = true;

            request('GET').then(function (res) {
                if (!res.ok) { showErrors([res.data.message || 'Could not load record']); return; }

                var p = res.data;

                // add the saved year if it is not in the list
                var yearSel = form.elements['project_year'];
                if (p.project_year && !Array.from(yearSel.options).some(function (o) { return o.value == p.project_year; })) {
                    yearSel.add(new Option(p.project_year, p.project_year));
                }

                if (p.project_cover) {
                    document.getElementById('coverPreview').innerHTML =
                        '<img src="http://localhost:8000/uploads/project/project_cover/' + p.project_cover +
                        '" style="max-height:80px"> <small>Choose a new file to replace it</small>';
                }

                var map = {
                    type: p.p_type,
                    project_name: p.project_name,
                    project_time: p.project_time,
                    project_year: p.project_year,
                    project_desc: p.project_desc
                };

                FIELDS.forEach(function (name) {
                    var el = form.elements[name];
                    el.value = map[name] == null ? '' : map[name];

                    if (el.tagName === 'TEXTAREA') {
                        var area = el.previousElementSibling && el.previousElementSibling.querySelector('.se-area');
                        if (area) area.innerHTML = el.value;
                    }
                });

                btn.disabled = false;
            });
        }

        // SAVE (create = POST, edit = PUT)
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            box.innerHTML = '';

            form.querySelectorAll('.se-area').forEach(function (a) { a.dispatchEvent(new Event('input')); });

            var payload = new FormData();
            FIELDS.forEach(function (name) { payload.append(name, form.elements[name].value); });
            if (form.elements['cover_pic'].files[0]) {
                payload.append('cover_pic', form.elements['cover_pic'].files[0]);
            }

            btn.disabled = true;

            request(mode === 'edit' ? 'PUT' : 'POST', payload).then(function (res) {
                btn.disabled = false;

                if (res.ok) {
                    sessionStorage.setItem('projectMsg', res.data.message);
                                        window.location = "{{ route('admin.project.index') }}?type=" + form.elements['type'].value;
                    return;
                }

                if (res.status === 422) {
                    showErrors(Object.values(res.data.errors).reduce(function (a, b) { return a.concat(b); }, []));
                } else {
                    showErrors([res.data.message || 'Something went wrong']);
                }
            }).catch(function () {
                btn.disabled = false;
                showErrors(['Network error. Please try again.']);
            });
        });
    })();
    </script>
@endpush