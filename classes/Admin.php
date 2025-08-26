<?php
require_once 'User.php';

class Admin extends User
{
    public function __construct($data)
    {
        parent::__construct($data);
    }

    public function getDashboardUrl()
    {
        return '/pages/admin/dashboard.php';
    }

    // Méthodes spécifiques à l'admin
    public function getAllUsers($type = null)
    {
        global $pdo;

        $query = "";
        switch ($type) {
            case 'locataire':
                $query = "SELECT id, nom, prenom, email, telephone, created_at FROM locataires";
                break;
            case 'proprietaire':
                $query = "SELECT id, nom, prenom, email, telephone, created_at FROM proprietaires";
                break;
            case 'admin':
                $query = "SELECT id, nom, prenom, email, created_at FROM administrateurs";
                break;
            default:
                return [];
        }

        $stmt = $pdo->query($query);
        return $stmt->fetchAll();
    }
}
