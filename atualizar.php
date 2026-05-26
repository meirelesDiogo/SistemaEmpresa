<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Dados do Funcionário</title>

    <style>

        body{
            font-family: Arial;
        }

        .box{
            width: 600px;
            margin: auto;
            margin-top: 30px;
            border: 1px solid #000;
            padding: 20px;
            border-radius: 10px;
        }

    </style>

</head>

<body>
<a href="menu.php">Cadastrar Funcionario</a>
    <a href="cadastroDep.php">Cadastrar Dependente</a>
    <a href="Consulta.php">Consultar Dependente</a>
    <a href="index.php">Sair</a><br><br><br><br>
<?php

include_once('conexao.php');

$codFuncionario = $_POST['funcionario'];

/* =========================
   BUSCA FUNCIONÁRIO
========================= */

$buscaFunc = mysqli_query(
    $conexao,
    "SELECT * FROM Funcionario 
     WHERE Cod_funcionario = '$codFuncionario'"
);

$func = mysqli_fetch_array($buscaFunc);

?>

<div class="box">

<h2>Funcionário</h2>

<p><b>Nome:</b> <?php echo $func['Nome_funcionario']; ?></p>
<p><b>Telefone:</b> <?php echo $func['Telefone']; ?></p>
<p><b>Endereço:</b> <?php echo $func['Endereco']; ?></p>

<hr>

<h2>Dependentes</h2>

<?php

/* =========================
   ATUALIZA DEPENDENTE
========================= */

if(isset($_POST['atualizar'])){

    $codDep = $_POST['cod_dependente'];
    $nome = $_POST['nome'];
    $data = $_POST['data_nascimento'];

    mysqli_query(
        $conexao,
        "UPDATE Dependente 
         SET Nome_dependente='$nome',
             Data_nascimento='$data'
         WHERE Cod_dependente='$codDep'"
    );

    echo "<p><b>Dependente atualizado!</b></p>";
}

/* =========================
   BUSCA DEPENDENTES
========================= */

$buscaDep = mysqli_query(
    $conexao,
    "SELECT * FROM Dependente 
     WHERE Cod_funcionario = '$codFuncionario'"
);

while($dep = mysqli_fetch_array($buscaDep)){

    echo "
    <form method='post'>

        <input type='hidden' name='funcionario' value='$codFuncionario'>
        <input type='hidden' name='cod_dependente' value='".$dep['Cod_dependente']."'>

        <p>
        <b>Nome:</b>
        <input type='text' name='nome' value='".$dep['Nome_dependente']."'>
        </p>

        <p>
        <b>Nascimento:</b>
        <input type='date' name='data_nascimento' value='".$dep['Data_nascimento']."'>
        </p>

        <input type='submit' name='atualizar' value='Atualizar'>
        <hr>

    </form>
    ";
}

?>

</div>

</body>

</html>