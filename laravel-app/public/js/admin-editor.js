(function () {
  function token() { var i = document.querySelector('input[name=_token]'); return i ? i.value : ''; }
  function call(url, opts) {
    opts = opts || {};
    opts.headers = { 'X-CSRF-TOKEN': token(), 'Accept': 'application/json' };
    opts.credentials = 'same-origin';
    return fetch(url, opts).then(function (r) {
      return r.json().catch(function () { return {}; }).then(function (j) {
        if (!r.ok) {
          var m = j.message || 'Darbība neizdevās (' + r.status + ').';
          if (j.errors) { m = Object.values(j.errors)[0][0]; }
          if (r.status === 413) { m = 'Fails ir pārāk liels serverim.'; }
          throw new Error(m);
        }
        return j;
      });
    });
  }
  function send(file, name, url) { var f = new FormData(); f.append('file', file, name || file.name); return call(url || '/mediji/augsupielade', { method: 'POST', body: f }); }
  function box(css, text, tag) { var e = document.createElement(tag || 'div'); e.style.cssText = css; if (text) { e.textContent = text; } return e; }
  var KINDS = {
    image: { title: 'Attēli', accept: 'image/*', list: '/mediji/saraksts?tips=image', up: '/mediji/augsupielade' },
    video: { title: 'Video', accept: 'video/mp4,video/webm', list: '/mediji/saraksts?tips=video', up: '/mediji/augsupielade' },
    pdf: { title: 'PDF faili', accept: 'application/pdf', list: '/mediji/pdf', up: '/mediji/pdf-augsupielade' }
  };
  function picker(kind, done) {
    var k = KINDS[kind];
    var ov = box('position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,.5);z-index:100000;display:flex;align-items:center;justify-content:center');
    var bx = box('background:#fff;width:min(900px,94vw);max-height:86vh;overflow:auto;border-radius:10px;padding:16px');
    var st = box('margin:8px 0;color:#555', 'Ielādē sarakstu...');
    var grid = box('display:flex;flex-wrap:wrap;gap:10px');
    var inp = box('', '', 'input'); inp.type = 'file'; inp.accept = k.accept;
    var close = function () { document.body.removeChild(ov); };
    var cancel = box('float:right;cursor:pointer;padding:4px 10px;border:1px solid #999;border-radius:6px', 'Aizvērt');
    cancel.onclick = close;
    bx.appendChild(cancel); bx.appendChild(box('font-weight:bold;font-size:17px', k.title));
    bx.appendChild(box('margin:10px 0 4px', 'No datora (augšupielādē uz S3):')); bx.appendChild(inp); bx.appendChild(st);
    bx.appendChild(box('margin:10px 0 4px', 'Vai izvēlies jau augšupielādētu failu no S3:')); bx.appendChild(grid);
    ov.appendChild(bx); document.body.appendChild(ov);
    function pick(it) { close(); done(it.url, it.name); }
    inp.onchange = function () {
      if (!inp.files[0]) { return; }
      st.textContent = 'Augšupielādē...';
      send(inp.files[0], null, k.up).then(pick).catch(function (e) { st.textContent = e.message; });
    };
    call(k.list).then(function (j) {
      st.textContent = 'Maks. faila izmērs serverī: ' + j.limit + '. Failu S3: ' + j.items.length;
      j.items.forEach(function (it) {
        var c = box('width:140px;cursor:pointer;border:1px solid #ccc;border-radius:6px;padding:4px;text-align:center;font-size:12px;word-break:break-all');
        if (kind === 'image') { var im = box('width:130px;height:90px;object-fit:cover', '', 'img'); im.src = it.url; im.loading = 'lazy'; c.appendChild(im); }
        if (kind === 'pdf') { c.style.width = '100%'; c.style.textAlign = 'left'; c.style.padding = '6px 10px'; }
        c.appendChild(box('', (kind === 'pdf' ? '📄 ' : '') + it.name)); c.onclick = function () { pick(it); }; grid.appendChild(c);
      });
    }).catch(function (e) { st.textContent = e.message; });
  }
  var COLORS = ['7A0F26', 'Bordo', '9A2A40', 'Sarkans', 'B8860B', 'Zelts', '000000', 'Melns', '444444', 'Tumši pelēks', '154D90', 'Zils', '2E7D32', 'Zaļš', 'FFFFFF', 'Balts', 'F6EBE6', 'Krēms', 'FFF3C4', 'Gaiši dzeltens'];
  function fotoPogas(ed) {
    var S = ['foto-mazs', 'foto-videjs', 'foto-liels'], P = ['foto-kreisi', 'foto-labi'];
    function set(group, cls) { return function () { var n = ed.selection.getNode(); if (n.nodeName !== 'IMG') { return; } ed.undoManager.transact(function () { group.forEach(function (c) { ed.dom.removeClass(n, c); }); if (cls) { ed.dom.addClass(n, cls); } }); ed.nodeChanged(); }; }
    [['fmazs', 'Mazs', S, 'foto-mazs'], ['fvid', 'Vidējs', S, 'foto-videjs'], ['fliels', 'Liels', S, 'foto-liels'], ['fkreisi', 'Pa kreisi', P, 'foto-kreisi'], ['flabi', 'Pa labi', P, 'foto-labi'], ['fbez', 'Atsevišķi', P, '']].forEach(function (b) { ed.ui.registry.addButton(b[0], { text: b[1], onAction: set(b[2], b[3]) }); });
    ed.ui.registry.addContextToolbar('foto', { predicate: function (n) { return n.nodeName === 'IMG'; }, items: 'fmazs fvid fliels | fkreisi flabi fbez | image', position: 'node' });
  }
  window.lvEditor = function (sel) {
    tinymce.init({
      selector: sel, license_key: 'gpl', language: 'lv', language_url: '/vendor/tinymce/langs/lv.js', menubar: false, branding: false, promotion: false, height: 420,
      convert_urls: false, relative_urls: false, sandbox_iframes: false, toolbar_mode: 'wrap', font_family_formats: 'Arial=arial,helvetica,sans-serif; Calibri=calibri,sans-serif; Cambria=cambria,serif; Courier New=courier new,monospace; Georgia=georgia,serif; Tahoma=tahoma,sans-serif; Times New Roman=times new roman,serif; Trebuchet MS=trebuchet ms,sans-serif; Verdana=verdana,sans-serif; Carlito="Carlito"; Corinthia="Corinthia"; Caladea="Caladea"; EB Garamond="EB Garamond"; Cormorant Garamond="Cormorant Garamond"; Crimson Text="Crimson Text"; Libre Baskerville="Libre Baskerville"; Lora="Lora"; Merriweather="Merriweather"; PT Serif="PT Serif"; Playfair Display="Playfair Display"; Open Sans="Open Sans"; Roboto="Roboto"; Montserrat="Montserrat"; Cinzel="Cinzel"; Great Vibes="Great Vibes"', font_size_formats: '10pt 12pt 14pt 16pt 18pt 24pt 32pt 48pt', content_css: ['default', '/css/raksts.css'],
      plugins: 'lists link table code autolink charmap searchreplace wordcount fullscreen image media accordion autosave preview',
      toolbar: 'undo redo restoredraft | blocks fontfamily fontsize | bold italic underline | forecolor backcolor | citats | alignleft aligncenter alignright | bullist numlist | link image media accordion table charmap | removeformat searchreplace | preview code fullscreen',
      color_map: COLORS, color_cols: 5, custom_colors: true,
      formats: { citats: { block: 'blockquote', classes: 'citats', wrapper: true } },
      autosave_interval: '20s', autosave_retention: '2880m', autosave_restore_when_empty: true, autosave_ask_before_unload: true,
      image_description: true, automatic_uploads: true, paste_data_images: true, file_picker_types: 'image media file',
      images_upload_handler: function (b) { return send(b.blob(), b.filename()).then(function (j) { return j.url; }); },
      file_picker_callback: function (cb, value, meta) {
        var t = meta.filetype;
        picker(t === 'image' ? 'image' : (t === 'media' ? 'video' : 'pdf'), function (url, name) { cb(url, t === 'image' ? { alt: name } : (t === 'file' ? { text: name, title: name } : {})); });
      },
      setup: function (ed) { fotoPogas(ed);
        ed.on('submit', function () { if (ed.plugins.autosave) { ed.plugins.autosave.removeDraft(); } });
        ed.ui.registry.addToggleButton('citats', {
          text: 'Citāts', tooltip: 'Svēto Rakstu citāts (draudzes krāsās)',
          onAction: function () { ed.execCommand('mceToggleFormat', false, 'citats'); },
          onSetup: function (api) { return ed.formatter.formatChanged('citats', function (s) { api.setActive(s); }); }
        });
      }
    });
  };
})();
