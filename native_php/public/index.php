<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/Auth.php';

$route = $_GET['route'] ?? 'home';
$user = Auth::user();

try {
    match ($route) {
        'home' => home($user),
        'courses' => courses($user),
        'course' => course($user),
        'login' => login(),
        'register' => register(),
        'logout' => logout(),
        'dashboard' => dashboard(),
        'enroll' => enroll(),
        'toggle-progress' => toggleProgress(),
        'admin/courses' => adminCourses(),
        'admin/course-form' => adminCourseForm(),
        default => notFound(),
    };
} catch (PDOException $exception) {
    http_response_code(500);
    render('error', [
        'title' => 'Database error',
        'message' => 'Check your MySQL credentials and import native_php/database/schema.sql.',
        'details' => $exception->getMessage(),
    ]);
}

function home(?array $user): void
{
    $courses = Database::query(
        'SELECT c.*, u.name AS instructor_name
         FROM courses c
         LEFT JOIN users u ON u.id = c.instructor_id
         WHERE c.published = 1 AND c.is_featured = 1
         ORDER BY c.created_at DESC'
    )->fetchAll();

    render('home', compact('courses', 'user'));
}

function courses(?array $user): void
{
    $courses = Database::query(
        'SELECT c.*, u.name AS instructor_name,
            (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) AS lesson_count
         FROM courses c
         LEFT JOIN users u ON u.id = c.instructor_id
         WHERE c.published = 1
         ORDER BY c.created_at DESC'
    )->fetchAll();

    render('courses', compact('courses', 'user'));
}

function course(?array $user): void
{
    $slug = $_GET['slug'] ?? '';
    $course = Database::query(
        'SELECT c.*, u.name AS instructor_name
         FROM courses c
         LEFT JOIN users u ON u.id = c.instructor_id
         WHERE c.slug = ? AND c.published = 1
         LIMIT 1',
        [$slug]
    )->fetch();

    if (!$course) {
        notFound();
        return;
    }

    $lessons = Database::query(
        'SELECT l.*,
            COALESCE(lp.is_completed, 0) AS is_completed
         FROM lessons l
         LEFT JOIN lesson_progress lp ON lp.lesson_id = l.id AND lp.user_id = ?
         WHERE l.course_id = ?
         ORDER BY l.position ASC',
        [$user['id'] ?? 0, $course['id']]
    )->fetchAll();

    $enrollment = null;
    if ($user) {
        $enrollment = Database::query(
            'SELECT * FROM enrollments WHERE user_id = ? AND course_id = ? LIMIT 1',
            [$user['id'], $course['id']]
        )->fetch() ?: null;
    }

    render('course', compact('course', 'lessons', 'enrollment', 'user'));
}

function login(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf();
        if (Auth::attempt($_POST['email'] ?? '', $_POST['password'] ?? '')) {
            redirect('dashboard');
        }

        flash('error', 'Invalid email or password.');
    }

    render('login', ['user' => Auth::user()]);
}

function register(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf();
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            flash('error', 'Use a valid name, email, and password with at least 8 characters.');
        } else {
            try {
                $userId = Auth::register($name, $email, $password);
                Auth::loginById($userId);
                redirect('dashboard');
            } catch (PDOException) {
                flash('error', 'This email is already registered.');
            }
        }
    }

    render('register', ['user' => Auth::user()]);
}

function logout(): void
{
    Auth::logout();
    redirect('home');
}

function dashboard(): void
{
    $user = Auth::requireLogin();
    $courses = Database::query(
        'SELECT c.*, e.enrolled_at,
            (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) AS lesson_count,
            (SELECT COUNT(*)
             FROM lesson_progress lp
             JOIN lessons l ON l.id = lp.lesson_id
             WHERE l.course_id = c.id AND lp.user_id = e.user_id AND lp.is_completed = 1) AS completed_count
         FROM enrollments e
         JOIN courses c ON c.id = e.course_id
         WHERE e.user_id = ?
         ORDER BY e.enrolled_at DESC',
        [$user['id']]
    )->fetchAll();

    render('dashboard', compact('courses', 'user'));
}

