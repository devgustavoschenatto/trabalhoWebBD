<?php
 function conectaBD(){
   $servername = "localhost";
   $database = "gestao_estoque";
   $username = "root";
   $password = "";

   
   $conexao= mysqli_connect($servername, $username, $password, $database);
   if(!$conexao){
     die("Conexão falhou! ".mysqli_connect_error());
   }else{
    
   }
   return ($conexao);
 }
   function desconectaBD($conexao){
      mysqli_close($conexao);
  }
?>
