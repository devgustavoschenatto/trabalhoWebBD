<!DOCTYPE HTML>
<HTML>
<head>
    <meta charset="utf-8"/>
    <title>Separação de Pedidos</title>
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
   <h1>Separação de Pedidos</h1>

     <table>
      <tr>
        <td><b>ID</b></td>
        <td><b>Cliente</b></td>
        <td><b>Item</b></td>
        <td><b>Referência</b></td>
        <td><b>Quantidade</b></td>
        <td><b>Funcionário</b></td>
        <td><b>Status</b></td>
        <td><b>Data</b></td>
        <td><b>Alterar</b></td>
        <td><b>Excluir</b></td>
     </tr>

       <?php
            // criar conexao
            include_once("conexao.php");
            $conexao = conectaBD();

            $sql = "select pedido.id, pedido.cliente, pedido.quantidade, pedido.status,
                           pedido.data_pedido, pedido.codigo_item, pedido.codigo_funcionario,
                           item.nome as nomeitem, item.referencia,
                           funcionario.nome as nomefuncionario
                    from pedido join item on pedido.codigo_item = item.codigo
                                join funcionario on pedido.codigo_funcionario = funcionario.codigo
                    order by pedido.data_pedido desc";

            $resultado = mysqli_query($conexao, $sql);

            while($i = mysqli_fetch_assoc($resultado)){
        ?>
             <tr>
                <td><?php echo $i['id'];?></td>
                <td><?php echo $i['cliente'];?></td>
                <td><?php echo $i['codigo_item'] . " - " . $i['nomeitem'];?></td>
                <td><?php echo $i['referencia'];?></td>
                <td><?php echo $i['quantidade'];?></td>
                <td><?php echo $i['codigo_funcionario'] . " - " . $i['nomefuncionario'];?></td>
                <td><?php echo $i['status'];?></td>
                <td><?php echo date("d/m/Y H:i", strtotime($i['data_pedido']));?></td>

                <td><a href="<?php echo "separacaoEditar.php?var_id=". urlencode($i['id'])."&var_cliente=".urlencode($i['cliente'])."&var_codigo_item=".urlencode($i['codigo_item'])."&var_quantidade=".urlencode($i['quantidade'])."&var_codigo_funcionario=".urlencode($i['codigo_funcionario'])."&var_status=".urlencode($i['status'])?>">Alterar</a></td>
                <td><a href="<?php echo "separacaoDelete.php?var_id=". urlencode($i['id'])?>">Excluir</a></td>
             </tr>
            <?php
           }
            ?>
     </table>
     <h4><a href="separacao.php">Cadastrar nova SEPARAÇÃO</a></h4>
     <h4><a href="index.html">Voltar ao início</a></h4>

     <?php
      mysqli_close($conexao);
     ?>
</BODY>
</HTML>
