<?php
$clients = isset($clients) ? $clients : [];
$errors  = isset($errors)  ? $errors  : [];
$activeNav = 'Clients';
$topCrumb  = 'RECRUITER · CLIENTS';
$pageTitle = 'Clients';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<?php if (!empty($errors)): ?>
  <div class="alert error" style="margin-bottom:12px">
    <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 300px;gap:18px;align-items:flex-start">
  <!-- Client list -->
  <div class="card flush">
    <div class="card-h"><h3>Client companies</h3><span class="muted" style="font-size:12px;margin-left:auto"><?= count($clients) ?> total</span></div>
    <table class="tbl">
      <thead><tr><th>Company</th><th>Added</th><th></th></tr></thead>
      <tbody>
        <?php if (empty($clients)): ?>
          <tr><td colspan="3" style="text-align:center;padding:32px;color:var(--muted)">No clients yet — add one.</td></tr>
        <?php else: ?>
          <?php foreach ($clients as $c): ?>
            <tr>
              <td>
                <div style="font-weight:500"><?= htmlspecialchars($c['company_name_override'] ?: ($c['employer_company'] ?? '—')) ?></div>
              </td>
              <td class="num muted"><?= date('M j, Y', strtotime($c['added_at'])) ?></td>
              <td>
                <form method="POST" action="<?= base_url('recruiter/clients') ?>" style="display:inline" onsubmit="return confirm('Remove client?')">
                  <input type="hidden" name="action" value="remove">
                  <input type="hidden" name="client_id" value="<?= $c['id'] ?>">
                  <button class="btn icon ghost sm"><?= ico('x') ?></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Add client -->
  <div class="card">
    <div class="section-h" style="margin-bottom:12px">Add client</div>
    <form method="POST" action="<?= base_url('recruiter/clients') ?>" class="col" style="gap:10px">
      <input type="hidden" name="action" value="add">
      <div class="field">
        <label>Company name</label>
        <input class="input" type="text" name="company_name" placeholder="e.g. TechCorp Ltd" required>
      </div>
      <button class="btn accent" type="submit"><?= ico('plus') ?> Add client</button>
    </form>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
