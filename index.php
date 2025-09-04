<?php 
// Aqui vai código PHP

// Para criar variáveis usamos o $ junto com nome que queremos dar a variável 
// O PHP é fracamente tipado, não precisamos declarar um tipo.

$nome = "Guilherme";


echo "<h1 style='color:red;'>Olá, mundo!</h1>";
echo "Nome: " . $nome; // o PONTO faz a concatenação (junção) de textos e variáveis

// Para Variaveis de números, só não colocar aspas
$anoNascimento = 2003;
// Cálculos no PHP funcionam igual a todas as linguagens de programação
$idade = 2025 - $anoNascimento;
echo "<br> Idade: " . $idade;

// O PHP permite injetar variáveis dentro de textos com aspas duplas
echo "<p> Meu nome é $nome, nasci em $anoNascimento e tenho $idade anos.</p>"
?>

<!-- Aqui vai código HTML -->

