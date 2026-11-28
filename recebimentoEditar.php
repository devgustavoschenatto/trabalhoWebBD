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
      $get1 = filter_input(INPUT_GET, "var_id");
      $get2 = filter_input(INPUT_GET, "var_nota_fiscal");
      $get3 = filter_input(INPUT_GET, "var_cnpj_fornecedor");
      $get4 = filter_input(INPUT_GET, "var_codigo_item");
      $get5 = filter_input(INPUT_GET, "var_codigo_funcionario");
      $get6 = filter_input(INPUT_GET, "var_quantidade");
   ?>

   <b><font color="#0000FF">Tela de Edição de RECEBIMENTOS</font></b>
      </br> </br>

    <form action="recebimentoUpdate.php" method="post">

     <b> ID:</b> <input type="text" name="input_id" size="8" value="<?php echo $get1?>" readonly>
       </br></br>

    <b> NF:</b> <input type="text" name="input_nota_fiscal" size="20" value="<?php echo $get2?>">
       </br></br>

    <b> Fornecedor (CNPJ):</b> <input type="text" name="input_cnpj_fornecedor" size="16" value="<?php echo $get3?>">
       </br></br>

    <b> Item (Código):</b> <input type="text" name="input_codigo_item" size="8" value="<?php echo $get4?>">
       </br></br>

    <b> Funcionário (Código):</b> <input type="text" name="input_codigo_funcionario" size="8" value="<?php echo $get5?>">
       </br></br>

    <b> Quantidade:</b> <input type="text" name="input_quantidade" size="10" value="<?php echo $get6?>">
       </br></br>

    <input type="submit" value="Salvar">

   </form>

</BODY>
</HTML>
