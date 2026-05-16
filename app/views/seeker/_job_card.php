<?php
// $j = job row array, $savedIds = array of saved job ids (optional)
$isSaved = in_array($j['id'], $savedIds ?? []);
$coName  = htmlspecialchars($j['company_name'] ?? $j['employer_name'] ?? '');
$coInit  = mb_strtoupper(mb_substr($coName ?: '?', 0, 1));
?>
<div class="card" style="padding:16px">
  <div class="row" style="align-items:flex-start;gap:12px">
    <div class="av lg sq" style="background:var(--surface-2)"><?= $coInit ?></div>
    <div style="flex:1;min-width:0">
      <div class="row" style="gap:8px;margin-bottom:2px">
        <a href="<?= base_url('seeker/job-detail/' . $j['id']) ?>" style="font-size:14.5px;font-weight:500;color:var(--ink);text-decoration:none"><?= htmlspecialchars($j['title']) ?></a>
        <?php if ($j['is_featured']): ?>
          <span class="pill ok" style="gap:4px">★ Featured</span>
        <?php endif; ?>
      </div>
      <div class="muted" style="font-size:12.5px"><?= $coName ?> &middot; <?= htmlspecialchars($j['location'] ?? '') ?></div>
    </div>
    <form method="POST" action="<?= base_url('seeker/save-job') ?>" style="margin:0">
      <input type="hidden" name="job_id" value="<?= $j['id'] ?>">
      <button type="submit" class="btn icon ghost sm" title="<?= $isSaved ? 'Unsave' : 'Save' ?>" style="<?= $isSaved ? 'color:var(--accent)' : '' ?>"><?= ico('bookmark') ?></button>
    </form>
  </div>

  <div class="row" style="gap:6px;margin-top:12px;flex-wrap:wrap">
    <?php if ($j['job_type']): ?><span class="pill"><?= htmlspecialchars(ucwords($j['job_type'])) ?></span><?php endif; ?>
    <?php if ($j['experience_level']): ?><span class="pill"><?= htmlspecialchars(ucwords($j['experience_level'])) ?></span><?php endif; ?>
    <?php if ($j['category_name']): ?><span class="pill"><?= htmlspecialchars($j['category_name']) ?></span><?php endif; ?>
  </div>

  <div class="row" style="margin-top:14px;justify-content:space-between;font-size:12.5px">
    <span class="mono">
      <?php if ((float)$j['salary_min'] > 0 || (float)$j['salary_max'] > 0): ?>
        ৳<?= number_format((float)$j['salary_min']) ?> – ৳<?= number_format((float)$j['salary_max']) ?>
      <?php else: ?>
        <span class="muted">Salary not stated</span>
      <?php endif; ?>
    </span>
    <span class="muted">
      <?php
        $daysAgo = (int)floor((time() - strtotime($j['created_at'])) / 86400);
        echo $daysAgo === 0 ? 'Today' : "{$daysAgo}d ago";
      ?>
    </span>
  </div>
</div>
