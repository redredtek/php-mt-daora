<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $notas = isset($_POST["notas"]) ? $_POST["notas"] : [];

    $validas = true;
    foreach ($notas as $nota) {
        if (empty($nota) && $nota !== "0") {
            $erro = "Preencha todas as 5 notas.";
            $validas = false;
            break;
        } elseif (!is_numeric($nota) || (float)$nota < 0 || (float)$nota > 10) {
            $erro = "Todas as notas devem ser números entre 0 e 10.";
            $validas = false;
            break;
        }
    }

    if ($validas) {
        $soma = 0;
        foreach ($notas as $nota) {
            $soma += (float)$nota;
        }
        $media     = $soma / count($notas);
        $resultado = number_format($media, 2, ',', '.');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Média de Notas</title>
</head>
<body>
    <h2>Média de Vários Valores</h2>

    <form method="POST" action="">
        <?php for ($i = 1; $i <= 5; $i++): ?>
            <label>Nota <?= $i ?>:
                <input type="text" name="notas[]" value="<?= htmlspecialchars($_POST['notas'][$i - 1] ?? '') ?>">
            </label>
            <br><br>
        <?php endfor; ?>
        <button type="submit">Calcular Média</button>
    </form>

    <?php if ($erro): ?>
        <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <?php if ($resultado): ?>
        <p>Média das 5 notas: <?= $resultado ?></p>
    <?php endif; ?>

    <button><a href="index.php">Voltar</a></button>
</body>
</html>