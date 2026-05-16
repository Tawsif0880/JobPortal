<?php
$sent = isset($sent) ? $sent : [];
$activeNav = 'Outreach';
$topCrumb  = 'RECRUITER · OUTREACH';
$pageTitle = 'Outreach';
require BASE_PATH . '/app/views/layouts/header.php';

$byStatus = [];
foreach ($sent as $o) {
    $byStatus[$o['status']][] = $o;
}
?>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px">
  <div class="stat"><div class="k">Total sent</div><div class="v"><?= count($sent) ?></div></div>
  <div class="stat"><div class="k">Read</div><div class="v"><?= count($byStatus['read'] ?? []) ?></div></div>
  <div class="stat"><div class="k">Responded</div><div class="v"><?= count($byStatus['responded'] ?? []) ?></div><div class="d up">replied</div></div>
</div>

<div class="card flush">
  <table class="tbl">
    <thead>
      <tr><th>Candidate</th><th>Headline</th><th>Job</th><th>Sent</th><th>Status</th></tr>
    </thead>
    <tbody>
      <?php if (empty($sent)): ?>
        <tr><td colspan="5" style="text-align:center;padding:32px;color:var(--muted)">No outreach sent yet. <a href="<?= base_url('recruiter/search-seekers') ?>" style="color:var(--accent-ink)">Search candidates →</a></td></tr>
      <?php else: ?>
        <?php foreach ($sent as $o): ?>
          <tr>
            <td style="font-weight:500">
              <a href="<?= base_url('recruiter/seeker-view/' . $o['seeker_id']) ?>" style="color:var(--ink);text-decoration:none"><?= htmlspecialchars($o['seeker_name']) ?></a>
              <div class="muted" style="font-size:11.5px"><?= htmlspecialchars($o['seeker_email']) ?></div>
            </td>
            <td class="muted" style="font-size:12px"><?= htmlspecialchars(mb_substr($o['headline'] ?? '—', 0, 40)) ?></td>
            <td class="muted" style="font-size:12px"><?= htmlspecialchars($o['job_title'] ?? '—') ?></td>
            <td class="num muted"><?= date('M j, Y', strtotime($o['sent_at'])) ?></td>
            <td><?= pill(ucfirst($o['status']), $o['status'] === 'responded' ? 'ok' : ($o['status'] === 'read' ? 'info' : '')) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
