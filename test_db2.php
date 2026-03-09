<?php
require 'app/config/config.php';
require 'app/Infrastructure/Database/BaseDeDatos.php';
$db = \App\Infrastructure\Database\BaseDeDatos::obtenerInstancia()->obtenerConexion();
$stmt = $db->query("SELECT * FROM turnos LIMIT 1");
echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
