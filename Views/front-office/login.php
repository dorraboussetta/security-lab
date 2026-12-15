<?php
// TODO [4.4]: Integrate this view with the appropriate shared layout.
// TODO: Keep all application logic outside this view.
ob_start();
?>
<section class="card auth-card">
    <span class="eyebrow">02 / Login</span>
    <h1>Welcome back</h1><p class="lede">Sign in to your account.</p>
    <?php // TODO [Partie 4.4 / 5.2]: Render real success and error messages; escape dynamic text. ?>

    <?php // TODO [Partie 4.4]: Display the successful registration message. ?>
    <?php // TODO [Partie 4.4 / 5.2]: Set form action and HTTP method, and connect submission to your routing. ?>
    <?php // TODO [Partie 7.4]: Add a CSRF hidden field once token generation is implemented. ?>
    <form>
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
    <?php // TODO [Partie 4.4]: Connect the registration link. ?>
    <p class="switch-text">Don't have an account? <span class="link-look">Register</span></p>
</section>

<?php 
$content = ob_get_clean();
$title = 'Login';
require __DIR__ . '/layout.php';
?>
