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
      $get1 = filter_input(INPUT_GET, "var_cnpj");
      $get2 = filter_input(INPUT_GET, "var_nome");
      $get3 = filter_input(INPUT_GET, "var_telefone");
   ?>

   <b><font color="#0000FF">Tela de Edição de FORNECEDORES</font></b>
      </br> </br>

    <form action="fornecedorUpdate.php" method="post">

     <b> CNPJ:</b> <input type="text" name="input_cnpj" size="16" value="<?php echo $get1?>" readonly>
       </br></br>

    <b> Nome:</b> <input type="text" name="input_nome" size="30" value="<?php echo $get2?>">
       </br></br>

    <b> Telefone:</b> <input type="text" name="input_telefone" size="16" value="<?php echo $get3?>">
       </br></br>

    <input type="submit" value="Salvar">

   </form>

</BODY>
</HTML>
