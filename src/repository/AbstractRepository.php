<?php
require_once __DIR__ . '/../../vendor/autoload.php';

require_once __DIR__ . '/../services/ResponseService.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->load();
abstract class AbstractRepository
{
    protected PDO $pdo;
    protected string $table;
    protected array $data = [];

    protected ResponseService $responseServ;

    public function __construct(string $table)
    {
        $this->table = $table;
        $this->responseServ = new ResponseService();
        $this->initializeConnection();
    }
    private function initializeConnection(): void
    {
        // Configuration par défaut
        $config = [
            'host' => $_ENV['DB_HOST'],         // Adresse du serveur PostgreSQL
            'port' => $_ENV['DB_PORT'],         // Port par défaut de PostgreSQL
            'dbname' => $_ENV['DB_NAME'],       // Nom de la base de données
            'username' => $_ENV['DB_USERNAME'], // Nom d'utilisateur PostgreSQL
            'password' => $_ENV['DB_PASSWORD']  // Mot de passe PostgreSQL
        ];

        try {
            $dsn = "pgsql:host={$config['host']};port={$config['port']};dbname={$config['dbname']}";

            $this->pdo = new PDO(
                $dsn,
                $config['username'],
                $config['password']
            );
        } catch (PDOException) {
            $this->responseServ->setMessage("Connexion à la base de données échouée.");
            $this->responseServ->sendResponse(500, true);
            exit();
        }
    }
    protected function executeQuery(string $sql, array $params = []): PDOStatement
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            $this->responseServ->setMessage("Erreur SQL : " . $e->getMessage());
            $this->responseServ->sendResponse(500, true);
            exit();
        }
    }
    protected function findAllById(int $id): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->executeQuery($sql, [':id' => $id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
