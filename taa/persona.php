<?php
trait Validar{
    function validarRFC(){
        echo "RFC correcto";
    }

    function validarEmail(){
        echo "Email Correcto";
    }
}

interface Crud{
    public function crear();
    public function eliminar();
    public function consultar();
    public function actualizar();
}
  class Persona{
    public $nombre;
    public $apellido;
    protected $edad;
    public $telefono;
    static $idioma; //Variable de Clase
    private $isOlder;

    public function hablar(){}
    public function ver(){} 
    public function cantar(){}

    public function getEdad(){
        return $this->edad;
    }
    public function setEdad($edad){
        $this->isOlder = $edad>=18;
        $this->edad = $edad;
    }

    public function _construct(){
        $this->nombre = "";
        $this->apellido = "";
        $this->telefono = 0;
    }

    public function __destruct(){
        echo "Destructor";
    }

    public function puedeVotar(){
        return $this->isOlder?
        "$this->nombre puedes votar":"$this->nombre no puedes votar";
    }

  }
?>