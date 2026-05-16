// seeker.js — AJAX job filter
(function () {
  var form    = document.getElementById('filter-form');
  var results = document.getElementById('jobs-results');
  var counter = document.getElementById('results-count');

  if (!form || !results) return;

  function getBase() {
    // Derive base from the form action URL
    var action = form.getAttribute('action');
    return action.replace(/\/jobs$/, '');
  }

  function renderJobs(jobs) {
    if (!jobs || jobs.length === 0) {
      results.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:48px;color:var(--muted)">No jobs match your filters.</div>';
      if (counter) counter.innerHTML = '<b class="tab-num">0</b> jobs';
      return;
    }
    if (counter) counter.innerHTML = '<b class="tab-num">' + jobs.length + '</b> jobs';
    results.innerHTML = jobs.map(function (j) {
      var coName  = j.company_name || j.employer_name || '';
      var coInit  = coName ? coName.charAt(0).toUpperCase() : '?';
      var salStr  = (parseFloat(j.salary_min) > 0 || parseFloat(j.salary_max) > 0)
        ? '৳' + Number(j.salary_min).toLocaleString() + ' &ndash; ৳' + Number(j.salary_max).toLocaleString()
        : '<span class="muted">Salary TBD</span>';
      var daysAgo = Math.floor((Date.now() - new Date(j.created_at).getTime()) / 86400000);
      var when    = daysAgo === 0 ? 'Today' : daysAgo + 'd ago';
      var featuredPill = j.is_featured ? '<span class="pill ok" style="gap:4px">★ Featured</span>' : '';
      return [
        '<div class="card" style="padding:16px">',
        '  <div class="row" style="align-items:flex-start;gap:12px">',
        '    <div class="av lg sq" style="background:var(--surface-2)">' + coInit + '</div>',
        '    <div style="flex:1;min-width:0">',
        '      <div class="row" style="gap:8px;margin-bottom:2px">',
        '        <a href="' + getBase() + '/job-detail/' + j.id + '" style="font-size:14.5px;font-weight:500;color:var(--ink);text-decoration:none">' + esc(j.title) + '</a>',
        '        ' + featuredPill,
        '      </div>',
        '      <div class="muted" style="font-size:12.5px">' + esc(coName) + ' &middot; ' + esc(j.location || '') + '</div>',
        '    </div>',
        '  </div>',
        '  <div class="row" style="gap:6px;margin-top:12px;flex-wrap:wrap">',
        (j.job_type        ? '<span class="pill">' + esc(cap(j.job_type)) + '</span>' : ''),
        (j.experience_level ? '<span class="pill">' + esc(cap(j.experience_level)) + '</span>' : ''),
        (j.category_name   ? '<span class="pill">' + esc(j.category_name) + '</span>' : ''),
        '  </div>',
        '  <div class="row" style="margin-top:14px;justify-content:space-between;font-size:12.5px">',
        '    <span class="mono">' + salStr + '</span>',
        '    <span class="muted">' + when + '</span>',
        '  </div>',
        '</div>',
      ].join('\n');
    }).join('\n');
  }

  function esc(s) {
    if (!s) return '';
    return String(s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function cap(s) {
    return s ? s.charAt(0).toUpperCase() + s.slice(1) : '';
  }

  function doFilter(e) {
    if (e) e.preventDefault();
    var data = new FormData(form);
    var params = new URLSearchParams();
    data.forEach(function (v, k) { if (v) params.append(k, v); });

    results.style.opacity = '0.5';
    var xhr = new XMLHttpRequest();
    xhr.open('GET', form.getAttribute('action') + '?' + params.toString());
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.onload = function () {
      results.style.opacity = '1';
      if (xhr.status === 200) {
        try {
          var d = JSON.parse(xhr.responseText);
          renderJobs(d.jobs);
        } catch (err) {
          results.style.opacity = '1';
        }
      }
    };
    xhr.onerror = function () { results.style.opacity = '1'; };
    xhr.send();
  }

  form.addEventListener('submit', doFilter);

  // Auto-filter on select/radio change (debounced for text inputs)
  var debounceTimer;
  form.addEventListener('change', function (e) {
    if (e.target.tagName === 'SELECT' || e.target.type === 'radio') {
      doFilter(null);
    }
  });
  form.addEventListener('input', function (e) {
    if (e.target.type === 'text' || e.target.type === 'number') {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(function () { doFilter(null); }, 600);
    }
  });

  // Chip-style radio: update visual state on change
  form.addEventListener('change', function (e) {
    if (e.target.type === 'radio') {
      var name = e.target.name;
      form.querySelectorAll('input[name="' + name + '"]').forEach(function (r) {
        var label = r.closest('label');
        if (label && label.classList.contains('chip')) {
          label.classList.toggle('on', r.checked);
        }
      });
    }
  });
}());
