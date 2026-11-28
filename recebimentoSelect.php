<!DOCTYPE HTML>
<HTML>
<head>
    <meta charset="utf-8"/>
    <title>Recebimentos</title>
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
   <h1>Lista de Recebimentos</h1>
 
     <table>
      <tr>
        <td><b>ID</b></td>
        <td><b>NF</b></td>
        <td><b>Fornecedor</b></td>
        <td><b>Item</b></td>
        <td><b>Referência</b></td>
        <td><b>Quantidade</b></td>
        <td><b>Funcionário</b></td>
        <td><b>Data</b></td>
        <td><b>Alterar</b></td>
        <td><b>Excluir</b></td>
     </tr>
 
       <?php
            // criar conexao
            include_once("conexao.php");
            $conexao = conectaBD();
 
            $sql = "select recebimento.id, recebimento.nota_fiscal, recebimento.quantidade,
                           recebimento.data_recebimento, recebimento.cnpj_fornecedor,
                           recebimento.codigo_item, recebimento.codigo_funcionario,
                           fornecedor.nome as nomefornecedor,
                           item.nome as nomeitem, item.referencia,
                           funcionario.nome as nomefuncionario
                    from recebimento join fornecedor on recebimento.cnpj_fornecedor = fornecedor.cnpj
                                     join item on recebimento.codigo_item = item.codigo
                                     join funcionario on recebimento.codigo_funcionario = funcionario.codigo
                    order by recebimento.data_recebimento desc";
 
            $resultado = mysqli_query($conexao, $sql);
 
            while($i = mysqli_fetch_assoc($resultado)){
        ?>
             <tr>
                <td><?php echo $i['id'];?></td>
                <td><?php echo $i['nota_fiscal'];?></td>
                <td><?php echo $i['cnpj_fornecedor'] . " - " . $i['nomefornecedor'];?></td>
                <td><?php echo $i['codigo_item'] . " - " . $i['nomeitem'];?></td>
                <td><?php echo $i['referencia'];?></td>
                <td><?php echo $i['quantidade'];?></td>
                <td><?php echo $i['codigo_funcionario'] . " - " . $i['nomefuncionario'];?></td>
                <td><?php echo date("d/m/Y H:i", strtotime($i['data_recebimento']));?></td>

                <td><a href="<?php echo "recebimentoEditar.php?var_id=". urlencode($i['id'])."&var_nota_fiscal=".urlencode($i['nota_fiscal'])."&var_cnpj_fornecedor=".urlencode($i['cnpj_fornecedor'])."&var_codigo_item=".urlencode($i['codigo_item'])."&var_codigo_funcionario=".urlencode($i['codigo_funcionario'])."&var_quantidade=".urlencode($i['quantidade'])?>">Alterar</a></td>
                <td><a href="<?php echo "recebimentoDelete.php?var_id=". urlencode($i['id'])?>">Excluir</a></td>
             </tr>
            <?php
           }
            ?>
     </table>
     <h4><a href="recebimento.php">Cadastrar novo RECEBIMENTO</a></h4>
     <h4><a href="index.html">Voltar ao início</a></h4>
 
     <?php
      mysqli_close($conexao);
     ?>
</BODY>
</HTML>
 