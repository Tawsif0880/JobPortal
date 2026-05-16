<?php
$categories = isset($categories) ? $categories : [];
$errors     = isset($errors)     ? $errors     : [];
$activeNav  = 'Categories';
$topCrumb  = 'ADMIN · CATEGORIES';
$pageTitle = 'Categories';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<?php if (!empty($errors)): ?>
  <div class="alert error" style="margin-bottom:12px">
    <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 300px;gap:18px;align-items:flex-start">
  <!-- Category list -->
  <div class="card flush">
    <div class="card-h"><h3>All categories</h3><span class="muted" style="font-size:12px;margin-left:auto"><?= count($categories) ?> total</span></div>
    <table class="tbl">
      <thead><tr><th>Name</th><th class="num">Active jobs</th><th class="num">All jobs</th><th></th></tr></thead>
      <tbody>
        <?php if (empty($categories)): ?>
          <tr><td colspan="4" style="text-align:center;padding:32px;color:var(--muted)">No categories yet.</td></tr>
        <?php else: ?>
          <?php foreach ($categories as $c): ?>
            <tr>
              <td style="font-weight:500"><?= htmlspecialchars($c['name']) ?></td>
              <td class="num"><?= $c['active_count'] ?? 0 ?></td>
              <td class="num"><?= $c['total_count'] ?? 0 ?></td>
              <td>
                <?php if (!($c['active_count'] ?? 0)): ?>
                  <form method="POST" action="<?= base_url('admin/categories') ?>" style="display:inline" onsubmit="return confirm('Delete this category?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="cat_id" value="<?= $c['id'] ?>">
                    <button class="btn icon ghost sm"><?= ico('x') ?></button>
                  </form>
                <?php else: ?>
                  <span class="muted" style="font-size:11px" title="Has active jobs">—</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Add category -->
  <div class="card">
    <div class="section-h" style="margin-bottom:12px">Add category</div>
    <form method="POST" action="<?= base_url('admin/categories') ?>" class="col" style="gap:10px">
      <input type="hidden" name="action" value="create">
      <div class="field">
        <label>Name *</label>
        <input class="input" type="text" name="name" placeholder="e.g. Engineering" required>
      </div>
      <div class="field">
        <label>Description</label>
        <textarea class="textarea" name="description" rows="2" placeholder="Optional description…"></textarea>
      </div>
      <button class="btn accent" type="submit"><?= ico('plus') ?> Add category</button>
    </form>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
