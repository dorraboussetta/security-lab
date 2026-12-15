<?php
// TODO [5.3]: Integrate this view with the appropriate shared layout.
// TODO: Keep all application logic outside this view.
ob_start();
?>
<?php // TODO [Partie 5.3 / 6.3]: Ensure this view is rendered only after the proper access checks. Prevent direct access to protected views in the finished lab. ?>
<section class="card wide-card">
    <span class="eyebrow">03 / Front office</span>
    <div class="profile-head"><div class="avatar" aria-hidden="true">—</div><div><h1>Welcome!</h1><p class="lede">Your personal space.</p></div><span class="role-tag">—</span></div>

    <?php // TODO [Partie 5.3 / 7.3]: Populate empty fields with the current user's data and escape output. ?>
    <dl class="details"><div><dt>ID</dt><dd>—</dd></div><div><dt>Username</dt><dd>—</dd></div><div><dt>Email</dt><dd>—</dd></div><div><dt>Member since</dt><dd>—</dd></div><div><dt>Biography</dt><dd>—</dd></div></dl>
    <div class="actions">
        <?php // TODO [Extension]: Connect Edit Profile navigation. ?>
        <button class="button" type="button" disabled>Edit profile</button>
        <?php // TODO [Partie 5.2 / 5.5]: Connect logout to the session destruction exercise. ?>
        <button class="button secondary" type="button" disabled>Log out</button>
    </div>
</section>

<?php 
$content = ob_get_clean();
$title = 'User Space';
require __DIR__ . '/layout.php';
?>
