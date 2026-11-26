<?php
    // criar conexao
    include_once("conexao.php");
    $conexao= conectaBD();

    $nome    = $_POST["input_nome"];
    $cnpj      = $_POST["input_cnpj"];
    $telefone     = $_POST["input_telefone"];
      
    $sql= "INSERT INTO fornecedor(nome, cnpj, telefone) 
           VALUES ('{$nome}','{$cnpj}', '{$telefone}')";
    mysqli_query($conexao,$sql) or die(mysqli_error($conexao));

    echo "Cadastro com Sucesso!";

    mysqli_close($conexao);
?>
