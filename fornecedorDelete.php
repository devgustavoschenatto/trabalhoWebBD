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
    $conexao= conectaBD();

    $cnpj = filter_input(INPUT_GET, "var_cnpj");
    $dados= "DELETE FROM fornecedor WHERE cnpj = '{$cnpj}'";

    mysqli_query($conexao, $dados) or die(mysqli_error($conexao));

    echo "Excluído com Sucesso!";

    mysqli_close($conexao);
?>

</BODY>
</HTML>
