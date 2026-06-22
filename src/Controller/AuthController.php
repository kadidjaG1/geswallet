<?php
namespace App\Controller;

use App\Config\AbstractController;
use App\Config\Validator;
use App\Services\GestionnaireService;

class AuthController extends AbstractController
{
    public function index(): void
    {
        $this->login();
    }

    public function login(): void
    {
        if (isset($_SESSION['gestionnaire'])) {
            header('Location: /wallet/index');
            exit;
        }

        $errors  = [];
        $old     = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email']    ?? '');
            $password = trim($_POST['password'] ?? '');
            $old      = $_POST;

            Validator::reset();
            Validator::isEmpty($email,    'email',    'L\'email est obligatoire');
            Validator::isEmpty($password, 'password', 'Le mot de passe est obligatoire');
            $errors = Validator::getErrors();

            if (empty($errors)) {
                $gestionnaire = GestionnaireService::login($email, $password);
                if ($gestionnaire === null) {
                    $errors['general'] = 'Email ou mot de passe incorrect';
                } else {
                    $_SESSION['gestionnaire'] = $gestionnaire->getEmail();
                    header('Location: /wallet/index');
                    exit;
                }
            }
        }

        $this->render('auth/login', [
            'errors' => $errors,
            'old'    => $old,
        ]);
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: /auth/login');
        exit;
    }
}