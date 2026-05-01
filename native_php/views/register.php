<section class="form-panel">
    <h1>Create Account</h1>
    <form method="post" action="<?= e(url('register')) ?>">
        <?= csrf_field() ?>
        <label class="field">
            Name
            <input type="text" name="name" required autocomplete="name">
        </label>
        <label class="field">
            Email
            <input type="email" name="email" required autocomplete="email">
        </label>
        <label class="field">
            Password
            <input type="password" name="password" required minlength="8" autocomplete="new-password">
        </label>
        <button type="submit">Register</button>
    </form>
</section>
