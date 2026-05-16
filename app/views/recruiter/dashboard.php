<?php
$profile  = isset($profile)  ? $profile  : [];
$clients  = isset($clients)  ? $clients  : [];
$jobs     = isset($jobs)     ? $jobs     : [];
$outreach = isset($outreach) ? $outreach : [];
$activeNav = 'Dashboard';
$topCrumb  = 'RECRUITER';
$pageTitle = 'Dashboard';
$topRight  = '<a href="' . base_url('recruiter/job-form') . '" class="btn accent">' . ico('plus') . 'Post a job</a>';
require BASE_PATH . '/app/views/layouts/header.php';

$activeJobs     = count(array_filter($jobs, fn($j) => $j['status'] === 'active'));
$totalOutreach  = count($outreach ?? []);
$respondedCount = count(array_filter($outreach ?? [], fn($o) => $o['status'] === 'responded'));
?>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px">
  <div class="stat"><div class="k">Active jobs</div><div class="v"><?= $activeJobs ?></div><div class="d">posted by you</div></div>
  <div class="stat"><div class="k">Clients</div><div class="v"><?= count($clients ?? []) ?></div><div class="d">companies</div></div>
  <div class="stat"><div class="k">Outreach sent</div><div class="v"><?= $totalOutreach ?></div><div class="d up">total</div></div>
  <div class="stat"><div class="k">Responded</div><div class="v"><?= $respondedCount ?></div><div class="d">candidates replied</div></div>
</div>

<div style="display:grid;grid-template-columns:1.5fr 1fr;gap:16px">
  <!-- Recent outreach -->
  <div class="card flush">
    <div class="card-h">
      <h3>Recent outreach</h3>
      <a href="<?= base_url('recruiter/outreach') ?>" class="btn ghost sm" style="margin-left:auto">View all</a>
    </div>
    <table class="tbl">
      <thead><tr><th>Candidate</th><th>Job</th><th>Sent</th><th>Status</th></tr></thead>
      <tbody>
        <?php if (empty($outreach)): ?>
          <tr><td colspan="4" style="text-align:center;padding:24px;color:var(--muted)">No outreach yet.</td></tr>
        <?php else: ?>
          <?php foreach (array_slice($outreach, 0, 8) as $o): ?>
            <tr>
              <td style="font-weight:500"><?= htmlspecialchars($o['seeker_name']) ?></td>
              <td class="muted" style="font-size:12px"><?= htmlspecialchars($o['job_title'] ?? '—') ?></td>
              <td class="num muted"><?= date('M j', strtotime($o['sent_at'])) ?></td>
              <td><?= pill(ucfirst($o['status']), $o['status'] === 'responded' ? 'ok' : ($o['status'] === 'read' ? 'info' : '')) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Quick actions -->
  <div class="col" style="gap:16px">
    <div class="card">
      <div class="section-h">Quick actions</div>
      <div class="col" style="gap:8px">
        <a href="<?= base_url('recruiter/search-seekers') ?>" class="btn" style="justify-content:center"><?= ico('search') ?> Search candidates</a>
        <a href="<?= base_url('recruiter/clients') ?>"          class="btn" style="justify-content:center"><?= ico('users') ?> Manage clients</a>
        <a href="<?= base_url('recruiter/job-form') ?>"         class="btn" style="justify-content:center"><?= ico('plus') ?>  Post a job</a>
        <a href="<?= base_url('recruiter/pipeline') ?>"         class="btn" style="justify-content:center"><?= ico('star') ?>  View pipeline</a>
      </div>
    </div>
    <div class="card">
      <div class="section-h">Agency</div>
      <div style="font-size:13.5px;font-weight:500"><?= htmlspecialchars($profile['agency_name'] ?? 'No agency set') ?></div>
      <div class="muted" style="font-size:12px;margin-top:4px"><?= htmlspecialchars($profile['specialization'] ?? '') ?></div>
      <a href="<?= base_url('recruiter/profile') ?>" class="btn sm" style="margin-top:10px">Edit profile</a>
    </div>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
