<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Middleware;
use App\Models\Post;
use App\Utils\Helpers;
use App\Utils\Session;

final class OwnerMiddleware extends Middleware
{
    public function handle(): void
    {
        // Lògica “complexa” explicada:
        // 1) L’ID del post ve a la URL (/my-posts/{id}/edit)
        // 2) Mirem si el post existeix
        // 3) Comprovem que l’usuari loguejat és l’autor
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        if (!preg_match('#/my-posts/(\d+)#', $uri, $m)) {
            Helpers::redirect('/my-posts');
        }

        $postId = (int)$m[1];
        $post = Post::findById($postId);

        $user = Session::get('user');
        if (!$post || (int)$post['author_id'] !== (int)$user['id']) {
            (new \App\Controllers\ErrorController())->forbidden();
            exit;
        }
    }
}
