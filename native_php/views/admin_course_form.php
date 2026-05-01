<section class="form-panel">
    <h1><?= $course ? 'Edit Course' : 'New Course' ?></h1>
    <form method="post" action="<?= e(url('admin/course-form')) ?>">
        <?= csrf_field() ?>
        <?php if ($course): ?>
            <input type="hidden" name="id" value="<?= (int) $course['id'] ?>">
        <?php endif; ?>
        <label class="field">
            Title
            <input type="text" name="title" required value="<?= e($course['title'] ?? '') ?>">
        </label>
        <label class="field">
            Description
            <textarea name="description" required><?= e($course['description'] ?? '') ?></textarea>
        </label>
        <label class="field">
            Level
            <select name="level" required>
                <?php foreach (['beginner', 'intermediate', 'advanced'] as $level): ?>
                    <option value="<?= e($level) ?>" <?= (($course['level'] ?? 'beginner') === $level) ? 'selected' : '' ?>>
                        <?= e(ucfirst($level)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="field">
            Price
            <input type="number" step="0.01" min="0" name="price" value="<?= isset($course['price_cents']) ? number_format(((int) $course['price_cents']) / 100, 2, '.', '') : '0.00' ?>">
        </label>
        <label>
            <input type="checkbox" name="published" <?= !empty($course['published']) ? 'checked' : '' ?>>
            Published
        </label>
        <br>
        <label>
            <input type="checkbox" name="is_featured" <?= !empty($course['is_featured']) ? 'checked' : '' ?>>
            Featured
        </label>
        <p><button type="submit">Save course</button></p>
    </form>
</section>
