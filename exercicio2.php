<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $base   = isset($_POST["base"])   ? trim($_POST["base"])   : "";
    $altura = isset($_POST["altura"]) ? trim($_POST["altura"]) : "";

    if (empty($base) || empty($altura)) {
        $erro = "Preencha todos os campos.";
    } elseif (!is_numeric($base) || !is_numeric($altura)) {
        $erro = "Os valores devem ser numéricos.";
    } elseif ((float)$base <= 0 || (float)$altura <= 0) {
        $erro = "Os valores devem ser maiores que zero.";
    } else {
        $base   = (float)$base;
        $altura = (float)$altura;
        $area      = $base * $altura;
        $perimetro = 2 * ($base + $altura);
        $resultado = [
            "area"      => number_format($area,      2, ',', '.'),
            "perimetro" => number_format($perimetro, 2, ',', '.'),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Área e Perímetro</title>
</head>
<body>
    <h2>Calculadora de Área e Perímetro</h2>

    <form method="POST" action="">
        <label>Base (m):
            <input type="text" name="base" value="<?= htmlspecialchars($_POST['base'] ?? '') ?>">
        </label>
        <br><br>
        <label>Altura (m):
            <input type="text" name="altura" value="<?= htmlspecialchars($_POST['altura'] ?? '') ?>">
        </label>
        <br><br>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($erro): ?>
        <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <?php if ($resultado): ?>
        <p>Área: <?= $resultado['area'] ?> m²</p>
        <p>Perímetro: <?= $resultado['perimetro'] ?> m</p>
    <?php endif; ?>

    <button><a href="index.php">Voltar</a></button>
</body>
</html>