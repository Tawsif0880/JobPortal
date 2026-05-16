(function () {
  'use strict';

  var BASE = (function () {
    var meta = document.querySelector('meta[name=base-url]');
    if (meta) return meta.content.replace(/\/$/, '');
    var parts = location.pathname.split('/').filter(Boolean);
    return parts.length ? '/' + parts[0] : '';
  })();

  function esc(s) {
    return String(s)
      .replace(/&/g,'&amp;').replace(/</g,'&lt;')
      .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  /* ── Candidate search AJAX ── */
  var form = document.getElementById('search-form');
  if (form) {
    var resultsEl = document.getElementById('candidate-results');
    var countEl   = document.getElementById('result-count');
    var timer     = null;

    function doSearch() {
      var params = new URLSearchParams(new FormData(form)).toString();
      var req = new XMLHttpRequest();
      req.open('GET', BASE + '/recruiter/search-seekers?' + params);
      req.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
      req.onload = function () {
        if (req.status !== 200) return;
        try {
          var data = JSON.parse(req.responseText);
          renderSeekers(data.seekers || []);
          if (countEl) countEl.textContent = (data.count || 0) + ' candidates';
        } catch (e) {}
      };
      req.send();
    }

    function renderSeekers(seekers) {
      if (!resultsEl) return;
      if (!seekers.length) {
        resultsEl.innerHTML = '<div class="card" style="padding:40px;text-align:center;color:var(--muted)">No candidates found.</div>';
        return;
      }
      resultsEl.innerHTML = seekers.map(function (s) {
        var skills = esc(s.skills || '').slice(0, 80);
        var pills  = '';
        if (s.preferred_location) pills += '<span class="pill">' + esc(s.preferred_location) + '</span> ';
        if (s.years_experience)   pills += '<span class="pill">' + esc(s.years_experience) + ' yrs exp</span> ';
        if (s.expected_salary)    pills += '<span class="pill">₦' + Number(s.expected_salary).toLocaleString() + '</span>';
        return '<div class="card">' +
          '<div class="row" style="gap:14px;justify-content:space-between">' +
            '<div class="row" style="gap:12px">' +
              '<div class="av xl">' + esc(initials(s.name)) + '</div>' +
              '<div>' +
                '<div style="font-weight:500;font-size:15px">' + esc(s.name) + '</div>' +
                '<div class="muted" style="font-size:12.5px">' + esc(s.headline || '') + '</div>' +
                '<div class="row" style="gap:6px;margin-top:6px;flex-wrap:wrap">' + pills + '</div>' +
                '<div style="margin-top:6px;font-size:12px;color:var(--muted)">' + skills + '</div>' +
              '</div>' +
            '</div>' +
            '<div class="col" style="gap:6px;align-items:flex-end">' +
              '<a href="' + BASE + '/recruiter/seeker-view/' + esc(s.user_id) + '" class="btn ghost sm">View profile</a>' +
              '<button class="btn sm js-outreach" data-seeker-id="' + esc(s.user_id) + '" data-seeker-name="' + esc(s.name) + '">Contact</button>' +
            '</div>' +
          '</div>' +
        '</div>';
      }).join('');
    }

    function initials(name) {
      return (name || '').split(' ').filter(Boolean).slice(0, 2).map(function (w) { return w[0].toUpperCase(); }).join('');
    }

    form.addEventListener('submit', function (e) { e.preventDefault(); doSearch(); });

    ['f-keyword','f-skills','f-location','f-salary'].forEach(function (id) {
      var el = document.getElementById(id);
      if (!el) return;
      el.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(doSearch, 500);
      });
    });

    var expSel = document.getElementById('f-experience');
    if (expSel) expSel.addEventListener('change', doSearch);
  }

  /* ── Outreach modal ── */
  var modal     = document.getElementById('outreach-modal');
  var modalId   = document.getElementById('modal-seeker-id');
  var modalLbl  = document.getElementById('modal-seeker-label');
  var closeBtn  = document.getElementById('close-modal');

  if (modal) {
    document.addEventListener('click', function (e) {
      var btn = e.target.closest('.js-outreach');
      if (!btn) return;
      if (modalId)  modalId.value = btn.dataset.seekerId || '';
      if (modalLbl) modalLbl.textContent = 'To: ' + (btn.dataset.seekerName || '');
      modal.style.display = 'flex';
    });

    if (closeBtn) closeBtn.addEventListener('click', function () { modal.style.display = 'none'; });
    modal.addEventListener('click', function (e) { if (e.target === modal) modal.style.display = 'none'; });
  }

})();
