<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class ChamadoModel
{
    public function __construct(private ?PDO $pdo = null)
    {
    }

    private function conexao(): PDO
    {
        if ($this->pdo === null) {
            $dsn = getenv('DB_DSN') ?: '';
            if ($dsn === '') {
                throw new \RuntimeException('Configure DB_DSN e as credenciais do banco no ambiente.');
            }
            $usuario = getenv('DB_USER') ?: '';
            $senha = getenv('DB_PASSWORD') ?: '';
            $this->pdo = new PDO($dsn, $usuario, $senha, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }

        return $this->pdo;
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->conexao()->prepare('SELECT id, titulo, descricao, prioridade, status FROM chamados WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $chamado = $stmt->fetch();
        return $chamado === false ? null : $chamado;
    }

    public function atualizar(int $id, string $titulo, string $descricao, string $prioridade, string $status): bool
    {
        $stmt = $this->conexao()->prepare(
            'UPDATE chamados SET titulo = :titulo, descricao = :descricao, prioridade = :prioridade, status = :status WHERE id = :id'
        );
        $stmt->execute(compact('id', 'titulo', 'descricao', 'prioridade', 'status'));
        return $stmt->rowCount() > 0;
    }

    public function excluir(int $id): bool
    {
        $stmt = $this->conexao()->prepare('DELETE FROM chamados WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function inserir(string $titulo, string $descricao, string $prioridade, string $status): bool
    {
        $stmt = $this->conexao()->prepare(
            'INSERT INTO chamados (titulo, descricao, prioridade, status) VALUES (:titulo, :descricao, :prioridade, :status)'
        );
        return $stmt->execute(compact('titulo', 'descricao', 'prioridade', 'status'));
    }

    public function listarTodos(): array
    {
        return $this->conexao()->query('SELECT id, titulo, descricao, prioridade, status FROM chamados ORDER BY id DESC')->fetchAll();
    }

    public function listarPorStatus(string $status): array
    {
        $stmt = $this->conexao()->prepare(
            'SELECT id, titulo, descricao, prioridade, status FROM chamados WHERE status = :status ORDER BY id DESC'
        );
        $stmt->execute(['status' => $status]);
        return $stmt->fetchAll();
    }
}
