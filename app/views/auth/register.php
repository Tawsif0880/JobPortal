<?php require_once BASE_PATH . '/app/views/layouts/icons.php';
$selectedRole = $input['role'] ?? 'seeker';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create account — JobPortal</title>
  <link rel="stylesheet" href="<?= base_url('public/css/main.css') ?>">
</head>
<body>

<div class="jp-auth">

  <!-- Left panel: form -->
  <div class="panel" style="overflow:auto">
    <div class="row" style="gap:10px;margin-bottom:28px">
      <div style="width:30px;height:30px;border-radius:8px;background:var(--ink);color:var(--bg);display:grid;place-items:center;font-family:var(--mono);font-size:13px">jp</div>
      <span style="font-size:16px;font-weight:600;letter-spacing:-0.02em">JobPortal</span>
    </div>

    <h1>Create your account</h1>
    <p class="muted" style="margin:0 0 24px;font-size:14px">Choose how you'll use JobPortal.</p>

    <?php if (!empty($errors)): ?>
      <div class="alert error">
        <?php foreach ($errors as $e): ?>
          <div><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= base_url('auth/register') ?>" id="reg-form" class="col" style="gap:0;max-width:400px">

      <!-- Role selector -->
      <div class="section-h" style="margin-bottom:10px">1 · I am a</div>
      <div class="col" style="gap:8px;margin-bottom:20px">
        <?php
        $roles = [
            ['id' => 'seeker',    'label' => 'Job Seeker',  'desc' => 'I want to find work.'],
            ['id' => 'employer',  'label' => 'Employer',    'desc' => 'I want to hire for my company.'],
            ['id' => 'recruiter', 'label' => 'Recruiter',   'desc' => 'I place candidates for clients.'],
        ];
        foreach ($roles as $r):
            $active = ($selectedRole === $r['id']);
        ?>
          <label style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:10px;cursor:pointer;border:1px solid <?= $active ? 'var(--accent)' : 'var(--border)' ?>;background:<?= $active ? 'var(--accent-soft)' : 'var(--surface)' ?>">
            <input type="radio" name="role" value="<?= $r['id'] ?>" <?= $active ? 'checked' : '' ?> style="accent-color:var(--accent)">
            <div>
              <div style="font-size:13.5px;font-weight:500"><?= htmlspecialchars($r['label']) ?></div>
              <div class="muted" style="font-size:12px"><?= htmlspecialchars($r['desc']) ?></div>
            </div>
          </label>
        <?php endforeach; ?>
      </div>

      <!-- Personal details -->
      <div class="section-h" style="margin-bottom:10px">2 · Your details</div>
      <div class="col" style="gap:12px;margin-bottom:20px">
        <div class="field">
          <label>Full name</label>
          <input class="input" type="text" name="name" value="<?= htmlspecialchars($input['name'] ?? '') ?>" placeholder="Maya Reyes" required>
        </div>
        <div class="field">
          <label>Email</label>
          <input class="input" type="email" name="email" value="<?= htmlspecialchars($input['email'] ?? '') ?>" placeholder="you@example.com" required>
        </div>
        <div class="field">
          <label>Phone (optional)</label>
          <input class="input" type="tel" name="phone" value="<?= htmlspecialchars($input['phone'] ?? '') ?>" placeholder="+234 800 000 0000">
        </div>
        <div class="field">
          <label>Password</label>
          <input class="input" type="password" name="password" placeholder="Min. 6 characters" required>
        </div>
        <div class="field">
          <label>Confirm password</label>
          <input class="input" type="password" name="confirm" placeholder="Repeat password" required>
        </div>
      </div>

      <button type="submit" class="btn primary" style="height:38px;justify-content:center">Create account</button>
      <div class="muted" style="font-size:12.5px;text-align:center;margin-top:12px">
        Already have an account? <a href="<?= base_url('auth/login') ?>" style="color:var(--accent-ink)">Sign in</a>
      </div>
    </form>
  </div>

  <!-- Right panel: marketing -->
  <div class="marketing">
    <div class="row" style="gap:6px">
      <span class="pill ok"><i class="dot"></i>Open sign-up</span>
      <span class="mono muted" style="font-size:11.5px">Free for seekers · employers pending approval</span>
    </div>
    <div>
      <div class="mono muted" style="font-size:11px;letter-spacing:.08em;text-transform:uppercase;margin-bottom:18px">What you get</div>
      <h2 style="font-size:34px;font-weight:500;letter-spacing:-0.025em;margin:0;max-width:480px;line-height:1.15">
        Built for every side of the hiring table.
      </h2>
      <p class="muted" style="max-width:440px;margin-top:18px;font-size:14px">
        Seekers get full access instantly. Employers and Recruiters are reviewed and approved before posting jobs.
      </p>
    </div>
    <div class="mono muted" style="font-size:11px">© 2026 JobPortal · A capstone project</div>
  </div>

</div>

<script>
  // Highlight selected role card on radio change
  document.querySelectorAll('input[name="role"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
      document.querySelectorAll('input[name="role"]').forEach(function(r) {
        var label = r.closest('label');
        var active = r.checked;
        label.style.border = '1px solid ' + (active ? 'var(--accent)' : 'var(--border)');
        label.style.background = active ? 'var(--accent-soft)' : 'var(--surface)';
      });
    });
  });
</script>
</body>
</html>
