<?php
$seeker = isset($seeker) ? $seeker : [];
$activeNav = 'Candidate Search';
$topCrumb  = 'RECRUITER · CANDIDATE';
$pageTitle = $seeker['name'] ?? 'Candidate';
$topRight  = '<button class="btn accent js-outreach"
    data-seeker-id="' . ($seeker['user_id'] ?? '') . '"
    data-seeker-name="' . htmlspecialchars($seeker['name'] ?? '') . '">' . ico('send') . ' Send outreach</button>';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<div style="display:grid;grid-template-columns:1fr 280px;gap:18px;align-items:flex-start">
  <div class="col" style="gap:16px">
    <div class="card">
      <div class="row" style="gap:16px;margin-bottom:14px">
        <div class="av xl" style="<?= !empty($seeker['profile_pic']) ? 'padding:0;overflow:hidden' : '' ?>">
          <?php if (!empty($seeker['profile_pic'])): ?>
            <img src="<?= base_url('public/uploads/profile_pics/' . $seeker['profile_pic']) ?>" alt="" style="width:100%;height:100%;object-fit:cover">
          <?php else: ?>
            <?= htmlspecialchars(initials($seeker['name'])) ?>
          <?php endif; ?>
        </div>
        <div>
          <h2 style="font-size:20px;font-weight:500;margin:0 0 4px"><?= htmlspecialchars($seeker['name']) ?></h2>
          <div class="muted"><?= htmlspecialchars($seeker['headline'] ?? '') ?></div>
          <div class="row" style="gap:6px;margin-top:8px">
            <span class="pill"><?= htmlspecialchars($seeker['email'] ?? '') ?></span>
            <?php if ($seeker['preferred_location']): ?>
              <span class="pill"><?= htmlspecialchars($seeker['preferred_location']) ?></span>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <div class="divider"></div>
      <div class="row" style="gap:6px;flex-wrap:wrap;margin-top:10px">
        <?php foreach (array_filter(explode(',', $seeker['skills'] ?? '')) as $sk): ?>
          <span class="pill"><?= htmlspecialchars(trim($sk)) ?></span>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if ($seeker['summary']): ?>
      <div class="card">
        <div class="section-h">Summary</div>
        <p style="margin:0;color:var(--ink-2)"><?= nl2br(htmlspecialchars($seeker['summary'])) ?></p>
      </div>
    <?php endif; ?>
  </div>

  <div class="col" style="gap:16px">
    <div class="card">
      <div class="section-h">Details</div>
      <?php foreach ([
        'Experience'   => $seeker['years_experience'] ? $seeker['years_experience'] . ' yrs' : '—',
        'Education'    => $seeker['education_level'] ?? '—',
        'Expected (৳)' => $seeker['expected_salary'] ? '৳' . number_format((float)$seeker['expected_salary']) : '—',
        'Location'     => $seeker['preferred_location'] ?? '—',
      ] as $lbl => $val): ?>
        <div class="row" style="justify-content:space-between;font-size:12.5px;margin-bottom:8px">
          <span class="muted"><?= $lbl ?></span>
          <span><?= htmlspecialchars($val) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- Outreach modal -->
<div id="outreach-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:9999;align-items:center;justify-content:center">
  <div class="card" style="width:440px;max-width:92vw">
    <div class="section-h" style="margin-bottom:12px">Send outreach</div>
    <form method="POST" action="<?= base_url('recruiter/send-outreach') ?>" class="col" style="gap:10px">
      <input type="hidden" name="seeker_id" id="modal-seeker-id" value="<?= $seeker['user_id'] ?? '' ?>">
      <div class="muted" style="font-size:13px">To: <?= htmlspecialchars($seeker['name'] ?? '') ?></div>
      <textarea class="textarea" name="message" rows="4" placeholder="Introduce yourself and the opportunity…" required></textarea>
      <div class="row" style="gap:8px;justify-content:flex-end">
        <button type="button" class="btn ghost" id="close-modal">Cancel</button>
        <button type="submit" class="btn accent"><?= ico('send') ?> Send</button>
      </div>
    </form>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
