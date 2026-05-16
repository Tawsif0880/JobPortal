<?php
$recruiters = isset($recruiters) ? $recruiters : [];
$activeNav  = 'Recruiters';
$topCrumb  = 'ADMIN · RECRUITERS';
$pageTitle = 'Recruiters';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<div class="card flush">
  <table class="tbl">
    <thead>
      <tr><th>Name</th><th>Email</th><th>Phone</th><th>Registered</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
      <?php if (empty($recruiters)): ?>
        <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--muted)">No recruiters registered.</td></tr>
      <?php else: ?>
        <?php foreach ($recruiters as $u): ?>
          <tr>
            <td style="font-weight:500"><?= htmlspecialchars($u['name']) ?></td>
            <td class="muted" style="font-size:12px"><?= htmlspecialchars($u['email']) ?></td>
            <td class="muted" style="font-size:12px"><?= htmlspecialchars($u['phone'] ?? '—') ?></td>
            <td class="num muted"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
            <td>
              <?php if (!$u['is_active']): ?>
                <?= pill('Deactivated', 'bad') ?>
              <?php elseif (!$u['is_verified']): ?>
                <?= pill('Pending', 'warn') ?>
              <?php else: ?>
                <?= pill('Active', 'ok') ?>
              <?php endif; ?>
            </td>
            <td>
              <form method="POST" action="<?= base_url('admin/approve-recruiter') ?>" style="display:flex;gap:4px">
                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                <?php if (!$u['is_verified'] && $u['is_active']): ?>
                  <button name="action" value="approve" class="btn sm accent">Approve</button>
                <?php endif; ?>
                <?php if ($u['is_active']): ?>
                  <button name="action" value="deactivate" class="btn sm ghost" onclick="return confirm('Deactivate this user?')">Deactivate</button>
                <?php endif; ?>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
