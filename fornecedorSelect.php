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
   <b><font color="#0000FF">Lista de Fornecedores</font></b>
      </br> </br>
 
     <table border = "1">
      <tr>
        <td><b>CNPJ</b></td>
        <td><b>Nome</b></td>
        <td><b>Telefone</b></td>
        <td><b>Alterar</b></td>
        <td><b>Excluir</b></td>
     </tr>
 
       <?php
            // criar conexao
            include_once("conexao.php");
            $conexao = conectaBD();
 
            $sql = "SELECT cnpj, nome, telefone FROM fornecedor ORDER BY nome;";
 
            $resultado = mysqli_query($conexao, $sql);
 
            while($i = mysqli_fetch_assoc($resultado)){
        ?>
             <tr>
                <td><?php echo $i['cnpj'];?></td>
                <td><?php echo $i['nome'];?></td>
                <td><?php echo $i['telefone'];?></td>
 
                <td><a href="<?php echo "fornecedorEditar.php?var_cnpj=". urlencode($i['cnpj'])."&var_nome=".urlencode($i['nome'])."&var_telefone=".urlencode($i['telefone'])?>">Alterar</a></td>
                <td><a href="<?php echo "fornecedorDelete.php?var_cnpj=". urlencode($i['cnpj'])?>">Excluir</a></td>
             </tr>
            <?php
           }
            ?>
     </table>
     <h4><a href="fornecedor.html">Cadastrar novo FORNECEDOR</a></h4>
     <h4><a href="index.html">Voltar ao início</a></h4>
 
     <?php
      mysqli_close($conexao);
     ?>
</BODY>
</HTML>
 