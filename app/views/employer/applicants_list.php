<?php
$activeNav = 'Applicants';
$topCrumb  = 'EMPLOYER · APPLICANTS';
$pageTitle = 'Applicants';
$jsFile    = 'employer.js';
require BASE_PATH . '/app/views/layouts/header.php';
$statuses = ['submitted','reviewed','shortlisted','interview','rejected','withdrawn'];
?>

<!-- Job filter -->
<div class="row" style="margin-bottom:14px;gap:8px;flex-wrap:wrap">
  <a href="<?= base_url('employer/applicants') ?>" class="chip <?= !$jobId ? 'on' : '' ?>">All jobs</a>
  <?php foreach ($jobs as $jb): ?>
    <a href="<?= base_url('employer/applicants?job_id=' . $jb['id']) ?>" class="chip <?= $jobId === $jb['id'] ? 'on' : '' ?>"><?= htmlspecialchars($jb['title']) ?> (<?= $jb['app_count'] ?>)</a>
  <?php endforeach; ?>
  <span class="mono muted" style="margin-left:auto;font-size:12px"><?= count($apps) ?> applicants</span>
</div>

<div class="card flush">
  <table class="tbl">
    <thead>
      <tr><th>Candidate</th><th>Skills</th><th>Experience</th><th>Applied</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
      <?php if (empty($apps)): ?>
        <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--muted)">No applicants yet.</td></tr>
      <?php else: ?>
        <?php foreach ($apps as $a): ?>
          <tr>
            <td>
              <div class="row" style="gap:10px">
                <div class="av" style="<?= !empty($a['seeker_pic']) ? 'padding:0;overflow:hidden' : '' ?>">
                  <?php if (!empty($a['seeker_pic'])): ?>
                    <img src="<?= base_url('public/uploads/profile_pics/' . $a['seeker_pic']) ?>" alt="" style="width:100%;height:100%;object-fit:cover">
                  <?php else: ?>
                    <?= htmlspecialchars(initials($a['seeker_name'])) ?>
                  <?php endif; ?>
                </div>
                <div>
                  <div style="font-weight:500"><?= htmlspecialchars($a['seeker_name']) ?></div>
                  <div class="muted" style="font-size:11.5px"><?= htmlspecialchars($a['seeker_email'] ?? '') ?></div>
                </div>
              </div>
            </td>
            <td class="muted" style="font-size:12px;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars(mb_substr($a['skills'] ?? '—', 0, 40)) ?></td>
            <td><?= $a['years_experience'] ? $a['years_experience'] . ' yrs' : '—' ?></td>
            <td class="num muted"><?= date('M j', strtotime($a['applied_at'])) ?></td>
            <td>
              <select class="select js-app-status" data-app-id="<?= $a['id'] ?>" style="height:30px;padding:0 8px;font-size:12px;width:140px" id="status-sel-<?= $a['id'] ?>">
                <?php foreach ($statuses as $st): ?>
                  <option value="<?= $st ?>" <?= $a['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                <?php endforeach; ?>
              </select>
            </td>
            <td>
              <a href="<?= base_url('employer/applicant-view/' . $a['id']) ?>" class="btn ghost sm">View</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<div class="mono muted" style="margin-top:10px;font-size:11px;text-transform:uppercase;letter-spacing:.08em">↻ Status dropdown — AJAX, no reload</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
