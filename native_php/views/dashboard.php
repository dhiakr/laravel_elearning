<h1 class="page-title">My Learning</h1>

<?php if (!$courses): ?>
    <section class="panel">
        <p>You are not enrolled in any courses yet.</p>
        <a class="button" href="<?= e(url('courses')) ?>">Find a course</a>
    </section>
<?php endif; ?>

<div class="course-grid">
    <?php foreach ($courses as $course): ?>
        <?php
            $lessonCount = (int) $course['lesson_count'];
            $completedCount = (int) $course['completed_count'];
            $percent = $lessonCount > 0 ? (int) round(($completedCount / $lessonCount) * 100) : 0;
        ?>
        <article class="course-card">
            <h3><?= e($course['title']) ?></h3>
            <p class="muted"><?= $completedCount ?> of <?= $lessonCount ?> lessons completed</p>
            <div class="progress" aria-label="Progress">
                <span style="width: <?= $percent ?>%"></span>
            </div>
            <p><strong><?= $percent ?>%</strong> complete</p>
            <a class="button ghost" href="<?= e(url('course', ['slug' => $course['slug']])) ?>">Continue</a>
        </article>
    <?php endforeach; ?>
</div>
