<?php

namespace App\Controllers;

use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (isset($_SESSION['user_id'])) $this->redirect('/');
        $this->render('auth/login');
    }

    public function showRegister()
    {
        if (isset($_SESSION['user_id'])) $this->redirect('/');
        $this->render('auth/register');
    }

    public function login()
    {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        $user = User::findByEmail($email);
        if ($user && password_verify($password, $user->password)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->name;
            $this->redirect('/');
        } else {
            $_SESSION['flash_error'] = "Invalid credentials.";
            $this->redirect('/login');
        }
    }

    public function register()
    {
        $name = trim($_POST['name'] ?? '');
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';
        $password_confirmation = $_POST['password_confirmation'] ?? '';

        if (strlen($password) < 8) {
            $_SESSION['flash_error'] = "Password must be at least 8 characters.";
            $this->redirect('/register');
        }

        if ($password !== $password_confirmation) {
            $_SESSION['flash_error'] = "Passwords do not match.";
            $this->redirect('/register');
        }

        if (User::findByEmail($email)) {
            $_SESSION['flash_error'] = "Email already in use.";
            $this->redirect('/register');
        }

        if (User::create(['name' => $name, 'email' => $email, 'password' => $password])) {
            $_SESSION['flash_success'] = "Account created. You can now login.";
            $this->redirect('/login');
        } else {
            $_SESSION['flash_error'] = "Failed to create account.";
            $this->redirect('/register');
        }
    }

    public function logout()
    {
        session_destroy();
        $this->redirect('/login');
    }
}
