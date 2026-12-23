<?php
class Conexion
{

    // IP de la máquina donde está MySQL; reemplaza el ejemplo por la IP real.
    private $server = "10.10.10.3";
    private $database = "tasks";
    private $username = "1234";
    private $password = "";
    private $conexion;

    public function conectar()
    {
        $this->conexion = new PDO(
            "mysql:host=$this->server;dbname=$this->database;charset=utf8mb4",
            $this->username,
            $this->password,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        return $this->conexion;
    }

    public function cerrarConexion()
    {
        $this->conexion = null;
    }

}
