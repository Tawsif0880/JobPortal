<?php
$seekers   = isset($seekers) ? $seekers : [];
$activeNav = 'Seekers';
$topCrumb  = 'ADMIN · SEEKERS';
$pageTitle = 'Seekers';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<div class="card flush">
  <table class="tbl">
    <thead>
      <tr><th>Name</th><th>Email</th><th>Phone</th><th>Registered</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
      <?php if (empty($seekers)): ?>
        <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--muted)">No seekers registered.</td></tr>
      <?php else: ?>
        <?php foreach ($seekers as $u): ?>
          <tr>
            <td>
              <div style="font-weight:500"><?= htmlspecialchars($u['name']) ?></div>
            </td>
            <td class="muted" style="font-size:12px"><?= htmlspecialchars($u['email']) ?></td>
            <td class="muted" style="font-size:12px"><?= htmlspecialchars($u['phone'] ?? '—') ?></td>
            <td class="num muted"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
            <td><?= $u['is_active'] ? pill('Active','ok') : pill('Deactivated','bad') ?></td>
            <td>
              <?php if ($u['is_active']): ?>
                <form method="POST" action="<?= base_url('admin/deactivate-seeker') ?>" style="display:inline" onsubmit="return confirm('Deactivate this user?')">
                  <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                  <button class="btn sm ghost">Deactivate</button>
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
