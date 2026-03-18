<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $distancia   = isset($_POST["distancia"])   ? trim($_POST["distancia"])   : "";
    $combustivel = isset($_POST["combustivel"]) ? trim($_POST["combustivel"]) : "";

    if (empty($distancia) || empty($combustivel)) {
        $erro = "Preencha todos os campos.";
    } elseif (!is_numeric($distancia) || !is_numeric($combustivel)) {
        $erro = "Os valores devem ser numéricos.";
    } elseif ((float)$distancia <= 0 || (float)$combustivel <= 0) {
        $erro = "Os valores devem ser maiores que zero.";
    } else {
        $consumo   = (float)$distancia / (float)$combustivel;
        $resultado = number_format($consumo, 2, ',', '.');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Consumo de Combustível</title>
</head>
<body>
    <h2>Consumo de Combustível</h2>

    <form method="POST" action="">
        <label>Distância percorrida (Km):
            <input type="text" name="distancia" value="<?= htmlspecialchars($_POST['distancia'] ?? '') ?>">
        </label>
        <br><br>
        <label>Combustível gasto (litros):
            <input type="text" name="combustivel" value="<?= htmlspecialchars($_POST['combustivel'] ?? '') ?>">
        </label>
        <br><br>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($erro): ?>
        <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <?php if ($resultado): ?>
        <p>Consumo médio: <?= $resultado ?> Km/L</p>
    <?php endif; ?>

    <button><a href="index.php">Voltar</a></button>
</body>
</html>