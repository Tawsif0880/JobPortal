<?php
$activeNav = 'Browse Jobs';
$topCrumb  = 'SEEKER / JOBS';
$pageTitle = 'Browse jobs';
$jsFile    = 'seeker.js';
$topRight  = '<a href="' . base_url('seeker/alerts') . '" class="btn accent">' . ico('bolt') . 'Create alert</a>';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<div style="display:grid;grid-template-columns:240px 1fr;gap:18px;height:calc(100vh - 56px - 56px - 2px)">

  <!-- Filter sidebar -->
  <aside class="card" style="padding:16px;align-self:flex-start">
    <div class="section-h">Filters</div>
    <form id="filter-form" method="GET" action="<?= base_url('seeker/jobs') ?>" class="col" style="gap:12px">

      <div class="field">
        <label>Keyword</label>
        <div class="input-wrap">
          <?= ico('search') ?>
          <input class="input with-ico" type="text" name="keyword" id="f-keyword" value="<?= htmlspecialchars($filters['keyword']) ?>" placeholder="Role, skill, company…">
        </div>
      </div>

      <div class="divider" style="margin:2px 0"></div>

      <div class="field">
        <label>Category</label>
        <select class="select" name="category" id="f-category">
          <option value="">All categories</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= $filters['category'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="field">
        <label>Location</label>
        <input class="input" type="text" name="location" id="f-location" value="<?= htmlspecialchars($filters['location']) ?>" placeholder="City, remote…">
      </div>

      <div class="field">
        <label>Job type</label>
        <div class="chip-list" id="f-type-chips">
          <?php foreach (['full-time','part-time','remote','contract'] as $t): ?>
            <label class="chip <?= $filters['job_type'] === $t ? 'on' : '' ?>">
              <input type="radio" name="job_type" value="<?= $t ?>" <?= $filters['job_type'] === $t ? 'checked' : '' ?> style="display:none">
              <?= ucwords($t) ?>
            </label>
          <?php endforeach; ?>
          <label class="chip <?= !$filters['job_type'] ? 'on' : '' ?>">
            <input type="radio" name="job_type" value="" <?= !$filters['job_type'] ? 'checked' : '' ?> style="display:none">Any
          </label>
        </div>
      </div>

      <div class="field">
        <label>Experience</label>
        <div class="chip-list" id="f-exp-chips">
          <?php foreach (['entry','mid','senior'] as $e): ?>
            <label class="chip <?= $filters['experience'] === $e ? 'on' : '' ?>">
              <input type="radio" name="experience" value="<?= $e ?>" <?= $filters['experience'] === $e ? 'checked' : '' ?> style="display:none">
              <?= ucwords($e) ?>
            </label>
          <?php endforeach; ?>
          <label class="chip <?= !$filters['experience'] ? 'on' : '' ?>">
            <input type="radio" name="experience" value="" <?= !$filters['experience'] ? 'checked' : '' ?> style="display:none">Any
          </label>
        </div>
      </div>

      <div class="field">
        <label>Salary min</label>
        <input class="input" type="number" name="salary_min" id="f-salary-min" value="<?= htmlspecialchars($filters['salary_min']) ?>" placeholder="e.g. 5000000">
      </div>

      <div class="row" style="margin-top:6px;gap:6px">
        <button type="submit" class="btn primary grow" style="justify-content:center">Apply</button>
        <a href="<?= base_url('seeker/jobs') ?>" class="btn ghost sm">Reset</a>
      </div>

      <div class="mono muted" style="font-size:10.5px;text-align:center;text-transform:uppercase;letter-spacing:.08em">↻ AJAX · no page reload</div>
    </form>
  </aside>

  <!-- Results -->
  <div style="overflow-y:auto">
    <div class="row" style="margin-bottom:12px;font-size:13px">
      <span id="results-count"><b class="tab-num"><?= count($jobs) ?></b> jobs</span>
      <div class="row" style="margin-left:auto;gap:6px"></div>
    </div>

    <div id="jobs-results" style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
      <?php foreach ($jobs as $j): ?>
        <?php include BASE_PATH . '/app/views/seeker/_job_card.php'; ?>
      <?php endforeach; ?>
      <?php if (empty($jobs)): ?>
        <div style="grid-column:1/-1;text-align:center;padding:48px;color:var(--muted)">
          No jobs match your filters. <a href="<?= base_url('seeker/jobs') ?>" style="color:var(--accent-ink)">Clear filters</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
