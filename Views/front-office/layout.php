<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Security Lab', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/security-lab/Views/css/style.css">
</head>
<body class="front-theme">
<header class="topbar"><div class="bar-inner">
    <div class="brand"><span class="brand-mark" aria-hidden="true">✳</span><span>Security Lab<small>Your space to learn and experiment.</small></span></div>
    <nav class="nav" aria-label="Main navigation">
        <a href="../../index.php?action=home" style="color: inherit">Home</a>
        <?php if (!empty($_SESSION['user_id'])): ?>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <a href="../../index.php?action=admin" style="color: inherit">Admin panel</a>
            <?php else: ?>
                <a href="../../index.php?action=dashboard" style="color: inherit">My space</a>
            <?php endif; ?>
            <a href="../../index.php?action=logout" style="color: inherit">Log out</a>
        <?php else: ?>
            <a href="../../index.php?action=login" style="color: inherit">Sign in</a>
            <a href="../../index.php?action=register" style="color: inherit">Register</a>
        <?php endif; ?>
    </nav>
</div></header>
<main class="page">
    <?= $content ?? '' ?>
</main>
<footer class="footer"><span>Security Lab · Local practice only</span></footer>
</body>
</html>
