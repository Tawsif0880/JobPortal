<?php
$activeNav = 'Alerts';
$topCrumb  = 'SEEKER';
$pageTitle = 'Job alerts';
$topRight  = '<button class="btn accent" onclick="document.getElementById(\'new-alert\').scrollIntoView({behavior:\'smooth\'})">' . ico('plus') . 'New alert</button>';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<?php if ($success): ?>
  <div class="alert success" style="margin-bottom:16px"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
  <div class="alert error" style="margin-bottom:16px"><?= htmlspecialchars($errors[0]) ?></div>
<?php endif; ?>

<?php if (empty($alerts)): ?>
  <div class="card" style="text-align:center;padding:40px;color:var(--muted);margin-bottom:20px">
    No alerts yet. Create one below to get notified of new matching jobs.
  </div>
<?php else: ?>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:24px">
    <?php foreach ($alerts as $a): ?>
      <div class="card">
        <div class="row" style="justify-content:space-between;margin-bottom:8px">
          <div class="row" style="gap:8px">
            <span style="color:var(--accent)"><?= ico('bolt') ?></span>
            <span style="font-weight:500"><?= htmlspecialchars($a['keyword'] ?: ($a['category_name'] ?: 'Alert')) ?></span>
          </div>
          <div class="row" style="gap:4px">
            <form method="POST" action="<?= base_url('seeker/alerts') ?>" style="display:inline">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="alert_id" value="<?= $a['id'] ?>">
              <button class="btn icon ghost sm" title="Delete"><?= ico('x') ?></button>
            </form>
          </div>
        </div>
        <?php if ($a['keyword']): ?>
          <div class="mono muted" style="font-size:12px;margin-bottom:10px">"<?= htmlspecialchars($a['keyword']) ?>"</div>
        <?php endif; ?>
        <div class="row" style="gap:6px;flex-wrap:wrap;margin-bottom:12px">
          <?php if ($a['category_name']): ?><span class="pill"><?= htmlspecialchars($a['category_name']) ?></span><?php endif; ?>
          <?php if ($a['location']): ?><span class="pill"><?= htmlspecialchars($a['location']) ?></span><?php endif; ?>
          <?php if ($a['job_type']): ?><span class="pill"><?= htmlspecialchars(ucwords($a['job_type'])) ?></span><?php endif; ?>
        </div>
        <div class="row" style="justify-content:space-between;padding-top:10px;border-top:1px solid var(--border-2)">
          <span class="muted" style="font-size:12px">Matching jobs</span>
          <span class="mono" style="font-size:18px"><?= $a['match_count'] ?></span>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<!-- New alert form -->
<div class="card" id="new-alert" style="max-width:560px">
  <div class="section-h" style="margin-bottom:14px">Create new alert</div>
  <form method="POST" action="<?= base_url('seeker/alerts') ?>" class="col" style="gap:14px">
    <input type="hidden" name="action" value="create">
    <div class="field">
      <label>Keyword</label>
      <input class="input" type="text" name="keyword" placeholder="e.g. backend, php, data analyst">
    </div>
    <div class="field">
      <label>Category</label>
      <select class="select" name="category_id">
        <option value="">Any category</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label>Location</label>
      <input class="input" type="text" name="location" placeholder="City, Remote…">
    </div>
    <div class="field">
      <label>Job type</label>
      <select class="select" name="job_type">
        <option value="">Any type</option>
        <option value="full-time">Full-time</option>
        <option value="part-time">Part-time</option>
        <option value="remote">Remote</option>
        <option value="contract">Contract</option>
      </select>
    </div>
    <button type="submit" class="btn accent" style="align-self:flex-start"><?= ico('plus') ?> Create alert</button>
  </form>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
