<?php
require_once 'User.php';

class Proprietaire extends User
{
    private $immeubles = [];

    public function __construct($data)
    {
        parent::__construct($data);
        $this->loadImmeubles();
    }

    public function getDashboardUrl()
    {
        return '/pages/proprietaire/dashboard.php';
    }

    private function loadImmeubles()
    {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM immeubles WHERE proprietaire_id = ?");
        $stmt->execute([$this->id]);
        $this->immeubles = $stmt->fetchAll();
    }

    public function getImmeubles()
    {
        return $this->immeubles;
    }

    public function getLocataires()
    {
        global $pdo;
        $stmt = $pdo->prepare("SELECT l.*, loc.date_debut, loc.date_fin, a.numero as appartement_numero, i.nom as immeuble_nom
                              FROM locataires l
                              JOIN locations loc ON l.id = loc.locataire_id
                              JOIN appartements a ON loc.appartement_id = a.id
                              JOIN immeubles i ON a.immeuble_id = i.id
                              WHERE i.proprietaire_id = ? AND loc.actif = TRUE");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll();
    }
}
