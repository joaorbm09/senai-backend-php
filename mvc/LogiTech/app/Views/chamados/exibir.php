<?php
declare(strict_types=1);
$escape = static fn ($valor): string => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="pt-BR"><head><meta charset="utf-8"><title>Chamado #<?= $escape($chamado['id']) ?></title></head>
<body>
<h1><?= $escape($chamado['titulo']) ?></h1>
<p><?= nl2br($escape($chamado['descricao'])) ?></p>
<p>Prioridade: <?= $escape($chamado['prioridade']) ?></p>
<p>Status: <?= $escape($chamado['status']) ?></p>
<a href="/chamado/index">Voltar</a>
</body></html>
