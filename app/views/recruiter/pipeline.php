<?php
$outreach = isset($outreach) ? $outreach : [];
$activeNav = 'Pipeline';
$topCrumb  = 'RECRUITER · PIPELINE';
$pageTitle = 'Pipeline';
require BASE_PATH . '/app/views/layouts/header.php';

$stages = [
    'sent'      => ['label' => 'Sent',      'class' => ''],
    'read'      => ['label' => 'Read',      'class' => 'info'],
    'responded' => ['label' => 'Responded', 'class' => 'ok'],
];
$grouped = [];
foreach ($outreach as $o) {
    $grouped[$o['status']][] = $o;
}
?>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px">
  <?php foreach ($stages as $key => $stage): ?>
    <div>
      <div class="row" style="margin-bottom:10px;gap:8px">
        <?= pill($stage['label'], $stage['class']) ?>
        <span class="mono muted" style="font-size:12px"><?= count($grouped[$key] ?? []) ?></span>
      </div>
      <div class="col" style="gap:10px">
        <?php if (empty($grouped[$key])): ?>
          <div class="card" style="padding:24px;text-align:center;color:var(--muted);font-size:13px">None</div>
        <?php else: ?>
          <?php foreach ($grouped[$key] as $o): ?>
            <div class="card" style="padding:12px">
              <div style="font-weight:500;font-size:13.5px"><?= htmlspecialchars($o['seeker_name']) ?></div>
              <div class="muted" style="font-size:11.5px"><?= htmlspecialchars($o['seeker_email']) ?></div>
              <?php if ($o['job_title']): ?>
                <div class="muted" style="font-size:11.5px;margin-top:4px">Re: <?= htmlspecialchars($o['job_title']) ?></div>
              <?php endif; ?>
              <div class="muted" style="font-size:11px;margin-top:6px"><?= date('M j, Y', strtotime($o['sent_at'])) ?></div>
              <a href="<?= base_url('recruiter/seeker-view/' . $o['seeker_id']) ?>" class="btn ghost sm" style="margin-top:8px">Profile</a>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
