<?php
// TODO [Extension]: Integrate this view with the appropriate shared layout.
// TODO: Keep all application logic outside this view.

ob_start();
?>
<?php // TODO [Extension]: Require authentication and enforce account ownership before rendering or updating. Prevent direct access in the finished lab. ?>
<section class="card auth-card">
    <span class="eyebrow">04 / Profile</span>
    <h1>Edit profile</h1><p class="lede">A simple form for practicing safe updates.</p>
    <?php // TODO [Extension]: Render real success and error messages; escape dynamic text. ?>

    <?php // TODO [Extension]: Set form action and HTTP method, and connect submission to your routing. ?>
    <?php // TODO [Partie 7.4]: Add a CSRF hidden field once token generation is implemented. ?>
    <form>
        <?php // TODO [Extension / Partie 7.3]: Populate current or previously submitted data and escape output, including textarea content. ?>
        <div class="field">
    <label for="username">Username</label>
    <input id="username" name="username" type="text" placeholder="Username">
</div>
        <div class="field">
    <label for="email">Email address</label>
    <input id="email" name="email" type="email" placeholder="you@example.com">
</div>
        <div class="field"><label for="bio">Biography</label><textarea id="bio" name="bio" rows="4" placeholder="A few words about you"></textarea></div>
        <button class="button" type="submit" disabled>Save changes</button>
    </form>
    <?php // TODO [Extension]: Connect cancel/back navigation. ?>
    <p class="switch-text"><span class="link-look">Back to profile</span></p>
</section>

<?php 
$content = ob_get_clean();
$title = 'Edit Profile';
require __DIR__ . '/layout.php';
?>
