<?php
require_once 'User.php';

class Locataire extends User
{
    private $appartement_id;
    private $date_debut;
    private $date_fin;
    private $loyer_mensuel;

    public function __construct($data)
    {
        parent::__construct($data);
        $this->appartement_id = $data['appartement_id'] ?? null;
        $this->date_debut = $data['date_debut'] ?? null;
        $this->date_fin = $data['date_fin'] ?? null;
        $this->loyer_mensuel = $data['loyer_mensuel'] ?? 0;
    }

    public function getDashboardUrl()
    {
        return '/pages/locataire/dashboard.php';
    }

    // Méthodes spécifiques au locataire
    public function getLoyerMensuel()
    {
        return $this->loyer_mensuel;
    }

    public function getAppartementInfo()
    {
        global $pdo;
        $stmt = $pdo->prepare("SELECT a.*, i.nom as immeuble_nom 
                              FROM appartements a 
                              JOIN immeubles i ON a.immeuble_id = i.id 
                              WHERE a.id = ?");
        $stmt->execute([$this->appartement_id]);
        return $stmt->fetch();
    }
}
