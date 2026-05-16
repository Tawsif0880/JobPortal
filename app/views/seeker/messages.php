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

        <div id="msg-pane" style="padding:16px;display:flex;flex-direction:column;gap:10px">
          <?php if ($matchedOutreach): ?>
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

          <div id="msg-list" style="display:contents">
          <?php foreach ($messages as $msg):
            $isMine = (int)$msg['sender_id'] === (int)$_SESSION['user_id'];
          ?>
            <div data-bubble="1" style="display:flex;flex-direction:<?= $isMine ? 'row-reverse' : 'row' ?>;gap:8px;align-items:flex-end">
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

          <?php if (empty($messages) && !$matchedOutreach): ?>
            <div id="msg-empty" style="text-align:center;color:var(--muted);font-size:13px;padding:32px 0">No messages yet. Send one below.</div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Reply form -->
      <div class="card" style="padding:12px">
        <form id="reply-form" method="POST" action="<?= base_url('seeker/messages') ?>" class="row" style="gap:8px;align-items:flex-end">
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

<?php if ($withId): ?>
<script>
(function () {
  var myId       = <?= (int)$_SESSION['user_id'] ?>;
  var withId     = <?= (int)$withId ?>;
  var otherInit  = <?= json_encode(initials($activeThread['other_name'] ?? '')) ?>;
  var BASE       = (function () {
    var m = document.querySelector('meta[name=base-url]');
    return m ? m.content.replace(/\/$/, '') : '';
  })();

  var msgList   = document.getElementById('msg-list');
  var pane      = document.getElementById('msg-pane');
  var scrollBox = pane ? pane.closest('[style*="overflow-y:auto"]') : null;
  var replyForm = document.getElementById('reply-form');
  var textarea  = replyForm ? replyForm.querySelector('textarea[name=body]') : null;
  var lastCount = <?= count($messages) ?>;

  function esc(s) {
    return String(s || '')
      .replace(/&/g,'&amp;').replace(/</g,'&lt;')
      .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  function fmt(str) {
    var d = new Date(str.replace(' ', 'T'));
    return d.toLocaleDateString('en-US',{month:'short',day:'numeric'}) + ', ' +
           d.toLocaleTimeString('en-US',{hour:'numeric',minute:'2-digit'});
  }

  function buildBubble(msg) {
    var mine = parseInt(msg.sender_id) === myId;
    var dir  = mine ? 'row-reverse' : 'row';
    var bg   = mine ? 'var(--accent)' : 'var(--bg)';
    var fg   = mine ? 'var(--accent-ink)' : 'var(--ink)';
    var av   = mine ? '' : '<div class="av" style="width:28px;height:28px;font-size:11px;flex-shrink:0">' + esc(otherInit) + '</div>';
    return '<div data-bubble="1" style="display:flex;flex-direction:' + dir + ';gap:8px;align-items:flex-end">' +
           av +
           '<div style="max-width:65%;background:' + bg + ';color:' + fg + ';border-radius:12px;padding:10px 14px;font-size:13.5px;line-height:1.5">' +
           esc(msg.body).replace(/\n/g,'<br>') +
           '<div style="font-size:10.5px;margin-top:4px;opacity:.65;text-align:right">' + fmt(msg.sent_at) + '</div>' +
           '</div></div>';
  }

  function scrollBottom() {
    if (scrollBox) scrollBox.scrollTop = scrollBox.scrollHeight;
  }

  function renderMessages(msgs) {
    if (!msgList) return;
    msgList.innerHTML = msgs.map(buildBubble).join('');
    var empty = document.getElementById('msg-empty');
    if (empty) empty.style.display = msgs.length ? 'none' : '';
    scrollBottom();
  }

  /* ── AJAX send ── */
  if (replyForm) {
    replyForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var body = textarea ? textarea.value.trim() : '';
      if (!body) return;
      var fd = new FormData(replyForm);
      var xhr = new XMLHttpRequest();
      xhr.open('POST', BASE + '/seeker/messages');
      xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
      xhr.onload = function () {
        try {
          var d = JSON.parse(xhr.responseText);
          if (d.ok && textarea) { textarea.value = ''; poll(); }
        } catch (err) {}
      };
      xhr.send(fd);
    });
  }

  /* ── AJAX poll ── */
  function poll() {
    var xhr = new XMLHttpRequest();
    xhr.open('GET', BASE + '/seeker/messages?with=' + withId);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.onload = function () {
      if (xhr.status !== 200) return;
      try {
        var d = JSON.parse(xhr.responseText);
        var msgs = d.messages || [];
        if (msgs.length !== lastCount) {
          lastCount = msgs.length;
          renderMessages(msgs);
        }
      } catch (err) {}
    };
    xhr.send();
  }

  scrollBottom();
  setInterval(poll, 4000);
})();
</script>
<?php endif; ?>
<?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>
