<?php
$stats             = isset($stats)             ? $stats             : [];
$pendingEmployers  = isset($pendingEmployers)  ? $pendingEmployers  : [];
$pendingRecruiters = isset($pendingRecruiters) ? $pendingRecruiters : [];
$activeNav = 'Dashboard';
$topCrumb  = 'ADMIN';
$pageTitle = 'Dashboard';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<div style="display:grid;grid-template-columns:repeat(6,1fr);gap:12px;margin-bottom:16px">
  <div class="stat"><div class="k">Seekers</div><div class="v"><?= $stats['seekers'] ?></div></div>
  <div class="stat"><div class="k">Employers</div><div class="v"><?= $stats['employers'] ?></div></div>
  <div class="stat"><div class="k">Recruiters</div><div class="v"><?= $stats['recruiters'] ?></div></div>
  <div class="stat"><div class="k">Active jobs</div><div class="v"><?= $stats['jobs'] ?></div></div>
  <div class="stat"><div class="k">Apps (30d)</div><div class="v"><?= $stats['apps'] ?></div><div class="d up">recent</div></div>
  <div class="stat"><div class="k">Open complaints</div><div class="v"><?= $stats['complaints'] ?></div><?= $stats['complaints'] ? '<div class="d" style="color:var(--bad)">action needed</div>' : '' ?></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
  <!-- Pending employers -->
  <div class="card flush">
    <div class="card-h">
      <h3>Pending employers</h3>
      <a href="<?= base_url('admin/employers') ?>" class="btn ghost sm" style="margin-left:auto">Manage all</a>
    </div>
    <table class="tbl">
      <thead><tr><th>Name</th><th>Email</th><th></th></tr></thead>
      <tbody>
        <?php if (empty($pendingEmployers)): ?>
          <tr><td colspan="3" style="text-align:center;padding:24px;color:var(--muted)">All clear.</td></tr>
        <?php else: ?>
          <?php foreach ($pendingEmployers as $u): ?>
            <tr>
              <td><?= htmlspecialchars($u['name']) ?></td>
              <td class="muted" style="font-size:12px"><?= htmlspecialchars($u['email']) ?></td>
              <td>
                <form method="POST" action="<?= base_url('admin/approve-employer') ?>" style="display:inline">
                  <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                  <input type="hidden" name="action" value="approve">
                  <button class="btn sm accent">Approve</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pending recruiters -->
  <div class="card flush">
    <div class="card-h">
      <h3>Pending recruiters</h3>
      <a href="<?= base_url('admin/recruiters') ?>" class="btn ghost sm" style="margin-left:auto">Manage all</a>
    </div>
    <table class="tbl">
      <thead><tr><th>Name</th><th>Email</th><th></th></tr></thead>
      <tbody>
        <?php if (empty($pendingRecruiters)): ?>
          <tr><td colspan="3" style="text-align:center;padding:24px;color:var(--muted)">All clear.</td></tr>
        <?php else: ?>
          <?php foreach ($pendingRecruiters as $u): ?>
            <tr>
              <td><?= htmlspecialchars($u['name']) ?></td>
              <td class="muted" style="font-size:12px"><?= htmlspecialchars($u['email']) ?></td>
              <td>
                <form method="POST" action="<?= base_url('admin/approve-recruiter') ?>" style="display:inline">
                  <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                  <input type="hidden" name="action" value="approve">
                  <button class="btn sm accent">Approve</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
