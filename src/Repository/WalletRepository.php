<?php
namespace App\Repository;

use App\Config\AbstractRepository;
use App\Entity\Wallet;

class WalletRepository extends AbstractRepository
{
    private static ?WalletRepository $instance = null;

    public static function getInstance(): WalletRepository
    {
        if (self::$instance === null) {
            self::$instance = new WalletRepository();
        }
        return self::$instance;
    }

    private function __construct()
    {
        parent::__construct();
        $this->tableName = 'wallet';
        $this->className = 'App\Entity\Wallet';
    }

    public function insert(Wallet $wallet): int
    {
        $pdo  = parent::getConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO wallet (nom, prenom, telephone, code, solde)
             VALUES (:nom, :prenom, :telephone, :code, :solde)
             RETURNING id"
        );
        $stmt->execute([
            ':nom'       => $wallet->getNom(),
            ':prenom'    => $wallet->getPrenom(),
            ':telephone' => $wallet->getTelephone(),
            ':code'      => $wallet->getCode(),
            ':solde'     => $wallet->getSolde(),
        ]);
        $id = $stmt->fetchColumn();
        parent::closeConnection();
        return (int) $id;
    }

    public function findByTelephone(string $telephone): ?Wallet
    {
        $pdo  = parent::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM wallet WHERE telephone = :telephone");
        $stmt->execute([':telephone' => $telephone]);
        $result = $stmt->fetchObject($this->className);
        parent::closeConnection();
        return $result === false ? null : $result;
    }

    public function findByCode(string $code): ?Wallet
    {
        $pdo  = parent::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM wallet WHERE code = :code");
        $stmt->execute([':code' => $code]);
        $result = $stmt->fetchObject($this->className);
        parent::closeConnection();
        return $result === false ? null : $result;
    }

    public function updateSolde(int $id, float $nouveauSolde): bool
    {
        $pdo  = parent::getConnection();
        $stmt = $pdo->prepare("UPDATE wallet SET solde = :solde WHERE id = :id");
        $stmt->execute([':solde' => $nouveauSolde, ':id' => $id]);
        $ok = $stmt->rowCount() > 0;
        parent::closeConnection();
        return $ok;
    }
}