<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Consulta Funcionário</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Selecionar Funcionário</h2>
<a href="menu.php">Cadastrar Funcionario</a>
    <a href="cadastroDep.php">Cadastrar Dependente</a>
    <a href="Consulta.php">Consultar Dependente</a>
    <a href="index.php">Sair</a><br><br><br><br>

<form action="atualizar.php" method="post">

    <select name="funcionario" required>

        <?php

        include_once('conexao.php');

        $busca = mysqli_query($conexao, "SELECT * FROM Funcionario");

        while($linha = mysqli_fetch_array($busca)){

            echo "<option value='".$linha['Cod_funcionario']."'>
                    ".$linha['Nome_funcionario']."
                  </option>";
        }

        ?>

    </select>

    <input type="submit" value="Consultar">

</form>

</body>

</html>