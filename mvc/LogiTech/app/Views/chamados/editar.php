<?php
declare(strict_types=1);
$escape = static fn ($valor): string => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title><?= htmlspecialchars($tituloPagina ?? ('Editar Chamado #' . $chamado['id']), ENT_QUOTES, 'UTF-8') ?></title></head>
<body>
<h1><?= htmlspecialchars($tituloPagina ?? ('Editar Chamado #' . $chamado['id']), ENT_QUOTES, 'UTF-8') ?></h1>
<?php if (!empty($erros)): ?>
    <div role="alert"><ul>
        <?php foreach ($erros as $erro): ?><li><?= $escape($erro) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>
<form method="post" action="?url=chamado/atualizar">
    <input type="hidden" name="id" value="<?= $escape($chamado['id']) ?>">
    <label>Título <input name="titulo" required value="<?= $escape($chamado['titulo']) ?>"></label><br>
    <label>Descrição <textarea name="descricao" required><?= $escape($chamado['descricao']) ?></textarea></label><br>
    <label>Prioridade
        <select name="prioridade" required>
            <?php foreach (['Baixa', 'Media', 'Alta'] as $opcao): ?>
                <option value="<?= $escape($opcao) ?>" <?= $chamado['prioridade'] === $opcao ? 'selected' : '' ?>><?= $escape($opcao) ?></option>
            <?php endforeach; ?>
        </select>
    </label><br>
    <label>Status
        <select name="status" required>
            <?php foreach (['Aberto', 'Em Andamento', 'Concluido'] as $opcao): ?>
                <option value="<?= $escape($opcao) ?>" <?= $chamado['status'] === $opcao ? 'selected' : '' ?>><?= $escape($opcao) ?></option>
            <?php endforeach; ?>
        </select>
    </label><br>
    <button type="submit">Salvar alterações</button>
</form>
</body>
</html>
