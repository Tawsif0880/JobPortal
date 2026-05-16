<?php
$funnel     = isset($funnel)     ? $funnel     : [];
$perJob     = isset($perJob)     ? $perJob     : [];
$byCat      = isset($byCat)      ? $byCat      : [];
$totalApps  = isset($totalApps)  ? $totalApps  : 0;
$activeJobs = isset($activeJobs) ? $activeJobs : 0;
$activeNav  = 'Analytics';
$topCrumb   = 'EMPLOYER · ANALYTICS';
$pageTitle  = 'Analytics';
require BASE_PATH . '/app/views/layouts/header.php';

$funnelData = [];
foreach ($funnel ?? [] as $f) {
    $funnelData[$f['status']] = (int)$f['cnt'];
}
$totalFunnel = array_sum($funnelData) ?: 1;
$funnelSteps = [
    ['label' => 'Submitted',   'key' => 'submitted'],
    ['label' => 'Reviewed',    'key' => 'reviewed'],
    ['label' => 'Shortlisted', 'key' => 'shortlisted'],
    ['label' => 'Interview',   'key' => 'interview'],
    ['label' => 'Rejected',    'key' => 'rejected'],
];
?>

<!-- Top stats -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px">
  <div class="stat"><div class="k">Total applications</div><div class="v"><?= $totalApps ?></div><div class="d">all time</div></div>
  <div class="stat"><div class="k">Shortlisted</div><div class="v"><?= $funnelData['shortlisted'] ?? 0 ?></div><div class="d up">ready to interview</div></div>
  <div class="stat"><div class="k">Interview stage</div><div class="v"><?= $funnelData['interview'] ?? 0 ?></div><div class="d">in progress</div></div>
  <div class="stat"><div class="k">Active jobs</div><div class="v"><?= $activeJobs ?></div><div class="d">open right now</div></div>
</div>

<div style="display:grid;grid-template-columns:1.2fr 1fr;gap:16px">

  <!-- Application funnel -->
  <div class="card">
    <div class="section-h">Application funnel</div>
    <div class="funnel" style="margin-top:10px">
      <?php foreach ($funnelSteps as $step):
        $n   = $funnelData[$step['key']] ?? 0;
        $pct = round(($n / $totalFunnel) * 100);
      ?>
        <div class="step">
          <div class="lbl"><?= $step['label'] ?></div>
          <div class="bar" style="width:<?= max($pct, 4) ?>%;min-width:4px"></div>
          <div class="n"><?= $n ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Per-job breakdown -->
  <div class="card flush">
    <div class="card-h"><h3>Per-job breakdown</h3></div>
    <table class="tbl">
      <thead><tr><th>Role</th><th class="num">Apps</th><th class="num">Shortlisted</th><th>Status</th></tr></thead>
      <tbody>
        <?php if (empty($perJob)): ?>
          <tr><td colspan="4" style="text-align:center;padding:24px;color:var(--muted)">No jobs yet.</td></tr>
        <?php else: ?>
          <?php foreach ($perJob as $j): ?>
            <tr>
              <td>
                <div style="font-weight:500;font-size:13px"><?= htmlspecialchars($j['title']) ?></div>
                <div class="muted" style="font-size:11px"><?= htmlspecialchars(ucwords($j['job_type'] ?? '')) ?></div>
              </td>
              <td class="num"><?= $j['app_count'] ?></td>
              <td class="num"><?= $j['shortlisted_count'] ?></td>
              <td><?= pill(ucfirst($j['status']), statusKind($j['status'])) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Category breakdown -->
<?php if (!empty($byCat)): ?>
<div class="card" style="margin-top:16px">
  <div class="section-h">Applications by category</div>
  <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:10px">
    <?php foreach ($byCat as $cat): ?>
      <div style="flex:1;min-width:140px;border:1px solid var(--border);border-radius:8px;padding:12px">
        <div class="muted" style="font-size:11.5px"><?= htmlspecialchars($cat['name']) ?></div>
        <div style="font-size:22px;font-weight:600;margin:4px 0"><?= $cat['cnt'] ?></div>
        <div class="muted" style="font-size:11px">applications</div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
