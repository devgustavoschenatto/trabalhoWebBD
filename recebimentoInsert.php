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
 
    $nota        = mysqli_real_escape_string($conexao, $_POST["input_nota_fiscal"]);
    $cnpj        = mysqli_real_escape_string($conexao, $_POST["input_cnpj_fornecedor"]);
    $item        = mysqli_real_escape_string($conexao, $_POST["input_codigo_item"]);
    $funcionario = mysqli_real_escape_string($conexao, $_POST["input_codigo_funcionario"]);
    $quantidade  = (int) $_POST["input_quantidade"];
 
    if ($quantidade <= 0) {
        die("A quantidade deve ser maior que zero.");
    }
 
    // 1) registra o recebimento (a data é preenchida pelo banco)
    $sql = "INSERT INTO recebimento(nota_fiscal, cnpj_fornecedor, codigo_item, codigo_funcionario, quantidade)
            VALUES ('{$nota}', '{$cnpj}', '{$item}', '{$funcionario}', {$quantidade})";
    mysqli_query($conexao, $sql) or die(mysqli_error($conexao));
 
    // 2) soma a quantidade recebida no estoque do item
    $sql = "UPDATE item SET quantidade = quantidade + {$quantidade} WHERE codigo = '{$item}'";
    mysqli_query($conexao, $sql) or die(mysqli_error($conexao));
 
    echo "Cadastro com Sucesso! Estoque atualizado.";
 
    mysqli_close($conexao);
?>
<h4><a href="recebimento.php">Cadastrar outro recebimento</a></h4>
<h4><a href="recebimentoSelect.php">Ver recebimentos</a></h4>
 
</BODY>
</HTML>
