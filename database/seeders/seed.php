<?php
declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Core\Database;
use Faker\Factory;

$pdo = Database::pdo();
$faker = Factory::create('en_US');

// Netegem taules per repetir seeds sense errors
// Lògica “complexa”: desactivem FK checks per poder truncar en ordre lliure.
$pdo->exec('SET FOREIGN_KEY_CHECKS=0');
$pdo->exec('TRUNCATE TABLE posts');
$pdo->exec('TRUNCATE TABLE users');
$pdo->exec('SET FOREIGN_KEY_CHECKS=1');

$users = [
    ['Admin User', 'admin@blog.com', 'Admin123!'],
    ['John Doe', 'john@blog.com', 'User123!'],
    ['Jane Smith', 'jane@blog.com', 'User123!'],
    ['Guest User', 'guest@blog.com', 'Guest123!'],
];

// +1 usuari extra mínim (per arribar a 5)
$users[] = ['Mike Writer', 'mike@blog.com', 'User123!'];

$userIds = [];
$stmtUser = $pdo->prepare("INSERT INTO users (name, email, password, bio) VALUES (:name, :email, :password, :bio)");

foreach ($users as [$name, $email, $plain]) {
    $stmtUser->execute([
        'name' => $name,
        'email' => $email,
        'password' => password_hash($plain, PASSWORD_DEFAULT),
        'bio' => $faker->sentence(12),
    ]);
    $userIds[] = (int)$pdo->lastInsertId();
}

// Helpers per slug
function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? $text;
    return trim($text, '-');
}

$stmtPost = $pdo->prepare("
    INSERT INTO posts (title, slug, content, excerpt, author_id, status, views_count, published_at)
    VALUES (:title, :slug, :content, :excerpt, :author_id, :status, :views_count, :published_at)
");

// 15 posts per paginació
for ($i = 0; $i < 15; $i++) {
    $title = $faker->sentence(6);
    $slugBase = slugify($title);
    $slug = $slugBase . '-' . $faker->unique()->numberBetween(1000, 9999);

    $content = "<p>" . implode("</p><p>", $faker->paragraphs(6)) . "</p>";
    $status = $faker->randomElement(['draft', 'published']);

    $publishedAt = $status === 'published'
        ? $faker->dateTimeBetween('-60 days', 'now')->format('Y-m-d H:i:s')
        : null;

    $stmtPost->execute([
        'title' => $title,
        'slug' => $slug,
        'content' => $content,
        'excerpt' => mb_substr(strip_tags($content), 0, 180),
        'author_id' => $faker->randomElement($userIds),
        'status' => $status,
        'views_count' => $faker->numberBetween(0, 500),
        'published_at' => $publishedAt,
    ]);
}

echo "Seed complet ✅\n";
echo "Login prova: admin@blog.com / Admin123!\n";
