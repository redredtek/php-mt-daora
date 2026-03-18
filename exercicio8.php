<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n1        = isset($_POST["n1"])        ? trim($_POST["n1"])        : "";
    $n2        = isset($_POST["n2"])        ? trim($_POST["n2"])        : "";
    $operacao  = isset($_POST["operacao"])  ? trim($_POST["operacao"])  : "";

    if (empty($n1) || empty($n2) || empty($operacao)) {
        $erro = "Preencha todos os campos.";
    } elseif (!is_numeric($n1) || !is_numeric($n2)) {
        $erro = "Os valores devem ser numéricos.";
    } else {
        $n1 = (float)$n1;
        $n2 = (float)$n2;

        switch ($operacao) {
            case "somar":
                $simbolo  = "+";
                $calc     = $n1 + $n2;
                break;
            case "subtrair":
                $simbolo  = "-";
                $calc     = $n1 - $n2;
                break;
            case "multiplicar":
                $simbolo  = "×";
                $calc     = $n1 * $n2;
                break;
            case "dividir":
                if ($n2 == 0) {
                    $erro = "Divisão por zero não é permitida.";
                    break;
                }
                $simbolo  = "÷";
                $calc     = $n1 / $n2;
                break;
            default:
                $erro = "Operação inválida.";
        }

        if (!$erro) {
            $resultado = number_format($n1, 2, ',', '.') . " $simbolo " .
                         number_format($n2, 2, ',', '.') . " = " .
                         number_format($calc, 2, ',', '.');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Calculadora Simples</title>
</head>
<body>
    <h2>Calculadora Simples</h2>

    <form method="POST" action="">
        <label>Número 1:
            <input type="text" name="n1" value="<?= htmlspecialchars($_POST['n1'] ?? '') ?>">
        </label>
        <br><br>
        <label>Operação:
            <select name="operacao">
                <option value="">-- escolha --</option>
                <?php
                $opcoes = ["somar" => "Somar", "subtrair" => "Subtrair", "multiplicar" => "Multiplicar", "dividir" => "Dividir"];
                foreach ($opcoes as $val => $label):
                ?>
                    <option value="<?= $val ?>" <?= (isset($_POST['operacao']) && $_POST['operacao'] == $val) ? 'selected' : '' ?>>
                        <?= $label ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <br><br>
        <label>Número 2:
            <input type="text" name="n2" value="<?= htmlspecialchars($_POST['n2'] ?? '') ?>">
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