@extends('admin.layouts.app')

@section('title', 'View Project / Activity')

@section('content')
    <div id="alertBox"></div>

    <div class="x_panel">
        <div class="x_title">
            <h2>View Project / Activity</h2>
            <a href="{{ route('admin.project.create') }}" class="btn btn-success pull-right">
                <i class="fa fa-plus"></i> Add Project / Activity
            </a>
            <div class="clearfix"></div>
        </div>

        <form id="searchForm" class="form-inline" style="margin-bottom:15px">
            <select id="type" class="form-control">
                <option value="">All Types</option>
                <option value="1">Project</option>
                <option value="2">Activity</option>
            </select>
            <input type="text" id="q" class="form-control" placeholder="Search name">
            <button class="btn btn-primary">Search</button>
            <button type="button" id="resetBtn" class="btn btn-default" style="display:none">Reset</button>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr><th>Sr.No.</th><th>Name</th><th>Year</th><th>Type</th><th>View Photo</th><th>Action</th></tr>
                </thead>
                <tbody id="rows">
                    <tr><td colspan="6" class="text-center">Loading...</td></tr>
                </tbody>
            </table>
        </div>

        <div id="pager" style="display:flex;gap:10px;align-items:center"></div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var LIST_URL    = "{{ route('admin.api.project.list') }}";
            var DELETE_URL  = "{{ route('admin.api.project.destroy', ':id') }}";
            var EDIT_URL    = "{{ route('admin.project.edit', ':id') }}";
            var PHOTOS_PAGE = "{{ route('admin.project.photos.show', ':id') }}";
            var CSRF        = "{{ csrf_token() }}";

            var rows = document.getElementById('rows');
            var pager = document.getElementById('pager');
            var alertBox = document.getElementById('alertBox');
            var q = document.getElementById('q');
            var typeSel = document.getElementById('type');
            var resetBtn = document.getElementById('resetBtn');
            var page = 1;

            function esc(s) {
                var d = document.createElement('div');
                d.textContent = s == null ? '' : s;
                return d.innerHTML;
            }

            function flash(type, msg) {
                alertBox.innerHTML = '<div class="alert alert-' + type + '">' + esc(msg) + '</div>';
            }

            var saved = sessionStorage.getItem('project_flash');
            if (saved) { flash('success', saved); sessionStorage.removeItem('project_flash'); }

            function load() {
                var term = q.value.trim();
                resetBtn.style.display = (term || typeSel.value) ? 'inline-block' : 'none';

                fetch(LIST_URL + '?page=' + page + '&q=' + encodeURIComponent(term) + '&type=' + typeSel.value, {
                    headers: { 'Accept': 'application/json' }
                })
                .then(function (r) { if (!r.ok) throw 0; return r.json(); })
                .then(render)
                .catch(function () {
                    rows.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Failed to load data.</td></tr>';
                });
            }

            function render(res) {
                if (!res.data.length) {
                    rows.innerHTML = '<tr><td colspan="6" class="text-center">No records found.</td></tr>';
                } else {
                    rows.innerHTML = res.data.map(function (p, i) {
                        return '<tr>' +
                            '<td>' + (res.from + i) + '</td>' +
                            '<td>' + esc(p.project_name) + '</td>' +
                            '<td>' + esc(p.project_year) + '</td>' +
                            '<td>' + (p.p_type == 1 ? 'Project' : 'Activity') + '</td>' +
                            '<td><a class="btn btn-success btn-sm" href="' + PHOTOS_PAGE.replace(':id', p.project_id) + '">' +
                                '<i class="fa fa-eye"></i> Image (' + p.photos_count + ')</a></td>' +
                            '<td style="white-space:nowrap">' +
                                '<a class="btn btn-info btn-sm" href="' + EDIT_URL.replace(':id', p.project_id) + '"><i class="fa fa-pencil"></i></a> ' +
                                '<button type="button" class="btn btn-danger btn-sm btn-del" data-id="' + p.project_id + '"><i class="fa fa-trash"></i></button>' +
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

            rows.addEventListener('click', function (e) {
                var db = e.target.closest('.btn-del');
                if (!db || !confirm('Delete this project / activity?')) return;

                fetch(DELETE_URL.replace(':id', db.dataset.id), {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
                })
                .then(function (r) { if (!r.ok) throw 0; return r.json(); })
                .then(function (d) {
                    flash('success', d.message);
                    if (rows.querySelectorAll('tr').length === 1 && page > 1) page--;
                    load();
                })
                .catch(function () { flash('danger', 'Delete failed.'); });
            });

            document.getElementById('searchForm').addEventListener('submit', function (e) {
                e.preventDefault();
                page = 1;
                load();
            });

            typeSel.addEventListener('change', function () { page = 1; load(); });

            resetBtn.addEventListener('click', function () {
                q.value = '';
                typeSel.value = '';
                page = 1;
                load();
            });

            load();
        })();
    </script>
@endpush