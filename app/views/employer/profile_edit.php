<?php
$activeNav = 'Profile';
$topCrumb  = 'EMPLOYER · PROFILE';
$pageTitle = 'Company profile';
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

<div style="display:grid;grid-template-columns:1fr 280px;gap:18px;align-items:flex-start">

  <!-- Main form -->
  <form method="POST" action="<?= base_url('employer/profile') ?>" enctype="multipart/form-data" id="profile-form">
    <div class="col" style="gap:16px">
      <div class="card">
        <div class="section-h" style="margin-bottom:14px">Company details</div>
        <div class="field" style="margin-bottom:12px">
          <label>Company name *</label>
          <input class="input" type="text" name="company_name" value="<?= htmlspecialchars($p['company_name'] ?? '') ?>" required>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px">
          <div class="field">
            <label>Industry</label>
            <input class="input" type="text" name="industry" value="<?= htmlspecialchars($p['industry'] ?? '') ?>" placeholder="e.g. Fintech">
          </div>
          <div class="field">
            <label>Company size</label>
            <select class="select" name="company_size">
              <option value="">Select…</option>
              <?php foreach (['1-10','11-50','51-200','201-500','500+'] as $sz): ?>
                <option value="<?= $sz ?>" <?= ($p['company_size'] ?? '') === $sz ? 'selected' : '' ?>><?= $sz ?> employees</option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px">
          <div class="field">
            <label>Website</label>
            <input class="input" type="url" name="website" value="<?= htmlspecialchars($p['website'] ?? '') ?>" placeholder="https://…">
          </div>
          <div class="field">
            <label>Address / Location</label>
            <input class="input" type="text" name="address" value="<?= htmlspecialchars($p['address'] ?? '') ?>" placeholder="Lagos, Nigeria">
          </div>
        </div>
      </div>

      <div class="card">
        <div class="section-h" style="margin-bottom:10px">About the company</div>
        <textarea class="textarea" name="description" rows="6" placeholder="Describe your company, culture, and what makes it great…"><?= htmlspecialchars($p['description'] ?? '') ?></textarea>
      </div>

      <div class="card">
        <div class="section-h" style="margin-bottom:10px">Logo</div>
        <div class="row" style="gap:14px;align-items:center">
          <?php if (!empty($p['logo_path'])): ?>
            <img src="<?= base_url('public/uploads/logos/' . $p['logo_path']) ?>" alt="Logo" style="width:60px;height:60px;object-fit:contain;border-radius:8px;border:1px solid var(--border)">
          <?php else: ?>
            <div class="av xl"><?= htmlspecialchars(initials($p['company_name'] ?? 'CO')) ?></div>
          <?php endif; ?>
          <div class="col" style="gap:6px">
            <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" style="font-size:12.5px">
            <div class="muted" style="font-size:11px">PNG, JPG, WebP · max 5 MB</div>
          </div>
        </div>
      </div>
    </div>
  </form>

  <!-- Sidebar -->
  <div class="col" style="gap:16px">
    <div class="card">
      <div class="section-h" style="margin-bottom:10px">Profile completeness</div>
      <?php
      $fields = ['company_name','industry','company_size','website','address','description'];
      $filled = count(array_filter($fields, fn($f) => !empty($p[$f])));
      $pct    = (int)(($filled / count($fields)) * 100);
      ?>
      <div class="muted" style="font-size:12px;margin-bottom:6px"><?= $pct ?>% complete</div>
      <div style="height:6px;background:var(--border);border-radius:3px;overflow:hidden">
        <div style="height:100%;width:<?= $pct ?>%;background:var(--accent);border-radius:3px"></div>
      </div>
      <div style="margin-top:10px;display:flex;flex-direction:column;gap:5px">
        <?php foreach ($fields as $f): ?>
          <div style="display:flex;gap:6px;align-items:center;font-size:12.5px">
            <?= !empty($p[$f]) ? ico('check') : ico('circle') ?>
            <span class="<?= !empty($p[$f]) ? '' : 'muted' ?>"><?= ucwords(str_replace('_', ' ', $f)) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="card">
      <div class="section-h" style="margin-bottom:8px">Your account</div>
      <div class="muted" style="font-size:12.5px;margin-bottom:4px"><?= htmlspecialchars($p['name'] ?? '') ?></div>
      <div class="muted" style="font-size:12px"><?= htmlspecialchars($p['email'] ?? '') ?></div>
    </div>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
