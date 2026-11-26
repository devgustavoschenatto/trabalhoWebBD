<?php
    // criar conexao
    include_once("conexao.php");
    $conexao= conectaBD();

   $var_codigo     = $_POST["input_codigo"];
   $var_nome       = $_POST["input_nome"];
   $var_referencia = $_POST["input_referencia"];
   $var_quantidade = $_POST["input_quantidade"];
   $var_preco      = $_POST["input_preco"];

   $SQL = "UPDATE item
              SET    nome       = '$var_nome',
                     referencia = '$var_referencia',
                     quantidade = $var_quantidade,
                     preco      = $var_preco
              WHERE  codigo = '{$var_codigo}';";

   mysqli_query($conexao, $SQL) or die(mysqli_error($conexao));

   echo "Alterado com Sucesso!";

// encerrar conexão
   mysqli_close($conexao);
?>
