<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="pt-BR"><head><meta charset="utf-8"><title>Chamados LogiTech</title></head><body>
<h1>LogiTech Sistemas — Chamados</h1>
<?php if ($mensagem !== ''): ?><p role="alert"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<ul>
<?php foreach ($chamados as $chamado): ?>
    <li>
        #<?= htmlspecialchars((string) $chamado['id'], ENT_QUOTES, 'UTF-8') ?> —
        <?= htmlspecialchars((string) $chamado['titulo'], ENT_QUOTES, 'UTF-8') ?>
        (<?= htmlspecialchars((string) $chamado['status'], ENT_QUOTES, 'UTF-8') ?>)
        <a href="?url=chamado/editar/<?= rawurlencode((string) $chamado['id']) ?>">Editar</a>
        <?php if ($chamado['status'] !== 'Concluido'): ?>
            <form method="post" action="?url=chamado/excluir" style="display:inline">
                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $chamado['id'], ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit">Excluir</button>
            </form>
        <?php endif; ?>
    </li>
<?php endforeach; ?>
</ul>
</body></html>
