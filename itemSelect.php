<!DOCTYPE HTML>
<HTML>
<meta charset="utf-8"/>
<head>
   <style>
        body {
            display: grid;
            place-content: center;
            justify-items: center;
            min-height: 100vh;
            margin: 0;
            text-align: center;
        }
        table {
            border-collapse: collapse;
        }
        td {
            border: 1px solid black;
            padding: 6px 14px;
        }
        h4 {
            margin: 8px 0;
        }
    </style>

</head>
<BODY>
   <b><font color="#0000FF">Lista de Estoque</font></b>
      </br> </br>
 
     <table border = "1">
      <tr>
        <td><b>Código</b></td>
        <td><b>Nome</b></td>
        <td><b>Quantidade</b></td>
        <td><b>Referência</b></td>
        <td><b>Preço</b></td>
        <td><b>Alterar</b></td>
        <td><b>Excluir</b></td>
     </tr>
 
       <?php
            // criar conexao
            include_once("conexao.php");
            $conexao = conectaBD();
 
            $sql = "SELECT codigo, nome, quantidade, referencia, preco FROM item ORDER BY nome;";
 
            $resultado = mysqli_query($conexao, $sql);
 
            while($i = mysqli_fetch_assoc($resultado)){
        ?>
             <tr>
                <td><?php echo $i['codigo'];?></td>
                <td><?php echo $i['nome'];?></td>
                <td><?php echo $i['quantidade'];?></td>
                <td><?php echo $i['referencia'];?></td>
                <td><?php echo $i['preco'];?></td>
 
                <td><a href="<?php echo "itemEditar.php?var_codigo=". urlencode($i['codigo'])."&var_nome=".urlencode($i['nome'])."&var_referencia=".urlencode($i['referencia'])."&var_quantidade=".urlencode($i['quantidade'])."&var_preco=".urlencode($i['preco'])?>">Alterar</a></td>
                <td><a href="<?php echo "itemDelete.php?var_codigo=". urlencode($i['codigo'])?>">Excluir</a></td>
             </tr>
            <?php
           }
            ?>
     </table>
     <h4><a href="item.html">Cadastrar novo Item</a></h4>
     <h4><a href="index.html">Voltar ao início</a></h4>
 
     <?php
      mysqli_close($conexao);
     ?>
</BODY>
</HTML>
 