<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = isset($_POST["numero"]) ? trim($_POST["numero"]) : "";

    if (empty($numero) && $numero !== "0") {
        $erro = "Preencha o campo com um número inteiro.";
    } elseif (!filter_var($numero, FILTER_VALIDATE_INT)) {
        $erro = "O valor deve ser um número inteiro.";
    } else {
        $numero = (int)$numero;
        $tipo   = ($numero % 2 == 0) ? "PAR" : "ÍMPAR";
        $resultado = "O número $numero é $tipo";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Par ou Ímpar</title>
</head>
<body>
    <h2>Par ou Ímpar</h2>

    <form method="POST" action="">
        <label>Número inteiro:
            <input type="text" name="numero" value="<?= htmlspecialchars($_POST['numero'] ?? '') ?>">
        </label>
        <br><br>
        <button type="submit">Verificar</button>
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