<?php
$activeNav = 'Dashboard';
$topCrumb  = 'SEEKER';
$pageTitle = 'Dashboard';
$topRight  = '<a href="' . base_url('seeker/jobs') . '" class="btn accent">' . ico('plus') . 'Browse jobs</a>';
require BASE_PATH . '/app/views/layouts/header.php';

$totalApps    = array_sum($statusCounts ?? []);
$alertCount   = count($alerts ?? []);
?>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:18px">
  <div class="stat">
    <div class="k">Applications</div>
    <div class="v"><?= $totalApps ?></div>
    <div class="d"><?= (($statusCounts['shortlisted'] ?? 0) + ($statusCounts['interview'] ?? 0)) ?> active &middot; <?= $statusCounts['interview'] ?? 0 ?> interview</div>
  </div>
  <div class="stat">
    <div class="k">Saved jobs</div>
    <div class="v">—</div>
    <div class="d up">+3 this week</div>
  </div>
  <div class="stat">
    <div class="k">Profile strength</div>
    <div class="v"><?= $strength ?>%</div>
    <div class="d"><?= $strength >= 80 ? 'Looking strong' : 'Keep improving' ?></div>
  </div>
  <div class="stat">
    <div class="k">Active alerts</div>
    <div class="v"><?= $alertCount ?></div>
    <div class="d"><?= count($matchJobs ?? []) ?> new matches</div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1.4fr 1fr;gap:16px">
  <div class="card flush">
    <div class="card-h">
      <h3>Recent applications</h3>
      <span class="sub">Updated just now</span>
      <a href="<?= base_url('seeker/applications') ?>" class="btn ghost sm" style="margin-left:auto">View all</a>
    </div>
    <table class="tbl">
      <thead><tr><th>Role</th><th>Company</th><th>Applied</th><th>Status</th></tr></thead>
      <tbody>
        <?php if (empty($recentApps)): ?>
          <tr><td colspan="4" style="text-align:center;padding:28px;color:var(--muted)">
            No applications yet &mdash; <a href="<?= base_url('seeker/jobs') ?>" style="color:var(--accent-ink)">browse jobs</a>
          </td></tr>
        <?php else: ?>
          <?php foreach ($recentApps as $a): ?>
            <tr>
              <td style="font-weight:500"><?= htmlspecialchars($a['job_title']) ?></td>
              <td class="muted"><?= htmlspecialchars($a['company_name'] ?? '') ?></td>
              <td class="num muted"><?= date('M j', strtotime($a['applied_at'])) ?></td>
              <td><?= pill(ucfirst($a['status']), statusKind($a['status'])) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="col" style="gap:16px">
    <div class="card">
      <div class="row" style="justify-content:space-between;margin-bottom:10px">
        <h3 style="margin:0;font-size:14px;font-weight:500">Profile strength</h3>
        <span class="mono" style="font-size:12px"><?= $strength ?>%</span>
      </div>
      <div class="progress-bar"><div class="fill" style="width:<?= $strength ?>%"></div></div>
      <?php $p = $profile ?? []; ?>
      <ul style="margin:12px 0 0;padding:0;list-style:none;font-size:12.5px;color:var(--ink-2)">
        <?php
        $checks = [
          'Resume uploaded'  => !empty($p['resume_path']),
          'Skills added'     => !empty($p['skills']),
          'Add headline'     => !empty($p['headline']),
          'Add expected salary' => !empty($p['expected_salary']),
          'Add preferred location' => !empty($p['preferred_location']),
          'Add summary'      => !empty($p['summary']),
        ];
        foreach ($checks as $label => $done):
        ?>
          <li class="row" style="gap:8px;padding:4px 0;color:<?= $done ? 'var(--ink-2)' : 'var(--muted)' ?>">
            <?= $done ? '<span style="color:var(--ok)">' . ico('check') . '</span>' : '<span>○</span>' ?>
            <?= htmlspecialchars($label) ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="card">
      <div class="row" style="justify-content:space-between;margin-bottom:10px">
        <h3 style="margin:0;font-size:14px;font-weight:500">New matches from alerts</h3>
        <a href="<?= base_url('seeker/alerts') ?>" class="btn ghost sm">Manage</a>
      </div>
      <?php if (empty($matchJobs)): ?>
        <p class="muted" style="font-size:13px;margin:0">
          No alerts set yet. <a href="<?= base_url('seeker/alerts') ?>" style="color:var(--accent-ink)">Create one →</a>
        </p>
      <?php else: ?>
        <?php foreach ($matchJobs as $mj): ?>
          <div class="row" style="padding:10px 0;border-top:1px solid var(--border-2);gap:12px">
            <div class="av sq"><?= htmlspecialchars(mb_substr($mj['company_name'] ?? $mj['employer_name'] ?? '?', 0, 1)) ?></div>
            <div style="min-width:0;flex:1">
              <div style="font-size:13px;font-weight:500"><?= htmlspecialchars($mj['title']) ?></div>
              <div class="muted" style="font-size:12px"><?= htmlspecialchars($mj['company_name'] ?? '') ?> &middot; <?= htmlspecialchars($mj['location'] ?? '') ?></div>
            </div>
            <a href="<?= base_url('seeker/job-detail/' . $mj['id']) ?>" class="btn sm">View</a>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
