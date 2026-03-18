<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = isset($_POST["n"]) ? trim($_POST["n"]) : "";

    if (empty($n)) {
        $erro = "Preencha o campo com um número inteiro positivo.";
    } elseif (!filter_var($n, FILTER_VALIDATE_INT)) {
        $erro = "O valor deve ser um número inteiro.";
    } elseif ((int)$n <= 0) {
        $erro = "O número deve ser maior que zero.";
    } else {
        $n    = (int)$n;
        $soma = 0;

        for ($i = 1; $i <= $n; $i++) {
            $soma += $i;
        }

        $resultado = "A soma dos números de 1 a $n é $soma";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Somatório</title>
</head>
<body>
    <h2>Somatório de 1 a N</h2>

    <form method="POST" action="">
        <label>Número inteiro positivo (N):
            <input type="text" name="n" value="<?= htmlspecialchars($_POST['n'] ?? '') ?>">
        </label>
        <br><br>
        <button type="submit">Calcular</button>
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