<?php
$complaints = isset($complaints) ? $complaints : [];
$status     = isset($status)     ? $status     : '';
$activeNav  = 'Complaints';
$topCrumb  = 'ADMIN · COMPLAINTS';
$pageTitle = 'Complaints';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<div class="row" style="margin-bottom:12px;gap:8px">
  <a href="<?= base_url('admin/complaints') ?>" class="chip <?= !$status ? 'on' : '' ?>">All</a>
  <a href="<?= base_url('admin/complaints?status=open') ?>"     class="chip <?= $status === 'open' ? 'on' : '' ?>">Open</a>
  <a href="<?= base_url('admin/complaints?status=resolved') ?>" class="chip <?= $status === 'resolved' ? 'on' : '' ?>">Resolved</a>
</div>

<div class="card flush">
  <table class="tbl">
    <thead>
      <tr><th>Submitted by</th><th>Against</th><th>Description</th><th>Filed</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
      <?php if (empty($complaints)): ?>
        <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--muted)">No complaints found.</td></tr>
      <?php else: ?>
        <?php foreach ($complaints as $c): ?>
          <tr>
            <td><?= htmlspecialchars($c['submitter_name']) ?></td>
            <td><?= htmlspecialchars($c['subject_name']) ?></td>
            <td style="max-width:240px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:12.5px;color:var(--muted)"><?= htmlspecialchars(mb_substr($c['description'], 0, 80)) ?></td>
            <td class="num muted"><?= date('M j, Y', strtotime($c['created_at'])) ?></td>
            <td><?= $c['status'] === 'resolved' ? pill('Resolved','ok') : pill('Open','warn') ?></td>
            <td>
              <?php if ($c['status'] === 'open'): ?>
                <form method="POST" action="<?= base_url('admin/resolve-complaint') ?>" class="row" style="gap:6px">
                  <input type="hidden" name="complaint_id" value="<?= $c['id'] ?>">
                  <input class="input" type="text" name="admin_note" placeholder="Resolution note…" style="width:180px;height:30px;font-size:12px">
                  <button class="btn sm accent">Resolve</button>
                </form>
              <?php else: ?>
                <span class="muted" style="font-size:11.5px"><?= htmlspecialchars($c['admin_note'] ?? '') ?></span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
