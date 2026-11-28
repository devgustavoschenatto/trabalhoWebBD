<!DOCTYPE HTML>
<HTML>
<head>
<meta charset="utf-8"/>
<style>
        body {
            display: grid;
            place-content: center;
            justify-items: center;
            min-height: 100vh;
            margin: 0;
            text-align: center;
        }
    </style>
</head>
<BODY>
<?php
    // criar conexao
    include_once("conexao.php");
    $conexao = conectaBD();

    $cliente     = mysqli_real_escape_string($conexao, $_POST["input_cliente"]);
    $item        = mysqli_real_escape_string($conexao, $_POST["input_codigo_item"]);
    $funcionario = mysqli_real_escape_string($conexao, $_POST["input_codigo_funcionario"]);
    $quantidade  = (int) $_POST["input_quantidade"];
    $status      = $_POST["input_status"];

    // só aceita os status que existem no formulário
    if ($status != "pendente" && $status != "separado") {
        $status = "pendente";
    }

    if ($quantidade <= 0) {
        die("A quantidade deve ser maior que zero.");
    }

    // se já está separado, precisa ter estoque suficiente
    if ($status == "separado") {
        $sql = "SELECT quantidade FROM item WHERE codigo = '{$item}'";
        $resultado = mysqli_query($conexao, $sql) or die(mysqli_error($conexao));
        $estoque = mysqli_fetch_assoc($resultado);

        if ($estoque["quantidade"] < $quantidade) {
            die("Estoque insuficiente. Disponível: " . $estoque["quantidade"]);
        }
    }

    // 1) registra o pedido (a data é preenchida pelo banco)
    $sql = "INSERT INTO pedido(cliente, codigo_item, quantidade, codigo_funcionario, status)
            VALUES ('{$cliente}', '{$item}', {$quantidade}, '{$funcionario}', '{$status}')";
    mysqli_query($conexao, $sql) or die(mysqli_error($conexao));

    // 2) se foi separado, tira a quantidade do estoque do item
    if ($status == "separado") {
        $sql = "UPDATE item SET quantidade = quantidade - {$quantidade} WHERE codigo = '{$item}'";
        mysqli_query($conexao, $sql) or die(mysqli_error($conexao));
    }

    echo "Cadastro com Sucesso!";

    mysqli_close($conexao);
?>
<h4><a href="separacao.php">Cadastrar outra separação</a></h4>
<h4><a href="separacaoSelect.php">Ver separações</a></h4>

</BODY>
</HTML>
