<?php

// CLASE personaje: el molde con el que crearemos los personajes del juego
// Este fichero define SOLO la clase y lo usaremos en el siguiente fichero para crear los objetos

class Personaje{

    // PROPIEDADES: los datos que tendrá cada personaje
    public string $nombre;
    public int $vida;
    public int $ataque;

    // CONSTANTES DE CLASE: un valor fijo que es igual para TODOS los personajes
    const VIDA_MAXIMA = 100;

    // CONSTRUCTOR: se ejecuta automática al hacer new
    public function __construct($nombre, $ataque){
        //$this es "el objeto que estoy creando"
        $this->nombre = $nombre;
        $this->ataque = $ataque;
        $this->vida = self::VIDA_MAXIMA; // todos empiezan con la misma vida y por eso uso la constante y no paso vida como parámetro al constructor
    }

    // MÉTODO que devuelve un valor
    public function estaVivo(){
        return $this->vida > 0;
    }

    // MÉTODO cambia una propiedad del propio objeto
    public function recibirTorta($danio){
        $this->vida = $this->vida - $danio;
        if($this->vida < 0){
            $this->vida = 0;
        }
    }

    // MÉTODO que recibe otro objeto y llama a uno de sus métodos
    public function atacar($enemigo){
        $danio = rand(1, $this->ataque); // daño aleatorio entre y el ataque del bicho
        $enemigo->recibirTorta($danio);
        return $this->nombre . " tortea a " . $enemigo->nombre . " y le quita ". $danio . " de vida";
    }
}