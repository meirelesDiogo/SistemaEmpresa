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
    <a href="Consulta.php">Consultar Dependente</a>
    <a href="index.php">Sair</a><br><br><br><br>
    <h2>Cadastro De Dependente</h2>
    <br>

    <form method="post">

Nome do Dependente <input type="text" name="nome"><br>
Data de Nascimento: <input type="date" name="data"><br>
Funcionario:
<select name="func" >

<?php
include_once('conexao.php');

$busca = mysqli_query($conexao, "SELECT * FROM Funcionario");
while($linha =mysqli_fetch_array($busca)){
   echo "<option value='".$linha['Cod_funcionario']."'>".$linha['Nome_funcionario']."</option>";
}


?>

</select>
<input type="submit" value="Cadastrar ">

    </form>
<?php
include_once('conexao.php');


    if($_POST){
        $nome= $_POST['nome'];
        $data = $_POST['data'];
        $func = $_POST['func'];

    $manda = mysqli_query($conexao, "INSERT INTO Dependente(Nome_dependente,Data_nascimento,Cod_funcionario) VALUES('$nome','$data','$func')");


echo "<br><br>Dependente Cadastrado com Sucesso";

    }


?>

</body>
</html>