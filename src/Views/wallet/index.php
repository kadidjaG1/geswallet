<?php $errors = $errors ?? []; $old = $old ?? []; $message = $message ?? ''; ?>

<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo htmlspecialchars($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4 mx-0" style="min-height: calc(100vh - 70px);">

    <!-- PARTIE 1 : Créer un Wallet -->
   <div class="col-md-4 col-12">
        <div class="card shadow-sm">
            <div class="card-header card-header-wallet fw-bold">Créer un Wallet</div>
            <div class="card-body">
                <form action="/wallet/creerWallet" method="POST">
                    <div class="mb-2">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" class="form-control <?php echo isset($errors['nom']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($old['nom'] ?? ''); ?>">
                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['nom'] ?? ''); ?></div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="prenom" class="form-control <?php echo isset($errors['prenom']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($old['prenom'] ?? ''); ?>">
                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['prenom'] ?? ''); ?></div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="telephone" class="form-control <?php echo isset($errors['telephone']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($old['telephone'] ?? ''); ?>">
                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['telephone'] ?? ''); ?></div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Code</label>
                        <input type="text" name="code" class="form-control <?php echo isset($errors['code']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($old['code'] ?? ''); ?>">
                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['code'] ?? ''); ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Solde initial (CFA)</label>
                        <input type="number" name="solde" step="0.01" class="form-control <?php echo isset($errors['solde']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($old['solde'] ?? '0'); ?>">
                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['solde'] ?? ''); ?></div>
                    </div>
                    <button type="submit" class="btn btn-wallet w-100">Créer le Wallet</button>
                </form>
            </div>
        </div>
    </div>

    <!-- PARTIE 2 : Dépôt et Retrait -->
    <div class="col-md-4 col-12">

        <!-- Dépôt -->
        <div class="card shadow-sm mb-3">
            <div class="card-header card-header-wallet fw-bold">Dépôt</div>
            <div class="card-body">
                <form action="/wallet/depot" method="POST">
                    <div class="mb-2">
                        <label class="form-label">Téléphone du wallet</label>
                        <input type="text" name="telephone_depot" class="form-control <?php echo isset($errors['telephone_depot']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($old['telephone_depot'] ?? ''); ?>">
                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['telephone_depot'] ?? ''); ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Montant (CFA)</label>
                        <input type="number" name="montant_depot" step="0.01" class="form-control <?php echo isset($errors['montant_depot']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($old['montant_depot'] ?? ''); ?>">
                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['montant_depot'] ?? ''); ?></div>
                    </div>
                    <button type="submit" class="btn btn-wallet w-100">Effectuer le Dépôt</button>
                </form>
            </div>
        </div>

        <!-- Retrait -->
        <div class="card shadow-sm">
            <div class="card-header card-header-wallet fw-bold">Retrait</div>
            <div class="card-body">
                <form action="/wallet/retrait" method="POST">
                    <div class="mb-2">
                        <label class="form-label">Téléphone du wallet</label>
                        <input type="text" name="telephone_retrait" class="form-control <?php echo isset($errors['telephone_retrait']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($old['telephone_retrait'] ?? ''); ?>">
                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['telephone_retrait'] ?? ''); ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Montant (CFA)</label>
                        <input type="number" name="montant_retrait" step="0.01" class="form-control <?php echo isset($errors['montant_retrait']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($old['montant_retrait'] ?? ''); ?>">
                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['montant_retrait'] ?? ''); ?></div>
                    </div>
                    <button type="submit" class="btn btn-wallet w-100">Effectuer le Retrait</button>
                </form>
            </div>
        </div>
    </div>

    <!-- PARTIE 3 : Liste des transactions -->
    <div class="col-md-4 col-12">
        <div class="card shadow-sm">
            <div class="card-header card-header-wallet fw-bold">Transactions</div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Montant</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($transactions)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Aucune transaction</td></tr>
                        <?php else: ?>
                            <?php foreach ($transactions as $t): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($t->getCode()); ?></td>
                                    <td>
                                        <span class="badge <?php echo $t->getType() === 'DEPOT' ? 'bg-success' : 'bg-danger'; ?>">
                                            <?php echo htmlspecialchars($t->getType()); ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($t->getMontant(), 0, ',', ' '); ?> CFA</td>
                                    <td><?php echo htmlspecialchars($t->getDateHeure()); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>