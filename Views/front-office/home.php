<?php
// TODO [6.3]: Integrate this view with the appropriate shared layout.
// TODO: Keep all application logic outside this view.
ob_start();
?>
<section class="card hero">
    <span class="hero-mark" aria-hidden="true">✳</span>
    <span class="eyebrow">Local PHP workshop</span>
    <h1>Security Lab</h1><p class="lede">Your space to learn and experiment.</p>
    <p>Practice authentication, sessions and web security one exercise at a time.</p>
    <?php // TODO [Partie 6.3]: Connect home behavior and real navigation to authentication state and role. The workshop's home route may redirect instead of displaying this optional view. ?>
    <div class="actions centered"><button class="button" type="button" disabled>Sign in</button><button class="button secondary" type="button" disabled>Register</button></div>

</section>

<?php 
    $content = ob_get_clean();
    $title= 'Home';

    require __DIR__ . '/layout.php';
?>
