<?php
// Traemos la clase desde su propio fichero
require "personaje.php";

// Creamos los objetos con new (los datos van al cosntructor: nombre y ataque)

$alianza = new Personaje("Luke Skywalker", 20);
$imperio = new Personaje("Darth Vader", 15);

echo "<h2>Den la bienvenida a nuestros luchadores</h2>";
echo $alianza->nombre . ": vida ". $alianza->vida .", ataque ". $alianza->ataque."<br>";
echo $imperio->nombre . ": vida ". $imperio->vida .", ataque ". $imperio->ataque."<br>";

// Cambiar una propiedad: Luke fuma porriyos galacticos
$alianza->ataque = 15;
echo $alianza->nombre . " ha perdido ataque por fumar porriyos interestelares. Su ataque actual es: ".$alianza->ataque."<br>";

// CONSTANTE DE CLASE: operador para acceder a constantes de clase es el ::
echo "Todos los combatientes empiezan con ". Personaje::VIDA_MAXIMA . " de vida<br>";

// Llamar a métodos: operador -> 
echo "<h2>A PEGARSE FEKAS</h2>";
$turno = 1;
while($alianza->estaVivo() && $imperio->estaVivo()){
    echo "<b>Turno ".$turno."</b><br>";
    echo $alianza->atacar($imperio) . "(le queda ".$imperio->vida.")<br>";

    // El imperio contraataca
    if($imperio->estaVivo()){
        echo $imperio->atacar($alianza) . "(le queda ".$alianza->vida.")<br>";
    }
    $turno++;
}

echo (!$alianza->estaVivo()) ? "<h3>Ha ganao el mal maligno: ". $imperio->nombre . "</h3>" : "<h3>Ha ganao la droga: ". $alianza->nombre . "</h3>";