<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


<h2>Cadastro No sistema</h2>

<form method="post">

    <label for="">Nome:</label>
    <input type="text" name="nome">

    <label for="">Senha</label>
    <input type="password" name="senha">


<input type="submit" value="Cadastrar">
</form> 
<?php
include_once('conexao.php');

if($_POST){
$nome= $_POST['nome'];

$senha= $_POST['senha'];

$manda = mysqli_query($conexao,"INSERT INTO Usuario(Nome,Senha) VALUES('$nome','$senha')");

if($manda){
   
echo "<br><br><br>Aguarde... você está sendo redirecionado.";
 header("refresh:1;url=index.php");
}


}



?>





    
</body>
</html>