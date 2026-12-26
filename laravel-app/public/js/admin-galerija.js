(function () {
  var grid = document.getElementById('grid'), queue = document.getElementById('queue');
  var tok = document.querySelector('meta[name=csrf-token]').content;
  function post(url, data) {
    return fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': tok, 'Accept': 'application/json' }, body: data instanceof URLSearchParams ? data : new URLSearchParams(data) });
  }
  function msg(x) {
    try { return JSON.parse(x.responseText).message; } catch (e) { return 'HTTP ' + x.status; }
  }
  function up(file, row) {
    return new Promise(function (ok) {
      var x = new XMLHttpRequest(), fd = new FormData();
      fd.append('photo', file);
      x.open('POST', grid.dataset.upload);
      x.setRequestHeader('X-CSRF-TOKEN', tok);
      x.setRequestHeader('Accept', 'application/json');
      x.upload.onprogress = function (e) {
        if (e.lengthComputable) row.textContent = file.name + ' — ' + (e.loaded < e.total ? Math.round(100 * e.loaded / e.total) + '%' : 'apstrādā…');
      };
      x.onload = function () { row.textContent = file.name + (x.status === 200 ? ' — gatavs ✓' : ' — neizdevās: ' + msg(x)); ok(x.status === 200); };
      x.onerror = function () { row.textContent = file.name + ' — savienojums pārtrūka'; ok(false); };
      x.send(fd);
    });
  }
  function run(list) {
    var files = Array.prototype.slice.call(list), done = 0, i = 0;
    var rows = files.map(function (f) { var d = document.createElement('div'); d.textContent = f.name + ' — gaida rindā'; queue.appendChild(d); return d; });
    (function next() {
      if (i >= files.length) { if (done) location.reload(); return; }
      var k = i++;
      up(files[k], rows[k]).then(function (good) { if (good) done++; next(); });
    })();
  }
  document.getElementById('files').addEventListener('change', function () { run(this.files); });
  var drop = document.getElementById('drop');
  drop.addEventListener('dragover', function (e) { e.preventDefault(); });
  drop.addEventListener('drop', function (e) { e.preventDefault(); run(e.dataTransfer.files); });
  grid.addEventListener('change', function (e) {
    if (e.target.classList.contains('cap')) { post(e.target.closest('.it').dataset.url, { title: e.target.value }); }
  });
  grid.addEventListener('click', function (e) {
    var a = e.target.dataset.act, it = e.target.closest('.it');
    if (!a || !it) { return; }
    var data = a === 'cover' ? { cover: 1 } : { is_hidden: it.dataset.h === '1' ? 0 : 1 };
    post(it.dataset.url, data).then(function () { location.reload(); });
  });
  var drag = null;
  grid.addEventListener('dragstart', function (e) { drag = e.target.closest('.it'); });
  grid.addEventListener('dragover', function (e) {
    var t = e.target.closest('.it');
    if (!drag || !t || t === drag) { return; }
    e.preventDefault();
    var r = t.getBoundingClientRect();
    grid.insertBefore(drag, e.clientX < r.left + r.width / 2 ? t : t.nextSibling);
  });
  grid.addEventListener('dragend', function () {
    if (!drag) { return; }
    drag = null;
    var ids = Array.prototype.map.call(grid.querySelectorAll('.it'), function (n) { return n.dataset.id; });
    var p = new URLSearchParams();
    ids.forEach(function (v) { p.append('ids[]', v); });
    post(grid.dataset.order, p);
  });
})();
