<?php

require_once __DIR__ . '/Migrator.php';

class Connection {

    private static ?PDO $instance = null;

    public static function get(): PDO {

        if (self::$instance === null) {

            $dbPath = __DIR__ . '/../../database/tienda.db';

            // Crear archivo vacío si no existe
            if (!file_exists($dbPath)) {
                touch($dbPath);
            }

            self::$instance = new PDO('sqlite:' . $dbPath);

            self::$instance->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            self::$instance->exec("PRAGMA foreign_keys = ON");

            // 🔥 Ejecutar migración automática
            Migrator::migrate(self::$instance);
        }

        return self::$instance;
    }
}
