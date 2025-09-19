<?php
require_once __DIR__ . '/Tabela.php';
require_once __DIR__ . '/Korisnik.php';
require_once __DIR__ . '/Zadatak.php';

class Komentar extends Tabela
{
    public $id;
    public $sadrzaj;
    public $korisnik_id;
    public $zadatak_id;
    public $vreme;

    public function formatirano_vreme()
    {
        return date('d.m.Y H:i', strtotime($this->vreme));
    }

    public function getKorisnik()
    {
        return Korisnik::getById($this->korisnik_id, 'korisnici', 'Korisnik');
    }

    public function getZadatak()
    {
        return Zadatak::getById($this->zadatak_id, 'zadaci', 'Zadatak');
    }

    public static function upisi($sadrzaj, $zadatak_id, $korisnik_id)
    {
        $db = Database::getInstance();

        $query = 'INSERT INTO komentari (sadrzaj, zadatak_id, korisnik_id) VALUES (:s, :zid, :kid)';

        $params = [
            ':s' => $sadrzaj,
            ':zid' => $zadatak_id,
            ':kid' => $korisnik_id
        ];

        $db->insert('Komentar', $query, $params);

    }

    public static function getAll()
    {
        $db = Database::getInstance();

        $query = 'SELECT * FROM komentari';

        return $db->select('Komentar', $query);
    }


    public static function obrisi($id)
    {
        $db = Database::getInstance();

        $query = 'DELETE FROM komentari WHERE id = :id';

        $params = [
            ':id' => $id
        ];

        $db->delete($query, $params);

    }


}
