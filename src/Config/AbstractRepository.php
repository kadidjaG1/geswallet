<?php
namespace App\Config;

abstract class AbstractRepository
{
    protected string $tableName;
    protected string $className;
    private ?\PDO $pdo = null;

    protected function __construct() {}

    public function getConnection(): \PDO
    {
        try {
            $host   = '127.0.0.1';
            $port   = '5432';
            $dbname = 'geswallet';
            $user   = 'postgres';
            $pass   = 'admin';
            $dsn    = "pgsql:host=$host;port=$port;dbname=$dbname";

            $this->pdo = new \PDO($dsn, $user, $pass);
            $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        } catch (\Exception $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }

        return $this->pdo;
    }

    public function closeConnection(): void
    {
        $this->pdo = null;
    }

    public function selectAll(): array
    {
        $pdo     = $this->getConnection();
        $cursor  = $pdo->query("SELECT * FROM {$this->tableName}");
        $results = $cursor->fetchAll(\PDO::FETCH_CLASS, $this->className);
        $this->closeConnection();
        return $results;
    }
}