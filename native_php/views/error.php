<section class="panel">
    <h1><?= e($title ?? 'Error') ?></h1>
    <p><?= e($message ?? 'Something went wrong.') ?></p>
    <?php if (!empty($details)): ?>
        <pre><?= e($details) ?></pre>
    <?php endif; ?>
    <p><a class="button ghost" href="<?= e(url('home')) ?>">Back home</a></p>
</section>
