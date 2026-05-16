<?php
$activeNav = 'Jobs';
$topCrumb  = 'EMPLOYER · JOBS';
$pageTitle = isset($job) && $job ? 'Edit job' : 'New job posting';
$isEdit    = isset($job) && $job;
$topRight  = '
  <a href="' . base_url('employer/jobs') . '" class="btn ghost">Cancel</a>
  <button type="submit" form="job-form" name="action" value="draft" class="btn">Save as draft</button>
  <button type="submit" form="job-form" name="action" value="publish" class="btn accent">Publish</button>';
require BASE_PATH . '/app/views/layouts/header.php';
$d = $job ?? [];
?>

<?php if (!empty($errors)): ?>
  <div class="alert error" style="margin-bottom:16px">
    <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<form method="POST" action="<?= base_url('employer/save-job') ?>" id="job-form">
  <?php if ($isEdit): ?><input type="hidden" name="job_id" value="<?= $job['id'] ?>"><?php endif; ?>

  <div style="display:grid;grid-template-columns:1fr 320px;gap:18px;align-items:flex-start">
    <div class="col" style="gap:16px">
      <div class="card">
        <div class="section-h" style="margin-bottom:14px">Basics</div>
        <div class="field" style="margin-bottom:12px">
          <label>Job title *</label>
          <input class="input" type="text" name="title" value="<?= htmlspecialchars($d['title'] ?? '') ?>" placeholder="e.g. Senior Backend Engineer" required>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:12px">
          <div class="field">
            <label>Category *</label>
            <select class="select" name="category_id" required>
              <option value="">Select…</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($d['category_id'] ?? 0) == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label>Job type</label>
            <select class="select" name="job_type">
              <option value="">Any</option>
              <?php foreach (['full-time','part-time','remote','contract'] as $t): ?>
                <option value="<?= $t ?>" <?= ($d['job_type'] ?? '') === $t ? 'selected' : '' ?>><?= ucwords($t) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label>Experience level</label>
            <select class="select" name="experience_level">
              <option value="">Any</option>
              <?php foreach (['entry','mid','senior'] as $e): ?>
                <option value="<?= $e ?>" <?= ($d['experience_level'] ?? '') === $e ? 'selected' : '' ?>><?= ucwords($e) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px">
          <div class="field">
            <label>Location</label>
            <input class="input" type="text" name="location" value="<?= htmlspecialchars($d['location'] ?? '') ?>" placeholder="Lagos · Hybrid">
          </div>
          <div class="field">
            <label>Application deadline</label>
            <input class="input" type="date" name="deadline" value="<?= htmlspecialchars($d['deadline'] ?? '') ?>">
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <div class="field">
            <label>Salary min (₦/yr)</label>
            <input class="input" type="number" name="salary_min" value="<?= htmlspecialchars($d['salary_min'] ?? '') ?>" placeholder="e.g. 12000000">
          </div>
          <div class="field">
            <label>Salary max (₦/yr)</label>
            <input class="input" type="number" name="salary_max" value="<?= htmlspecialchars($d['salary_max'] ?? '') ?>" placeholder="e.g. 18000000">
          </div>
        </div>
      </div>

      <div class="card">
        <div class="section-h" style="margin-bottom:10px">Description</div>
        <textarea class="textarea" name="description" rows="6" placeholder="Describe the role and your company…"><?= htmlspecialchars($d['description'] ?? '') ?></textarea>
      </div>
      <div class="card">
        <div class="section-h" style="margin-bottom:10px">Requirements</div>
        <textarea class="textarea" name="requirements" rows="5" placeholder="List key requirements, one per line…"><?= htmlspecialchars($d['requirements'] ?? '') ?></textarea>
      </div>
      <div class="card">
        <div class="section-h" style="margin-bottom:10px">Benefits</div>
        <textarea class="textarea" name="benefits" rows="4" placeholder="Perks, salary details, equity…"><?= htmlspecialchars($d['benefits'] ?? '') ?></textarea>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="col" style="gap:16px">
      <div class="card">
        <div class="section-h" style="margin-bottom:12px">Preview snippet</div>
        <div class="muted" style="font-size:11px;margin-bottom:6px">How seekers will see it</div>
        <div style="border:1px solid var(--border);border-radius:8px;padding:10px;font-size:12.5px">
          <div style="font-weight:500"><?= htmlspecialchars($d['title'] ?? 'Job title') ?></div>
          <div class="muted"><?= htmlspecialchars($profile['company_name'] ?? '') ?> &middot; <?= htmlspecialchars($d['location'] ?? 'Location') ?></div>
          <?php if (($d['salary_min'] ?? 0) || ($d['salary_max'] ?? 0)): ?>
            <div class="mono" style="margin-top:4px">₦<?= number_format((float)($d['salary_min'] ?? 0) / 1e6, 1) ?>M – ₦<?= number_format((float)($d['salary_max'] ?? 0) / 1e6, 1) ?>M</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</form>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
