<?php
$jobs     = isset($jobs)     ? $jobs     : [];
$outreach = isset($outreach) ? $outreach : [];
$clients  = isset($clients)  ? $clients  : [];
$activeNav = 'Analytics';
$topCrumb  = 'RECRUITER · ANALYTICS';
$pageTitle = 'Analytics';
require BASE_PATH . '/app/views/layouts/header.php';

$totalApps      = array_sum(array_column($jobs, 'app_count'));
$activeJobs     = count(array_filter($jobs, fn($j) => $j['status'] === 'active'));
$totalOutreach  = count($outreach);
$respondedCount = count(array_filter($outreach, fn($o) => $o['status'] === 'responded'));
$convRate       = $totalOutreach > 0 ? round(($respondedCount / $totalOutreach) * 100) : 0;
?>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px">
  <div class="stat"><div class="k">Active jobs</div><div class="v"><?= $activeJobs ?></div></div>
  <div class="stat"><div class="k">Applications</div><div class="v"><?= $totalApps ?></div><div class="d">across all jobs</div></div>
  <div class="stat"><div class="k">Outreach sent</div><div class="v"><?= $totalOutreach ?></div></div>
  <div class="stat"><div class="k">Response rate</div><div class="v"><?= $convRate ?>%</div><div class="d up">replied</div></div>
</div>

<div style="display:grid;grid-template-columns:1.2fr 1fr;gap:16px">
  <!-- Per-job breakdown -->
  <div class="card flush">
    <div class="card-h"><h3>Job performance</h3></div>
    <table class="tbl">
      <thead><tr><th>Role</th><th class="num">Apps</th><th>Deadline</th><th>Status</th></tr></thead>
      <tbody>
        <?php if (empty($jobs)): ?>
          <tr><td colspan="4" style="text-align:center;padding:24px;color:var(--muted)">No jobs posted.</td></tr>
        <?php else: ?>
          <?php foreach ($jobs as $j): ?>
            <tr>
              <td>
                <div style="font-weight:500;font-size:13px"><?= htmlspecialchars($j['title']) ?></div>
                <div class="muted" style="font-size:11px"><?= htmlspecialchars(ucwords($j['job_type'] ?? '')) ?></div>
              </td>
              <td class="num"><?= $j['app_count'] ?></td>
              <td class="num muted"><?= $j['deadline'] ? date('M j', strtotime($j['deadline'])) : '—' ?></td>
              <td><?= pill(ucfirst($j['status']), statusKind($j['status'])) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Outreach funnel -->
  <div class="card">
    <div class="section-h">Outreach funnel</div>
    <?php
    $bySt = [];
    foreach ($outreach as $o) $bySt[$o['status']] = ($bySt[$o['status']] ?? 0) + 1;
    $total = $totalOutreach ?: 1;
    $steps = [['label'=>'Sent','key'=>'sent'],['label'=>'Read','key'=>'read'],['label'=>'Responded','key'=>'responded']];
    ?>
    <div class="funnel" style="margin-top:10px">
      <?php foreach ($steps as $step):
        $n   = $bySt[$step['key']] ?? 0;
        $pct = round(($n / $total) * 100);
      ?>
        <div class="step">
          <div class="lbl"><?= $step['label'] ?></div>
          <div class="bar" style="width:<?= max($pct, 4) ?>%;min-width:4px"></div>
          <div class="n"><?= $n ?></div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Clients summary -->
    <div class="section-h" style="margin-top:18px;margin-bottom:10px">Clients</div>
    <?php if (empty($clients)): ?>
      <div class="muted" style="font-size:13px">No clients added yet.</div>
    <?php else: ?>
      <?php foreach ($clients as $cl): ?>
        <div class="row" style="justify-content:space-between;font-size:13px;margin-bottom:6px">
          <span><?= htmlspecialchars($cl['company_name_override']) ?></span>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
