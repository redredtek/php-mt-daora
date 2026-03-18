<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ano_nascimento = isset($_POST["ano_nascimento"]) ? trim($_POST["ano_nascimento"]) : "";

    if (empty($ano_nascimento)) {
        $erro = "Preencha o ano de nascimento.";
    } elseif (!is_numeric($ano_nascimento) || (int)$ano_nascimento != $ano_nascimento) {
        $erro = "O ano deve ser um número inteiro.";
    } else {
        $ano_atual = (int)date("Y");
        $idade     = $ano_atual - (int)$ano_nascimento;

        if ($idade < 0 || (int)$ano_nascimento > $ano_atual) {
            $erro = "Ano de nascimento inválido.";
        } else {
            if ($idade >= 18 && $idade < 70) {
                $situacao = "Voto Obrigatório";
            } elseif (($idade >= 16 && $idade < 18) || $idade >= 70) {
                $situacao = "Voto Facultativo";
            } else {
                $situacao = "Não pode votar";
            }

            $resultado = [
                "idade"    => $idade,
                "situacao" => $situacao,
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Verificador de Idade (Votação)</title>
</head>
<body>
    <h2>Verificador de Idade (Votação)</h2>

    <form method="POST" action="">
        <label>Ano de nascimento:
            <input type="text" name="ano_nascimento" value="<?= htmlspecialchars($_POST['ano_nascimento'] ?? '') ?>">
        </label>
        <br><br>
        <button type="submit">Verificar</button>
    </form>

    <?php if ($erro): ?>
        <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <?php if ($resultado): ?>
        <p>Idade: <?= $resultado['idade'] ?> anos</p>
        <p>Situação: <?= $resultado['situacao'] ?></p>
    <?php endif; ?>

    <button><a href="index.php">Voltar</a></button>
</body>
</html>