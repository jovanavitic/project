<?php

require_once __DIR__ . '/Tabela.php';
require_once __DIR__ . '/Uloga.php';
require_once __DIR__ . '/Zadatak.php';

class Korisnik extends Tabela
{
    public $id;
    public $username;
    public $password;
    public $email;
    public $ime_prezime;
    public $telefon;
    public $datum_rodjenja;
    public $uloga_id;
    public $zadatak_id;

    public function getUloga()
    {
        return Uloga::getById($this->uloga_id, 'uloge', 'Uloga');
    }

    public function getZadatak()
    {
        return Zadatak::getById($this->zadatak_id, 'zadaci', 'Zadatak');
    }

    public static function getAll()
    {
        $db = Database::getInstance();

        $query = 'SELECT * FROM korisnici';

        return $db->select('Korisnik', $query);
    }

    public static function registracija($username, $password, $email, $ime_prezime, $telefon, $datum_rodjenja)
    {
        $db = Database::getInstance();

        $query = 'INSERT INTO korisnici (username, password, email, ime_prezime, telefon, datum_rodjenja) VALUES (:u, :p, :e, :i, :t, :d)';

        $params = [
            ':u' => $username,
            ':p' => $password,
            ':e' => $email,
            ':i' => $ime_prezime,
            ':t' => $telefon,
            ':d' => $datum_rodjenja
        ];

        try {
            $db->insert('Korisnik', $query, $params);
        } catch (Exception $e) {
            return false;
        }
        return $db->lastInsertId();
    }

    public static function login($username, $password)
    {
        $db = Database::getInstance();

        $query = 'SELECT * FROM korisnici WHERE username = :u AND password = :p';

        $params = [
            ':u' => $username,
            ':p' => $password
        ];

        $korisnici = $db->select('Korisnik', $query, $params);

        foreach ($korisnici as $korisnik) {
            return $korisnik;
        }

        return null;

    }

    public static function change_password($username, $new_password)
    {
        $db = Database::getInstance();

        $query = 'UPDATE korisnici SET password = :p WHERE username = :u';

        $params = [
            ':p' => $new_password,
            ':u' => $username
        ];

        $db->update('Korisnik', $query, $params);

    }

    public static function registracijaByAdmin($username, $password, $ime_prezime, $email, $telefon, $datum_rodjenja, $uloga_id, $zadatak_id)
    {
        $db = Database::getInstance();

        $query = 'INSERT INTO korisnici (username, password, ime_prezime, email, telefon, datum_rodjenja, uloga_id, zadatak_id) ' .
            'VALUES (:u, :p, :i, :e, :t, :d, :uid, :zid)';

        $params = [
            ':u' => $username,
            ':p' => $password,
            ':i' => $ime_prezime,
            ':e' => $email,
            ':t' => $telefon,
            ':d' => $datum_rodjenja,
            ':uid' => $uloga_id,
            ':zid' => $zadatak_id
        ];

        try {
            $db->insert('Korisnik', $query, $params);
        } catch (Exception $e) {
            return false;
        }

        return $db->lastInsertId();

    }


    public static function izmeni($korisnik_id, $username, $ime_prezime, $email, $telefon, $datum_rodjenja, $zadatak_id, $uloga_id)
    {
        $db = Database::getInstance();

        $query = 'UPDATE korisnici SET username = :u, ime_prezime =:i, email = :e, telefon = :t, datum_rodjenja = :d, zadatak_id = :zid, uloga_id = :uid WHERE id = :id';
        $params = [
            ':id' => $korisnik_id,
            ':u' => $username,
            ':i' => $ime_prezime,
            ':e' => $email,
            ':t' => $telefon,
            ':d' => $datum_rodjenja,
            ':zid' => $zadatak_id,
            ':uid' => $uloga_id
        ];

        $db->update('Korisnik', $query, $params);

        return self::getById($id, 'korisnici', 'Korisnik');
    }

    public static function obrisi($id)
    {
        $db = Database::getInstance();

        $query = 'DELETE FROM korisnici WHERE id = :id';

        $params = [
            ':id' => $id
        ];

        $db->delete($query, $params);

    }


}