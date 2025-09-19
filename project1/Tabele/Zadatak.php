<?php
require_once __DIR__ . '/Tabela.php';
require_once __DIR__ . '/Grupa.php';

class Zadatak extends Tabela
{
    public $id;
    public $naslov;
    public $opis;
    public $prioritet_z;
    public $grupa_zadataka_id;
    public $slika;

    public function getGrupuZadataka()
    {
        return Grupa::getById($this->grupa_zadataka_id, 'grupe', 'Grupa');
    }

    public static function getAll()
    {
        $db = Database::getInstance();

        $query = 'SELECT * FROM zadaci';

        return $db->select('Zadatak', $query);
    }

    public static function dodaj($naslov, $opis, $prioritet_z, $grupa_zadataka_id, $slika)
    {
        $db = Database::getInstance();

        $query = 'INSERT INTO zadaci (naslov, opis, prioritet_z, grupa_zadataka_id, slika) VALUES (:n, :o, :p, :g, :s)';

        $params = [
            ':n' => $naslov,
            ':o' => $opis,
            ':p' => $prioritet_z,
            ':g' => $grupa_zadataka_id,
            ':s' => $slika
        ];

        $db->insert('Zadatak', $query, $params);

    }


    public static function izmeni($zadatak_id, $naslov, $opis, $prioritet_z, $grupa_zadataka_id, $slika)
    {
        $db = Database::getInstance();

        $zadaci = self::getById($id, 'zadaci', 'Zadatak');
        if ($slika !== null) {
            if ($zadaci->slika !== $slika) {
                $slika_stara = $zadaci->slika;
                $s = explode("/", $slika_stara);
                $slika_stara = $s[count($s) - 1];
                unlink(__DIR__ . '/../slike' . $slika_stara);
            }
        } else {
            $slika = $zadaci->slika;

        }


        $query = 'UPDATE zadaci SET naslov = :n, opis = :o, prioritet_z = :p, grupa_zadataka_id = :g WHERE id = :id';
        $params = [
            ':id' => $zadatak_id,
            ':n' => $naslov,
            ':o' => $opis,
            ':p' => $prioritet_z,
            ':g' => $grupa_zadataka_id
        ];

        $db->update('Zadatak', $query, $params);

        return self::getById($id, 'zadaci', 'Zadatak');
    }

    public static function obrisi($id)
    {
        $db = Database::getInstance();
        $zadaci = self::getById($id, 'zadaci', 'Zadatak');
        $slika = $zadaci->slika;
        $s = explode("/", $slika);
        $slika = $s[count($s) - 1];
        unlink(__DIR__ . '/../slike' . $slika);

        $query = 'DELETE FROM zadaci WHERE id = :id';

        $params = [
            ':id' => $id
        ];

        $db->delete($query, $params);

    }


}
