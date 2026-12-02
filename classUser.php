<?php

class User {
    public $id;
    public $nombre_completo;
    public $numero_registro;
    public $correo_electronico;
    public $carrera;
    public $password;

    public function __construct(
        $id = null,
        $nombre_completo = null,
        $numero_registro = null,
        $correo_electronico = null,
        $carrera = null,
        $password = null
    ) {
        $this->id = $id;
        $this->nombre_completo = $nombre_completo;
        $this->numero_registro = $numero_registro;
        $this->correo_electronico = $correo_electronico;
        $this->carrera = $carrera;
        $this->password = $password;
    }
}
?>