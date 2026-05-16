<?php
$activeNav = 'Browse Jobs';
$topCrumb  = 'SEEKER / JOBS / DETAIL';
$pageTitle = $job['title'];
$topRight  = '
  <form method="POST" action="' . base_url('seeker/save-job') . '" style="display:inline">
    <input type="hidden" name="job_id" value="' . $job['id'] . '">
    <button type="submit" class="btn">' . ico('bookmark') . ($saved ? 'Unsave' : 'Save') . '</button>
  </form>';
if (!$applied) {
    $topRight .= '<button class="btn accent" onclick="document.getElementById(\'apply-form\').scrollIntoView({behavior:\'smooth\'})">' . ico('paper') . 'Apply now</button>';
}
require BASE_PATH . '/app/views/layouts/header.php';
?>

<?php if (!empty($errors)): ?>
  <div class="alert error" style="margin-bottom:16px">
    <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 320px;gap:18px;align-items:flex-start">

  <!-- Left: job info -->
  <div class="col" style="gap:16px">
    <div class="card">
      <div class="row" style="gap:16px">
        <div class="av xl sq" style="background:var(--surface-2)"><?= htmlspecialchars(mb_substr($job['company_name'] ?? $job['employer_name'] ?? '?', 0, 1)) ?></div>
        <div>
          <div class="row" style="gap:8px">
            <h2 style="margin:0;font-size:22px;font-weight:500;letter-spacing:-0.02em"><?= htmlspecialchars($job['title']) ?></h2>
            <?php if ($job['is_featured']): ?><span class="pill ok">★ Featured</span><?php endif; ?>
          </div>
          <div class="muted" style="margin-top:4px"><?= htmlspecialchars($job['company_name'] ?? '') ?> &middot; <?= htmlspecialchars($job['location'] ?? '') ?></div>
          <div class="row" style="gap:6px;margin-top:12px;flex-wrap:wrap">
            <?php if ($job['job_type']): ?><span class="pill"><?= htmlspecialchars(ucwords($job['job_type'])) ?></span><?php endif; ?>
            <?php if ($job['experience_level']): ?><span class="pill"><?= htmlspecialchars(ucwords($job['experience_level'])) ?></span><?php endif; ?>
            <?php if ($job['deadline']): ?><span class="pill">Deadline &middot; <?= date('M j', strtotime($job['deadline'])) ?></span><?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <?php if ($job['description']): ?>
        <div class="section-h">About the role</div>
        <p style="margin:0 0 14px;color:var(--ink-2)"><?= nl2br(htmlspecialchars($job['description'])) ?></p>
      <?php endif; ?>
      <?php if ($job['requirements']): ?>
        <div class="section-h">Requirements</div>
        <p style="margin:0 0 14px;color:var(--ink-2)"><?= nl2br(htmlspecialchars($job['requirements'])) ?></p>
      <?php endif; ?>
      <?php if ($job['benefits']): ?>
        <div class="section-h">Benefits</div>
        <p style="margin:0;color:var(--ink-2)"><?= nl2br(htmlspecialchars($job['benefits'])) ?></p>
      <?php endif; ?>
    </div>

    <!-- Apply form -->
    <?php if (!$applied): ?>
      <div class="card" id="apply-form">
        <div class="section-h" style="margin-bottom:14px">Apply for this role</div>
        <form method="POST" action="<?= base_url('seeker/apply') ?>" enctype="multipart/form-data" class="col" style="gap:14px">
          <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
          <div class="field">
            <label>Cover letter</label>
            <textarea class="textarea" name="cover_letter" rows="5" placeholder="Tell them why you're a great fit…"></textarea>
          </div>
          <div class="field">
            <label>Resume (PDF, max 5 MB)</label>
            <input class="input" type="file" name="resume" accept=".pdf,application/pdf" style="height:auto;padding:6px 10px">
          </div>
          <button type="submit" class="btn accent" style="height:38px;justify-content:center"><?= ico('send') ?> Submit application</button>
        </form>
      </div>
    <?php else: ?>
      <div class="alert info">You have already applied to this job.</div>
    <?php endif; ?>
  </div>

  <!-- Right: sidebar info -->
  <div class="col" style="gap:16px">
    <div class="card">
      <div class="section-h">Compensation</div>
      <div class="mono" style="font-size:22px">
        <?php if ((float)$job['salary_min'] > 0 || (float)$job['salary_max'] > 0): ?>
          ৳<?= number_format((float)$job['salary_min']) ?> – ৳<?= number_format((float)$job['salary_max']) ?>
        <?php else: ?>
          Not stated
        <?php endif; ?>
      </div>
      <div class="muted" style="font-size:12px">per year</div>
      <div class="divider"></div>
      <?php foreach ([
        'Posted'   => date('M j, Y', strtotime($job['created_at'])),
        'Deadline' => $job['deadline'] ? date('M j, Y', strtotime($job['deadline'])) : 'Open',
        'Category' => $job['category_name'] ?? '—',
      ] as $lbl => $val): ?>
        <div class="row" style="justify-content:space-between;font-size:12.5px;margin-bottom:6px">
          <span class="muted"><?= $lbl ?></span>
          <span class="mono"><?= htmlspecialchars($val) ?></span>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="card">
      <div class="section-h">About <?= htmlspecialchars($job['company_name'] ?? '') ?></div>
      <p style="margin:0;font-size:13px;color:var(--ink-2)">
        <?= htmlspecialchars($job['industry'] ?? 'View company profile for more details.') ?>
      </p>
    </div>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
