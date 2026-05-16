<?php
$jobs      = isset($jobs)    ? $jobs    : [];
$keyword   = isset($keyword) ? $keyword : '';
$status    = isset($status)  ? $status  : '';
$activeNav = 'Jobs';
$topCrumb  = 'ADMIN · JOBS';
$pageTitle = 'All jobs';
$jsFile    = 'admin.js';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<!-- Filter bar -->
<form method="GET" action="<?= base_url('admin/jobs') ?>" class="row" style="gap:8px;margin-bottom:14px">
  <input class="input" type="text" name="keyword" value="<?= htmlspecialchars($keyword ?? '') ?>" placeholder="Search title or company…" style="max-width:240px">
  <select class="select" name="status" style="width:140px">
    <option value="">All statuses</option>
    <?php foreach (['active','draft','closed'] as $s): ?>
      <option value="<?= $s ?>" <?= ($status ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn" type="submit"><?= ico('search') ?> Filter</button>
  <span class="mono muted" style="margin-left:auto;font-size:12px"><?= count($jobs) ?> jobs</span>
</form>

<div class="card flush">
  <table class="tbl">
    <thead>
      <tr><th>Role</th><th>Company</th><th>Category</th><th>Apps</th><th>Deadline</th><th>Status</th><th>Featured</th></tr>
    </thead>
    <tbody>
      <?php if (empty($jobs)): ?>
        <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--muted)">No jobs found.</td></tr>
      <?php else: ?>
        <?php foreach ($jobs as $j): ?>
          <tr>
            <td>
              <div style="font-weight:500"><?= htmlspecialchars($j['title']) ?></div>
              <div class="muted" style="font-size:11px"><?= htmlspecialchars(ucwords($j['job_type'] ?? '')) ?></div>
            </td>
            <td><?= htmlspecialchars($j['company_name'] ?? '—') ?></td>
            <td><?= htmlspecialchars($j['category_name'] ?? '—') ?></td>
            <td class="num"><?= $j['app_count'] ?></td>
            <td class="num muted"><?= $j['deadline'] ? date('M j', strtotime($j['deadline'])) : '—' ?></td>
            <td><?= pill(ucfirst($j['status']), statusKind($j['status'])) ?></td>
            <td>
              <button class="btn sm js-toggle-featured <?= $j['is_featured'] ? 'accent' : 'ghost' ?>"
                data-job-id="<?= $j['id'] ?>"
                id="feat-btn-<?= $j['id'] ?>">
                <?= $j['is_featured'] ? '★ Featured' : '☆ Feature' ?>
              </button>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<div class="mono muted" style="margin-top:10px;font-size:11px;text-transform:uppercase;letter-spacing:.08em">↻ Featured toggle — AJAX, no reload</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
