window.PhotoDropzone = function (cfg) {
    var MAX_FILES = 10, MAX_SIZE = 2 * 1024 * 1024;
    var TYPES = ['image/jpeg', 'image/png', 'image/gif'];
    var input = document.getElementById(cfg.input);
    var zone = document.getElementById(cfg.zone);
    var hint = document.getElementById(cfg.hint);
    var previews = document.getElementById(cfg.previews);
    var names = document.getElementById(cfg.names);
    var files = [];

    function render() {
        names.textContent = files.length ? files.length + ' file(s) selected' : 'Select files...';
        hint.style.display = files.length ? 'none' : 'block';
        previews.innerHTML = '';

        files.forEach(function (f, i) {
            var item = document.createElement('div');
            item.className = 'dz-item';
            item.innerHTML = '<img src="' + URL.createObjectURL(f) + '" alt="">' +
                             '<button type="button" class="dz-remove" title="Remove">&times;</button><small></small>';
            item.querySelector('small').textContent = f.name;
            item.querySelector('.dz-remove').addEventListener('click', function (e) {
                e.stopPropagation();
                files.splice(i, 1);
                render();
            });
            previews.appendChild(item);
        });
    }

    function add(list) {
        Array.prototype.forEach.call(list, function (f) {
            if (TYPES.indexOf(f.type) === -1) { alert(f.name + ': file type not valid.'); return; }
            if (f.size > MAX_SIZE)            { alert(f.name + ' is larger than 2MB.');   return; }
            if (files.length >= MAX_FILES)    { alert('Maximum ' + MAX_FILES + ' photos at a time.'); return; }
            files.push(f);
        });
        render();
    }

    zone.addEventListener('click', function () { input.click(); });
    document.getElementById(cfg.browse).addEventListener('click', function () { input.click(); });

    input.addEventListener('change', function () {
        add(input.files);
        input.value = '';           // files are kept in our own list
    });

    ['dragenter', 'dragover'].forEach(function (ev) {
        zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add('drag'); });
    });
    ['dragleave', 'drop'].forEach(function (ev) {
        zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.remove('drag'); });
    });
    zone.addEventListener('drop', function (e) { add(e.dataTransfer.files); });

    render();

    return {
        files: function () { return files; },
        clear: function () { files = []; render(); }
    };
};