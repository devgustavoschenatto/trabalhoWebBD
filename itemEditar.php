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
      $get3 = filter_input(INPUT_GET, "var_referencia");
      $get4 = filter_input(INPUT_GET, "var_quantidade");
      $get5 = filter_input(INPUT_GET, "var_preco");
   ?>

   <b><font color="#0000FF">Tela de Edição de ITENS</font></b>
      </br> </br>

    <form action="itemUpdate.php" method="post">

     <b> Código:</b> <input type="text" name="input_codigo" size="8" value="<?php echo $get1?>" readonly>
       </br></br>

    <b> Nome:</b> <input type="text" name="input_nome" size="30" value="<?php echo $get2?>">
       </br></br>

    <b> Referência:</b> <input type="text" name="input_referencia" size="30" value="<?php echo $get3?>">
       </br></br>

    <b> Quantidade:</b> <input type="text" name="input_quantidade" size="10" value="<?php echo $get4?>">
       </br></br>

    <b> Preço:</b> <input type="text" name="input_preco" size="15" value="<?php echo $get5?>">
       </br></br>

    <input type="submit" value="Salvar">

   </form>

</BODY>
</HTML>
