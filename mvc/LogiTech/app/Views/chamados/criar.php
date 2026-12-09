<?php
use App\Core\View;
$formulario = $formulario ?? [];
$valor = static fn (string $campo, string $padrao = ''): string => (string) ($formulario[$campo] ?? $padrao);
?>
<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title>Criar chamado</title></head>
<body>
<h1>Novo chamado técnico</h1>
<?php require __DIR__ . '/../partials/alertas.php'; ?>
<form action="?url=chamado/salvar" method="POST">
    <?= View::csrfField() ?>
    <div class="form-group">
        <label for="titulo">Título do Problema:</label>
        <input type="text" id="titulo" name="titulo" required maxlength="120" value="<?= View::escapar($valor('titulo')) ?>">
    </div>
    <div class="form-group">
        <label for="prioridade">Nível de Prioridade:</label>
        <select id="prioridade" name="prioridade" required>
            <?php foreach (['Baixa', 'Media', 'Alta'] as $prioridade): ?>
                <option value="<?= View::escapar($prioridade) ?>" <?= $valor('prioridade', 'Media') === $prioridade ? 'selected' : '' ?>><?= View::escapar($prioridade) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="status">Status do Atendimento:</label>
        <select id="status" name="status" required>
            <?php foreach (['Aberto', 'Em Andamento', 'Concluido'] as $status): ?>
                <option value="<?= View::escapar($status) ?>" <?= $valor('status', 'Aberto') === $status ? 'selected' : '' ?>><?= View::escapar($status) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="descricao">Descrição Detalhada:</label>
        <textarea id="descricao" name="descricao" rows="5" required><?= View::escapar($valor('descricao')) ?></textarea>
    </div>
    <button type="submit">Criar chamado</button>
    <a href="?url=chamado/index">Cancelar</a>
</form>
</body>
</html>
