<?php
// TODO [Partie 3.4]: Implement the shared layout and dynamic title/content variables.
// TODO [Partie 7.3]: Escape dynamic values in their proper HTML contexts.
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Front office layout | Security Lab</title>
    <link rel="stylesheet" href="Views/css/style.css">
</head>
<body class="front-theme">
<header class="topbar"><div class="bar-inner">
    <div class="brand"><span class="brand-mark" aria-hidden="true">✳</span><span>Security Lab<small>Your space to learn and experiment.</small></span></div>
    <nav class="nav" aria-label="Main navigation">
        <?php // TODO [Partie 3.3 / 6.3]: Implement real navigation and authentication-aware links. ?>
        <span>Home</span><span>Sign in</span><span>Register</span>
    </nav>
</div></header>
<main class="page">
    <?php // TODO [Partie 3.4 / 6.2]: Display the content supplied by the selected view. ?>
</main>
<footer class="footer"><span>Security Lab · Local practice only</span></footer>
</body>
</html>
