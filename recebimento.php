<!DOCTYPE HTML>
<HTML>
<head>
    <meta charset="utf-8"/>
    <title>Recebimento de Mercadoria</title>
    <style>
        body {
            display: grid;
            place-content: center;
            justify-items: center;
            min-height: 100vh;
            margin: 0;
            text-align: center;
        }
        div {
            text-align: left;
        }
    </style>
</head>
<BODY>
   <h1>Recebimento de Mercadoria</h1>
 
     <form name="cadRecebimento" method="POST" action="recebimentoInsert.php">
     <div>
 
    <b> NF:</b> <input type="text" name="input_nota_fiscal" size="20" maxlength="20" required>
       </br></br>
 
        <b>Fornecedor:</b>
        <select name="input_cnpj_fornecedor" required>
        <option value="">Selecione</option>
        <?php
            include_once("conexao.php");
 
            $conn = conectaBD();
 
            $select = "SELECT cnpj, nome FROM fornecedor order by nome";
            $resultado = mysqli_query($conn, $select);
 
            while($i = mysqli_fetch_assoc($resultado)){
            ?>
             <option value="<?php echo $i['cnpj'];?>">
                            <?php echo $i['nome'] . " - " . $i['cnpj'];?>
             </option>
        <?php
           }
        ?>
          </select>
       </br></br>
 
        <b>Item:</b>
        <select name="input_codigo_item" required>
        <option value="">Selecione</option>
        <?php
            $select = "SELECT codigo, nome, referencia FROM item order by nome";
            $resultado = mysqli_query($conn, $select);
 
            while($i = mysqli_fetch_assoc($resultado)){
            ?>
             <option value="<?php echo $i['codigo'];?>">
                            <?php echo $i['codigo'] . " - " . $i['nome'] . " (" . $i['referencia'] . ")";?>
             </option>
        <?php
           }
        ?>
          </select>
       </br></br>
 
        <b>Funcionário:</b>
        <select name="input_codigo_funcionario" required>
        <option value="">Selecione</option>
        <?php
            $select = "SELECT codigo, nome FROM funcionario order by nome";
            $resultado = mysqli_query($conn, $select);
 
            while($i = mysqli_fetch_assoc($resultado)){
            ?>
             <option value="<?php echo $i['codigo'];?>">
                            <?php echo $i['codigo'] . " - " . $i['nome'];?>
             </option>
        <?php
           }
        ?>
          </select>
       </br></br>
 
    <b> Quantidade:</b> <input type="number" name="input_quantidade" min="1" required>
       </br></br>
 
     </div>
        <input type="reset" value="Limpar">   <input type="submit" value="Cadastrar">
    </form>
 
    <?php
        mysqli_close($conn);
    ?>
    <h4><a href="recebimentoSelect.php">Ver recebimentos</a></h4>
 
</BODY>
</HTML>
 