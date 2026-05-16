<?php
$activeNav = 'Profile';
$topCrumb  = 'RECRUITER · PROFILE';
$pageTitle = 'Agency profile';
$topRight  = '<button type="submit" form="profile-form" class="btn accent">Save changes</button>';
require BASE_PATH . '/app/views/layouts/header.php';
$p = $profile ?? [];
?>

<?php if (!empty($errors)): ?>
  <div class="alert error" style="margin-bottom:16px">
    <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>
<?php if ($success ?? false): ?>
  <div class="alert success" style="margin-bottom:16px"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 260px;gap:18px;align-items:flex-start">
  <form method="POST" action="<?= base_url('recruiter/profile') ?>" id="profile-form">
    <div class="col" style="gap:16px">
      <div class="card">
        <div class="section-h" style="margin-bottom:14px">Agency details</div>
        <div class="field" style="margin-bottom:12px">
          <label>Agency name *</label>
          <input class="input" type="text" name="agency_name" value="<?= htmlspecialchars($p['agency_name'] ?? '') ?>" required>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px">
          <div class="field">
            <label>Specialization</label>
            <input class="input" type="text" name="specialization" value="<?= htmlspecialchars($p['specialization'] ?? '') ?>" placeholder="e.g. Tech · Finance">
          </div>
          <div class="field">
            <label>Website</label>
            <input class="input" type="url" name="website" value="<?= htmlspecialchars($p['website'] ?? '') ?>" placeholder="https://…">
          </div>
        </div>
      </div>
      <div class="card">
        <div class="section-h" style="margin-bottom:10px">About your agency</div>
        <textarea class="textarea" name="description" rows="5" placeholder="Describe your agency, services, and industries covered…"><?= htmlspecialchars($p['description'] ?? '') ?></textarea>
      </div>
    </div>
  </form>

  <div class="col" style="gap:16px">
    <div class="card">
      <div class="section-h" style="margin-bottom:10px">Profile completeness</div>
      <?php
      $fields = ['agency_name','specialization','website','description'];
      $filled = count(array_filter($fields, fn($f) => !empty($p[$f])));
      $pct    = (int)(($filled / count($fields)) * 100);
      ?>
      <div class="muted" style="font-size:12px;margin-bottom:6px"><?= $pct ?>% complete</div>
      <div style="height:6px;background:var(--border);border-radius:3px;overflow:hidden">
        <div style="height:100%;width:<?= $pct ?>%;background:var(--accent);border-radius:3px"></div>
      </div>
    </div>
    <div class="card">
      <div class="section-h" style="margin-bottom:8px">Account</div>
      <div style="font-size:13.5px;font-weight:500"><?= htmlspecialchars($p['name'] ?? '') ?></div>
      <div class="muted" style="font-size:12px;margin-top:2px"><?= htmlspecialchars($p['email'] ?? '') ?></div>
    </div>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
