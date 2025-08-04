<?php
class Autocarga{
    private function cargarClase($clase){
        $rute = str_replace("\\","/",$clase).".php";
        if(file_exists($rute)){
            include_once($rute);
        }
    }

    public function cargarRutas($clase){
        spl_autoload_register(array($this,"cargarClase"));
    }
}
?>