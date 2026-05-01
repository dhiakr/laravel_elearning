<section class="hero">
    <div>
        <h1>Learn backend development through practical courses.</h1>
        <p class="muted">A native PHP e-learning app built with a clean MySQL schema so features can move into Laravel gradually.</p>
        <p>
            <a class="button" href="<?= e(url('courses')) ?>">Browse courses</a>
            <?php if (!$user): ?>
                <a class="button secondary" href="<?= e(url('register')) ?>">Create account</a>
            <?php endif; ?>
        </p>
    </div>
    <div class="panel">
        <h2>Migration Strategy</h2>
        <p>Keep users, courses, lessons, enrollments, and progress in one database. Move one route at a time from native PHP into Laravel.</p>
    </div>
</section>

<h2>Featured Courses</h2>
<div class="course-grid">
    <?php foreach ($courses as $course): ?>
        <article class="course-card">
            <span class="badge"><?= e($course['level']) ?></span>
            <h3><?= e($course['title']) ?></h3>
            <p><?= e($course['description']) ?></p>
            <p class="muted">By <?= e($course['instructor_name'] ?? 'LearnBridge') ?></p>
            <a class="button ghost" href="<?= e(url('course', ['slug' => $course['slug']])) ?>">View course</a>
        </article>
    <?php endforeach; ?>
</div>
