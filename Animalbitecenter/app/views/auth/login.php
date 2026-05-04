<h2 class="page-title">Log In</h2>
<p class="page-subtitle">Please sign in to access the system.</p>

<?php if (!empty($error)): ?>
    <div class="alert"><?= htmlspecialchars((string) $error) ?></div>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars($basePath) ?>/login">
    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button class="btn btn-primary" type="submit">Log In</button>
</form>


