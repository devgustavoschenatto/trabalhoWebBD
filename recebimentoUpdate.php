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

   $var_id           = $_POST["input_id"];
   $var_nota_fiscal  = $_POST["input_nota_fiscal"];
   $var_cnpj         = $_POST["input_cnpj_fornecedor"];
   $var_item         = $_POST["input_codigo_item"];
   $var_funcionario  = $_POST["input_codigo_funcionario"];
   $var_quantidade   = $_POST["input_quantidade"];

   $SQL = "UPDATE recebimento
              SET    nota_fiscal       = '$var_nota_fiscal',
                     cnpj_fornecedor   = '$var_cnpj',
                     codigo_item       = '$var_item',
                     codigo_funcionario = '$var_funcionario',
                     quantidade        = $var_quantidade
              WHERE  id = '{$var_id}';";

   mysqli_query($conexao, $SQL) or die(mysqli_error($conexao));

   echo "Alterado com Sucesso!";

// encerrar conexão
   mysqli_close($conexao);
?>

</BODY>
</HTML>
