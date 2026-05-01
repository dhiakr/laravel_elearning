<div class="hero">
    <div>
        <h1 class="page-title">Manage Courses</h1>
        <p class="muted">Create and publish courses in native PHP while Laravel reads the same records.</p>
    </div>
    <p><a class="button" href="<?= e(url('admin/course-form')) ?>">New course</a></p>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Course</th>
            <th>Level</th>
            <th>Lessons</th>
            <th>Status</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($courses as $course): ?>
        <tr>
            <td><?= e($course['title']) ?></td>
            <td><?= e($course['level']) ?></td>
            <td><?= (int) $course['lesson_count'] ?></td>
            <td><?= $course['published'] ? 'Published' : 'Draft' ?></td>
            <td><a href="<?= e(url('admin/course-form', ['id' => $course['id']])) ?>">Edit</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
