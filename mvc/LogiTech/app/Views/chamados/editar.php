<?php
use App\Core\View;
?>
<h1><?= View::escapar($tituloPagina ?? ('Editar Chamado #' . (int) $chamado['id'])) ?></h1>
<?php require __DIR__ . '/../partials/alertas.php'; ?>
<form action="?url=chamado/atualizar" method="POST">
    <?= View::csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">
    <div class="form-group">
        <label for="titulo">Título do Problema:</label>
        <input type="text" id="titulo" name="titulo" required maxlength="120" value="<?= View::escapar($chamado['titulo']) ?>">
    </div>
    <div class="form-group">
        <label for="prioridade">Nível de Prioridade:</label>
        <select id="prioridade" name="prioridade" required>
            <?php foreach (['Baixa', 'Media', 'Alta'] as $prioridade): ?>
                <option value="<?= View::escapar($prioridade) ?>" <?= $chamado['prioridade'] === $prioridade ? 'selected' : '' ?>><?= View::escapar($prioridade) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="status">Status do Atendimento:</label>
        <select id="status" name="status" required>
            <?php foreach (['Aberto', 'Em Andamento', 'Concluido'] as $status): ?>
                <option value="<?= View::escapar($status) ?>" <?= $chamado['status'] === $status ? 'selected' : '' ?>><?= View::escapar($status) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="descricao">Descrição Detalhada:</label>
        <textarea id="descricao" name="descricao" rows="5" required><?= View::escapar($chamado['descricao']) ?></textarea>
    </div>
    <button type="submit">Salvar Alterações</button>
    <a href="?url=chamado/index">Cancelar</a>
</form>
