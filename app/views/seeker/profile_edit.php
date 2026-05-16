<?php
$activeNav = 'Profile';
$topCrumb  = 'SEEKER';
$pageTitle = 'Edit profile';
require BASE_PATH . '/app/views/layouts/header.php';
$p = $profile ?? [];
?>

<?php if ($success): ?>
  <div class="alert success" style="margin-bottom:16px"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
  <div class="alert error" style="margin-bottom:16px">
    <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 320px;gap:18px;align-items:flex-start">
  <form method="POST" action="<?= base_url('seeker/profile') ?>" enctype="multipart/form-data" class="col" style="gap:14px">

    <div class="card">
      <div class="section-h" style="margin-bottom:14px">Personal info</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div class="field" style="grid-column:1/-1">
          <label>Headline</label>
          <input class="input" type="text" name="headline" value="<?= htmlspecialchars($p['headline'] ?? '') ?>" placeholder="Senior PHP Developer · Available for remote">
        </div>
        <div class="field" style="grid-column:1/-1">
          <label>Summary</label>
          <textarea class="textarea" name="summary" rows="4" placeholder="Brief professional summary…"><?= htmlspecialchars($p['summary'] ?? '') ?></textarea>
        </div>
        <div class="field" style="grid-column:1/-1">
          <label>Skills (comma-separated)</label>
          <input class="input" type="text" name="skills" value="<?= htmlspecialchars($p['skills'] ?? '') ?>" placeholder="PHP, MySQL, JavaScript, AWS">
        </div>
        <div class="field">
          <label>Years of experience</label>
          <input class="input" type="number" name="years_experience" value="<?= htmlspecialchars($p['years_experience'] ?? '') ?>" min="0" max="50">
        </div>
        <div class="field">
          <label>Education level</label>
          <select class="select" name="education_level">
            <option value="">Select…</option>
            <?php foreach (['High School', "Bachelor's", "Master's", 'PhD', 'Diploma', 'Self-taught'] as $edu): ?>
              <option value="<?= $edu ?>" <?= ($p['education_level'] ?? '') === $edu ? 'selected' : '' ?>><?= $edu ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>Current salary (₦)</label>
          <input class="input" type="number" name="current_salary" value="<?= htmlspecialchars($p['current_salary'] ?? '') ?>" placeholder="e.g. 8000000">
        </div>
        <div class="field">
          <label>Expected salary (₦)</label>
          <input class="input" type="number" name="expected_salary" value="<?= htmlspecialchars($p['expected_salary'] ?? '') ?>" placeholder="e.g. 12000000">
        </div>
        <div class="field" style="grid-column:1/-1">
          <label>Preferred location</label>
          <input class="input" type="text" name="preferred_location" value="<?= htmlspecialchars($p['preferred_location'] ?? '') ?>" placeholder="Lagos, Remote, Abuja…">
        </div>
      </div>
    </div>

    <div class="card">
      <div class="section-h" style="margin-bottom:14px">Resume</div>
      <?php if (!empty($p['resume_path'])): ?>
        <div class="row" style="gap:10px;margin-bottom:12px">
          <span class="pill ok"><?= ico('check') ?> Resume on file</span>
          <a href="<?= base_url('public/uploads/resumes/' . $p['resume_path']) ?>" target="_blank" class="btn sm"><?= ico('dl') ?> Download</a>
        </div>
      <?php endif; ?>
      <div class="field">
        <label><?= !empty($p['resume_path']) ? 'Replace resume' : 'Upload resume' ?> (PDF, max 5 MB)</label>
        <input class="input" type="file" name="resume" accept=".pdf,application/pdf" style="height:auto;padding:6px 10px">
      </div>
    </div>

    <button type="submit" class="btn accent" style="align-self:flex-start;height:38px"><?= ico('check') ?> Save changes</button>
  </form>

  <!-- Profile picture sidebar -->
  <div class="card" style="text-align:center">
    <div class="section-h" style="margin-bottom:14px;text-align:left">Profile picture</div>
    <div style="width:80px;height:80px;border-radius:99px;background:var(--surface-2);border:1px solid var(--border);display:grid;place-items:center;font-family:var(--mono);font-size:22px;color:var(--ink-2);margin:0 auto 16px;overflow:hidden">
      <?php if (!empty($p['profile_pic'])): ?>
        <img src="<?= base_url('public/uploads/profile_pics/' . $p['profile_pic']) ?>" alt="" style="width:100%;height:100%;object-fit:cover">
      <?php else: ?>
        <?= htmlspecialchars(initials($p['name'] ?? $_SESSION['name'] ?? 'U')) ?>
      <?php endif; ?>
    </div>
    <form method="POST" action="<?= base_url('seeker/profile') ?>" enctype="multipart/form-data" class="col" style="gap:10px">
      <div class="field">
        <label>Upload photo</label>
        <input class="input" type="file" name="profile_pic" accept="image/*" style="height:auto;padding:6px 10px">
      </div>
      <!-- Need the profile fields too; use hidden to prevent wiping them -->
      <button type="submit" class="btn sm" style="align-self:center">Update photo</button>
    </form>
    <div class="muted" style="font-size:11.5px;margin-top:8px">JPG, PNG or WebP &middot; max 5 MB</div>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
