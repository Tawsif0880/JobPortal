<?php
$activeNav = 'Applications';
$topCrumb  = 'SEEKER';
$pageTitle = 'My applications';
require BASE_PATH . '/app/views/layouts/header.php';

$stageMap = ['submitted' => 1, 'reviewed' => 2, 'shortlisted' => 3, 'interview' => 4, 'rejected' => 0, 'withdrawn' => 0];
?>

<div class="row" style="margin-bottom:14px">
  <span class="mono muted" style="margin-left:auto;font-size:12px"><?= count($apps) ?> applications</span>
</div>

<div class="card flush">
  <table class="tbl">
    <thead>
      <tr><th>Role</th><th>Company</th><th>Type</th><th>Stage</th><th>Status</th><th>Applied</th><th></th></tr>
    </thead>
    <tbody>
      <?php if (empty($apps)): ?>
        <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--muted)">
          No applications yet — <a href="<?= base_url('seeker/jobs') ?>" style="color:var(--accent-ink)">browse jobs</a>
        </td></tr>
      <?php else: ?>
        <?php foreach ($apps as $a):
          $stage = $stageMap[$a['status']] ?? 0;
        ?>
          <tr>
            <td style="font-weight:500"><?= htmlspecialchars($a['job_title']) ?></td>
            <td><?= htmlspecialchars($a['company_name'] ?? '') ?></td>
            <td><?= htmlspecialchars($a['job_type'] ? ucwords($a['job_type']) : '—') ?></td>
            <td>
              <div class="dot-row">
                <?php for ($n = 1; $n <= 5; $n++): ?>
                  <i style="width:8px;height:8px;border-radius:99px;display:inline-block;background:<?= $stage >= $n ? 'var(--accent)' : 'var(--border)' ?>;margin-right:2px"></i>
                <?php endfor; ?>
              </div>
            </td>
            <td><?= pill(ucfirst($a['status']), statusKind($a['status'])) ?></td>
            <td class="num muted"><?= date('M j', strtotime($a['applied_at'])) ?></td>
            <td>
              <?php if ($a['status'] === 'submitted'): ?>
                <form method="POST" action="<?= base_url('seeker/withdraw') ?>" style="display:inline" onsubmit="return confirm('Withdraw this application?')">
                  <input type="hidden" name="app_id" value="<?= $a['id'] ?>">
                  <button class="btn ghost sm">Withdraw</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
