<?php
require_once 'AbstractRepository.php';
require_once __DIR__ . "/../domain/model/Raft.php";

class RaftRepository extends AbstractRepository
{
  private ?int $raftId;
  public function __construct()
  {
    parent::__construct('rafts');

    $this->raftId = null;
  }
  public function getRaftId(): int
  {
    return $this->raftId;
  }
  public function insert(Raft $rft): int
  {
    $sql = "INSERT INTO {$this->table} (rastoragepath, ralink, rapassword, raexpiresat, ranbdownloads, usid, maxdownload) VALUES (:storagepath, :link, :password, :expiresat, 0, :usid, :maxdownload)";
    $params = [
      ":storagepath" => "../uploads/" . $rft->getToken() . '/',
      ":link" => $rft->getToken(),
      ":password" => $rft->getHashedPassword(),
      ":expiresat" => $rft->getExpiresAt()->format('Y-m-d'),
      ":usid" => $rft->getUsId(),
      ":maxdownload" => $rft->getMaxDownloads()
    ];
    $this->executeQuery($sql, $params);
    return (int) $this->pdo->lastInsertId();
  }
  public function insertFiles(array $files, int $raft_id)
  {
    $placeholders = [];
    $params = [];
    $index = 0;
    foreach ($files as $file) {
      $placeholders[] = "(:raid_$index, :fifilename_$index, :fisize_$index, :fimimetype_$index, :firelativepath_$index)";
      $params["raid_$index"] = $raft_id;
      $params["fifilename_$index"] = $file->getFileName();
      $params["fisize_$index"] = $file->getSize();
      $params["fimimetype_$index"] = $file->getMimeType();
      $params["firelativepath_$index"] = $file->getRelativePath();
      $index++;
    }

    $sql = "INSERT INTO files (raid, fifilename, fisize, fimimetype, firelativepath) VALUES " . implode(", ", $placeholders);
    $this->executeQuery($sql, $params);
  }
  public function GetRaftByLink(string $link): ?Raft
  {
    $sql = "SELECT * FROM {$this->table}
            WHERE ralink = :link";
    $params = [
      ":link" => $link,
    ];
    $stmt = $this->executeQuery($sql, $params);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($data === false) {
      return null;
    }

    $createdAt = new DateTime($data['racreatedat']);
    $expiresAt = new DateTime($data['raexpiresat']);

    $raft = new Raft($data['ralink'], $data['rastoragepath'], $createdAt, $expiresAt, $data['ranbdownloads'], $data['usid'], $data['maxdownload'], $data['rapassword']);

    $this->raftId = $data["raid"];
    return $raft;
  }
  public function GetRaftsByUserId(string $userId): ?array
  {
    $sql = "SELECT * FROM {$this->table} WHERE usid = :userId";
    $params = [
      ":userId" => $userId,
    ];
    $stmt = $this->executeQuery($sql, $params);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($data === false) {
      return null;
    }

    $rafts = [];

    foreach ($data as $row) {
      $createdAt = new DateTime($row['racreatedat']);
      $expiresAt = new DateTime($row['raexpiresat']);

      $raft = new Raft(
        $row['ralink'],
        $row['rastoragepath'],
        $createdAt,
        $expiresAt,
        $row['ranbdownloads'],
        $row['usid'],
        $row['maxdownload'],
        $row['rapassword'],
        $row['raid']
      );

      $rafts[] = $raft;
    }

    return $rafts;
  }
  public function GetRaftById(int $raft_id): ?Raft
  {
    $sql = "SELECT * FROM {$this->table} WHERE raid = :raft_id";
    $params = [
      ":raft_id" => $raft_id,
    ];
    $stmt = $this->executeQuery($sql, $params);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($data === false) {
      return null;
    }


    $createdAt = new DateTime($data['racreatedat']);
    $expiresAt = new DateTime($data['raexpiresat']);

    $raft = new Raft(
      $data['ralink'],
      $data['rastoragepath'],
      $createdAt,
      $expiresAt,
      $data['ranbdownloads'],
      $data['usid'],
      $data['maxdownload'],
      $data['rapassword'],
      $data['raid']
    );

    return $raft;
  }
  public function GetActiveRaftsByUserId(int $user_id): array
  {
    $sql = "SELECT * FROM {$this->table} 
            WHERE usid = :user_id AND raexpiresat > NOW()";
    $params = [
      ":user_id" => $user_id,
    ];

    $stmt = $this->executeQuery($sql, $params);
    $rafts = [];

    while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $createdAt = new DateTime($data['racreatedat']);
      $expiresAt = new DateTime($data['raexpiresat']);

      $rafts[] = new Raft(
        $data['ralink'],
        $data['rastoragepath'],
        $createdAt,
        $expiresAt,
        $data['ranbdownloads'],
        $data['usid'],
        $data['maxdownload'],
        $data['rapassword'],
        $data['raid']
      );
    }

