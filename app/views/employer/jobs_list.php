<?php
$activeNav = 'Jobs';
$topCrumb  = 'EMPLOYER';
$pageTitle = 'Jobs';
$jsFile    = 'employer.js';
$topRight  = '<a href="' . base_url('employer/job-form') . '" class="btn accent">' . ico('plus') . 'New job</a>';
require BASE_PATH . '/app/views/layouts/header.php';

$activeCount = count(array_filter($jobs ?? [], fn($j) => $j['status'] === 'active'));
$draftCount  = count(array_filter($jobs ?? [], fn($j) => $j['status'] === 'draft'));
$closedCount = count(array_filter($jobs ?? [], fn($j) => $j['status'] === 'closed'));
?>

<div class="row" style="margin-bottom:12px;gap:8px">
  <span class="chip on">All (<?= count($jobs ?? []) ?>)</span>
  <span class="chip">Active (<?= $activeCount ?>)</span>
  <span class="chip">Draft (<?= $draftCount ?>)</span>
  <span class="chip">Closed (<?= $closedCount ?>)</span>
</div>

<div class="card flush">
  <table class="tbl">
    <thead>
      <tr><th>Role</th><th>Category</th><th>Applicants</th><th>Shortlisted</th><th>Deadline</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
      <?php if (empty($jobs)): ?>
        <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--muted)">
          No jobs yet — <a href="<?= base_url('employer/job-form') ?>" style="color:var(--accent-ink)">post your first job →</a>
        </td></tr>
      <?php else: ?>
        <?php foreach ($jobs as $j): ?>
          <tr>
            <td>
              <div style="font-weight:500"><?= htmlspecialchars($j['title']) ?></div>
              <div class="muted" style="font-size:11.5px"><?= htmlspecialchars(ucwords($j['job_type'] ?? '')) ?> &middot; <?= htmlspecialchars($j['location'] ?? '') ?></div>
            </td>
            <td><?= htmlspecialchars($j['category_name'] ?? '—') ?></td>
            <td class="num"><?= $j['app_count'] ?></td>
            <td class="num"><?= $j['shortlisted_count'] ?></td>
            <td class="num muted"><?= $j['deadline'] ? date('M j', strtotime($j['deadline'])) : '—' ?></td>
            <td><span class="pill <?= statusKind($j['status']) ?>" id="status-<?= $j['id'] ?>"><?= htmlspecialchars(ucfirst($j['status'])) ?></span></td>
            <td>
              <div class="row" style="gap:4px">
                <button class="btn sm js-toggle-job"
                  data-job-id="<?= $j['id'] ?>"
                  data-status="<?= htmlspecialchars($j['status']) ?>"
                  id="toggle-btn-<?= $j['id'] ?>">
                  <?= $j['status'] === 'active' ? 'Close' : 'Reopen' ?>
                </button>
                <a href="<?= base_url('employer/job-form/' . $j['id']) ?>" class="btn icon ghost sm"><?= ico('more') ?></a>
                <form method="POST" action="<?= base_url('employer/delete-job') ?>" style="display:inline" onsubmit="return confirm('Delete this job?')">
                  <input type="hidden" name="job_id" value="<?= $j['id'] ?>">
                  <button class="btn icon ghost sm"><?= ico('x') ?></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<div class="mono muted" style="margin-top:10px;font-size:11px;text-transform:uppercase;letter-spacing:.08em">↻ Toggle status — AJAX, no reload</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
