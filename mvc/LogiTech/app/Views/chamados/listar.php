<?php
use App\Core\View;
?>
<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title>Chamados LogiTech</title></head>
<body>
<h1>LogiTech Sistemas — Chamados</h1>
<?php require __DIR__ . '/../partials/alertas.php'; ?>

<p><a href="?url=chamado/criar">Novo chamado</a></p>
<nav aria-label="Filtrar chamados" style="margin: 1rem 0; display: flex; gap: 0.5rem;">
    <a href="?url=chamado/index">Todos</a>
    <a href="?url=chamado/index&amp;status=Aberto">Abertos</a>
    <a href="?url=chamado/index&amp;status=Em%20Andamento">Em Andamento</a>
    <a href="?url=chamado/index&amp;status=Concluido">Concluídos</a>
</nav>

<ul>
<?php foreach ($chamados as $chamado): ?>
    <li>
        #<?= (int) $chamado['id'] ?> — <?= View::escapar($chamado['titulo']) ?>
        (<?= View::escapar($chamado['status']) ?>)
        <a href="?url=chamado/editar/<?= (int) $chamado['id'] ?>">Editar</a>
        <?php if ($chamado['status'] !== 'Concluido'): ?>
            <form method="POST" action="?url=chamado/excluir" style="display:inline">
                <?= View::csrfField() ?>
                <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">
                <button type="submit">Excluir</button>
            </form>
        <?php endif; ?>
    </li>
<?php endforeach; ?>
</ul>
</body>
</html>
