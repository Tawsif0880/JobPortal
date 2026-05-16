<?php
$activeNav = 'Applicants';
$topCrumb  = 'EMPLOYER · APPLICANTS';
$pageTitle = $app['seeker_name'] ?? 'Applicant';
$topRight  = '';
if (!empty($app['resume_path'])) {
    $topRight .= '<a href="' . base_url('public/uploads/resumes/' . $app['resume_path']) . '" target="_blank" class="btn">' . ico('dl') . ' Download resume</a>';
}
if (!empty($app['profile_resume'])) {
    $topRight .= '<a href="' . base_url('public/uploads/resumes/' . $app['profile_resume']) . '" target="_blank" class="btn">' . ico('dl') . ' Profile resume</a>';
}
require BASE_PATH . '/app/views/layouts/header.php';
?>

<div style="display:grid;grid-template-columns:1fr 300px;gap:18px;align-items:flex-start">
  <div class="col" style="gap:16px">
    <div class="card">
      <div class="row" style="gap:16px;margin-bottom:14px">
        <div class="av xl" style="<?= !empty($app['seeker_pic']) ? 'padding:0;overflow:hidden' : '' ?>">
          <?php if (!empty($app['seeker_pic'])): ?>
            <img src="<?= base_url('public/uploads/profile_pics/' . $app['seeker_pic']) ?>" alt="" style="width:100%;height:100%;object-fit:cover">
          <?php else: ?>
            <?= htmlspecialchars(initials($app['seeker_name'])) ?>
          <?php endif; ?>
        </div>
        <div>
          <h2 style="font-size:20px;font-weight:500;margin:0 0 4px"><?= htmlspecialchars($app['seeker_name']) ?></h2>
          <div class="muted"><?= htmlspecialchars($app['headline'] ?? '') ?></div>
          <div class="row" style="gap:6px;margin-top:8px">
            <span class="pill"><?= htmlspecialchars($app['seeker_email'] ?? '') ?></span>
            <?php if ($app['seeker_phone']): ?>
              <span class="pill"><?= htmlspecialchars($app['seeker_phone']) ?></span>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <div class="divider"></div>
      <div class="row" style="gap:6px;flex-wrap:wrap;margin-top:10px">
        <?php foreach (array_filter(explode(',', $app['skills'] ?? '')) as $sk): ?>
          <span class="pill"><?= htmlspecialchars(trim($sk)) ?></span>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if ($app['summary']): ?>
      <div class="card">
        <div class="section-h">Summary</div>
        <p style="margin:0;color:var(--ink-2)"><?= nl2br(htmlspecialchars($app['summary'])) ?></p>
      </div>
    <?php endif; ?>

    <?php if ($app['cover_letter']): ?>
      <div class="card">
        <div class="section-h">Cover letter</div>
        <p style="margin:0;color:var(--ink-2)"><?= nl2br(htmlspecialchars($app['cover_letter'])) ?></p>
      </div>
    <?php endif; ?>
  </div>

  <div class="col" style="gap:16px">
    <div class="card">
      <div class="section-h">Application details</div>
      <?php foreach ([
        'Applied for'  => $app['job_title'],
        'Company'      => $app['company_name'] ?? '—',
        'Applied'      => date('M j, Y', strtotime($app['applied_at'])),
        'Status'       => ucfirst($app['status']),
        'Experience'   => $app['years_experience'] ? $app['years_experience'] . ' yrs' : '—',
        'Education'    => $app['education_level'] ?? '—',
        'Expected (৳)' => $app['expected_salary'] ? '৳' . number_format((float)$app['expected_salary']) : '—',
        'Location'     => $app['preferred_location'] ?? '—',
      ] as $lbl => $val): ?>
        <div class="row" style="justify-content:space-between;font-size:12.5px;margin-bottom:8px">
          <span class="muted"><?= $lbl ?></span>
          <span><?= htmlspecialchars($val) ?></span>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="card">
      <div class="section-h">Update status</div>
      <form method="POST" action="<?= base_url('employer/update-app-status') ?>" class="col" style="gap:10px">
        <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
        <select class="select" name="status">
          <?php foreach (['submitted','reviewed','shortlisted','interview','rejected'] as $st): ?>
            <option value="<?= $st ?>" <?= $app['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn accent">Update</button>
      </form>
    </div>

    <div class="card">
      <div class="section-h">Message candidate</div>
      <form method="POST" action="<?= base_url('employer/messages') ?>" class="col" style="gap:10px">
        <input type="hidden" name="recipient_id" value="<?= $app['seeker_id'] ?>">
        <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
        <textarea class="textarea" name="body" rows="3" placeholder="Write a message…"></textarea>
        <button type="submit" class="btn accent"><?= ico('send') ?> Send</button>
      </form>
    </div>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
