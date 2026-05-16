(function () {
  'use strict';

  var BASE = (function () {
    var meta = document.querySelector('meta[name=base-url]');
    if (meta) return meta.content.replace(/\/$/, '');
    var parts = location.pathname.split('/').filter(Boolean);
    return parts.length ? '/' + parts[0] : '';
  })();

  /* ── Toggle featured status ── */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.js-toggle-featured');
    if (!btn) return;
    e.preventDefault();
    var jobId = btn.dataset.jobId;
    btn.disabled = true;

    var req = new XMLHttpRequest();
    req.open('POST', BASE + '/admin/toggle-featured');
    req.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    req.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    req.onload = function () {
      btn.disabled = false;
      if (req.status !== 200) return;
      try {
        var data = JSON.parse(req.responseText);
        var featured = data.featured;
        btn.textContent = featured ? '★ Featured' : '☆ Feature';
        btn.className = btn.className.replace(/\b(accent|ghost)\b/g, featured ? 'accent' : 'ghost');
      } catch (e) {}
    };
    req.onerror = function () { btn.disabled = false; };
    req.send('job_id=' + encodeURIComponent(jobId));
  });

})();
