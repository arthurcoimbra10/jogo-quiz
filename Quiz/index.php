<!DOCTYPE html>
<html>
<head>
    <title>Quiz</title>
    <style>
        body{
            font-family: Arial;
            background:#f4f4f4;
            text-align:center;
        }

        .container{
            width:500px;
            margin:50px auto;
            background:white;
            padding:20px;
            border-radius:10px;
        }

        input, button{
            padding:10px;
            margin:10px;
        }

        button{
            background:#3498db;
            color:white;
            border:none;
            cursor:pointer;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Quiz</h1>
    <h2> Acerte no minimo 3 questões</h2>

    <form action="resultado.php" method="post">

        <input type="text" name="nome" placeholder="Nome do jogador" required>

        <h3>1. Capital do Brasil?</h3>
        <input type="radio" name="q1" value="Brasilia"> Brasília
        <input type="radio" name="q1" value="Rio"> Rio

        <h3>2. Quantos continentes existem?</h3>
        <input type="radio" name="q2" value="6"> 6
        <input type="radio" name="q2" value="7"> 7

        <h3>3. Quem pintou a Mona Lisa?</h3>
        <input type="radio" name="q3" value="Leonardo"> Leonardo da Vinci
        <input type="radio" name="q3" value="Picasso"> Picasso

        <h3>4. Qual planeta é conhecido como planeta vermelho?</h3>
        <input type="radio" name="q4" value="Marte"> Marte
        <input type="radio" name="q4" value="Venus"> Vênus

        <h3>5. Quanto é 5 x 5?</h3>
        <input type="radio" name="q5" value="25"> 25
        <input type="radio" name="q5" value="20"> 20


        <br>
        <button type="submit">Enviar</button>

    </form>
</div>

</body>
</html>