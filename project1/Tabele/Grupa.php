<?php
require_once __DIR__ . '/Tabela.php';

class Grupa extends Tabela
{
    public $id;
    public $naziv_grupe;

    public static function upisi($naziv_grupe)
    {
        $db = Database::getInstance();

        $query = 'INSERT INTO grupe (naziv_grupe) VALUES (:ng)';

        $params = [
            ':ng' => $naziv_grupe
        ];

        $db->insert('Grupa', $query, $params);

    }

    public static function getAll()
    {
        $db = Database::getInstance();

        $query = 'SELECT * FROM grupe';

        return $db->select('Grupa', $query);
    }


    public static function izmeni($id, $naziv_grupe)
    {
        $db = Database::getInstance();

        $query = 'UPDATE grupe SET naziv_grupe = :ng WHERE id = :id';
        $params = [
            ':id' => $id,
            ':ng' => $naziv_grupe
        ];

        $db->update('Grupa', $query, $params);

        return self::getById($id, 'grupe', 'Grupa');
    }

    public static function obrisi($id)
    {
        $db = Database::getInstance();

        $query = 'DELETE FROM grupe WHERE id = :id';

        $params = [
            ':id' => $id
        ];

        $db->delete($query, $params);

    }

}