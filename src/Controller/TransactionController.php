<?php
namespace App\Controller;

use App\Config\AbstractController;
use App\Services\TransactionService;

class TransactionController extends AbstractController
{
    public function index(): void
    {
        $transactions = TransactionService::getAllTransactions();
        $this->render('wallet/index', [
            'transactions' => $transactions,
            'errors'       => [],
            'old'          => [],
            'message'      => '',
        ]);
    }
}