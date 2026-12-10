<?php
// TODO [3.4 / 6.2]: Integrate this view with the appropriate shared layout.
// TODO: Keep all application logic outside this view.
?>
<?php // TODO [Partie 6.3]: Require the admin role before rendering this view. Prevent direct access to protected views in the finished lab. ?>
<section class="admin-content">
    <div class="section-head"><div><span class="eyebrow">05 / Back office</span><h1>Admin dashboard</h1><p class="lede">Account overview</p></div><span class="role-tag admin-role">Administrator</span></div>

    <?php // TODO [Partie 6.2]: Display real totals returned by the controller. ?>
    <div class="stats"><div class="card stat"><span>Total accounts</span><strong>—</strong></div><div class="card stat"><span>Regular users</span><strong>—</strong></div><div class="card stat"><span>Administrators</span><strong>—</strong></div></div>
    <section class="card table-card"><h2>All users</h2>
    <?php // TODO [Partie 6.2 / 7.3]: Iterate over real users and escape dynamic values. Never display passwords. ?>
    <div class="table-scroll"><table><thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Created at</th></tr></thead><tbody>



    </tbody></table></div></section>
    <div class="actions"><?php // TODO [Partie 5.2 / 5.5]: Connect logout to the session destruction exercise. ?>
        <button class="button secondary" type="button" disabled>Log out</button></div>
</section>
