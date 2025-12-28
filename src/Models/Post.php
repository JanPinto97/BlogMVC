<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class Post extends BaseModel
{
    public static function latestPublished(int $limit = 6): array
    {
        $sql = "SELECT p.*, u.name AS author_name
                FROM posts p
                JOIN users u ON u.id = p.author_id
                WHERE p.status = 'published'
                ORDER BY p.published_at DESC, p.id DESC
                LIMIT :lim";

        $stmt = self::db()->prepare($sql);
        // bindValue amb PDO::PARAM_INT perquè LIMIT no accepta string en alguns entorns
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function paginatePublished(int $page, int $perPage): array
    {
        // Lògica “complexa” explicada:
        // - Normalitzem page i calculem offset
        // - Fem 2 consultes: total + items (paginació clàssica)
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage)); // límit per evitar abusos
        $offset = ($page - 1) * $perPage;

        $total = (int) self::db()->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();

        $sql = "SELECT p.*, u.name AS author_name
                FROM posts p
                JOIN users u ON u.id = p.author_id
                WHERE p.status = 'published'
                ORDER BY p.published_at DESC, p.id DESC
                LIMIT :lim OFFSET :off";

        $stmt = self::db()->prepare($sql);
        $stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':off', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'pages' => (int) ceil($total / $perPage),
        ];
    }

    public static function findPublishedBySlug(string $slug): ?array
    {
        $sql = "SELECT p.*, u.name AS author_name, u.id AS author_id
                FROM posts p
                JOIN users u ON u.id = p.author_id
                WHERE p.slug = :slug AND p.status = 'published'
                LIMIT 1";
        $stmt = self::db()->prepare($sql);
        $stmt->execute(['slug' => $slug]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);

        return $post ?: null;
    }

    public static function incrementViews(int $postId): void
    {
        // Increment atòmic (evita race conditions)
        $sql = "UPDATE posts SET views_count = views_count + 1 WHERE id = :id";
        $stmt = self::db()->prepare($sql);
        $stmt->execute(['id' => $postId]);
    }

    public static function byAuthorPublished(int $authorId, int $page, int $perPage): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset = ($page - 1) * $perPage;

        $stmtTotal = self::db()->prepare("SELECT COUNT(*) FROM posts WHERE status='published' AND author_id=:aid");
        $stmtTotal->execute(['aid' => $authorId]);
        $total = (int) $stmtTotal->fetchColumn();

        $sql = "SELECT p.*, u.name AS author_name
                FROM posts p
                JOIN users u ON u.id = p.author_id
                WHERE p.status='published' AND p.author_id=:aid
                ORDER BY p.published_at DESC, p.id DESC
                LIMIT :lim OFFSET :off";
        $stmt = self::db()->prepare($sql);
        $stmt->bindValue(':aid', $authorId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':off', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'pages' => (int) ceil($total / $perPage),
        ];
    }

    public static function searchPublished(string $q, int $page, int $perPage): array
    {
        $q = trim($q);
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset = ($page - 1) * $perPage;

        // Lògica “complexa”:
        // - Si tens FULLTEXT, MATCH AGAINST és millor.
        // - Si falla o no hi ha índex, fem fallback a LIKE.
        $useLikeFallback = false;

        try {
            $stmtTotal = self::db()->prepare("
                SELECT COUNT(*)
                FROM posts
                WHERE status='published'
                  AND MATCH(title, content) AGAINST (:q IN BOOLEAN MODE)
            ");
            $stmtTotal->execute(['q' => $q . '*']);
            $total = (int) $stmtTotal->fetchColumn();

            $sql = "
                SELECT p.*, u.name AS author_name
                FROM posts p
                JOIN users u ON u.id = p.author_id
                WHERE p.status='published'
                  AND MATCH(p.title, p.content) AGAINST (:q IN BOOLEAN MODE)
                ORDER BY p.published_at DESC, p.id DESC
                LIMIT :lim OFFSET :off
            ";
            $stmt = self::db()->prepare($sql);
            $stmt->bindValue(':q', $q . '*', PDO::PARAM_STR);
            $stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
            $stmt->bindValue(':off', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $items = $stmt->fetchAll();
        } catch (\Throwable $e) {
            $useLikeFallback = true;
        }

        if ($useLikeFallback) {
            $like = '%' . $q . '%';

            $stmtTotal = self::db()->prepare("
                SELECT COUNT(*)
                FROM posts
                WHERE status='published' AND (title LIKE :q OR content LIKE :q)
            ");
            $stmtTotal->execute(['q' => $like]);
            $total = (int) $stmtTotal->fetchColumn();

            $sql = "
                SELECT p.*, u.name AS author_name
                FROM posts p
                JOIN users u ON u.id = p.author_id
                WHERE p.status='published' AND (p.title LIKE :q OR p.content LIKE :q)
                ORDER BY p.published_at DESC, p.id DESC
                LIMIT :lim OFFSET :off
            ";
            $stmt = self::db()->prepare($sql);
            $stmt->bindValue(':q', $like, PDO::PARAM_STR);
            $stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
            $stmt->bindValue(':off', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $items = $stmt->fetchAll();
        }

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'pages' => (int) ceil($total / $perPage),
        ];
    }

    public static function myPosts(int $authorId): array
    {
        $sql = "SELECT *
                FROM posts
                WHERE author_id = :aid
                ORDER BY created_at DESC, id DESC";
        $stmt = self::db()->prepare($sql);
        $stmt->execute(['aid' => $authorId]);
        return $stmt->fetchAll();
    }
    public static function findById(int $id): ?array
    {
        $stmt = self::db()->prepare("SELECT * FROM posts WHERE id=:id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $p = $stmt->fetch();
        return $p ?: null;
    }

    public static function create(array $data): int
    {
        $sql = "INSERT INTO posts (title, slug, content, excerpt, author_id, status, published_at)
                VALUES (:title, :slug, :content, :excerpt, :author_id, :status, :published_at)";
        $stmt = self::db()->prepare($sql);
        $stmt->execute($data);
        return (int) self::db()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $sql = "UPDATE posts
                SET title=:title, slug=:slug, content=:content, excerpt=:excerpt, status=:status, published_at=:published_at
                WHERE id=:id";
        self::db()->prepare($sql)->execute($data);
    }

    public static function delete(int $id): void
    {
        self::db()->prepare("DELETE FROM posts WHERE id=:id")->execute(['id' => $id]);
    }

    public static function togglePublish(int $id): void
    {
        // Lògica “complexa”: toggle depenent de l’estat actual
        $post = self::findById($id);
        if (!$post) return;

        if ($post['status'] === 'published') {
            self::db()->prepare(
                "UPDATE posts SET status='draft', published_at=NULL WHERE id=:id"
            )->execute(['id' => $id]);
        } else {
            self::db()->prepare(
                "UPDATE posts SET status='published', published_at=NOW() WHERE id=:id"
            )->execute(['id' => $id]);
        }
    }

}
