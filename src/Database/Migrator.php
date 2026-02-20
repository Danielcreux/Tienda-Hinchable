<?php

class Migrator {

    public static function migrate(PDO $pdo): void {

        // Verificar si ya existe la tabla productos
        $stmt = $pdo->query("
            SELECT name FROM sqlite_master 
            WHERE type='table' AND name='productos'
        ");

        $tableExists = $stmt->fetch();

        if ($tableExists) {
            return; // Ya está migrado
        }

        // Ejecutar schema.sql
        $schemaPath = __DIR__ . '/../../database/schema.sql';

        if (!file_exists($schemaPath)) {
            throw new Exception("schema.sql no encontrado");
        }

        $sql = file_get_contents($schemaPath);

        $pdo->exec($sql);
    }
}
