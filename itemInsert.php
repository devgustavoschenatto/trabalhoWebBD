<?php
    // criar conexao
    include_once("conexao.php");
    $conexao= conectaBD();

    $codigo    = $_POST["input_codigo"];
    $nome      = $_POST["input_nome"];
    $referencia     = $_POST["input_referencia"];
    $quantidade     = $_POST["input_quantidade"];
    $preco     = $_POST["input_preco"];
      
    $sql= "INSERT INTO item(codigo, nome, referencia, quantidade, preco) 
           VALUES ('{$codigo}','{$nome}', '{$referencia}', '{$quantidade}', '{$preco}')";
    mysqli_query($conexao,$sql) or die(mysqli_error($conexao));

    echo "Cadastro com Sucesso!";

    mysqli_close($conexao);
?>
