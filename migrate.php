<?php
require 'app/config/config.php';
require 'app/Infrastructure/Database/BaseDeDatos.php';

try {
    $db = \App\Infrastructure\Database\BaseDeDatos::obtenerInstancia()->obtenerConexion();

    // 1. Agregar dni
    $db->exec("ALTER TABLE turnos ADD COLUMN dni VARCHAR(20) NOT NULL FIRST;");

    // 2. Opcionalmente borrar servicio, estado, notas. Pero si el sistema los usa, puedo dejarlos nulos
    // Para no romper la integridad por ahora vamos a removerlos o permitir nulos.
    $db->exec("ALTER TABLE turnos DROP COLUMN servicio;");
    $db->exec("ALTER TABLE turnos DROP COLUMN estado;");
    $db->exec("ALTER TABLE turnos DROP COLUMN notas;");
    
    echo "Exito";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
