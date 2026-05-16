<?php
$threads      = isset($threads)      ? $threads      : [];
$activeThread = isset($activeThread) ? $activeThread : null;
$messages     = isset($messages)     ? $messages     : [];
$activeNav    = 'Messages';
$topCrumb     = 'EMPLOYER · MESSAGES';
$pageTitle    = 'Messages';
require BASE_PATH . '/app/views/layouts/header.php';
?>

<div style="display:grid;grid-template-columns:280px 1fr;gap:16px;height:calc(100vh - 120px)">

  <!-- Thread list -->
  <div class="card flush" style="overflow-y:auto;padding:0">
    <div class="card-h" style="padding:14px 16px;position:sticky;top:0;background:var(--surface);z-index:1">
      <h3>Conversations</h3>
      <span class="muted" style="font-size:11.5px;margin-left:auto"><?= count($threads) ?></span>
    </div>
    <?php if (empty($threads)): ?>
      <div style="padding:32px;text-align:center;color:var(--muted);font-size:13px">No messages yet.</div>
    <?php else: ?>
      <?php foreach ($threads as $t):
        $isActive = ($activeThread && $activeThread['other_id'] == $t['other_id']);
      ?>
        <a href="<?= base_url('employer/messages?with=' . $t['other_id']) ?>"
           style="display:flex;gap:10px;padding:12px 16px;border-bottom:1px solid var(--border);text-decoration:none;color:var(--ink);background:<?= $isActive ? 'var(--bg)' : 'transparent' ?>">
          <div class="av" style="flex-shrink:0"><?= htmlspecialchars(initials($t['other_name'])) ?></div>
          <div style="flex:1;min-width:0">
            <div style="font-weight:<?= $t['unread'] ? '600' : '400' ?>;font-size:13.5px"><?= htmlspecialchars($t['other_name']) ?></div>
            <div class="muted" style="font-size:11.5px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars(mb_substr($t['last_body'], 0, 46)) ?></div>
          </div>
          <?php if ($t['unread']): ?>
            <span class="pill info" style="flex-shrink:0;align-self:center"><?= $t['unread'] ?></span>
          <?php endif; ?>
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
        <div style="padding:16px;display:flex;flex-direction:column;gap:10px">
          <?php foreach ($messages as $msg):
            $isMine = $msg['sender_id'] == $_SESSION['user_id'];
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
        </div>
      </div>

      <!-- Reply form -->
      <div class="card" style="padding:12px">
        <form method="POST" action="<?= base_url('employer/messages') ?>" class="row" style="gap:8px;align-items:flex-end">
          <input type="hidden" name="recipient_id" value="<?= $activeThread['other_id'] ?>">
          <textarea class="textarea" name="body" rows="2" placeholder="Reply…" style="flex:1;resize:none;margin:0" required></textarea>
          <button class="btn accent" style="flex-shrink:0"><?= ico('send') ?> Send</button>
        </form>
      </div>

    <?php else: ?>
      <!-- New message compose -->
      <div class="card" style="flex:1;display:flex;align-items:center;justify-content:center">
        <div style="text-align:center;color:var(--muted)">
          <?= ico('message') ?>
          <div style="margin-top:8px;font-size:13.5px">Select a conversation or compose from an applicant's profile</div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
