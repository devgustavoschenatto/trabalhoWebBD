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
      $get1 = filter_input(INPUT_GET, "var_codigo");
      $get2 = filter_input(INPUT_GET, "var_nome");
      $get3 = filter_input(INPUT_GET, "var_cargo");
   ?>
 
   <b><font color="#0000FF">Tela de Edição de FUNCIONÁRIOS</font></b>
      </br> </br>
 
    <form action="funcionarioUpdate.php" method="post">
 
     <b> Código:</b> <input type="text" name="input_codigo" size="8" value="<?php echo $get1?>" readonly>
       </br></br>
 
    <b> Nome:</b> <input type="text" name="input_nome" size="30" value="<?php echo $get2?>">
       </br></br>
 
    <b> Cargo:</b> <input type="text" name="input_cargo" size="15" value="<?php echo $get3?>">
       </br></br>
 
    <input type="submit" value="Salvar">
 
   </form>
 
</BODY>
</HTML>
 