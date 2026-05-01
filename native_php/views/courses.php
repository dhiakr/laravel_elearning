<h1 class="page-title">Courses</h1>
<div class="course-grid">
    <?php foreach ($courses as $course): ?>
        <article class="course-card">
            <span class="badge"><?= e($course['level']) ?></span>
            <h3><?= e($course['title']) ?></h3>
            <p><?= e($course['description']) ?></p>
            <p class="muted">
                <?= (int) $course['lesson_count'] ?> lessons ·
                <?= ((int) $course['price_cents']) === 0 ? 'Free' : '$' . number_format(((int) $course['price_cents']) / 100, 2) ?>
            </p>
            <a class="button ghost" href="<?= e(url('course', ['slug' => $course['slug']])) ?>">Open</a>
        </article>
    <?php endforeach; ?>
</div>
