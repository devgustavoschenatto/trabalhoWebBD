<!DOCTYPE HTML>
<HTML>
<head>
    <meta charset="utf-8"/>
    <title>Separação de Pedido</title>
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
   <h1>Separação de Pedido</h1>

     <form name="cadSeparacao" method="POST" action="separacaoInsert.php">
     <div>

    <b> Cliente:</b> <input type="text" name="input_cliente" size="30" maxlength="100" required>
       </br></br>

        <b>Item:</b>
        <select name="input_codigo_item" required>
        <option value="">Selecione</option>
        <?php
            include_once("conexao.php");

            $conn = conectaBD();

            $select = "SELECT codigo, nome, referencia, quantidade FROM item order by nome";
            $resultado = mysqli_query($conn, $select);

            while($i = mysqli_fetch_assoc($resultado)){
            ?>
             <option value="<?php echo $i['codigo'];?>">
                            <?php echo $i['codigo'] . " - " . $i['nome'] . " (" . $i['referencia'] . ") - estoque: " . $i['quantidade'];?>
             </option>
        <?php
           }
        ?>
          </select>
       </br></br>

    <b> Quantidade:</b> <input type="number" name="input_quantidade" min="1" required>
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

    <b> Status:</b>
        <select name="input_status" required>
            <option value="pendente">Pendente</option>
            <option value="separado">Separado</option>
        </select>
       </br></br>

     </div>
        <input type="reset" value="Limpar">   <input type="submit" value="Cadastrar">
    </form>

    <?php
        mysqli_close($conn);
    ?>
    <h4><a href="separacaoSelect.php">Ver separações</a></h4>

</BODY>
</HTML>
