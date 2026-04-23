<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabalho pw</title>
</head>
<body>
    <h1>Questao 1</h1>
    <?php
      $nome= 'Gabriela';
      $anoDeNascimento = 2009;
      $idade = date('Y') - $anoDeNascimento;

      echo "<p>Ola $nome! Voce tem $idade anos de idade.</p>";

    ?>

    <a href="questao2.php">Questao 2</a>
    
</body>
</html>