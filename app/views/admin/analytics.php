<?php
$stats     = isset($stats) ? $stats : [];
$byCat     = isset($byCat) ? $byCat : [];
$activeNav = 'Analytics';
$topCrumb  = 'ADMIN · ANALYTICS';
$pageTitle = 'Analytics';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px">
  <div class="stat"><div class="k">Total seekers</div><div class="v"><?= $stats['seekers'] ?></div></div>
  <div class="stat"><div class="k">Total employers</div><div class="v"><?= $stats['employers'] ?></div></div>
  <div class="stat"><div class="k">Total recruiters</div><div class="v"><?= $stats['recruiters'] ?></div></div>
  <div class="stat"><div class="k">Active jobs</div><div class="v"><?= $stats['jobs_active'] ?></div></div>
  <div class="stat"><div class="k">Applications (30d)</div><div class="v"><?= $stats['apps_30'] ?></div><div class="d up">recent</div></div>
  <div class="stat"><div class="k">New jobs (30d)</div><div class="v"><?= $stats['jobs_30'] ?></div><div class="d up">recent</div></div>
</div>

<div class="card" style="max-width:600px">
  <div class="section-h">Jobs by category</div>
  <div style="margin-top:12px;display:flex;flex-direction:column;gap:10px">
    <?php if (empty($byCat)): ?>
      <div class="muted" style="font-size:13px">No category data yet.</div>
    <?php else: ?>
      <?php
      $maxCat = max(array_column($byCat, 'cnt')) ?: 1;
      foreach ($byCat as $cat):
        $w = round(($cat['cnt'] / $maxCat) * 100);
      ?>
        <div>
          <div class="row" style="justify-content:space-between;font-size:13px;margin-bottom:4px">
            <span><?= htmlspecialchars($cat['name']) ?></span>
            <span class="mono muted"><?= $cat['cnt'] ?></span>
          </div>
          <div style="height:6px;background:var(--border);border-radius:3px;overflow:hidden">
            <div style="height:100%;width:<?= $w ?>%;background:var(--accent);border-radius:3px"></div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
