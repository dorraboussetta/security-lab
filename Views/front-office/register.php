<?php
// TODO [4.2]: Integrate this view with the appropriate shared layout.
ob_start();
$old = $old ?? [];

?>
<section class="card auth-card">
    <span class="eyebrow">01 / Register</span>
    <h1>Create an account</h1>
    <p class="lede">A fresh start for your local practice.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <div><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>


    <?php // TODO [4.3]: Set form action and HTTP method, and connect submission to your routing. 
    ?>
    <?php // TODO [Partie 7.4]: Add a CSRF hidden field once token generation is implemented. 
    ?>
    <form method="POST" action="../../index.php?action=register">
        <?php // TODO [Partie 4.2]: Restore previous non-password values and escape them. Add form constraints as you study validation. 
        ?>
        <div class="field">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" placeholder="e.g. Alice" required value="<?= htmlspecialchars($old['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="field">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" placeholder="you@example.com" required value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" placeholder="Enter a test password" required autocomplete="new-password">
        </div>
        <div class="field">
            <label for="password_confirm">Confirm password</label>
            <input id="password_confirm" name="password_confirm" type="password" placeholder="Repeat your test password" required autocomplete="new-password">
        </div>
        <button class="button" type="submit" disabled>Create account</button>
    </form>
    <p class="switch-text">Already have an account? <span class="link-look"><a href="../../index.php?action=login">Sign in</a> </span></p>
</section>

<?php
$content = ob_get_clean();
$title = 'Register';
require __DIR__ . '/layout.php';
?>