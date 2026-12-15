<?php
// Annex B: back-office layout.
// Expects $title (string), $content (HTML), $activePage (string), and $user (UserModel).
$activePage = $activePage ?? 'dashboard';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Admin Panel', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="Views/css/style.css">
</head>
<body class="admin-theme">
<header class="topbar admin-topbar"><div class="bar-inner">
    <div class="brand"><span class="brand-mark" aria-hidden="true">✳</span><span>Security Lab<small>Back office · <?= htmlspecialchars($title ?? 'Admin Panel', ENT_QUOTES, 'UTF-8') ?></small></span></div>
    <nav class="nav" aria-label="Main navigation">
        <a href="index.php?action=admin" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>" style="color: inherit; font-weight: <?= $activePage === 'dashboard' ? '700' : '400' ?>" <?= $activePage === 'dashboard' ? 'aria-current="page"' : '' ?>>Dashboard</a>
        <a href="index.php?action=admin" class="<?= $activePage === 'users' ? 'active' : '' ?>" style="color: inherit; font-weight: <?= $activePage === 'users' ? '700' : '400' ?>" <?= $activePage === 'users' ? 'aria-current="page"' : '' ?>>Users</a>
        <a href="index.php?action=dashboard" style="color: inherit">Front office</a>
        <span><?= htmlspecialchars($user->getUsername() ?? '', ENT_QUOTES, 'UTF-8') ?> · Administrator</span>
        <a href="index.php?action=logout" style="color: inherit">Log out</a>
    </nav>
</div></header>
<main class="page">
    <?= $content ?? ''?>
</main>
<footer class="footer"><span>Security Lab · Local practice only</span></footer>
</body>
</html>
