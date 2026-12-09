<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function escapar(mixed $valor): string
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function csrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function csrfField(): string
    {
        $token = self::escapar(self::csrfToken());
        return "<input type=\"hidden\" name=\"csrf_token\" value=\"{$token}\">";
    }

    public static function render(string $view, array $dados = []): void
    {
        $caminho = dirname(__DIR__) . '/Views/' . ltrim($view, '/') . '.php';
        if (!is_file($caminho)) {
            http_response_code(500);
            echo 'View não encontrada.';
            return;
        }

        extract($dados, EXTR_SKIP);
        require $caminho;
    }
}
