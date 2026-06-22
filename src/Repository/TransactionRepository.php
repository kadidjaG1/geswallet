<?php
namespace App\Repository;

use App\Config\AbstractRepository;
use App\Entity\Transaction;

class TransactionRepository extends AbstractRepository
{
    private static ?TransactionRepository $instance = null;

    public static function getInstance(): TransactionRepository
    {
        if (self::$instance === null) {
            self::$instance = new TransactionRepository();
        }
        return self::$instance;
    }

    private function __construct()
    {
        parent::__construct();
        $this->tableName = 'transaction';
        $this->className = 'App\Entity\Transaction';
    }

    public function insert(Transaction $transaction): int
    {
        $pdo  = parent::getConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO transaction (code, montant, dateheure, type, wallet_id)
             VALUES (:code, :montant, :dateheure, :type, :wallet_id)
             RETURNING id"
        );
        $stmt->execute([
            ':code'      => $transaction->getCode(),
            ':montant'   => $transaction->getMontant(),
            ':dateheure' => $transaction->getDateHeure(),
            ':type'      => $transaction->getType(),
            ':wallet_id' => $transaction->getWalletId(),
        ]);
        $id = $stmt->fetchColumn();
        parent::closeConnection();
        return (int) $id;
    }

    public function findAll(): array
    {
        return parent::selectAll();
    }
}