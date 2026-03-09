<?php
require 'app/config/config.php';
require 'app/Infrastructure/Database/BaseDeDatos.php';
$db = \App\Infrastructure\Database\BaseDeDatos::obtenerInstancia()->obtenerConexion();
$stmt = $db->query("DESCRIBE turnos");
$cols = [];
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $c) {
    $cols[] = $c['Field'];
}
echo json_encode($cols);
