<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = isset($_POST["numero"]) ? trim($_POST["numero"]) : "";

    if (empty($numero)) {
        $erro = "Selecione um número.";
    } else {
        switch ((int)$numero) {
            case 1: $dia = "Domingo";        break;
            case 2: $dia = "Segunda-feira";  break;
            case 3: $dia = "Terça-feira";    break;
            case 4: $dia = "Quarta-feira";   break;
            case 5: $dia = "Quinta-feira";   break;
            case 6: $dia = "Sexta-feira";    break;
            case 7: $dia = "Sábado";         break;
            default: $dia = null;
        }

        if ($dia === null) {
            $erro = "Número inválido. Digite um valor entre 1 e 7.";
        } else {
            $resultado = "$numero - $dia";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Dia da Semana</title>
</head>
<body>
    <h2>Dia da Semana</h2>

    <form method="POST" action="">
        <label>Selecione um número:
            <select name="numero">
                <option value="">-- escolha --</option>
                <?php for ($i = 1; $i <= 7; $i++): ?>
                    <option value="<?= $i ?>" <?= (isset($_POST['numero']) && $_POST['numero'] == $i) ? 'selected' : '' ?>>
                        <?= $i ?>
                    </option>
                <?php endfor; ?>
            </select>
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