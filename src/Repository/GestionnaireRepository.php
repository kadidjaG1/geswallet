<?php
namespace App\Repository;

use App\Config\AbstractRepository;
use App\Entity\Gestionnaire;

class GestionnaireRepository extends AbstractRepository
{
    private static ?GestionnaireRepository $instance = null;

    public static function getInstance(): GestionnaireRepository
    {
        if (self::$instance === null) {
            self::$instance = new GestionnaireRepository();
        }
        return self::$instance;
    }

    private function __construct()
    {
        parent::__construct();
        $this->tableName = 'gestionnaire';
        $this->className = 'App\Entity\Gestionnaire';
    }

    public function findByEmail(string $email): ?Gestionnaire
    {
        $pdo  = parent::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM gestionnaire WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $result = $stmt->fetchObject($this->className);
        parent::closeConnection();
        return $result === false ? null : $result;
    }
}