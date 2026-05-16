(function () {
  'use strict';

  function xhr(method, url, data, cb) {
    var req = new XMLHttpRequest();
    req.open(method, url);
    req.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    if (method === 'POST') {
      req.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    }
    req.onload = function () {
      if (req.status === 200) {
        try { cb(null, JSON.parse(req.responseText)); }
        catch (e) { cb('parse error'); }
      } else {
        cb('HTTP ' + req.status);
      }
    };
    req.onerror = function () { cb('network error'); };
    req.send(data);
  }

  function resolveUrl(path) {
    var base = document.querySelector('meta[name=base-url]');
    if (base) return base.content.replace(/\/$/, '') + '/' + path;
    var parts = location.pathname.split('/').filter(Boolean);
    /* assume first segment is the subfolder (e.g. job-portal) */
    var root = parts.length > 0 ? '/' + parts[0] : '';
    return root + '/' + path;
  }

  /* ── Toggle job status (active ↔ closed) — intercept form submit ── */
  document.addEventListener('submit', function (e) {
    var btn = e.submitter && e.submitter.closest('.js-toggle-job');
    if (!btn) return;
    e.preventDefault();
    var form  = e.target;
    var jobId = (form.querySelector('[name=job_id]') || {}).value || btn.dataset.jobId;
    var pill  = document.getElementById('status-' + jobId);
    btn.disabled = true;

    xhr('POST', resolveUrl('employer/toggle-job'),
        'job_id=' + encodeURIComponent(jobId),
        function (err, data) {
          btn.disabled = false;
          if (err || !data) return;
          var s = data.status;
          btn.textContent = s === 'active' ? 'Close' : 'Reopen';
          btn.dataset.status = s;
          if (pill) {
            pill.textContent = s.charAt(0).toUpperCase() + s.slice(1);
            pill.className = 'pill ' + (s === 'active' ? 'ok' : s === 'draft' ? 'warn' : 'bad');
          }
        });
  });

  /* Fallback for buttons not inside a <form> */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.js-toggle-job');
    if (!btn || btn.closest('form')) return; /* handled by submit above */
    e.preventDefault();
    var jobId = btn.dataset.jobId;
    var pill  = document.getElementById('status-' + jobId);
    btn.disabled = true;

    xhr('POST', resolveUrl('employer/toggle-job'),
        'job_id=' + encodeURIComponent(jobId),
        function (err, data) {
          btn.disabled = false;
          if (err || !data) return;
          var s = data.status;
          btn.textContent = s === 'active' ? 'Close' : 'Reopen';
          btn.dataset.status = s;
          if (pill) {
            pill.textContent = s.charAt(0).toUpperCase() + s.slice(1);
            pill.className = 'pill ' + (s === 'active' ? 'ok' : s === 'draft' ? 'warn' : 'bad');
          }
        });
  });

  /* ── Update application status (select dropdown) ── */
  document.addEventListener('change', function (e) {
    var sel = e.target.closest('.js-app-status');
    if (!sel) return;
    var appId  = sel.dataset.appId;
    var status = sel.value;
    var prev   = sel.dataset.prev || status;
    sel.disabled = true;

    xhr('POST', resolveUrl('employer/update-app-status'),
        'app_id=' + encodeURIComponent(appId) + '&status=' + encodeURIComponent(status),
        function (err, data) {
          sel.disabled = false;
          if (err || !data) { sel.value = prev; return; }
          sel.dataset.prev = data.status;
        });
  });

  /* Store initial values for rollback on error */
  document.querySelectorAll('.js-app-status').forEach(function (sel) {
    sel.dataset.prev = sel.value;
  });

})();
