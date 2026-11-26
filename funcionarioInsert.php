<?php
    // criar conexao
    include_once("conexao.php");
    $conexao= conectaBD();

    $codigo    = $_POST["input_codigo"];
    $nome      = $_POST["input_nome"];
    $cargo     = $_POST["input_cargo"];
      
    $sql= "INSERT INTO funcionario(codigo, nome, cargo) 
           VALUES ('{$codigo}','{$nome}', '{$cargo}')";
    mysqli_query($conexao,$sql) or die(mysqli_error($conexao));

    echo "Cadastro com Sucesso!";

    mysqli_close($conexao);
?>
