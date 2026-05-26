<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    

<h2>Login</h2>
    <form method="post">
    <label for="">Nome</label>
    <input type="text" name="nome">

    <label for="">Senha</label>
    <input type="password" name="senha">

    <input type="submit" value="Entrar">
    </form>    

    <p>Não tem um cadastro? <a href="cadastrar.php">Clique Aqui</a></p>

<?php
        include_once('conexao.php');

        if($_POST){
            $nome= $_POST['nome'];            
            $senha = $_POST['senha'];

            $busca= mysqli_query($conexao,"SELECT * FROM Usuario WHERE Nome='$nome' AND Senha='$senha'");
            
            if(mysqli_num_rows($busca)>0){
                echo "Aguarde... Você será Redirecionado";
                header("refresh:1;url=menu.php");
            }
            else{
                echo "<br><br>Nome Ou senha incorretos. Tente Novamente";
            }
            

        }

    ?>

</body>
</html>