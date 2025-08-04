<?php
   include_once("persona.php");

   //Varaible de Instancia
   $jose = new Persona();
   //Creacion de Objeto
   $jose -> nombre = "Jose";
   $jose -> apellido = "Martinez";
   //$jose -> edad = 25;
   $jose -> telefono = "12345678";
   Persona::$idioma = "Español";
   $jose->setEdad(18);
   print($jose->getEdad());

   print(Persona::$idioma); 
   print($jose->getEdad());          // → 18
   var_dump($jose->getEdad());       // → int(18)
   print($jose->nombre) ;

   $sofia = new Persona();  
   $sofia -> nombre = "Sofia";
   $sofia -> apellido = "Gomez";
   $sofia ->telefono = 87632145;
   Persona::$idioma = "Ingles";

   print(Persona::$idioma);
   print($sofia->nombre) ;

   var_dump($jose->puedeVotar() );
?>