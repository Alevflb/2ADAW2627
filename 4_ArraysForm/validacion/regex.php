<?php


<<<<<<< HEAD
$hola = preg_match('/ab*c/', 'abbbbc', $matches)."<br>";
=======
// echo preg_match('/(a)(b)*(c)(d)+/', 'dacd', $matches)."<br>";
// print_r($matches);

// // preg_match('/(a)(b)*(c)/', 'ac', $matches, PREG_UNMATCHED_AS_NULL);
// // var_dump($matches);
>>>>>>> e6379c8b7c4fdad8fc670ba2c5d0ab760d2157c7

var_dump($matches);
echo "<br> hola <br>";
preg_match('/(a)(b)*(c)/', 'ac', $matches, PREG_UNMATCHED_AS_NULL);
var_dump($matches);

$cadena = "julai123";

// if(preg_match('/\w{5}\d{3,}/',$cadena)) echo "dentro";
// else echo "fuera";

// echo "<pre>". trim(preg_replace("/\s+/", " " ,"                   holiiiii               holiii              "))."</pre>";

/**
 * \d => un dígito (0-9)
 * \D => no dígito
 * \w => carácter alfanumérico (letras y dígitos)
 * \W => no carácter alfanumérico
 * \s => espacio en blanco
 * \S => no espacio en blanco
 * . => lo que sea menos salto de línea
 * + => uno o más
 * * => cero o más
 * ? => cero o uno
 * ^ => empieza por
 * $ => termina por
 * [] => conjunto de caracteres que puede coincidir con uno cualquier de los caracteres dentro del cjto
 * (?=...) => búsqueda anticipada; verifica que la condiciń de dentro de los paréntesis esté presente en algún lugar de la cadena
 * (... | ... | ...) => define un grupo de opciones; (19|20)
 */

// Detectar si contiene uno o más números
echo "<h3>Ej1</h3>";
$cadena = "9Hola1";
if(preg_match("/\d+/",$cadena,$matches)){ 
    echo "$cadena contiene números <br>";
    print_r($matches);
    echo "<br>";
} else{
    echo "$cadena no contiene números <br>";
}

// Cadena que detecte exactamente 5 dígitos (tiene o no formato de código postal)
echo "<h3>Ej2</h3>";
$cadena = "Hola123";
if(preg_match("/\d/",$cadena)) echo "$cadena contiene números <br>";
else echo "$cadena no contiene números <br>";

// Cadena que empieza por 8 dígitos y termina por una sola letra mayúscula
// "/^\d{8}[A-Z]$/"

// Termina por letra
// "/[a-zA-Z]$/"

//Solo números de principio a fin
// "/^[0-9]+$/"

//Solo vocales
// "/^[aeiou]+$/"

// Cadena que valide que un número de teléfono
// Versión samu: El teléfono debe empezar por el dígito 9,6 o 7
// Versión Abdellah: Añadir el prefijo del número español (+34934343434)
$cadena = "+34792977666";
if(preg_match("/^\+34(9|6|7)\d{8}$/",$cadena)) echo "OLEEE";
else echo "NOOO";
?>