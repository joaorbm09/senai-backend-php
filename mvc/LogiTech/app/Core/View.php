<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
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
