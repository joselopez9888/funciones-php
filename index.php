<?php


require_once 'includes/fibonacci.php';
require_once 'includes/primes.php';
require_once 'includes/palindrome.php';


echo "<strong>Serie Fibonacci (Primeros 10):</strong><br>";
$fib = generateFibonacci(10);
echo implode(', ', $fib) . "<br><br>";


$number = 17;
echo "<strong>Verifica $number es un numero primo:</strong><br>";
echo $number . (isPrime($number) ? " es un numero primo." : " no es un numero primo.") . "<br><br>";


$text = "Anita lava la tina";
echo "<strong>verifica si la siguiente expresion es \"$text\"  palindrome:</strong><br>";
echo "\"$text\"" . (isPalindrome($text) ? " si es palindrome" : " no es palindrome.") . "<br>";
?>
