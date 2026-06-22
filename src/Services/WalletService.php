<?php
namespace App\Services;

use App\Entity\Wallet;
use App\Repository\WalletRepository;

class WalletService
{
    private function __construct() {}

    public static function creerWallet(Wallet $wallet): bool
    {
        return WalletRepository::getInstance()->insert($wallet) !== 0;
    }

    public static function findByTelephone(string $telephone): ?Wallet
    {
        return WalletRepository::getInstance()->findByTelephone($telephone);
    }

    public static function findByCode(string $code): ?Wallet
    {
        return WalletRepository::getInstance()->findByCode($code);
    }

    public static function updateSolde(int $id, float $nouveauSolde): bool
    {
        return WalletRepository::getInstance()->updateSolde($id, $nouveauSolde);
    }
}