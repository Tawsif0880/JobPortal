<?php
require_once BASE_PATH . '/app/views/layouts/icons.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$role     = $_SESSION['role']    ?? 'guest';
$userName = $_SESSION['name']    ?? '';
$userSub  = $_SESSION['email']   ?? '';
$userPic  = $_SESSION['profile_pic'] ?? null;
$userInit = initials($userName ?: 'U');

$navMap = [
    'seeker' => [
        'label' => 'Job Seeker',
        'items' => [
            ['icon' => 'home',     'label' => 'Dashboard',    'href' => 'seeker/dashboard'],
            ['icon' => 'search',   'label' => 'Browse Jobs',  'href' => 'seeker/jobs'],
            ['icon' => 'paper',    'label' => 'Applications', 'href' => 'seeker/applications'],
            ['icon' => 'bookmark', 'label' => 'Saved',        'href' => 'seeker/bookmarks'],
            ['icon' => 'bolt',     'label' => 'Alerts',       'href' => 'seeker/alerts'],
            ['icon' => 'msg',      'label' => 'Messages',     'href' => 'seeker/messages'],
            ['icon' => 'user',     'label' => 'Profile',      'href' => 'seeker/profile'],
        ],
    ],
    'employer' => [
        'label' => 'Employer',
        'items' => [
            ['icon' => 'home',  'label' => 'Dashboard',  'href' => 'employer/dashboard'],
            ['icon' => 'bag',   'label' => 'Jobs',        'href' => 'employer/jobs'],
            ['icon' => 'users', 'label' => 'Applicants', 'href' => 'employer/applicants'],
            ['icon' => 'star',  'label' => 'Shortlisted','href' => 'employer/shortlisted'],
            ['icon' => 'chart', 'label' => 'Analytics',  'href' => 'employer/analytics'],
            ['icon' => 'msg',   'label' => 'Messages',   'href' => 'employer/messages'],
            ['icon' => 'user',  'label' => 'Company',    'href' => 'employer/profile'],
        ],
    ],
    'recruiter' => [
        'label' => 'Recruiter',
        'items' => [
            ['icon' => 'home',   'label' => 'Dashboard',        'href' => 'recruiter/dashboard'],
            ['icon' => 'users',  'label' => 'Clients',          'href' => 'recruiter/clients'],
            ['icon' => 'bag',    'label' => 'Jobs',             'href' => 'recruiter/jobs'],
            ['icon' => 'search', 'label' => 'Candidate Search', 'href' => 'recruiter/search-seekers'],
            ['icon' => 'send',   'label' => 'Outreach',         'href' => 'recruiter/outreach'],
            ['icon' => 'msg',    'label' => 'Messages',         'href' => 'recruiter/messages'],
            ['icon' => 'funnel', 'label' => 'Pipeline',         'href' => 'recruiter/pipeline'],
            ['icon' => 'chart',  'label' => 'Analytics',        'href' => 'recruiter/analytics'],
            ['icon' => 'user',   'label' => 'Profile',          'href' => 'recruiter/profile'],
        ],
    ],
    'admin' => [
        'label' => 'Administrator',
        'items' => [
            ['icon' => 'home',  'label' => 'Dashboard',   'href' => 'admin/dashboard'],
            ['icon' => 'bag',   'label' => 'Employers',   'href' => 'admin/employers'],
            ['icon' => 'users', 'label' => 'Recruiters',  'href' => 'admin/recruiters'],
            ['icon' => 'user',  'label' => 'Seekers',     'href' => 'admin/seekers'],
            ['icon' => 'tag',   'label' => 'Categories',  'href' => 'admin/categories'],
            ['icon' => 'paper', 'label' => 'Jobs',        'href' => 'admin/jobs'],
            ['icon' => 'flag',  'label' => 'Complaints',  'href' => 'admin/complaints'],
            ['icon' => 'chart', 'label' => 'Analytics',   'href' => 'admin/analytics'],
        ],
    ],
];

$nav        = $navMap[$role] ?? ['label' => '', 'items' => []];
$activeItem = $activeNav ?? '';
$crumb      = $topCrumb  ?? strtoupper($role);
$title      = $pageTitle ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="base-url" content="<?= base_url() ?>">
  <title><?= htmlspecialchars($title ?: 'JobPortal') ?></title>
  <link rel="stylesheet" href="<?= base_url('public/css/main.css') ?>">
</head>
<body>
<div class="jp">

  <!-- Sidebar -->
  <aside class="jp-sb">
    <div class="jp-sb-brand">
      <div class="mark">jp</div>
      <span>JobPortal</span>
    </div>
    <div class="jp-sb-role"><?= htmlspecialchars($nav['label']) ?></div>

    <?php foreach ($nav['items'] as $item): ?>
      <?php $isActive = ($item['label'] === $activeItem); ?>
      <a href="<?= base_url($item['href']) ?>" class="jp-sb-item<?= $isActive ? ' active' : '' ?>">
        <?= ico($item['icon']) ?>
        <span><?= htmlspecialchars($item['label']) ?></span>
        <?php
          // Badges
          $badge = null;
          if ($role === 'seeker') {
              if ($item['label'] === 'Messages')     $badge = $_SESSION['badge_messages']     ?? null;
              if ($item['label'] === 'Applications') $badge = $_SESSION['badge_applications'] ?? null;
          } elseif ($role === 'employer') {
              if ($item['label'] === 'Applicants') $badge = $_SESSION['badge_applicants'] ?? null;
          } elseif ($role === 'recruiter') {
              if ($item['label'] === 'Outreach') $badge = $_SESSION['badge_outreach'] ?? null;
              if ($item['label'] === 'Messages') $badge = $_SESSION['badge_messages']  ?? null;
          } elseif ($role === 'admin') {
              if ($item['label'] === 'Complaints') $badge = $_SESSION['badge_complaints'] ?? null;
              if ($item['label'] === 'Employers')  $badge = $_SESSION['badge_approvals']  ?? null;
          }
          if ($badge): ?>
          <span class="jp-sb-badge"><?= (int)$badge ?></span>
        <?php endif; ?>
      </a>
    <?php endforeach; ?>

    <div class="jp-sb-spacer"></div>

    <div class="jp-sb-user">
      <div class="av">
        <?php if ($userPic): ?>
          <img src="<?= base_url('public/uploads/profile_pics/' . htmlspecialchars($userPic)) ?>" alt="">
        <?php else: ?>
          <?= htmlspecialchars($userInit) ?>
        <?php endif; ?>
      </div>
      <div style="min-width:0">
        <div class="name"><?= htmlspecialchars($userName) ?></div>
        <div class="sub"><?= htmlspecialchars($userSub) ?></div>
      </div>
    </div>
  </aside>

  <!-- Main -->
  <div class="jp-main">
    <!-- Topbar -->
    <header class="jp-top">
      <?php if ($crumb): ?>
        <div class="crumb"><?= htmlspecialchars($crumb) ?></div>
      <?php endif; ?>
      <?php if ($title): ?>
        <h1><?= htmlspecialchars($title) ?></h1>
      <?php endif; ?>
      <div class="jp-top-search" style="margin-left:16px">
        <?= ico('search') ?><span>Search…</span>
      </div>
      <div class="jp-top-right">
        <?php if (isset($topRight)) echo $topRight; ?>
        <a href="<?= base_url('auth/logout') ?>" class="btn ghost icon" title="Logout"><?= ico('logout') ?></a>
        <button class="btn icon ghost"><?= ico('bell') ?></button>
      </div>
    </header>

    <!-- Page content starts here -->
    <div class="jp-content">
