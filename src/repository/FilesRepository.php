<?php
require_once 'AbstractRepository.php';
class FilesRepository extends AbstractRepository
{
  public function __construct()
  {
    parent::__construct('files');
  }

  public function getFilesByRaftId(int $raftId): ?array
  {
    $sql = "SELECT * FROM {$this->table} WHERE raid = :raftId";
    $params = [":raftId" => $raftId];

    $stmt = $this->executeQuery($sql, $params);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($data === false) {
      return null;
    }

    return $data;
  }

  public function getFilesByNames(string $value, string $user_id): array
  {
    $sql = "SELECT f.*, r.*
            FROM {$this->table} f
            JOIN rafts r ON f.raid = r.raid
            WHERE r.usid = :user_id
            AND f.fifilename LIKE :value";

    $params = [
      ':user_id' => $user_id,
      ':value' => '%' . $value . '%'
    ];

    $stmt = $this->executeQuery($sql, $params);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($data === false) {
      return [];
    }

    return $data;
  }
}
