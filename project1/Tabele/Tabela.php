<?php
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../config.php';

class Tabela
{
    public static function getById($id, $tabela, $ime_klase)
    {
        $db = Database::getInstance();

        $zapisi = $db->select($ime_klase, "SELECT * FROM $tabela WHERE id = :id", [':id' => $id]);

        foreach ($zapisi as $zapis) {
            return $zapis;
        }
        return null;

    }
}
