<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;

final class HomeController extends Controller
{
    public function index(): void
    {
        $posts = Post::latestPublished(6);

        $this->view('home/index', [
            'title' => 'Home',
            'posts' => $posts,
        ]);
    }
}
