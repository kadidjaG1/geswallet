<?php $errors = $errors ?? []; $old = $old ?? []; ?>

<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header card-header-wallet fw-bold text-center fs-5">
                GesWallet — Connexion
            </div>
            <div class="card-body p-4">
                <?php if (isset($errors['general'])): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($errors['general']); ?>
                    </div>
                <?php endif; ?>
                <form action="/auth/login" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                               class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                               value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>">
                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['email'] ?? ''); ?></div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password"
                               class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>">
                        <div class="invalid-feedback"><?php echo htmlspecialchars($errors['password'] ?? ''); ?></div>
                    </div>
                    <button type="submit" class="btn btn-wallet w-100">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</div>