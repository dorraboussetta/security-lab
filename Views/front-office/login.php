<?php
// TODO [4.4]: Integrate this view with the appropriate shared layout.
// TODO: Keep all application logic outside this view.
ob_start();
?>
<section class="card auth-card">
    <span class="eyebrow">02 / Login</span>
    <h1>Welcome back</h1>
    <p class="lede">Sign in to your account.</p>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <div><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($_GET['registered'])): ?>
        <div class="alert alert-success">Account created successfully, you can now log in.</div>
    <?php endif; ?>
    <?php // TODO [5.2]: Connect submission to your routing. 
    ?>
    <?php // TODO [Partie 7.4]: Add a CSRF hidden field once token generation is implemented. 
    ?>
    <form method="POST" action="../../index.php?action=login">
        <div class="field">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" placeholder="you@example.com">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" placeholder="Enter a test password">
        </div>
        <button class="button" type="submit" disabled>Sign in</button>
    </form>
    <?php // TODO [Partie 4.4]: Connect the registration link. 
    ?>
    <p class="switch-text">Don't have an account? <span class="link-look">Register</span></p>
</section>

<?php
$content = ob_get_clean();
$title = 'Log In - Security Lab';
require __DIR__ . '/layout.php';
?>