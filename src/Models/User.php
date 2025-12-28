<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class User extends BaseModel
{
    public static function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = self::db()->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public static function create(string $name, string $email, string $passwordHash): int
    {
        $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
        $stmt = self::db()->prepare($sql);
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $passwordHash,
        ]);

        return (int) self::db()->lastInsertId();
    }

    public static function updateLastLogin(int $id): void
    {
        $sql = "UPDATE users SET last_login_at = NOW() WHERE id = :id";
        $stmt = self::db()->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    public static function findById(int $id): ?array
    {
        $stmt = self::db()->prepare("SELECT * FROM users WHERE id=:id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $u = $stmt->fetch(PDO::FETCH_ASSOC);
        return $u ?: null;
    }

    public static function updateProfile(int $id, string $name, ?string $bio): void
    {
        $stmt = self::db()->prepare("UPDATE users SET name=:name, bio=:bio WHERE id=:id");
        $stmt->execute([
            'id' => $id,
            'name' => $name,
            'bio' => $bio,
        ]);
    }

    public static function updateAvatar(int $id, string $avatarPath): void
    {
        $stmt = self::db()->prepare("UPDATE users SET avatar=:avatar WHERE id=:id");
        $stmt->execute([
            'id' => $id,
            'avatar' => $avatarPath,
        ]);
    }

    public static function stats(int $id): array
    {
        // Lògica “complexa” explicada:
        // - Agreguem estadístiques a nivell d’usuari (posts totals, publicats, vistes totals)
        // - LEFT JOIN per si encara no té posts
        $sql = "
            SELECT
            COUNT(p.id) AS total_posts,
            SUM(CASE WHEN p.status='published' THEN 1 ELSE 0 END) AS published_posts,
            COALESCE(SUM(p.views_count), 0) AS total_views
            FROM users u
            LEFT JOIN posts p ON p.author_id = u.id
            WHERE u.id = :id
            GROUP BY u.id
        ";
        $stmt = self::db()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: ['total_posts' => 0, 'published_posts' => 0, 'total_views' => 0];
    }

}