    return $rafts;
  }
  public function GetRaftsExpiringSoonByUserId(int $user_id): array
  {
    $sql = "SELECT * FROM {$this->table}
            WHERE usid = :user_id
              AND raexpiresat > NOW()
              AND raexpiresat <= NOW() + INTERVAL '3 days'";

    $params = [
      ":user_id" => $user_id,
    ];

    $stmt = $this->executeQuery($sql, $params);
    $rafts = [];

    while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $createdAt = new DateTime($data['racreatedat']);
      $expiresAt = new DateTime($data['raexpiresat']);

      $rafts[] = new Raft(
        $data['ralink'],
        $data['rastoragepath'],
        $createdAt,
        $expiresAt,
        $data['ranbdownloads'],
        $data['usid'],
        $data['maxdownload'],
        $data['rapassword'],
        $data['raid']
      );
    }

    return $rafts;
  }
  public function GetDownloadsThisMonthByUserId(int $user_id): int
  {
    $sql = "SELECT SUM(ranbdownloads) as total_downloads
            FROM {$this->table}
            WHERE usid = :user_id
              AND racreatedat >= date_trunc('month', CURRENT_DATE)";

    $params = [
      ":user_id" => $user_id,
    ];

    $stmt = $this->executeQuery($sql, $params);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return (int) ($result['total_downloads'] ?? 0);
  }
  public function GetRaftsFromLastWeekByUserId(int $user_id): array
  {
    $sql = "SELECT * FROM {$this->table}
            WHERE usid = :user_id 
            AND racreatedat >= NOW() - INTERVAL '7 days'
            ORDER BY racreatedat DESC";

    $params = [":user_id" => $user_id];

    $stmt = $this->executeQuery($sql, $params);
    $rafts = [];

    while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $createdAt = new DateTime($data['racreatedat']);
      $expiresAt = new DateTime($data['raexpiresat']);

      $rafts[] = new Raft(
        $data['ralink'],
        $data['rastoragepath'],
        $createdAt,
        $expiresAt,
        $data['ranbdownloads'],
        $data['usid'],
        $data['maxdownload'],
        $data['rapassword'],
        $data['raid']
      );
    }

    return $rafts;
  }
  public function GetRaftIdsAndLinksWithoutPasswordByUserId(int $user_id): array
  {
    $sql = "SELECT raid, ralink FROM {$this->table} 
            WHERE (rapassword IS NULL OR rapassword = '') AND usid = :user_id";

    $params = [
      ":user_id" => $user_id,
    ];

    $stmt = $this->executeQuery($sql, $params);
    $rafts = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $rafts[] = [
        'id' => $row['raid'],
        'link' => $row['ralink'],
      ];
    }

    return $rafts;
  }
  public function IncrementRaftDownloadCount(string $token): bool
  {
    $sql = "UPDATE {$this->table}
            SET ranbdownloads = ranbdownloads + 1
            WHERE ralink = :token";

    $params = [
      ':token' => $token,
    ];

    $stmt = $this->executeQuery($sql, $params);

    return $stmt->rowCount() > 0;
  }
  public function UpdateExpiration(int $raft_id, int $expirationDays, int $user_id): bool
  {
    $interval = "{$expirationDays} days";

    $sql = "UPDATE {$this->table}
            SET raexpiresat = NOW() + INTERVAL '{$interval}'
            WHERE raid = :raft_id AND usid = :user_id";

    $params = [
      ':raft_id' => $raft_id,
      ':user_id' => $user_id,
    ];

    $stmt = $this->executeQuery($sql, $params);

    return $stmt->rowCount() > 0;
  }
  public function UpdateNbDownloadMax(int $raft_id, int $nbDownloadMax, int $user_id): bool
  {
    $sql = "UPDATE {$this->table}
            SET maxdownload = :maxdownload
            WHERE raid = :raft_id AND usid = :user_id";

    $params = [
      ':maxdownload' => $nbDownloadMax,
      ':raft_id' => $raft_id,
      ':user_id' => $user_id,
    ];

    $stmt = $this->executeQuery($sql, $params);

    return $stmt->rowCount() > 0;
  }
  public function UpdatePasswordHash(string $newPassword, int $raft_id, int $user_id): bool
  {
    $sql = "UPDATE {$this->table}
            SET rapassword = :newpassword
            WHERE raid = :raft_id AND usid = :user_id";
    $params = [
      ':newpassword' => $newPassword,
      ':raft_id' => $raft_id,
      ':user_id' => $user_id
    ];

    $stmt = $this->executeQuery($sql, $params);

    return $stmt->rowCount() > 0;
  }
  public function UpdateToken(int $raft_id, string $newToken, int $user_id): bool
  {
    $sql = "UPDATE {$this->table}
            SET ralink = :new_token
            WHERE raid = :raft_id AND usid = :user_id";

    $params = [
      ':new_token' => $newToken,
      ':raft_id' => $raft_id,
      ':user_id' => $user_id
    ];

    $stmt = $this->executeQuery($sql, $params);

    return $stmt->rowCount() > 0;
  }
  public function DeleteRaft(int $raft_id, string $user_id): bool
  {
    $sql = "DELETE FROM {$this->table} 
            WHERE raid = :raft_id
            AND usid = :user_id";

    $params = [
      ':raft_id' => $raft_id,
      ':user_id' => $user_id
    ];

    $stmt = $this->executeQuery($sql, $params);

    return $stmt->rowCount() > 0;
  }
}
