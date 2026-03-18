<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inicio = isset($_POST["inicio"]) ? trim($_POST["inicio"]) : "";
    $fim    = isset($_POST["fim"])    ? trim($_POST["fim"])    : "";

    if (empty($inicio) || empty($fim)) {
        $erro = "Preencha todos os campos.";
    } elseif (!filter_var($inicio, FILTER_VALIDATE_INT) || !filter_var($fim, FILTER_VALIDATE_INT)) {
        $erro = "Os valores devem ser números inteiros.";
    } elseif ((int)$inicio >= (int)$fim) {
        $erro = "O número inicial deve ser menor que o número final.";
    } else {
        $inicio = (int)$inicio;
        $fim    = (int)$fim;
        $pares  = [];

        for ($i = $inicio; $i <= $fim; $i++) {
            if ($i % 2 == 0) {
                $pares[] = $i;
            }
        }

        if (empty($pares)) {
            $resultado = "Não há números pares entre $inicio e $fim.";
        } else {
            $resultado = "Pares entre $inicio e $fim: " . implode(", ", $pares);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sequência de Pares</title>
</head>
<body>
    <h2>Sequência de Pares</h2>

    <form method="POST" action="">
        <label>Número inicial:
            <input type="text" name="inicio" value="<?= htmlspecialchars($_POST['inicio'] ?? '') ?>">
        </label>
        <br><br>
        <label>Número final:
            <input type="text" name="fim" value="<?= htmlspecialchars($_POST['fim'] ?? '') ?>">
        </label>
        <br><br>
        <button type="submit">Listar Pares</button>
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