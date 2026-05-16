<?php require_once BASE_PATH . '/app/views/layouts/icons.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Awaiting approval — JobPortal</title>
  <link rel="stylesheet" href="<?= base_url('public/css/main.css') ?>">
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;background:var(--bg)">
<div class="card" style="max-width:440px;width:100%;padding:40px;text-align:center">
  <div style="width:48px;height:48px;border-radius:12px;background:oklch(0.96 0.04 80);border:1px solid oklch(0.88 0.06 80);display:grid;place-items:center;margin:0 auto 20px;color:oklch(0.40 0.10 65)">
    <?= ico('cal') ?>
  </div>
  <h2 style="font-size:20px;font-weight:500;margin:0 0 8px">Account pending approval</h2>
  <p class="muted" style="font-size:13.5px;margin:0 0 24px;line-height:1.6">
    Your account has been created and is awaiting review by an administrator.
    You'll be able to log in once it's approved — usually within 24 hours.
  </p>
  <a href="<?= base_url('auth/login') ?>" class="btn" style="width:100%;justify-content:center">Back to sign in</a>
</div>
</body>
</html>
