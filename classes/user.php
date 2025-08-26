<?php
abstract class User
{
    protected $id;
    protected $nom;
    protected $prenom;
    protected $email;
    protected $telephone;
    protected $created_at;

    public function __construct($data)
    {
        $this->id = $data['id'] ?? null;
        $this->nom = $data['nom'] ?? '';
        $this->prenom = $data['prenom'] ?? '';
        $this->email = $data['email'] ?? '';
        $this->telephone = $data['telephone'] ?? '';
        $this->created_at = $data['created_at'] ?? null;
    }

    // Getters
    public function getId()
    {
        return $this->id;
    }
    public function getNom()
    {
        return $this->nom;
    }
    public function getPrenom()
    {
        return $this->prenom;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function getTelephone()
    {
        return $this->telephone;
    }
    public function getCreatedAt()
    {
        return $this->created_at;
    }

    // Setters
    public function setNom($nom)
    {
        $this->nom = $nom;
    }
    public function setPrenom($prenom)
    {
        $this->prenom = $prenom;
    }
    public function setEmail($email)
    {
        $this->email = $email;
    }
    public function setTelephone($telephone)
    {
        $this->telephone = $telephone;
    }

    abstract public function getDashboardUrl();
}
abstract class Admin extends User
{
    public function getDashboardUrl()
    {
        return '/admin/dashboard';
    }
}
abstract class Client extends User
{
    public function getDashboardUrl()
    {
        return '/client/dashboard';
    }
}
