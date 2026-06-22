<?php
namespace App\Services;

use App\Entity\Transaction;
use App\Repository\TransactionRepository;

class TransactionService
{
    private function __construct() {}

    public static function creerTransaction(Transaction $transaction): bool
    {
        return TransactionRepository::getInstance()->insert($transaction) !== 0;
    }

    public static function getAllTransactions(): array
    {
        return TransactionRepository::getInstance()->findAll();
    }

    public static function calculerFraisRetrait(float $montant): float
    {
        $frais = $montant * 0.01;
        return min($frais, 5000);
    }

    public static function genererCode(): string
    {
        return 'TXN-' . strtoupper(uniqid());
    }
}