<?php
namespace App\Config;

abstract class AbstractController
{
    public function __construct() {}

    public abstract function index(): void;

    protected function render(string $view, array $data = []): void
    {
        extract($data);
        require_once dirname(__DIR__) . "/Views/layout/header.partial.php";
        require_once dirname(__DIR__) . "/Views/$view.php";
        require_once dirname(__DIR__) . "/Views/layout/footer.partial.php";
    }
}