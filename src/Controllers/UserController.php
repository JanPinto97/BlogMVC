<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Services\FileUploadService;
use App\Utils\Flash;
use App\Utils\Helpers;
use App\Utils\Session;

final class UserController extends Controller
{
    public function profile(): void
    {
        $userSession = Session::get('user');
        $user = User::findById((int)$userSession['id']);
        $stats = User::stats((int)$userSession['id']);

        $this->view('user/profile', [
            'title' => 'Perfil',
            'user' => $user,
            'stats' => $stats,
        ]);
    }

    public function editProfile(): void
    {
        $userSession = Session::get('user');
        $user = User::findById((int)$userSession['id']);

        $this->view('user/edit', [
            'title' => 'Editar perfil',
            'user' => $user,
        ]);
    }

    public function updateProfile(): void
    {
        if (!Helpers::csrfCheck($_POST['_csrf'] ?? null)) {
            Flash::add('danger', 'CSRF invàlid.');
            Helpers::redirect('/profile');
        }

        $name = trim((string)($_POST['name'] ?? ''));
        $bio = trim((string)($_POST['bio'] ?? ''));

        if (mb_strlen($name) < 2 || mb_strlen($name) > 50) {
            Flash::add('danger', 'El nom ha de tenir entre 2 i 50 caràcters.');
            Helpers::redirect('/profile/edit');
        }

        $userSession = Session::get('user');

        User::updateProfile((int)$userSession['id'], $name, $bio !== '' ? $bio : null);

        // Actualitzem també la sessió perquè el header mostri el nom nou
        $userSession['name'] = $name;
        Session::set('user', $userSession);

        Flash::add('success', 'Perfil actualitzat ✅');
        Helpers::redirect('/profile');
    }

    public function uploadAvatar(): void
    {
        if (!Helpers::csrfCheck($_POST['_csrf'] ?? null)) {
            Flash::add('danger', 'CSRF invàlid.');
            Helpers::redirect('/profile');
        }

        if (!isset($_FILES['avatar'])) {
            Flash::add('danger', 'No s’ha enviat cap fitxer.');
            Helpers::redirect('/profile');
        }

        $userSession = Session::get('user');

        try {
            // Guardem a public/uploads perquè el navegador ho pugui servir com a fitxer estàtic
            $uploadsAbs = dirname(__DIR__, 2) . '/public/uploads';
            $filename = FileUploadService::uploadAvatar($_FILES['avatar'], $uploadsAbs);

            // Ruta relativa que es pot obrir al navegador
            $relativePath = 'uploads/' . $filename;

            User::updateAvatar((int)$userSession['id'], $relativePath);

            Flash::add('success', 'Avatar actualitzat ✅');
        } catch (\Throwable $e) {
            Flash::add('danger', $e->getMessage());
        }

        Helpers::redirect('/profile');
    }
}
