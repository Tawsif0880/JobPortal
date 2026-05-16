<?php require_once BASE_PATH . '/app/views/layouts/icons.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign in — JobPortal</title>
  <link rel="stylesheet" href="<?= base_url('public/css/main.css') ?>">
</head>
<body>

<div class="jp-auth">

  <!-- Left panel: form -->
  <div class="panel">
    <div class="row" style="gap:10px;margin-bottom:40px">
      <div style="width:30px;height:30px;border-radius:8px;background:var(--ink);color:var(--bg);display:grid;place-items:center;font-family:var(--mono);font-size:13px">jp</div>
      <span style="font-size:16px;font-weight:600;letter-spacing:-0.02em">JobPortal</span>
    </div>

    <h1>Welcome back.</h1>
    <p class="muted" style="margin:0 0 32px;font-size:14px">Sign in to continue your job search.</p>

    <?php if (!empty($errors)): ?>
      <div class="alert error" style="margin-bottom:20px">
        <?= htmlspecialchars($errors[0]) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= base_url('auth/login') ?>" class="col" style="gap:14px;max-width:360px">
      <div class="field">
        <label>Email</label>
        <input class="input" type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" placeholder="you@example.com" required autofocus>
      </div>
      <div class="field">
        <label>Password</label>
        <input class="input" type="password" name="password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn primary" style="height:38px;margin-top:8px;justify-content:center">Sign in</button>
      <div class="muted" style="font-size:12.5px;text-align:center;margin-top:4px">
        New to JobPortal? <a href="<?= base_url('auth/register') ?>" style="color:var(--accent-ink)">Create an account</a>
      </div>
    </form>
  </div>

  <!-- Right panel: marketing -->
  <div class="marketing">
    <div class="row" style="gap:6px">
      <span class="pill ok"><i class="dot"></i>v2.0</span>
      <span class="mono muted" style="font-size:11.5px">2,431 active jobs · 184 hiring teams</span>
    </div>
    <div>
      <div class="mono muted" style="font-size:11px;letter-spacing:.08em;text-transform:uppercase;margin-bottom:18px">One platform · four roles</div>
      <h2 style="font-size:34px;font-weight:500;letter-spacing:-0.025em;margin:0;max-width:480px;line-height:1.15">
        Where careers and companies grow together.
      </h2>
      <p class="muted" style="max-width:440px;margin-top:18px;font-size:14px">
        Seekers find roles. Employers post and shortlist. Recruiters place candidates.
        Admins keep it honest.
      </p>
      <div class="row" style="gap:28px;margin-top:36px;font-family:var(--mono);font-size:12px;color:var(--muted)">
        <div><div style="font-size:22px;color:var(--ink)" class="tab-num">12.4k</div>seekers</div>
        <div><div style="font-size:22px;color:var(--ink)" class="tab-num">2.4k</div>open roles</div>
        <div><div style="font-size:22px;color:var(--ink)" class="tab-num">94%</div>response rate</div>
      </div>
    </div>
    <div class="mono muted" style="font-size:11px">© 2026 JobPortal · A capstone project</div>
  </div>

</div>
</body>
</html>
