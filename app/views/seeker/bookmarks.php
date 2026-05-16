<?php
$activeNav = 'Saved';
$topCrumb  = 'SEEKER';
$pageTitle = 'Saved jobs';
require BASE_PATH . '/app/views/layouts/header.php';
$savedIds = array_column($saved, 'job_id');
?>

<div class="row" style="margin-bottom:14px">
  <span class="chip on">All (<?= count($saved) ?>)</span>
  <span class="mono muted" style="margin-left:auto;font-size:12px"><?= count($saved) ?> saved</span>
</div>

<?php if (empty($saved)): ?>
  <div class="card" style="text-align:center;padding:48px;color:var(--muted)">
    No saved jobs yet. <a href="<?= base_url('seeker/jobs') ?>" style="color:var(--accent-ink)">Browse jobs →</a>
  </div>
<?php else: ?>
  <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px">
    <?php foreach ($saved as $s):
      $j = $s; // same columns from the JOIN
    ?>
      <div class="card" style="padding:16px">
        <div class="row" style="align-items:flex-start;gap:12px">
          <div class="av lg sq" style="background:var(--surface-2)"><?= htmlspecialchars(mb_substr($j['company_name'] ?? '?', 0, 1)) ?></div>
          <div style="flex:1;min-width:0">
            <a href="<?= base_url('seeker/job-detail/' . $j['job_id']) ?>" style="font-size:14.5px;font-weight:500;color:var(--ink);text-decoration:none"><?= htmlspecialchars($j['title']) ?></a>
            <div class="muted" style="font-size:12.5px"><?= htmlspecialchars($j['company_name'] ?? '') ?></div>
          </div>
          <form method="POST" action="<?= base_url('seeker/save-job') ?>" style="margin:0">
            <input type="hidden" name="job_id" value="<?= $j['job_id'] ?>">
            <button type="submit" class="btn icon ghost sm" style="color:var(--accent)" title="Unsave"><?= ico('bookmark') ?></button>
          </form>
        </div>
        <div class="row" style="gap:6px;margin-top:12px;flex-wrap:wrap">
          <?php if ($j['job_type']): ?><span class="pill"><?= htmlspecialchars(ucwords($j['job_type'])) ?></span><?php endif; ?>
          <?php if ($j['category_name']): ?><span class="pill"><?= htmlspecialchars($j['category_name']) ?></span><?php endif; ?>
          <span class="pill <?= $j['status'] !== 'active' ? 'bad' : '' ?>"><?= htmlspecialchars(ucfirst($j['status'])) ?></span>
        </div>
        <div class="row" style="margin-top:12px;justify-content:space-between;font-size:12.5px">
          <span class="mono">
            <?php if ($j['salary_min'] || $j['salary_max']): ?>
              ₦<?= number_format((float)$j['salary_min'] / 1e6, 1) ?>M – ₦<?= number_format((float)$j['salary_max'] / 1e6, 1) ?>M
            <?php else: ?>
              <span class="muted">Salary TBD</span>
            <?php endif; ?>
          </span>
          <span class="muted">Saved <?= date('M j', strtotime($j['saved_at'])) ?></span>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
