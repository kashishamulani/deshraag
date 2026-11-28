{{-- Expects: $mode ('create' | 'edit'), $button, and for edit: $id --}}
<div id="formErrors"></div>

<form id="vacancyForm" data-mode="{{ $mode }}"
      data-url="{{ $mode === 'edit' ? url('admin/api/vacancy/' . $id) : route('admin.api.vacancy.store') }}">
    <div class="row">
        <div class="col-lg-6 form-group">
            <label>Job Title: <span style="color:red;font-size:11px">*</span></label>
            <input type="text" name="job_title" class="form-control" required>
        </div>

        <div class="col-lg-6 form-group">
            <label>Job Location: <span style="color:red;font-size:11px">*</span></label>
            <input type="text" name="job_location" class="form-control" required>
        </div>

        <div class="col-lg-6 form-group">
            <label>Education: <span style="color:red;font-size:11px">*</span></label>
            <input type="text" name="education" class="form-control" required>
        </div>

        <div class="col-lg-6 form-group">
            <label>Experience (In Years): <span style="color:red;font-size:11px">*</span></label>
            <input type="text" name="experience" class="form-control" required>
        </div>

        <div class="col-lg-6 form-group">
            <label>Last Date to Apply: <span style="color:red;font-size:11px">*</span></label>
            <div class="input-group date" id="myDatepicker1">
                <input type="text" name="last_date" class="form-control" required>
                <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
            </div>
        </div>

        <div class="col-lg-12 form-group">
            <label>Skills &amp; Competencies Required: <span style="color:red;font-size:11px">*</span></label>
            <textarea name="skills" class="form-control rich-editor"
                      data-upload-url="{{ route('admin.upload.image') }}"></textarea>
        </div>

        <div class="col-lg-12 form-group">
            <label>Job Profile: <span style="color:red;font-size:11px">*</span></label>
            <textarea name="profile" class="form-control rich-editor"
                      data-upload-url="{{ route('admin.upload.image') }}"></textarea>
        </div>

        <div class="col-lg-12">
            <button type="submit" class="btn btn-primary" id="saveBtn">{{ $button }}</button>
            <a href="{{ route('admin.vacancy.index') }}" class="btn btn-default">Cancel</a>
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
        var form  = document.getElementById('vacancyForm');
        var mode  = form.dataset.mode;
        var url   = form.dataset.url;
        var CSRF  = document.querySelector('meta[name="csrf-token"]').content;
        var box   = document.getElementById('formErrors');
        var btn   = document.getElementById('saveBtn');
        var FIELDS = ['job_title', 'job_location', 'education', 'experience', 'last_date', 'skills', 'profile'];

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
            return fetch(url, {
                method: method,
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: body ? JSON.stringify(body) : undefined
            }).then(function (r) {
                return r.json().catch(function () { return {}; }).then(function (data) {
                    return { ok: r.ok, status: r.status, data: data };
                });
            });
        }

        // EDIT: load the record from the API and fill the form
        if (mode === 'edit') {
            btn.disabled = true;

            request('GET').then(function (res) {
                if (!res.ok) { showErrors([res.data.message || 'Could not load vacancy']); return; }

                var v = res.data;
                var map = {
                    job_title: v.vacancy_name,
                    job_location: v.vacancy_location,
                    education: v.vacancy_education,
                    experience: v.vacancy_expirence,
                    last_date: v.vacancy_to,
                    skills: v.vacancy_skills,
                    profile: v.vacancy_profile
                };

                FIELDS.forEach(function (name) {
                    var el = form.elements[name];
                    el.value = map[name] || '';

                    // rich editor: the visible area sits just before the hidden textarea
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

            // make sure the rich editors have copied their content to the textareas
            form.querySelectorAll('.se-area').forEach(function (a) { a.dispatchEvent(new Event('input')); });

            var payload = {};
            FIELDS.forEach(function (name) { payload[name] = form.elements[name].value; });

            btn.disabled = true;

            request(mode === 'edit' ? 'PUT' : 'POST', payload).then(function (res) {
                btn.disabled = false;

                if (res.ok) {
                    sessionStorage.setItem('vacancyMsg', res.data.message);
                    window.location = "{{ route('admin.vacancy.index') }}";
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