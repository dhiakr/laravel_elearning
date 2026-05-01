<section class="form-panel">
    <h1>Login</h1>
    <form method="post" action="<?= e(url('login')) ?>">
        <?= csrf_field() ?>
        <label class="field">
            Email
            <input type="email" name="email" required autocomplete="email">
        </label>
        <label class="field">
            Password
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        <button type="submit">Login</button>
    </form>
    <p class="muted">Seed accounts use password: <strong>password</strong></p>
</section>