function enroll(): void
{
    verify_csrf();
    $user = Auth::requireLogin();
    $courseId = (int) ($_POST['course_id'] ?? 0);
    $course = Database::query('SELECT slug FROM courses WHERE id = ? AND published = 1', [$courseId])->fetch();

    if (!$course) {
        notFound();
        return;
    }

    Database::query(
        'INSERT IGNORE INTO enrollments (user_id, course_id) VALUES (?, ?)',
        [$user['id'], $courseId]
    );
    flash('success', 'You are enrolled in this course.');

    redirect('course', ['slug' => $course['slug']]);
}

function toggleProgress(): void
{
    verify_csrf();
    $user = Auth::requireLogin();
    $lessonId = (int) ($_POST['lesson_id'] ?? 0);
    $lesson = Database::query(
        'SELECT l.id, l.course_id, c.slug
         FROM lessons l
         JOIN courses c ON c.id = l.course_id
         JOIN enrollments e ON e.course_id = c.id AND e.user_id = ?
         WHERE l.id = ?
         LIMIT 1',
        [$user['id'], $lessonId]
    )->fetch();

    if (!$lesson) {
        http_response_code(403);
        exit('Enroll before tracking progress.');
    }

    $progress = Database::query(
        'SELECT is_completed FROM lesson_progress WHERE user_id = ? AND lesson_id = ? LIMIT 1',
        [$user['id'], $lessonId]
    )->fetch();

    if ($progress && (int) $progress['is_completed'] === 1) {
        Database::query(
            'UPDATE lesson_progress SET is_completed = 0, completed_at = NULL WHERE user_id = ? AND lesson_id = ?',
            [$user['id'], $lessonId]
        );
    } else {
        Database::query(
            'INSERT INTO lesson_progress (user_id, lesson_id, is_completed, completed_at)
             VALUES (?, ?, 1, NOW())
             ON DUPLICATE KEY UPDATE is_completed = 1, completed_at = NOW()',
            [$user['id'], $lessonId]
        );
    }

    redirect('course', ['slug' => $lesson['slug']]);
}

function adminCourses(): void
{
    $user = Auth::requireInstructor();
    $params = [];
    $where = '';

    if ($user['role'] === 'instructor') {
        $where = 'WHERE c.instructor_id = ?';
        $params[] = $user['id'];
    }

    $courses = Database::query(
        "SELECT c.*, u.name AS instructor_name,
            (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) AS lesson_count
         FROM courses c
         LEFT JOIN users u ON u.id = c.instructor_id
         $where
         ORDER BY c.created_at DESC",
        $params
    )->fetchAll();

    render('admin_courses', compact('courses', 'user'));
}

function adminCourseForm(): void
{
    $user = Auth::requireInstructor();
    $course = null;
    $id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

    if ($id > 0) {
        $params = [$id];
        $ownerSql = '';
        if ($user['role'] === 'instructor') {
            $ownerSql = ' AND instructor_id = ?';
            $params[] = $user['id'];
        }

        $course = Database::query("SELECT * FROM courses WHERE id = ?$ownerSql LIMIT 1", $params)->fetch();
        if (!$course) {
            notFound();
            return;
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf();
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $level = $_POST['level'] ?? 'beginner';
        $priceCents = max(0, (int) round(((float) ($_POST['price'] ?? 0)) * 100));
        $published = isset($_POST['published']) ? 1 : 0;
        $featured = isset($_POST['is_featured']) ? 1 : 0;

        if ($title === '' || $description === '' || !in_array($level, ['beginner', 'intermediate', 'advanced'], true)) {
            flash('error', 'Title, description, and level are required.');
        } elseif ($course) {
            Database::query(
                'UPDATE courses
                 SET title = ?, description = ?, level = ?, price_cents = ?, published = ?, is_featured = ?
                 WHERE id = ?',
                [$title, $description, $level, $priceCents, $published, $featured, $course['id']]
            );
            flash('success', 'Course updated.');
            redirect('admin/courses');
        } else {
            Database::query(
                'INSERT INTO courses (instructor_id, title, slug, description, level, price_cents, published, is_featured)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [$user['id'], $title, slugify($title), $description, $level, $priceCents, $published, $featured]
            );
            flash('success', 'Course created.');
            redirect('admin/courses');
        }
    }

    render('admin_course_form', compact('course', 'user'));
}

function notFound(): void
{
    http_response_code(404);
    render('error', [
        'user' => Auth::user(),
        'title' => 'Page not found',
        'message' => 'The page or course you requested does not exist.',
        'details' => null,
    ]);
}
