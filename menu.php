<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="menu.php">Cadastrar Funcionario</a>
    <a href="cadastroDep.php">Cadastrar Dependente</a>
    <a href="Consulta.php">Consultar Funcionario</a>
    <a href="index.php">Sair</a>

<br><br><br><br>

<h2>Cadastrar Funcionário</h2>

<form method="post">

Nome: <input type="text" name="nome"><br>
Telefone: <input type="tel" name="tel"><br>
Endereço: <input type="text" name="end"><br>
<br>
<input type="submit" value="Cadastrar Funcionario">


</form>

<?php
include_once('conexao.php');

if($_POST){
    $nome= $_POST['nome'];
    $tel = $_POST['tel'];
    $end= $_POST['end'];

    $manda = mysqli_query($conexao, "INSERT INTO Funcionario(Nome_funcionario,Telefone,Endereco) VALUES('$nome','$tel','$end')");

    echo "<br> Funcionario Cadastrado com sucesso";



}


?>




</body>
</html>