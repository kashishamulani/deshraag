@extends('admin.layouts.app')

@section('title', 'View Blogs')

@section('content')
    <div id="alertBox"></div>

    <div class="x_panel">
        <div class="x_title">
            <h2>All Stories</h2>
            <a href="{{ route('admin.blog.create') }}" class="btn btn-success pull-right">
                <i class="fa fa-plus"></i> Add Blog
            </a>
            <div class="clearfix"></div>
        </div>

        <form id="searchForm" class="form-inline" style="margin-bottom:15px">
            <input type="text" id="q" class="form-control" placeholder="Search title">
            <button class="btn btn-primary">Search</button>
            <button type="button" id="resetBtn" class="btn btn-default" style="display:none">Reset</button>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr><th>Sr.No</th><th>Cover</th><th>Title</th><th>Images</th><th>Posted</th><th>Action</th></tr>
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
            var LIST_URL   = "{{ route('admin.api.blog.list') }}";
            var DELETE_URL = "{{ route('admin.api.blog.destroy', ':id') }}";
            var EDIT_URL   = "{{ route('admin.blog.edit', ':id') }}";
            var COVER_BASE = "{{ asset('uploads/blogs/blog_cover') }}/";
            var CSRF       = "{{ csrf_token() }}";

            var rows = document.getElementById('rows');
            var pager = document.getElementById('pager');
            var alertBox = document.getElementById('alertBox');
            var q = document.getElementById('q');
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

            // message left by the create/edit page
            var saved = sessionStorage.getItem('blog_flash');
            if (saved) { flash('success', saved); sessionStorage.removeItem('blog_flash'); }

            function load() {
                var term = q.value.trim();
                resetBtn.style.display = term ? 'inline-block' : 'none';

                fetch(LIST_URL + '?page=' + page + '&q=' + encodeURIComponent(term), {
                    headers: { 'Accept': 'application/json' }
                })
                .then(function (r) { if (!r.ok) throw 0; return r.json(); })
                .then(render)
                .catch(function () {
                    rows.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Failed to load stories.</td></tr>';
                });
            }

            function render(res) {
                if (!res.data.length) {
                    rows.innerHTML = '<tr><td colspan="6" class="text-center">No stories found.</td></tr>';
                } else {
                    rows.innerHTML = res.data.map(function (b, i) {
                        return '<tr>' +
                            '<td>' + (res.from + i) + '</td>' +
                            '<td><img src="' + COVER_BASE + encodeURIComponent(b.blog_pic) + '" width="60" alt=""></td>' +
                            '<td>' + esc(b.blog_title) + '</td>' +
                            '<td>' + b.images_count + '</td>' +
                            '<td>' + esc(b.post_date) + '</td>' +
                            '<td style="white-space:nowrap">' +
                                '<a class="btn btn-info btn-sm" href="' + EDIT_URL.replace(':id', b.blog_id) + '"><i class="fa fa-pencil"></i></a> ' +
                                '<button type="button" class="btn btn-danger btn-sm btn-del" data-id="' + b.blog_id + '"><i class="fa fa-trash"></i></button>' +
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

            document.getElementById('searchForm').addEventListener('submit', function (e) {
                e.preventDefault();
                page = 1;
                load();
            });

            resetBtn.addEventListener('click', function () {
                q.value = '';
                page = 1;
                load();
            });

            rows.addEventListener('click', function (e) {
                var btn = e.target.closest('.btn-del');
                if (!btn || !confirm('Delete this story and its images?')) return;

                fetch(DELETE_URL.replace(':id', btn.dataset.id), {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
                })
                .then(function (r) { if (!r.ok) throw 0; return r.json(); })
                .then(function (d) {
                    flash('success', d.message);
                    if (rows.querySelectorAll('tr').length === 1 && page > 1) page--; // last row on page removed
                    load();
                })
                .catch(function () { flash('danger', 'Delete failed.'); });
            });

            load();
        })();
    </script>
@endpush