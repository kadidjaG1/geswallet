<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GesWallet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f5f0; min-height: 100vh; }
        .navbar { background-color: #3B1F0E !important; }
        .btn-wallet { background-color: #6B3A1F; color: white; border: none; }
        .btn-wallet:hover { background-color: #3B1F0E; color: white; }
        .card-header-wallet { background-color: #6B3A1F; color: white; }
        .table thead { background-color: #3B1F0E; color: white; }
    </style>
</head>
<body class="min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="/wallet/index">💰 GesWallet</a>
        <?php if (isset($_SESSION['gestionnaire'])): ?>
        <div class="ms-auto">
            <span class="text-white me-3">👤 <?php echo htmlspecialchars($_SESSION['gestionnaire']); ?></span>
            <a href="/auth/logout" class="btn btn-sm btn-outline-light">Déconnexion</a>
        </div>
        <?php endif; ?>
    </div>
</nav>
<div class="container-fluid mt-4 px-4">