window.AdminApi = (function () {
    var CSRF = document.querySelector('meta[name="csrf-token"]').content;

    function request(url, options) {
        options = options || {};
        options.headers = Object.assign({
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF,
            'X-Requested-With': 'XMLHttpRequest'
        }, options.headers || {});

        return fetch(url, options).then(function (r) {
            return r.json().catch(function () { return {}; }).then(function (body) {
                if (!r.ok) {
                    var e = new Error(body.message || 'Request failed');
                    e.status = r.status;
                    e.body = body;
                    throw e;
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

    function flash(id, text, type) {
        document.getElementById(id).innerHTML =
            '<div class="alert alert-' + type + ' alert-dismissible fade in">' +
            '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
            '<strong>' + esc(text) + '</strong></div>';
        window.scrollTo(0, 0);
    }

    // Turns a failed request into a list of messages (422 gives every field error)
    function messages(err) {
        if (err.status === 422 && err.body && err.body.errors) {
            return Object.keys(err.body.errors).reduce(function (all, k) {
                return all.concat(err.body.errors[k]);
            }, []);
        }
        return [err.message];
    }

    function flashError(id, err) {
        document.getElementById(id).innerHTML =
            '<div class="alert alert-danger alert-dismissible fade in">' +
            '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
            messages(err).map(function (m) { return '<strong>' + esc(m) + '</strong>'; }).join('<br>') +
            '</div>';
        window.scrollTo(0, 0);
    }

    return { request: request, esc: esc, flash: flash, flashError: flashError };
})();