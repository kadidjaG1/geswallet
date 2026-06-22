<?php
namespace App\Controller;

use App\Config\AbstractController;
use App\Config\Validator;
use App\Entity\Wallet;
use App\Entity\Transaction;
use App\Services\WalletService;
use App\Services\TransactionService;

class WalletController extends AbstractController
{
    public function index(): void
    {
        $transactions = TransactionService::getAllTransactions();
        $errors = [];
        $old = [];
        $message = '';
        $this->render('wallet/index', [
            'transactions' => $transactions,
            'errors'       => $errors,
            'old'          => $old,
            'message'      => $message,
        ]);
    }

    public function creerWallet(): void
    {
        $errors = [];
        $old    = [];
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom       = trim($_POST['nom']       ?? '');
            $prenom    = trim($_POST['prenom']    ?? '');
            $telephone = trim($_POST['telephone'] ?? '');
            $code      = trim($_POST['code']      ?? '');
            $solde     = trim($_POST['solde']     ?? '0');
            $old       = $_POST;

            Validator::reset();
            Validator::isEmpty($nom,       'nom',       'Le nom est obligatoire');
            Validator::isEmpty($prenom,    'prenom',    'Le prénom est obligatoire');
            Validator::isEmpty($telephone, 'telephone', 'Le téléphone est obligatoire');
            Validator::isEmpty($code,      'code',      'Le code est obligatoire');
            Validator::isPositive((float)$solde, 'solde', 'Le solde doit être positif ou nul');

            if (Validator::validate()) {
                if (WalletService::findByTelephone($telephone) !== null) {
                    $errors['telephone'] = 'Ce numéro de téléphone existe déjà';
                }
                if (WalletService::findByCode($code) !== null) {
                    $errors['code'] = 'Ce code existe déjà';
                }
            } else {
                $errors = Validator::getErrors();
            }

            if (empty($errors)) {
                $wallet = new Wallet();
                $wallet->setNom($nom)
                       ->setPrenom($prenom)
                       ->setTelephone($telephone)
                       ->setCode($code)
                       ->setSolde((float)$solde);

                $ok = WalletService::creerWallet($wallet);
                $message = $ok ? 'Wallet créé avec succès !' : 'Erreur lors de la création du wallet';
                $old = [];
            }
        }

        $transactions = TransactionService::getAllTransactions();
        $this->render('wallet/index', [
            'transactions' => $transactions,
            'errors'       => $errors,
            'old'          => $old,
            'message'      => $message,
        ]);
    }

    public function depot(): void
    {
        $errors  = [];
        $old     = [];
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $telephone = trim($_POST['telephone_depot'] ?? '');
            $montant   = trim($_POST['montant_depot']   ?? '');
            $old       = $_POST;

            Validator::reset();
            Validator::isEmpty($telephone, 'telephone_depot', 'Le téléphone est obligatoire');
            Validator::isStrictlyPositive((float)$montant, 'montant_depot', 'Le montant doit être strictement positif');

            $errors = Validator::getErrors();

            if (empty($errors)) {
                $wallet = WalletService::findByTelephone($telephone);
                if ($wallet === null) {
                    $errors['telephone_depot'] = 'Aucun wallet trouvé pour ce numéro';
                } else {
                    $nouveauSolde = $wallet->getSolde() + (float)$montant;
                    WalletService::updateSolde($wallet->getId(), $nouveauSolde);

                    $transaction = new Transaction();
                    $transaction->setCode(TransactionService::genererCode())
                                ->setMontant((float)$montant)
                                ->setDateHeure(date('Y-m-d H:i:s'))
                                ->setType('DEPOT')
                                ->setWalletId($wallet->getId());

                    TransactionService::creerTransaction($transaction);
                    $message = 'Dépôt effectué avec succès ! Nouveau solde : ' . $nouveauSolde . ' CFA';
                    $old = [];
                }
            }
        }

        $transactions = TransactionService::getAllTransactions();
        $this->render('wallet/index', [
            'transactions' => $transactions,
            'errors'       => $errors,
            'old'          => $old,
            'message'      => $message,
        ]);
    }

    public function retrait(): void
    {
        $errors  = [];
        $old     = [];
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $telephone = trim($_POST['telephone_retrait'] ?? '');
            $montant   = (float)trim($_POST['montant_retrait'] ?? '0');
            $old       = $_POST;

            Validator::reset();
            Validator::isEmpty($telephone, 'telephone_retrait', 'Le téléphone est obligatoire');
            Validator::isStrictlyPositive($montant, 'montant_retrait', 'Le montant doit être strictement positif');

            $errors = Validator::getErrors();

            if (empty($errors)) {
                $wallet = WalletService::findByTelephone($telephone);
                if ($wallet === null) {
                    $errors['telephone_retrait'] = 'Aucun wallet trouvé pour ce numéro';
                } else {
                    $frais        = TransactionService::calculerFraisRetrait($montant);
                    $totalDebite  = $montant + $frais;

                    if ($totalDebite > $wallet->getSolde()) {
                        $errors['montant_retrait'] = 'Solde insuffisant. Solde disponible : ' . $wallet->getSolde() . ' CFA (frais : ' . $frais . ' CFA)';
                    } else {
                        $nouveauSolde = $wallet->getSolde() - $totalDebite;
                        WalletService::updateSolde($wallet->getId(), $nouveauSolde);

                        $transaction = new Transaction();
                        $transaction->setCode(TransactionService::genererCode())
                                    ->setMontant($montant)
                                    ->setDateHeure(date('Y-m-d H:i:s'))
                                    ->setType('RETRAIT')
                                    ->setWalletId($wallet->getId());

                        TransactionService::creerTransaction($transaction);
                        $message = 'Retrait effectué ! Montant : ' . $montant . ' CFA | Frais : ' . $frais . ' CFA | Nouveau solde : ' . $nouveauSolde . ' CFA';
                        $old = [];
                    }
                }
            }
        }

        $transactions = TransactionService::getAllTransactions();
        $this->render('wallet/index', [
            'transactions' => $transactions,
            'errors'       => $errors,
            'old'          => $old,
            'message'      => $message,
        ]);
    }
}