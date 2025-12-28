<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Services\ValidationService;
use App\Utils\Flash;
use App\Utils\Helpers;
use App\Utils\Session;

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->view('auth/login', ['title' => 'Login'], 'auth');
    }

    public function login(): void
    {
        if (!Helpers::csrfCheck($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            Flash::add('danger', 'Token CSRF invàlid. Recarrega i torna-ho a provar.');
            Helpers::redirect('/login');
        }

        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            Flash::add('danger', 'Email i password són obligatoris.');
            Helpers::redirect('/login');
        }

        $user = User::findByEmail($email);
        if (!$user || !password_verify($password, (string)$user['password'])) {
            Flash::add('danger', 'Credencials incorrectes.');
            Helpers::redirect('/login');
        }

        // Bona pràctica: regenerem sessió després d’autenticar
        Session::regenerate();
        Session::set('user', [
            'id' => (int)$user['id'],
            'name' => (string)$user['name'],
            'email' => (string)$user['email'],
        ]);

        User::updateLastLogin((int)$user['id']);

        Flash::add('success', 'Login correcte!');
        Helpers::redirect('/');
    }

    public function showRegister(): void
    {
        $this->view('auth/register', ['title' => 'Register'], 'auth');
    }

    public function register(): void
    {
        if (!Helpers::csrfCheck($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            Flash::add('danger', 'Token CSRF invàlid. Recarrega i torna-ho a provar.');
            Helpers::redirect('/register');
        }

        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        // Validacions de l’enunciat
        if (mb_strlen($name) < 2 || mb_strlen($name) > 50) {
            Flash::add('danger', 'El nom ha de tenir entre 2 i 50 caràcters.');
            Helpers::redirect('/register');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Flash::add('danger', 'Email invàlid.');
            Helpers::redirect('/register');
        }

        $pwErrors = ValidationService::validatePassword($password);
        if (!empty($pwErrors)) {
            // En comptes de mostrar-ne 1, els mostrem tots (millor UX)
            foreach ($pwErrors as $e) {
                Flash::add('danger', $e);
            }
            Helpers::redirect('/register');
        }

        if (User::findByEmail($email)) {
            Flash::add('danger', 'Aquest email ja està registrat.');
            Helpers::redirect('/register');
        }

        // BCrypt per defecte a password_hash() (PASSWORD_DEFAULT)
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $id = User::create($name, $email, $hash);

        Flash::add('success', 'Compte creat! Ara pots fer login.');
        Helpers::redirect('/login');
    }

    public function logout(): void
    {
        if (!Helpers::csrfCheck($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            Flash::add('danger', 'Token CSRF invàlid.');
            Helpers::redirect('/');
        }

        Session::destroy();
        Flash::add('success', 'Sessió tancada.');
        Helpers::redirect('/login');
    }
}
