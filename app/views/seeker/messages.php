<?php
$conversations = isset($conversations) ? $conversations : [];
$outreach      = isset($outreach)      ? $outreach      : [];
$activeThread  = isset($activeThread)  ? $activeThread  : null;
$messages      = isset($messages)      ? $messages      : [];
$withId        = isset($withId)        ? $withId        : 0;
$activeNav = 'Messages';
$topCrumb  = 'SEEKER';
$pageTitle = 'Messages';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<div style="display:grid;grid-template-columns:280px 1fr;gap:16px;height:calc(100vh - 120px)">

  <!-- Thread list -->
  <div class="card flush" style="overflow-y:auto;padding:0">
    <div class="card-h" style="padding:14px 16px;position:sticky;top:0;background:var(--surface);z-index:1">
      <h3>Conversations</h3>
      <span class="muted" style="font-size:11.5px;margin-left:auto"><?= count($conversations) + count($outreach) ?></span>
    </div>

    <?php if (empty($conversations) && empty($outreach)): ?>
      <div style="padding:32px;text-align:center;color:var(--muted);font-size:13px">No messages yet.</div>
    <?php endif; ?>

    <?php foreach ($conversations as $c):
      $isActive = ($withId && (int)$c['other_id'] === $withId);
    ?>
      <a href="<?= base_url('seeker/messages?with=' . $c['other_id']) ?>"
         style="display:flex;gap:10px;padding:12px 16px;border-bottom:1px solid var(--border);text-decoration:none;color:var(--ink);background:<?= $isActive ? 'var(--bg)' : 'transparent' ?>">
        <div class="av" style="flex-shrink:0"><?= htmlspecialchars(initials($c['other_name'])) ?></div>
        <div style="flex:1;min-width:0">
          <div style="font-weight:<?= $c['unread'] ? '600' : '400' ?>;font-size:13.5px"><?= htmlspecialchars($c['other_name']) ?></div>
          <div class="muted" style="font-size:11.5px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars(mb_substr($c['last_body'] ?? '', 0, 46)) ?></div>
        </div>
        <?php if ($c['unread']): ?>
          <span class="pill info" style="flex-shrink:0;align-self:center"><?= $c['unread'] ?></span>
        <?php endif; ?>
      </a>
    <?php endforeach; ?>

    <?php if (!empty($outreach)): ?>
      <div style="padding:8px 16px 4px;font-size:10.5px;font-family:var(--mono);text-transform:uppercase;letter-spacing:.08em;color:var(--muted)">Recruiter outreach</div>
      <?php foreach ($outreach as $o): ?>
        <a href="<?= base_url('seeker/messages?with=' . $o['recruiter_id']) ?>"
           style="display:flex;gap:10px;padding:12px 16px;border-bottom:1px solid var(--border);text-decoration:none;color:var(--ink);background:<?= ($withId === (int)$o['recruiter_id']) ? 'var(--bg)' : ($o['status'] === 'sent' ? 'oklch(0.96 0.025 240)' : 'transparent') ?>">
          <div class="av" style="flex-shrink:0"><?= htmlspecialchars(initials($o['recruiter_name'] ?? 'R')) ?></div>
          <div style="flex:1;min-width:0">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:4px">
              <span style="font-size:13.5px;font-weight:<?= $o['status'] === 'sent' ? '600' : '400' ?>"><?= htmlspecialchars($o['recruiter_name']) ?></span>
              <span class="pill <?= $o['status'] === 'sent' ? 'info' : ($o['status'] === 'responded' ? 'ok' : '') ?>" style="font-size:10px"><?= ucfirst($o['status']) ?></span>
            </div>
            <div class="muted" style="font-size:11.5px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars(mb_substr($o['message'] ?? '', 0, 46)) ?></div>
          </div>
        </a>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- Message pane -->
  <div class="col" style="gap:12px">
    <?php if ($activeThread): ?>
      <div class="card flush" style="flex:1;overflow-y:auto;padding:0">
        <div class="card-h" style="padding:14px 16px;position:sticky;top:0;background:var(--surface);z-index:1">
          <div class="av"><?= htmlspecialchars(initials($activeThread['other_name'])) ?></div>
          <div>
            <h3 style="margin:0;font-size:14px"><?= htmlspecialchars($activeThread['other_name']) ?></h3>
            <div class="muted" style="font-size:11.5px"><?= htmlspecialchars($activeThread['other_email'] ?? '') ?></div>
          </div>
        </div>

        <?php
          // If this is a recruiter outreach thread, show the original outreach message first
          $matchedOutreach = null;
          foreach ($outreach as $o) {
              if ((int)$o['recruiter_id'] === $withId) { $matchedOutreach = $o; break; }
          }
        ?>

        <div style="padding:16px;display:flex;flex-direction:column;gap:10px">
          <?php if ($matchedOutreach && empty($messages)): ?>
            <div style="display:flex;gap:8px;align-items:flex-end">
              <div class="av" style="width:28px;height:28px;font-size:11px;flex-shrink:0"><?= htmlspecialchars(initials($matchedOutreach['recruiter_name'])) ?></div>
              <div style="max-width:65%;background:var(--bg);border-radius:12px;padding:10px 14px;font-size:13.5px;line-height:1.5">
                <?= nl2br(htmlspecialchars($matchedOutreach['message'])) ?>
                <?php if ($matchedOutreach['job_title']): ?>
                  <div style="margin-top:6px;font-size:11.5px;color:var(--muted)">Re: <?= htmlspecialchars($matchedOutreach['job_title']) ?></div>
                <?php endif; ?>
                <div style="font-size:10.5px;margin-top:4px;opacity:.65"><?= date('M j, g:i a', strtotime($matchedOutreach['sent_at'])) ?></div>
              </div>
            </div>
          <?php endif; ?>

          <?php foreach ($messages as $msg):
            $isMine = (int)$msg['sender_id'] === (int)$_SESSION['user_id'];
          ?>
            <div style="display:flex;flex-direction:<?= $isMine ? 'row-reverse' : 'row' ?>;gap:8px;align-items:flex-end">
              <?php if (!$isMine): ?>
                <div class="av" style="width:28px;height:28px;font-size:11px;flex-shrink:0"><?= htmlspecialchars(initials($activeThread['other_name'])) ?></div>
              <?php endif; ?>
              <div style="max-width:65%;background:<?= $isMine ? 'var(--accent)' : 'var(--bg)' ?>;color:<?= $isMine ? 'var(--accent-ink)' : 'var(--ink)' ?>;border-radius:12px;padding:10px 14px;font-size:13.5px;line-height:1.5">
                <?= nl2br(htmlspecialchars($msg['body'])) ?>
                <div style="font-size:10.5px;margin-top:4px;opacity:.65;text-align:right"><?= date('M j, g:i a', strtotime($msg['sent_at'])) ?></div>
              </div>
            </div>
          <?php endforeach; ?>

          <?php if (empty($messages) && !$matchedOutreach): ?>
            <div style="text-align:center;color:var(--muted);font-size:13px;padding:32px 0">No messages yet. Send one below.</div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Reply form -->
      <div class="card" style="padding:12px">
        <form method="POST" action="<?= base_url('seeker/messages') ?>" class="row" style="gap:8px;align-items:flex-end">
          <input type="hidden" name="recipient_id" value="<?= $activeThread['other_id'] ?>">
          <?php if ($matchedOutreach && $matchedOutreach['status'] !== 'responded'): ?>
            <input type="hidden" name="outreach_id" value="<?= $matchedOutreach['id'] ?>">
          <?php endif; ?>
          <textarea class="textarea" name="body" rows="2" placeholder="Reply…" style="flex:1;resize:none;margin:0" required></textarea>
          <button class="btn accent" style="flex-shrink:0"><?= ico('send') ?> Send</button>
        </form>
      </div>

    <?php else: ?>
      <div class="card" style="flex:1;display:flex;align-items:center;justify-content:center">
        <div style="text-align:center;color:var(--muted)">
          <?= ico('msg') ?>
          <div style="margin-top:8px;font-size:13.5px">Select a conversation to read and reply</div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
