<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;
use App\Utils\Helpers;
use App\Utils\Session;

final class PostController extends Controller
{
    public function index(): void
    {
        $page = (int)($_GET['page'] ?? 1);
        $pagination = \App\Models\Post::paginatePublished($page, 6);

        $this->view('posts/index', [
            'title' => 'Posts',
            'items' => $pagination['items'] ?? [],
            'page'  => $pagination['page'] ?? 1,
            'pages' => $pagination['pages'] ?? 1,
        ]);
    }

    public function show(array $params): void
    {
        $slug = (string)($params['slug'] ?? '');
        $post = Post::findPublishedBySlug($slug);

        if (!$post) {
            http_response_code(404);
            echo "404 - Post not found";
            return;
        }

        // Incrementem visites després de trobar el post
        Post::incrementViews((int)$post['id']);
        // Refresquem el número localment (per mostrar-lo actualitzat al moment)
        $post['views_count'] = (int)$post['views_count'] + 1;

        $this->view('posts/show', [
            'title' => (string)$post['title'],
            'post' => $post,
        ]);
    }

    public function byAuthor(array $params): void
    {
        $authorId = (int)($params['id'] ?? 0);
        $page = (int)($_GET['page'] ?? 1);
        $pagination = \App\Models\Post::byAuthorPublished($authorId, $page, 6);

        $this->view('posts/author', [
            'title' => 'Posts per autor',
            'authorId' => $authorId,
            'items' => $pagination['items'] ?? [],
            'page'  => $pagination['page'] ?? 1,
            'pages' => $pagination['pages'] ?? 1,
        ]);
    }

    public function search(): void
    {
        $q = (string)($_GET['q'] ?? '');
        $page = (int)($_GET['page'] ?? 1);
        $pagination = \App\Models\Post::searchPublished($q, $page, 6);

        $this->view('posts/search', [
            'title' => 'Cerca',
            'q' => $q,
            'items' => $pagination['items'] ?? [],
            'page'  => $pagination['page'] ?? 1,
            'pages' => $pagination['pages'] ?? 1,
        ]);
    }

    public function myPosts(): void
    {
        $user = Session::get('user');
        $items = Post::myPosts((int)$user['id']);

        $this->view('posts/my', [
            'title' => 'Els meus posts',
            'items' => $items,
        ]);
    }
    public function create(): void
    {
        $this->view('posts/create', ['title' => 'Nou post']);
    }

    public function store(): void
    {
        if (!\App\Utils\Helpers::csrfCheck($_POST['_csrf'] ?? null)) {
            \App\Utils\Flash::add('danger', 'CSRF invàlid');
            \App\Utils\Helpers::redirect('/my-posts');
        }

        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if (mb_strlen($title) < 5 || mb_strlen($content) < 50) {
            \App\Utils\Flash::add('danger', 'Títol o contingut massa curt');
            \App\Utils\Helpers::redirect('/my-posts/create');
        }

        $slug = \App\Utils\Helpers::slugify($title);
        $excerpt = \App\Utils\Helpers::excerpt($content);

        $user = \App\Utils\Session::get('user');

        $id = \App\Models\Post::create([
            'title' => $title,
            'slug' => $slug . '-' . time(), // assegurem unicitat simple
            'content' => $content,
            'excerpt' => $excerpt,
            'author_id' => $user['id'],
            'status' => 'draft',
            'published_at' => null,
        ]);

        \App\Utils\Flash::add('success', 'Post creat');
        \App\Utils\Helpers::redirect('/my-posts');
    }

    public function edit(array $params): void
    {
        $post = \App\Models\Post::findById((int)$params['id']);
        $this->view('posts/edit', ['title' => 'Editar post', 'post' => $post]);
    }

    public function update(array $params): void
    {
        if (!\App\Utils\Helpers::csrfCheck($_POST['_csrf'] ?? null)) {
            \App\Utils\Flash::add('danger', 'CSRF invàlid');
            \App\Utils\Helpers::redirect('/my-posts');
        }

        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if (mb_strlen($title) < 5 || mb_strlen($content) < 50) {
            \App\Utils\Flash::add('danger', 'Dades incorrectes');
            \App\Utils\Helpers::redirect('/my-posts/' . $params['id'] . '/edit');
        }

        \App\Models\Post::update((int)$params['id'], [
            'title' => $title,
            'slug' => \App\Utils\Helpers::slugify($title),
            'content' => $content,
            'excerpt' => \App\Utils\Helpers::excerpt($content),
            'status' => $_POST['status'] ?? 'draft',
            'published_at' => ($_POST['status'] ?? '') === 'published' ? date('Y-m-d H:i:s') : null,
        ]);

        \App\Utils\Flash::add('success', 'Post actualitzat');
        \App\Utils\Helpers::redirect('/my-posts');
    }

    public function delete(array $params): void
    {
        if (!\App\Utils\Helpers::csrfCheck($_POST['_csrf'] ?? null)) {
            \App\Utils\Flash::add('danger', 'CSRF invàlid');
            \App\Utils\Helpers::redirect('/my-posts');
        }

        \App\Models\Post::delete((int)$params['id']);
        \App\Utils\Flash::add('success', 'Post eliminat');
        \App\Utils\Helpers::redirect('/my-posts');
    }

    public function publish(array $params): void
    {
        if (!\App\Utils\Helpers::csrfCheck($_POST['_csrf'] ?? null)) {
            \App\Utils\Flash::add('danger', 'CSRF invàlid');
            \App\Utils\Helpers::redirect('/my-posts');
        }

        \App\Models\Post::togglePublish((int)$params['id']);
        \App\Utils\Flash::add('success', 'Estat del post actualitzat');
        \App\Utils\Helpers::redirect('/my-posts');
    }

}
