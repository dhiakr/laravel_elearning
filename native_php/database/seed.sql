USE learnbridge;

INSERT INTO users (id, name, email, password_hash, role) VALUES
  (1, 'Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
  (2, 'Maya Instructor', 'instructor@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'instructor'),
  (3, 'Student User', 'student@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student')
ON DUPLICATE KEY UPDATE name = VALUES(name), role = VALUES(role);

INSERT INTO courses (id, instructor_id, title, slug, description, level, price_cents, published, is_featured) VALUES
  (1, 2, 'PHP Native Foundations', 'php-native-foundations', 'Build secure PHP pages with sessions, PDO, forms, and clean separation between routes and views.', 'beginner', 0, 1, 1),
  (2, 2, 'MySQL for Web Applications', 'mysql-for-web-applications', 'Design relational tables for courses, lessons, enrollments, and progress tracking.', 'intermediate', 4900, 1, 1),
  (3, 2, 'Migrating PHP to Laravel', 'migrating-php-to-laravel', 'Move native PHP features into Laravel routes, controllers, models, and Blade views while keeping the same database.', 'advanced', 9900, 1, 1)
ON DUPLICATE KEY UPDATE title = VALUES(title), description = VALUES(description), published = VALUES(published);

INSERT INTO lessons (course_id, title, position, content, video_url, duration_minutes, is_preview) VALUES
  (1, 'Project Structure', 1, 'Create a public entry point, configuration files, helper functions, and reusable views.', NULL, 12, 1),
  (1, 'Secure Forms', 2, 'Use CSRF tokens, password hashing, and prepared statements for database writes.', NULL, 20, 0),
  (2, 'Schema Design', 1, 'Normalize users, courses, lessons, enrollments, and progress into separate tables.', NULL, 18, 1),
  (2, 'Indexes and Constraints', 2, 'Use unique keys and foreign keys to protect application data.', NULL, 25, 0),
  (3, 'Mapping Native Code to Laravel', 1, 'Move routing into web.php, queries into Eloquent models, and HTML into Blade templates.', NULL, 22, 1),
  (3, 'Shared Database Migration Plan', 2, 'Run Laravel against the existing MySQL database before moving each feature.', NULL, 28, 0)
ON DUPLICATE KEY UPDATE content = VALUES(content), duration_minutes = VALUES(duration_minutes);
