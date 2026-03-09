<?php
require 'app/config/config.php';
require 'app/Infrastructure/Database/BaseDeDatos.php';
$db = \App\Infrastructure\Database\BaseDeDatos::obtenerInstancia()->obtenerConexion();
$db->exec("UPDATE turnos SET dni = '00000000' WHERE dni IS NULL OR dni = ''");
echo 'Hecho';
