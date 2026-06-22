<?php
namespace App\Services;

use App\Entity\Gestionnaire;
use App\Repository\GestionnaireRepository;

class GestionnaireService
{
    private function __construct() {}

    public static function login(string $email, string $password): ?Gestionnaire
    {
        $gestionnaire = GestionnaireRepository::getInstance()->findByEmail($email);
        if ($gestionnaire === null) {
            return null;
        }
        if (!password_verify($password, $gestionnaire->getPassword())) {
            return null;
        }
        return $gestionnaire;
    }
}