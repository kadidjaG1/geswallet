<?php
namespace App\Config;

use App\Controller\WalletController;
use App\Controller\TransactionController;
use App\Controller\AuthController;

final class Router
{
    private function __construct() {}

    public static function route(string $uri): void
    {
        $parts          = explode('/', $uri);
        $controllerName = $parts[1] ?? 'auth';
        $uriPart2       = $parts[2] ?? 'login';
        $actionName     = explode('?', $uriPart2)[0];

        // Pages accessibles sans connexion
        if ($controllerName === 'auth') {
            $ctrl = new AuthController();
            if (method_exists($ctrl, $actionName)) {
                $ctrl->$actionName();
            } else {
                $ctrl->login();
            }
            return;
        }

        // Toutes les autres pages nécessitent une connexion
        if (!isset($_SESSION['gestionnaire'])) {
            header('Location: /auth/login');
            exit;
        }

        switch ($controllerName) {
            case 'wallet':
                $ctrl = new WalletController();
                if (method_exists($ctrl, $actionName)) {
                    $ctrl->$actionName();
                } else {
                    http_response_code(404);
                    echo 'Page Not Found';
                }
                break;

            case 'transaction':
                $ctrl = new TransactionController();
                if (method_exists($ctrl, $actionName)) {
                    $ctrl->$actionName();
                } else {
                    http_response_code(404);
                    echo 'Page Not Found';
                }
                break;

            default:
                (new WalletController())->index();
                break;
        }
    }
}