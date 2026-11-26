<?php
    // criar conexao
    include_once("conexao.php");
    $conexao= conectaBD();
 
   $var_codigo = $_POST["input_codigo"];
   $var_nome   = $_POST["input_nome"];
   $var_cargo  = $_POST["input_cargo"];
 
   $SQL = "UPDATE funcionario
              SET    nome  = '$var_nome',
                     cargo = '$var_cargo'
              WHERE  codigo = '{$var_codigo}';";
 
   mysqli_query($conexao, $SQL) or die(mysqli_error($conexao));
 
   echo "Alterado com Sucesso!";
 
// encerrar conexão
   mysqli_close($conexao);
?>
 