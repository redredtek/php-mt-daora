<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = isset($_POST["n"]) ? trim($_POST["n"]) : "";

    if (empty($n) && $n !== "0") {
        $erro = "Preencha o campo com um número inteiro.";
    } elseif (!filter_var($n, FILTER_VALIDATE_INT)) {
        $erro = "O valor deve ser um número inteiro.";
    } elseif ((int)$n < 0) {
        $erro = "O número deve ser maior ou igual a zero.";
    } elseif ((int)$n > 20) {
        $erro = "Digite um número até 20 para evitar estouro de valor.";
    } else {
        $n        = (int)$n;
        $fatorial = 1;

        for ($i = 1; $i <= $n; $i++) {
            $fatorial *= $i;
        }

        $resultado = "O fatorial de $n é $fatorial";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Fatorial</title>
</head>
<body>
    <h2>Fatorial de um Número</h2>

    <form method="POST" action="">
        <label>Número inteiro (N):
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