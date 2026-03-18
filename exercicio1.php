<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reais   = isset($_POST["reais"])   ? trim($_POST["reais"])   : "";
    $cotacao = isset($_POST["cotacao"]) ? trim($_POST["cotacao"]) : "";

    if (empty($reais) || empty($cotacao)) {
        $erro = "Preencha todos os campos.";
    } elseif (!is_numeric($reais) || !is_numeric($cotacao)) {
        $erro = "Os valores devem ser numéricos.";
    } elseif ((float)$reais <= 0 || (float)$cotacao <= 0) {
        $erro = "Os valores devem ser maiores que zero.";
    } else {
        $dolares   = (float)$reais / (float)$cotacao;
        $resultado = "R$ " . number_format((float)$reais, 2, ',', '.') .
                     " equivalem a US$ " . number_format($dolares, 2, '.', ',');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Conversor de Moedas</title>
</head>
<body>
    <h2>Conversor de Moedas</h2>

    <form method="POST" action="">
        <label>Valor em Reais (R$):
            <input type="text" name="reais" value="<?= htmlspecialchars($_POST['reais'] ?? '') ?>">
        </label>
        <br><br>
        <label>Cotação do Dólar:
            <input type="text" name="cotacao" value="<?= htmlspecialchars($_POST['cotacao'] ?? '') ?>">
        </label>
        <br><br>
        <button type="submit">Converter</button>
    </form>

    <?php if ($erro): ?>
        <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <?php if ($resultado): ?>
        <p><?= $resultado ?></p>
    <?php endif; ?>

    <button><a href="index.php">Voltar</a></button>
</body>
</html>