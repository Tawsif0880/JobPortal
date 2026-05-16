<?php
$activeNav = 'Jobs';
$topCrumb  = 'RECRUITER · JOBS';
$pageTitle = 'Posted jobs';
$topRight  = '<a href="' . base_url('recruiter/job-form') . '" class="btn accent">' . ico('plus') . 'New job</a>';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<div class="card flush">
  <table class="tbl">
    <thead>
      <tr><th>Role</th><th>Category</th><th>Applicants</th><th>Deadline</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
      <?php if (empty($jobs)): ?>
        <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--muted)">
          No jobs yet — <a href="<?= base_url('recruiter/job-form') ?>" style="color:var(--accent-ink)">post your first job →</a>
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
            <td class="num muted"><?= $j['deadline'] ? date('M j', strtotime($j['deadline'])) : '—' ?></td>
            <td><?= pill(ucfirst($j['status']), statusKind($j['status'])) ?></td>
            <td>
              <a href="<?= base_url('recruiter/job-form/' . $j['id']) ?>" class="btn ghost sm"><?= ico('more') ?></a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
