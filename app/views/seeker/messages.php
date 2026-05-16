<?php
$activeNav = 'Messages';
$topCrumb  = 'SEEKER';
$pageTitle = 'Messages';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<div style="display:grid;grid-template-columns:300px 1fr;gap:0;height:calc(100vh - 56px - 56px - 56px);border:1px solid var(--border);border-radius:var(--r);overflow:hidden;background:var(--surface)">

  <!-- Thread list -->
  <div style="border-right:1px solid var(--border);overflow-y:auto">
    <div class="kbar" style="padding:12px 14px;font-size:11px;font-family:var(--mono);text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">Conversations</div>

    <?php if (empty($conversations) && empty($outreach)): ?>
      <div style="padding:32px 16px;text-align:center;color:var(--muted);font-size:13px">No messages yet.</div>
    <?php endif; ?>

    <?php foreach ($conversations as $c): ?>
      <div class="pipeline-item" style="display:flex;align-items:center;gap:10px;cursor:pointer;background:<?= $c['unread'] > 0 ? 'var(--accent-soft)' : 'var(--surface)' ?>">
        <div class="av"><?= htmlspecialchars(initials($c['other_name'])) ?></div>
        <div style="flex:1;min-width:0">
          <div class="row" style="justify-content:space-between">
            <span style="font-size:13px;font-weight:<?= $c['unread'] > 0 ? '600' : '500' ?>"><?= htmlspecialchars($c['other_name']) ?></span>
            <span class="mono muted" style="font-size:11px"><?= date('M j', strtotime($c['last_at'])) ?></span>
          </div>
          <div class="muted" style="font-size:12px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars(mb_substr($c['last_body'] ?? '', 0, 50)) ?></div>
        </div>
        <?php if ($c['unread'] > 0): ?>
          <span class="jp-sb-badge"><?= $c['unread'] ?></span>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>

    <?php if (!empty($outreach)): ?>
      <div class="kbar" style="padding:10px 14px;font-size:11px;font-family:var(--mono);text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">Recruiter outreach</div>
      <?php foreach ($outreach as $o): ?>
        <div class="pipeline-item" style="background:<?= $o['status'] === 'sent' ? 'oklch(0.96 0.025 240)' : 'var(--surface)' ?>">
          <div class="row" style="gap:10px;align-items:flex-start">
            <div class="av"><?= htmlspecialchars(initials($o['recruiter_name'] ?? 'R')) ?></div>
            <div style="flex:1;min-width:0">
              <div class="row" style="justify-content:space-between">
                <span style="font-size:13px;font-weight:500"><?= htmlspecialchars($o['recruiter_name']) ?></span>
                <span class="pill <?= $o['status'] === 'sent' ? 'info' : ($o['status'] === 'responded' ? 'ok' : '') ?>"><?= htmlspecialchars(ucfirst($o['status'])) ?></span>
              </div>
              <div class="muted" style="font-size:12px"><?= htmlspecialchars($o['agency_name'] ?? '') ?></div>
              <?php if ($o['job_title']): ?>
                <div style="font-size:12px;margin-top:4px;color:var(--ink-2)">Re: <?= htmlspecialchars($o['job_title']) ?></div>
              <?php endif; ?>
              <div class="muted" style="font-size:12.5px;margin-top:6px"><?= htmlspecialchars(mb_substr($o['message'] ?? '', 0, 100)) ?>…</div>
              <?php if ($o['status'] !== 'responded'): ?>
                <form method="POST" action="<?= base_url('seeker/messages') ?>" style="margin-top:8px">
                  <input type="hidden" name="recipient_id" value="<?= $o['recruiter_id'] ?>">
                  <input type="hidden" name="body" value="Thanks for reaching out, I'm interested in learning more.">
                  <button class="btn sm accent"><?= ico('send') ?> Respond</button>
                </form>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- Message compose -->
  <div style="display:flex;flex-direction:column">
    <div style="flex:1;padding:24px;overflow-y:auto;color:var(--muted);font-size:13px;display:flex;align-items:center;justify-content:center">
      Select a conversation or compose a new message.
    </div>
    <div style="border-top:1px solid var(--border);padding:14px 16px">
      <form method="POST" action="<?= base_url('seeker/messages') ?>" class="row" style="gap:8px">
        <input class="input grow" type="text" name="body" placeholder="Type a message…">
        <button class="btn accent"><?= ico('send') ?> Send</button>
      </form>
    </div>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
