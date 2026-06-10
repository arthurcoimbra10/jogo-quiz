<?php
include("conexao.php");

$nome = $_POST['nome'];

$pontos = 0;

if($_POST['q1'] == "Brasilia") $pontos++;
if($_POST['q2'] == "7") $pontos++;
if($_POST['q3'] == "Leonardo") $pontos++;
if($_POST['q4'] == "Marte") $pontos++;
if($_POST['q5'] == "25") $pontos++;


$resultado = ($pontos >= 3) ? "Parabéns" : "Melhore";

$sql = "INSERT INTO resultados(nome, pontuacao, resultado)
VALUES ('$nome', '$pontos', '$resultado')";

$conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Resultado</title>
    <style>
        body{
            font-family: Arial;
            background:#f4f4f4;
            text-align:center;
        }

        .box{
            width:400px;
            margin:100px auto;
            background:white;
            padding:20px;
            border-radius:10px;
        }
    </style>
</head>
<body>

<div class="box">
    <h1>Resultado</h1>

    <p><strong>Jogador:</strong> <?php echo $nome; ?></p>

    <p><strong>Pontuação:</strong> <?php echo $pontos; ?>/5</p>

    <p><strong>Status:</strong> <?php echo $resultado; ?></p>

    <a href="index.php">Jogar novamente</a>
</div>

</body>
</html>