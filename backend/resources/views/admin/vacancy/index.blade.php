@extends('admin.layouts.app')

@section('title', 'View Vacancy')

@section('content')
    <div id="msg"></div>

    <div class="x_panel">
        <div class="x_title">
            <h2>All Vacancies</h2>
            <a href="{{ route('admin.vacancy.create') }}" class="btn btn-success pull-right">
                <i class="fa fa-plus"></i> Add Vacancy
            </a>
            <div class="clearfix"></div>
        </div>

        <form id="searchForm" class="form-inline" style="margin-bottom:15px">
            <input type="text" id="q" class="form-control" placeholder="Search title or location">
            <button class="btn btn-primary">Search</button>
            <button type="button" id="reset" class="btn btn-default">Reset</button>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Sr.No</th><th>Title</th><th>Location</th><th>Education</th>
                        <th>Experience</th><th>Last Date</th><th>Action</th>
                    </tr>
                </thead>
                <tbody id="rows">
                    <tr><td colspan="7" class="text-center">Loading...</td></tr>
                </tbody>
            </table>
        </div>

        <ul class="pagination" id="pager"></ul>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    var LIST_URL = "{{ route('admin.api.vacancy.list') }}";
    var API_URL  = "{{ url('admin/api/vacancy') }}";
    var EDIT_URL = "{{ route('admin.vacancy.edit', ['vacancy' => '__ID__']) }}";
    var CSRF     = document.querySelector('meta[name="csrf-token"]').content;
    var page = 1, query = '';

    function api(url, options) {
        options = options || {};
        options.headers = Object.assign({
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF,
            'X-Requested-With': 'XMLHttpRequest'
        }, options.headers || {});

        return fetch(url, options).then(function (r) {
            return r.json().catch(function () { return {}; }).then(function (body) {
                if (!r.ok) {
                    var err = new Error(body.message || 'Request failed');
                    err.status = r.status;
                    throw err;
                }
                return body;
            });
        });
    }

    function esc(s) {
        var d = document.createElement('div');
        d.textContent = s == null ? '' : s;
        return d.innerHTML;
    }

    function flash(text, type) {
        document.getElementById('msg').innerHTML =
            '<div class="alert alert-' + type + ' alert-dismissible fade in">' +
            '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
            '<strong>' + esc(text) + '</strong></div>';
    }

    function load() {
        var url = LIST_URL + '?page=' + page + (query ? '&q=' + encodeURIComponent(query) : '');

        api(url).then(function (res) {
            var tbody = document.getElementById('rows');

            if (!res.data.length) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center">No vacancies found.</td></tr>';
            } else {
                tbody.innerHTML = res.data.map(function (v, i) {
                    return '<tr>' +
                        '<td>' + (res.from + i) + '</td>' +
                        '<td>' + esc(v.vacancy_name) + '</td>' +
                        '<td>' + esc(v.vacancy_location) + '</td>' +
                        '<td>' + esc(v.vacancy_education) + '</td>' +
                        '<td>' + esc(v.vacancy_expirence) + '</td>' +
                        '<td>' + esc(v.vacancy_to) + '</td>' +
                        '<td style="white-space:nowrap">' +
                            '<a class="btn btn-info btn-sm" href="' + EDIT_URL.replace('__ID__', v.vacancy_id) + '">' +
                                '<i class="fa fa-pencil"></i></a> ' +
                            '<button class="btn btn-danger btn-sm btn-del" data-id="' + v.vacancy_id + '">' +
                                '<i class="fa fa-trash"></i></button>' +
                        '</td></tr>';
                }).join('');
            }

            renderPager(res);
        }).catch(function (e) { flash(e.message, 'danger'); });
    }

    function renderPager(res) {
        var html = '';
        for (var p = 1; p <= res.last_page; p++) {
            html += '<li class="' + (p === res.current_page ? 'active' : '') + '">' +
                    '<a href="#" data-page="' + p + '">' + p + '</a></li>';
        }
        document.getElementById('pager').innerHTML = res.last_page > 1 ? html : '';
    }

    document.getElementById('pager').addEventListener('click', function (e) {
        var a = e.target.closest('a[data-page]');
        if (a) { e.preventDefault(); page = parseInt(a.dataset.page, 10); load(); }
    });

    document.getElementById('searchForm').addEventListener('submit', function (e) {
        e.preventDefault();
        query = document.getElementById('q').value.trim();
        page = 1;
        load();
    });

    document.getElementById('reset').addEventListener('click', function () {
        document.getElementById('q').value = '';
        query = ''; page = 1;
        load();
    });

    document.getElementById('rows').addEventListener('click', function (e) {
        var btn = e.target.closest('.btn-del');
        if (!btn || !confirm('Delete this vacancy?')) return;

        api(API_URL + '/' + btn.dataset.id, { method: 'DELETE' })
            .then(function (res) { flash(res.message, 'danger'); load(); })
            .catch(function (err) { flash(err.message, 'danger'); });
    });

    // Show a message passed from the add/edit page
    var saved = sessionStorage.getItem('vacancyMsg');
    if (saved) { flash(saved, 'success'); sessionStorage.removeItem('vacancyMsg'); }

    load();
})();
</script>
@endpush