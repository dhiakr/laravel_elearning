<section class="panel">
    <span class="badge"><?= e($course['level']) ?></span>
    <h1 class="page-title"><?= e($course['title']) ?></h1>
    <p><?= e($course['description']) ?></p>
    <p class="muted">Instructor: <?= e($course['instructor_name'] ?? 'LearnBridge') ?></p>

    <?php if ($user && $enrollment): ?>
        <p class="alert success">You are enrolled.</p>
    <?php elseif ($user): ?>
        <form method="post" action="<?= e(url('enroll')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="course_id" value="<?= (int) $course['id'] ?>">
            <button type="submit">Enroll now</button>
        </form>
    <?php else: ?>
        <p><a class="button" href="<?= e(url('login')) ?>">Login to enroll</a></p>
    <?php endif; ?>
</section>

<h2>Lessons</h2>
<div class="lesson-list">
    <?php foreach ($lessons as $lesson): ?>
        <article class="lesson">
            <div>
                <h3><?= (int) $lesson['position'] ?>. <?= e($lesson['title']) ?></h3>
                <p><?= e($lesson['content']) ?></p>
                <p class="muted"><?= (int) $lesson['duration_minutes'] ?> minutes<?= $lesson['is_preview'] ? ' · Preview' : '' ?></p>
            </div>
            <?php if ($user && $enrollment): ?>
                <form method="post" action="<?= e(url('toggle-progress')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="lesson_id" value="<?= (int) $lesson['id'] ?>">
                    <button class="<?= $lesson['is_completed'] ? 'secondary' : '' ?>" type="submit">
                        <?= $lesson['is_completed'] ? 'Completed' : 'Mark done' ?>
                    </button>
                </form>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>
