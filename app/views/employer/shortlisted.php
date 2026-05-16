<?php
$apps      = isset($apps)   ? $apps   : [];
$jobs      = isset($jobs)   ? $jobs   : [];
$jobId     = isset($jobId)  ? $jobId  : null;
$activeNav = 'Applicants';
$topCrumb  = 'EMPLOYER · SHORTLISTED';
$pageTitle = 'Shortlisted';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<!-- Job filter chips -->
<div class="row" style="margin-bottom:14px;gap:8px;flex-wrap:wrap">
  <a href="<?= base_url('employer/shortlisted') ?>" class="chip <?= !$jobId ? 'on' : '' ?>">All jobs</a>
  <?php foreach ($jobs as $jb): ?>
    <a href="<?= base_url('employer/shortlisted?job_id=' . $jb['id']) ?>" class="chip <?= $jobId === $jb['id'] ? 'on' : '' ?>"><?= htmlspecialchars($jb['title']) ?> (<?= $jb['shortlisted_count'] ?>)</a>
  <?php endforeach; ?>
  <span class="mono muted" style="margin-left:auto;font-size:12px"><?= count($apps) ?> shortlisted</span>
</div>

<div class="card flush">
  <table class="tbl">
    <thead>
      <tr><th>Candidate</th><th>Applied for</th><th>Skills</th><th>Experience</th><th>Expected (₦)</th><th>Applied</th><th></th></tr>
    </thead>
    <tbody>
      <?php if (empty($apps)): ?>
        <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--muted)">No shortlisted candidates yet.</td></tr>
      <?php else: ?>
        <?php foreach ($apps as $a): ?>
          <tr>
            <td>
              <div class="row" style="gap:10px">
                <div class="av"><?= htmlspecialchars(initials($a['seeker_name'])) ?></div>
                <div>
                  <div style="font-weight:500"><?= htmlspecialchars($a['seeker_name']) ?></div>
                  <div class="muted" style="font-size:11.5px"><?= htmlspecialchars($a['seeker_email'] ?? '') ?></div>
                </div>
              </div>
            </td>
            <td><?= htmlspecialchars($a['job_title']) ?></td>
            <td class="muted" style="font-size:12px;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars(mb_substr($a['skills'] ?? '—', 0, 36)) ?></td>
            <td><?= $a['years_experience'] ? $a['years_experience'] . ' yrs' : '—' ?></td>
            <td class="num"><?= $a['expected_salary'] ? '₦' . number_format((float)$a['expected_salary']) : '—' ?></td>
            <td class="num muted"><?= date('M j', strtotime($a['applied_at'])) ?></td>
            <td>
              <a href="<?= base_url('employer/applicant-view/' . $a['id']) ?>" class="btn ghost sm">View</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
