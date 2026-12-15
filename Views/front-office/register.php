<?php
// TODO [4.2]: Integrate this view with the appropriate shared layout.
// TODO: Keep all application logic outside this view.
ob_start();
?>
<section class="card auth-card">
    <span class="eyebrow">01 / Register</span>
    <h1>Create an account</h1><p class="lede">A fresh start for your local practice.</p>
    <?php // TODO [Partie 4.2]: Render real success and error messages; escape dynamic text. ?>

    <?php // TODO [Partie 4.2 / 4.3]: Set form action and HTTP method, and connect submission to your routing. ?>
    <?php // TODO [Partie 7.4]: Add a CSRF hidden field once token generation is implemented. ?>
    <form>
        <?php // TODO [Partie 4.2]: Restore previous non-password values and escape them. Add form constraints as you study validation. ?>
        <div class="field">
    <label for="username">Username</label>
    <input id="username" name="username" type="text" placeholder="e.g. Alice">
</div>
        <div class="field">
    <label for="email">Email address</label>
    <input id="email" name="email" type="email" placeholder="you@example.com">
</div>
        <div class="field">
    <label for="password">Password</label>
    <input id="password" name="password" type="password" placeholder="Enter a test password">
</div>
        <div class="field">
    <label for="password_confirm">Confirm password</label>
    <input id="password_confirm" name="password_confirm" type="password" placeholder="Repeat your test password">
</div>
        <button class="button" type="submit" disabled>Create account</button>
    </form>
    <?php // TODO [Partie 4.2]: Connect the login link. ?>
    <p class="switch-text">Already have an account? <span class="link-look">Sign in</span></p>
</section>

<?php 
$content = ob_get_clean();
$title = 'Register';
require __DIR__ . '/layout.php';
?>
