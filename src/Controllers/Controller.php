<?php

namespace App\Controllers;

abstract class Controller
{
    protected function requireLogin(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash_error'] = "You must be logged in to access this page.";
            $this->redirect('/login');
        }
    }

    protected function render(string $view, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../../views/' . $view . '.php';
    }

    protected function redirect(string $url): void
    {
        if (str_starts_with($url, '/')) {
            $url = url($url);
        }
        header("Location: $url");
        exit;
    }
}
