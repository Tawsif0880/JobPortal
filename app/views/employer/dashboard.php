<?php
$activeNav = 'Dashboard';
$topCrumb  = 'EMPLOYER';
$pageTitle = 'Dashboard';
$topRight  = '<a href="' . base_url('employer/job-form') . '" class="btn accent">' . ico('plus') . 'Post a job</a>';
require BASE_PATH . '/app/views/layouts/header.php';

$activeCount      = count(array_filter($jobs ?? [], fn($j) => $j['status'] === 'active'));
$totalAppsCount   = $totalApps ?? 0;
$shortlistedCount = $shortlisted ?? 0;

$funnelData = [];
foreach ($appFunnel ?? [] as $f) {
    $funnelData[$f['status']] = (int)$f['cnt'];
}
$totalFunnel = array_sum($funnelData) ?: 1;
$funnelSteps = [
    ['label' => 'Applied',     'key' => 'submitted'],
    ['label' => 'Reviewed',    'key' => 'reviewed'],
    ['label' => 'Shortlisted', 'key' => 'shortlisted'],
    ['label' => 'Interview',   'key' => 'interview'],
];
?>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px">
  <div class="stat"><div class="k">Active jobs</div><div class="v"><?= $activeCount ?></div><div class="d">across all roles</div></div>
  <div class="stat"><div class="k">New applicants</div><div class="v"><?= $totalAppsCount ?></div><div class="d up">this period</div></div>
  <div class="stat"><div class="k">Shortlisted</div><div class="v"><?= $shortlistedCount ?></div><div class="d">across all roles</div></div>
  <div class="stat"><div class="k">Jobs posted</div><div class="v"><?= count($jobs ?? []) ?></div><div class="d">total</div></div>
</div>

<div style="display:grid;grid-template-columns:1.5fr 1fr;gap:16px">
  <div class="card flush">
    <div class="card-h">
      <h3>Open jobs</h3><span class="sub">Sorted by deadline</span>
      <a href="<?= base_url('employer/jobs') ?>" class="btn ghost sm" style="margin-left:auto">Manage all</a>
    </div>
    <table class="tbl">
      <thead><tr><th>Role</th><th>Apps</th><th>Shortlisted</th><th>Deadline</th><th>Status</th></tr></thead>
      <tbody>
        <?php if (empty($jobs)): ?>
          <tr><td colspan="5" style="text-align:center;padding:32px;color:var(--muted)">
            No jobs yet — <a href="<?= base_url('employer/job-form') ?>" style="color:var(--accent-ink)">post your first job →</a>
          </td></tr>
        <?php else: ?>
          <?php foreach (array_slice($jobs, 0, 8) as $j): ?>
            <tr>
              <td style="font-weight:500">
                <a href="<?= base_url('employer/job-form/' . $j['id']) ?>" style="color:var(--ink);text-decoration:none"><?= htmlspecialchars($j['title']) ?></a>
                <div class="muted" style="font-size:11.5px"><?= htmlspecialchars(ucwords($j['job_type'] ?? '')) ?></div>
              </td>
              <td class="num"><?= $j['app_count'] ?></td>
              <td class="num"><?= $j['shortlisted_count'] ?></td>
              <td class="num muted"><?= $j['deadline'] ? date('M j', strtotime($j['deadline'])) : '—' ?></td>
              <td><?= pill(ucfirst($j['status']), statusKind($j['status'])) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="col" style="gap:16px">
    <div class="card">
      <div class="section-h">Application funnel</div>
      <div class="funnel">
        <?php foreach ($funnelSteps as $step):
          $n   = $funnelData[$step['key']] ?? 0;
          $pct = $totalFunnel > 0 ? round(($n / $totalFunnel) * 100) : 0;
        ?>
          <div class="step">
            <div class="lbl"><?= $step['label'] ?></div>
            <div class="bar" style="width:<?= max($pct, 4) ?>%;min-width:4px"></div>
            <div class="n"><?= $n ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="card">
      <div class="section-h">Quick actions</div>
      <div class="col" style="gap:8px">
        <a href="<?= base_url('employer/job-form') ?>"  class="btn" style="justify-content:center"><?= ico('plus') ?> New job posting</a>
        <a href="<?= base_url('employer/applicants') ?>" class="btn" style="justify-content:center"><?= ico('users') ?> Review applicants</a>
        <a href="<?= base_url('employer/shortlisted') ?>" class="btn" style="justify-content:center"><?= ico('star') ?> View shortlisted</a>
      </div>
    </div>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
