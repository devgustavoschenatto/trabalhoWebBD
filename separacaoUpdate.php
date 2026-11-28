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
   $var_cliente      = $_POST["input_cliente"];
   $var_item         = $_POST["input_codigo_item"];
   $var_quantidade   = $_POST["input_quantidade"];
   $var_funcionario  = $_POST["input_codigo_funcionario"];
   $var_status       = $_POST["input_status"];

   $SQL = "UPDATE pedido
              SET    cliente            = '$var_cliente',
                     codigo_item        = '$var_item',
                     quantidade         = $var_quantidade,
                     codigo_funcionario = '$var_funcionario',
                     status             = '$var_status'
              WHERE  id = '{$var_id}';";

   mysqli_query($conexao, $SQL) or die(mysqli_error($conexao));

   echo "Alterado com Sucesso!";

// encerrar conexão
   mysqli_close($conexao);
?>

</BODY>
</HTML>
