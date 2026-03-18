<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $itens = isset($_POST["itens"]) ? $_POST["itens"] : [];

    if (empty($itens)) {
        $erro = "Selecione pelo menos um item.";
    } else {
        $resultado = $itens;
    }
}

$produtos = ["Arroz", "Feijão", "Leite", "Ovos", "Açúcar", "Farinha", "Óleo"];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Compras</title>
</head>
<body>
    <h2>Lista de Compras</h2>

    <form method="POST" action="">
        <?php foreach ($produtos as $produto): ?>
            <label>
                <input
                    type="checkbox"
                    name="itens[]"
                    value="<?= $produto ?>"
                    <?= (isset($_POST['itens']) && in_array($produto, $_POST['itens'])) ? 'checked' : '' ?>
                >
                <?= $produto ?>
            </label>
            <br>
        <?php endforeach; ?>
        <br>
        <button type="submit">Confirmar</button>
    </form>

    <?php if ($erro): ?>
        <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <?php if ($resultado): ?>
        <p>Itens selecionados:</p>
        <ul>
            <?php foreach ($resultado as $item): ?>
                <li><?= htmlspecialchars($item) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <button><a href="index.php">Voltar</a></button>
</body>
</html>