<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\ChamadoModel;
use App\Core\View;

class ChamadoController extends BaseController
{
    private ChamadoModel $chamadoModel;

    public function __construct(?ChamadoModel $chamadoModel = null)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->chamadoModel = $chamadoModel ?? new ChamadoModel();
    }

    public function index(): void
    {
        $mensagem = $_SESSION['flash_mensagem'] ?? '';
        $erros = $_SESSION['flash_erros'] ?? [];
        unset($_SESSION['flash_mensagem']);
        unset($_SESSION['flash_erros']);

        $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];
        $filtroStatus = $_GET['status'] ?? null;
        if (!is_string($filtroStatus) || !in_array($filtroStatus, $statusPermitidos, true)) {
            $filtroStatus = null;
        }
        $chamados = $filtroStatus === null
            ? $this->chamadoModel->listarTodos()
            : $this->chamadoModel->listarPorStatus($filtroStatus);

        $this->render('chamados/listar', [
            'mensagem' => $mensagem,
            'erros' => $erros,
            'chamados' => $chamados,
            'filtroStatus' => $filtroStatus,
        ]);
    }

    public function criar(): void
    {
        $mensagem = $_SESSION['flash_mensagem'] ?? '';
        $erros = $_SESSION['flash_erros'] ?? [];
        $formulario = $_SESSION['flash_dados'] ?? [];
        unset($_SESSION['flash_mensagem'], $_SESSION['flash_erros'], $_SESSION['flash_dados']);

        $this->render('chamados/criar', compact('mensagem', 'erros', 'formulario'));
    }

    public function exibir(string $id = '0'): void
    {
        $idInt = (int) $id;
        $chamado = $idInt > 0 ? $this->chamadoModel->buscarPorId($idInt) : null;
        if (!$chamado) {
            $_SESSION['flash_mensagem'] = 'Chamado técnico não encontrado.';
            $this->redirect('?url=chamado/index');
        }

        $this->render('chamados/exibir', ['chamado' => $chamado]);
    }

    public function editar(string $id = '0'): void
    {
        $idInt = (int) $id;
        $chamado = $idInt > 0 ? $this->chamadoModel->buscarPorId($idInt) : null;
        if (!$chamado) {
            $_SESSION['flash_mensagem'] = 'Chamado técnico não encontrado.';
            $this->redirect('?url=chamado/index');
        }

        $mensagem = $_SESSION['flash_mensagem'] ?? '';
        $erros = $_SESSION['flash_erros'] ?? [];
        $dadosFormulario = $_SESSION['flash_dados'] ?? [];
        unset($_SESSION['flash_mensagem'], $_SESSION['flash_erros'], $_SESSION['flash_dados']);
        $chamado = array_merge($chamado, $dadosFormulario);

        View::render('chamados/editar', [
            'tituloPagina' => "Editar Chamado #{$idInt}",
            'chamado' => $chamado,
            'mensagem' => $mensagem,
            'erros' => $erros,
        ]);
    }

    public function atualizar(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Método HTTP não permitido.');
        }

        $this->validarCsrf();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));
        $status = trim((string) ($_POST['status'] ?? 'Aberto'));

        if (!$id || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID inválido para atualização.';
            $this->redirect('?url=chamado/index');
        }

        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);
        $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];
        if (!in_array($status, $statusPermitidos, true)) {
            $erros[] = 'Status informado é inválido.';
        }

        if ($erros !== []) {
            $_SESSION['flash_erros'] = $erros;
            $_SESSION['flash_dados'] = compact('titulo', 'descricao', 'prioridade', 'status');
            $this->redirect("?url=chamado/editar/{$id}");
        }

        $chamadoAtual = $this->chamadoModel->buscarPorId($id);
        if (!$chamadoAtual) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado.';
            $this->redirect('?url=chamado/index');
        }
        if ($chamadoAtual['status'] === 'Concluido' && $chamadoAtual['prioridade'] !== $prioridade) {
            $_SESSION['flash_erros'] = ['Não é permitido alterar a prioridade de um chamado já concluído.'];
            $_SESSION['flash_dados'] = compact('titulo', 'descricao', 'prioridade', 'status');
            $this->redirect("?url=chamado/editar/{$id}");
        }

        $this->chamadoModel->atualizar($id, $titulo, $descricao, $prioridade, $status);
        $_SESSION['flash_mensagem'] = "Chamado #{$id} atualizado com sucesso!";
        $this->redirect('?url=chamado/index');
    }

    public function excluir(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Método HTTP não permitido.');
        }

        $this->validarCsrf();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            $_SESSION['flash_mensagem'] = 'ID inválido para exclusão.';
            $this->redirect('?url=chamado/index');
        }

        $chamadoAtual = $this->chamadoModel->buscarPorId($id);
        if (!$chamadoAtual) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado.';
            $this->redirect('?url=chamado/index');
        }
        if ($chamadoAtual['status'] === 'Concluido') {
            $_SESSION['flash_mensagem'] = 'Operação bloqueada: Chamados concluídos não podem ser excluídos.';
            $this->redirect('?url=chamado/index');
        }

        $this->chamadoModel->excluir($id);
        $_SESSION['flash_mensagem'] = "Chamado #{$id} excluído com sucesso.";
        $this->redirect('?url=chamado/index');
    }

    public function salvar(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Método HTTP não permitido.');
        }

        $this->validarCsrf();

        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));
        $status = trim((string) ($_POST['status'] ?? 'Aberto'));

        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);
        if (!in_array($status, ['Aberto', 'Em Andamento', 'Concluido'], true)) {
            $erros[] = 'Status informado é inválido.';
        }
        if ($erros !== []) {
            $_SESSION['flash_erros'] = $erros;
            $_SESSION['flash_dados'] = compact('titulo', 'descricao', 'prioridade', 'status');
            $this->redirect('?url=chamado/criar');
        }

        $this->chamadoModel->inserir($titulo, $descricao, $prioridade, $status);
        $_SESSION['flash_mensagem'] = 'Chamado criado com sucesso!';
        $this->redirect('?url=chamado/index');
    }

    public function apiListar(): void
    {
        $chamados = $this->chamadoModel->listarTodos();
        $this->jsonResponse([
            'sucesso' => true,
            'total' => count($chamados),
            'dados' => $chamados,
        ], 200);
    }

    private function validarDadosChamado(string $titulo, string $descricao, string $prioridade): array
    {
        $erros = [];
        if ($titulo === '') {
            $erros[] = 'O título é obrigatório.';
        } else {
            $quantidadeCaracteres = preg_match_all('/./u', $titulo);
            if ($quantidadeCaracteres === false || $quantidadeCaracteres > 120) {
                $erros[] = 'O título deve conter texto UTF-8 válido e ter no máximo 120 caracteres.';
            }
        }
        if ($descricao === '') {
            $erros[] = 'A descrição é obrigatória.';
        }
        if (!in_array($prioridade, ['Baixa', 'Media', 'Alta'], true)) {
            $erros[] = 'Prioridade informada é inválida.';
        }

        return $erros;
    }
}
