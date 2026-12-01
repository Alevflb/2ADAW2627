<?php


$hola = preg_match('/ab*c/', 'abbbbc', $matches)."<br>";

var_dump($matches);
echo "<br> hola <br>";
preg_match('/(a)(b)*(c)/', 'ac', $matches, PREG_UNMATCHED_AS_NULL);
var_dump($matches);

$cadena = "julai123";

// if(preg_match('/\w{5}\d{3,}/',$cadena)) echo "dentro";
// else echo "fuera";

// echo "<pre>". preg_replace("/\s+/", " " ,"                   holiiiii               holiii              ")."</pre>";
?>