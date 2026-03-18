<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numeros = isset($_POST["numeros"]) ? $_POST["numeros"] : [];

    $validos = true;
    foreach ($numeros as $numero) {
        if (empty($numero) && $numero !== "0") {
            $erro = "Preencha todos os 5 campos.";
            $validos = false;
            break;
        } elseif (!is_numeric($numero)) {
            $erro = "Todos os valores devem ser numéricos.";
            $validos = false;
            break;
        }
    }

    if ($validos) {
        $maior = (float)$numeros[0];
        foreach ($numeros as $numero) {
            if ((float)$numero > $maior) {
                $maior = (float)$numero;
            }
        }
        $resultado = number_format($maior, 2, ',', '.');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Maior Valor</title>
</head>
<body>
    <h2>Encontrar o Maior Valor</h2>

    <form method="POST" action="">
        <?php for ($i = 1; $i <= 5; $i++): ?>
            <label>Número <?= $i ?>:
                <input type="text" name="numeros[]" value="<?= htmlspecialchars($_POST['numeros'][$i - 1] ?? '') ?>">
            </label>
            <br><br>
        <?php endfor; ?>
        <button type="submit">Encontrar Maior</button>
    </form>

    <?php if ($erro): ?>
        <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <?php if ($resultado): ?>
        <p>O maior número digitado foi: <?= $resultado ?></p>
    <?php endif; ?>

    <button><a href="index.php">Voltar</a></button>
</body>
</html>