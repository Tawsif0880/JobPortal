<?php
$activeNav = 'Candidate Search';
$topCrumb  = 'RECRUITER · CANDIDATES';
$pageTitle = 'Candidate search';
$jsFile    = 'recruiter.js';
$seekers = isset($seekers) ? $seekers : [];
$filters = isset($filters) ? $filters : [];
require BASE_PATH . '/app/views/layouts/header.php';
?>

<div style="display:grid;grid-template-columns:260px 1fr;gap:18px;align-items:flex-start">

  <!-- Filter form -->
  <form id="search-form" method="GET" action="<?= base_url('recruiter/search-seekers') ?>" class="col" style="gap:12px">
    <div class="card">
      <div class="section-h" style="margin-bottom:12px">Filters</div>
      <div class="field" style="margin-bottom:10px">
        <label>Keyword</label>
        <input class="input" type="text" name="keyword" id="f-keyword" value="<?= htmlspecialchars($filters['keyword'] ?? '') ?>" placeholder="Name, headline…">
      </div>
      <div class="field" style="margin-bottom:10px">
        <label>Skills</label>
        <input class="input" type="text" name="skills" id="f-skills" value="<?= htmlspecialchars($filters['skills'] ?? '') ?>" placeholder="e.g. PHP, React">
      </div>
      <div class="field" style="margin-bottom:10px">
        <label>Location</label>
        <input class="input" type="text" name="location" id="f-location" value="<?= htmlspecialchars($filters['location'] ?? '') ?>" placeholder="Lagos">
      </div>
      <div class="field" style="margin-bottom:10px">
        <label>Experience level</label>
        <select class="select" name="experience" id="f-experience">
          <option value="">Any</option>
          <?php foreach (['entry','mid','senior'] as $e): ?>
            <option value="<?= $e ?>" <?= ($filters['experience'] ?? '') === $e ? 'selected' : '' ?>><?= ucwords($e) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field" style="margin-bottom:10px">
        <label>Min expected salary (₦)</label>
        <input class="input" type="number" name="salary_min" id="f-salary" value="<?= htmlspecialchars($filters['salary_min'] ?? '') ?>" placeholder="e.g. 5000000">
      </div>
      <button class="btn accent" type="submit" style="width:100%"><?= ico('search') ?> Search</button>
    </div>
  </form>

  <!-- Results -->
  <div>
    <div class="row" style="margin-bottom:12px">
      <span class="mono muted" style="font-size:12px" id="result-count"><?= count($seekers) ?> candidates</span>
    </div>
    <div id="candidate-results" class="col" style="gap:12px">
      <?php if (empty($seekers)): ?>
        <div class="card" style="text-align:center;padding:40px;color:var(--muted)">
          <?= ico('search') ?>
          <div style="margin-top:8px">Use the filters to find candidates.</div>
        </div>
      <?php else: ?>
        <?php foreach ($seekers as $s): ?>
          <div class="card">
            <div class="row" style="gap:14px;justify-content:space-between">
              <div class="row" style="gap:12px">
                <div class="av xl"><?= htmlspecialchars(initials($s['name'])) ?></div>
                <div>
                  <div style="font-weight:500;font-size:15px"><?= htmlspecialchars($s['name']) ?></div>
                  <div class="muted" style="font-size:12.5px"><?= htmlspecialchars($s['headline'] ?? '') ?></div>
                  <div class="row" style="gap:6px;margin-top:6px;flex-wrap:wrap">
                    <?php if ($s['preferred_location']): ?>
                      <span class="pill"><?= htmlspecialchars($s['preferred_location']) ?></span>
                    <?php endif; ?>
                    <?php if ($s['years_experience']): ?>
                      <span class="pill"><?= $s['years_experience'] ?> yrs exp</span>
                    <?php endif; ?>
                    <?php if ($s['expected_salary']): ?>
                      <span class="pill">₦<?= number_format((float)$s['expected_salary']) ?></span>
                    <?php endif; ?>
                  </div>
                  <div style="margin-top:6px;font-size:12px;color:var(--muted);max-width:480px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                    <?= htmlspecialchars(mb_substr($s['skills'] ?? '', 0, 80)) ?>
                  </div>
                </div>
              </div>
              <div class="col" style="gap:6px;align-items:flex-end">
                <a href="<?= base_url('recruiter/seeker-view/' . $s['user_id']) ?>" class="btn ghost sm">View profile</a>
                <button class="btn sm js-outreach"
                  data-seeker-id="<?= $s['user_id'] ?>"
                  data-seeker-name="<?= htmlspecialchars($s['name']) ?>">Contact</button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Outreach modal (hidden by default) -->
<div id="outreach-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:9999;align-items:center;justify-content:center">
  <div class="card" style="width:440px;max-width:92vw">
    <div class="section-h" style="margin-bottom:12px">Send outreach</div>
    <form method="POST" action="<?= base_url('recruiter/send-outreach') ?>" class="col" style="gap:10px">
      <input type="hidden" name="seeker_id" id="modal-seeker-id">
      <div id="modal-seeker-label" class="muted" style="font-size:13px"></div>
      <textarea class="textarea" name="message" rows="4" placeholder="Introduce yourself and the opportunity…" required></textarea>
      <div class="row" style="gap:8px;justify-content:flex-end">
        <button type="button" class="btn ghost" id="close-modal">Cancel</button>
        <button type="submit" class="btn accent"><?= ico('send') ?> Send</button>
      </div>
    </form>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
