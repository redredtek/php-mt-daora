<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = isset($_POST["numero"]) ? trim($_POST["numero"]) : "";

    if (empty($numero)) {
        $erro = "Selecione um mês.";
    } else {
        switch ((int)$numero) {
            case 1:  $mes = "Janeiro";    break;
            case 2:  $mes = "Fevereiro";  break;
            case 3:  $mes = "Março";      break;
            case 4:  $mes = "Abril";      break;
            case 5:  $mes = "Maio";       break;
            case 6:  $mes = "Junho";      break;
            case 7:  $mes = "Julho";      break;
            case 8:  $mes = "Agosto";     break;
            case 9:  $mes = "Setembro";   break;
            case 10: $mes = "Outubro";    break;
            case 11: $mes = "Novembro";   break;
            case 12: $mes = "Dezembro";   break;
            default: $mes = null;
        }

        if ($mes === null) {
            $erro = "Número inválido. Digite um valor entre 1 e 12.";
        } else {
            $resultado = "$numero - $mes";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Mês por Extenso</title>
</head>
<body>
    <h2>Mês por Extenso</h2>

    <form method="POST" action="">
        <label>Selecione o número do mês:
            <select name="numero">
                <option value="">-- escolha --</option>
                <?php for ($i = 1; $i <= 12; $i++): ?>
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