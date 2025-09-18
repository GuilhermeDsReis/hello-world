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
echo "<p> Meu nome é $nome, nasci em $anoNascimento e tenho $idade anos.</p>";

echo gettype($idade); // gettype() mostra o tipo da variável

echo "<br>";

var_dump($idade); // var_dump() mostra o tipo e o valor da variável
echo "<br>";
var_dump(is_float($idade)); // is_float() verifica se a variável é do tipo float (número com casas decimais)
var_dump(is_int($idade)); // is_int() verifica se a variável é do tipo inteiro (número sem casas decimais)
var_dump(is_string($idade)); // is_string() verifica se a variável é do tipo string (texto)

echo "<br>";
$numeroComoTexto = "1234"; // número como texto
$numeroConvertido = (float)$numeroComoTexto; // convertendo texto para número inteiro
$numeroConvertido = (int)$numeroComoTexto; // convertendo texto para número inteiro

echo $numeroConvertido; // 1234.0

?>



<!-- Aqui vai código HTML -->

