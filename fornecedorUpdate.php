<?php
    // criar conexao
    include_once("conexao.php");
    $conexao= conectaBD();

   $var_cnpj     = $_POST["input_cnpj"];
   $var_nome     = $_POST["input_nome"];
   $var_telefone = $_POST["input_telefone"];

   $SQL = "UPDATE fornecedor
              SET    nome     = '$var_nome',
                     telefone = '$var_telefone'
              WHERE  cnpj = '{$var_cnpj}';";

   mysqli_query($conexao, $SQL) or die(mysqli_error($conexao));

   echo "Alterado com Sucesso!";

// encerrar conexão
   mysqli_close($conexao);
?>
