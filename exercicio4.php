<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n1 = isset($_POST["n1"]) ? trim($_POST["n1"]) : "";
    $n2 = isset($_POST["n2"]) ? trim($_POST["n2"]) : "";

    if (empty($n1) || empty($n2)) {
        $erro = "Preencha todos os campos.";
    } elseif (!is_numeric($n1) || !is_numeric($n2)) {
        $erro = "As notas devem ser numéricas.";
    } elseif ((float)$n1 < 0 || (float)$n1 > 10 || (float)$n2 < 0 || (float)$n2 > 10) {
        $erro = "As notas devem estar entre 0 e 10.";
    } else {
        $media = ((float)$n1 + (float)$n2) / 2;

        if ($media >= 7) {
            $situacao = "Aprovado";
        } elseif ($media >= 4) {
            $situacao = "Em Recuperação";
        } else {
            $situacao = "Reprovado";
        }

        $resultado = [
            "media"    => number_format($media, 2, ',', '.'),
            "situacao" => $situacao,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Situação do Aluno</title>
</head>
<body>
    <h2>Situação do Aluno</h2>

    <form method="POST" action="">
        <label>Nota 1 (N1):
            <input type="text" name="n1" value="<?= htmlspecialchars($_POST['n1'] ?? '') ?>">
        </label>
        <br><br>
        <label>Nota 2 (N2):
            <input type="text" name="n2" value="<?= htmlspecialchars($_POST['n2'] ?? '') ?>">
        </label>
        <br><br>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($erro): ?>
        <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <?php if ($resultado): ?>
        <p>Média: <?= $resultado['media'] ?></p>
        <p>Situação: <?= $resultado['situacao'] ?></p>
    <?php endif; ?>

    <button><a href="index.php">Voltar</a></button>
</body>
</html>