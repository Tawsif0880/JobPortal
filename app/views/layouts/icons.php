<?php
/* SVG icon helper — call ico('name') to get an inline SVG string */
function ico(string $name): string {
    $icons = [
        'search'   => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><circle cx="7" cy="7" r="4.5"/><path d="m10.5 10.5 3 3"/></svg>',
        'bell'     => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M3.5 11.5h9l-1-1.5V7a3.5 3.5 0 0 0-7 0v3l-1 1.5Z"/><path d="M6.5 13.5a1.5 1.5 0 0 0 3 0"/></svg>',
        'plus'     => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 3v10M3 8h10"/></svg>',
        'filter'   => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M2.5 4h11M4.5 8h7M6.5 12h3"/></svg>',
        'dl'       => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M8 2.5v8m0 0 3-3m-3 3-3-3M3 13.5h10"/></svg>',
        'more'     => '<svg class="ico" viewBox="0 0 16 16" fill="currentColor"><circle cx="3.5" cy="8" r="1.2"/><circle cx="8" cy="8" r="1.2"/><circle cx="12.5" cy="8" r="1.2"/></svg>',
        'chev'     => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m6 4 4 4-4 4"/></svg>',
        'chevD'    => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m4 6 4 4 4-4"/></svg>',
        'check'    => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="m3 8.5 3.2 3L13 4.5"/></svg>',
        'x'        => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4l8 8M12 4l-8 8"/></svg>',
        'pin'      => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M8 14V9.5M5 9.5h6l-1-2V4l1-1H5l1 1v3.5l-1 2Z"/></svg>',
        'bookmark' => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M4 2.5h8v11l-4-3-4 3v-11Z"/></svg>',
        'msg'      => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M2.5 3.5h11v8H6l-3 2.5v-2.5h0v-8Z"/></svg>',
        'paper'    => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M4 2.5h6l2.5 2.5v9H4v-11Z"/><path d="M10 2.5V5h2.5"/></svg>',
        'bag'      => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M3 5.5h10v8H3z"/><path d="M6 5.5v-2h4v2"/></svg>',
        'home'     => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="m2.5 7.5 5.5-5 5.5 5v6H2.5v-6Z"/><path d="M6.5 13.5v-4h3v4"/></svg>',
        'user'     => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><circle cx="8" cy="5.5" r="2.5"/><path d="M3 13.5c0-2.5 2.2-4 5-4s5 1.5 5 4"/></svg>',
        'users'    => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><circle cx="6" cy="5.5" r="2"/><path d="M2 13c0-2 1.8-3.5 4-3.5S10 11 10 13"/><circle cx="11.5" cy="6" r="1.7"/><path d="M11.5 9.5c1.5 0 2.5 1 2.5 2.5"/></svg>',
        'bolt'     => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M9 2 4 9h3l-1 5 5-7H8l1-5Z"/></svg>',
        'star'     => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="m8 2 1.7 3.7 4 .5-3 2.8.9 4L8 11l-3.6 2 .9-4-3-2.8 4-.5L8 2Z"/></svg>',
        'chart'    => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M2.5 13.5h11M4 11V7m3 4V4m3 7V8m3 3v-6"/></svg>',
        'tag'      => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M2.5 2.5h5l6 6-5 5-6-6v-5Z"/><circle cx="5.5" cy="5.5" r="0.8" fill="currentColor"/></svg>',
        'flag'     => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M3.5 13.5v-11M3.5 3.5h8l-1.5 2.5 1.5 2.5h-8"/></svg>',
        'cog'      => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><circle cx="8" cy="8" r="2"/><path d="M8 1.5v2M8 12.5v2M1.5 8h2M12.5 8h2M3.3 3.3l1.4 1.4M11.3 11.3l1.4 1.4M3.3 12.7l1.4-1.4M11.3 4.7l1.4-1.4"/></svg>',
        'loc'      => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M8 14s5-4.5 5-8a5 5 0 1 0-10 0c0 3.5 5 8 5 8Z"/><circle cx="8" cy="6" r="2"/></svg>',
        'cal'      => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><rect x="2.5" y="3.5" width="11" height="10" rx="1"/><path d="M2.5 6.5h11M5.5 2v3M10.5 2v3"/></svg>',
        'funnel'   => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M2.5 3.5h11l-4 5v5l-3-1.5V8.5l-4-5Z"/></svg>',
        'send'     => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="m2 14 12-6L2 2l2 6-2 6Zm2-6h6"/></svg>',
        'logout'   => '<svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M10 11l3-3-3-3M13 8H6M6 3H3v10h3"/></svg>',
    ];
    return $icons[$name] ?? '<svg class="ico" viewBox="0 0 16 16"></svg>';
}

function statusKind(string $s): string {
    $map = [
        'shortlisted' => 'ok',   'Shortlisted' => 'ok',
        'interview'   => 'info', 'Interview'   => 'info',
        'reviewed'    => 'warn', 'Reviewed'    => 'warn',
        'submitted'   => '',     'Submitted'   => '',
        'rejected'    => 'bad',  'Rejected'    => 'bad',
        'withdrawn'   => 'bad',  'Withdrawn'   => 'bad',
        'active'      => 'ok',   'Active'      => 'ok',
        'closed'      => '',     'Closed'      => '',
        'draft'       => 'warn', 'Draft'       => 'warn',
        'open'        => 'warn', 'Open'        => 'warn',
        'resolved'    => 'ok',   'Resolved'    => 'ok',
        'pending'     => 'warn', 'Pending'     => 'warn',
        'approved'    => 'ok',   'Approved'    => 'ok',
        'sent'        => '',     'Sent'        => '',
        'read'        => 'info', 'Read'        => 'info',
        'responded'   => 'ok',   'Responded'   => 'ok',
    ];
    return $map[$s] ?? '';
}

function pill(string $label, string $kind = '', bool $dot = true): string {
    $dotHtml = ($dot && $kind) ? '<i class="dot"></i>' : '';
    return "<span class=\"pill {$kind}\">{$dotHtml}" . htmlspecialchars($label) . '</span>';
}

function initials(string $name): string {
    $parts = explode(' ', trim($name));
    $init  = '';
    foreach (array_slice($parts, 0, 2) as $p) {
        $init .= mb_strtoupper(mb_substr($p, 0, 1));
    }
    return $init;
}
