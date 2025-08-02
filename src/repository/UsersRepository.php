<?php
require_once 'AbstractRepository.php';
require_once __DIR__ . "/../domain/model/User.php";

class UsersRepository extends AbstractRepository
{
  private ?int $userId;

  public function __construct()
  {
    parent::__construct("users");
    $this->userId = null;
  }

  public function getUserId(): ?int
  {
    return $this->userId;
  }

  public function insert(User $user): int
  {
    $sql = "INSERT INTO {$this->table} (usemail, usremember_token, uspassword, usrole, uscreatedat, ustoken_expiration, ustoken_duration_days) VALUES (:email, :rememberToken,:password, :role, :createdAt, :token_expiration, :ustoken_duration_days)";
    $params = [
      ":email" => $user->getEmail(),
      ":password" => $user->getPassword(),
      ":rememberToken" => $user->getRememberToken(),
      ":role" => $user->getRole(),
      ":createdAt" => $user->getCreatedAt()->format('Y-m-d'),
      ":token_expiration" => $user->getTokenExpiration()->format('Y-m-d'),
      "ustoken_duration_days" => $user->getTokenDurationDays()
    ];
    $this->executeQuery($sql, $params);
    return (int) $this->pdo->lastInsertId();
  }

  public function getUserByEmail(string $email): ?User
  {
    $sql = "SELECT * FROM {$this->table} WHERE usemail = :email";
    $params = [
      ":email" => $email,
    ];
    $result = $this->executeQuery($sql, $params)->fetchAll();

    if ($result && count($result) > 0) {
      $userData = $result[0];
      return new User(
        $userData['usid'],
        $userData['usemail'],
        $userData['uspassword'],
        $userData['usremember_token'],
        $userData['usrole'],
        new DateTime($userData['uscreatedat']),
        new DateTime($userData['ustoken_expiration']),
        $userData['ustoken_duration_days'] ?? null
      );
    }

    return null;
  }

  public function getUserById(int $userId): ?User
  {
    $sql = "SELECT * FROM {$this->table} WHERE usid = :userId";
    $params = [
      ":userId" => $userId,
    ];
    $result = $this->executeQuery($sql, $params)->fetchAll();

    if ($result && count($result) > 0) {
      $userData = $result[0];
      return new User(
        $userData['usid'],
        $userData['usemail'],
        $userData['uspassword'],
        $userData['usremember_token'],
        $userData['usrole'],
        new DateTime($userData['uscreatedat']),
        new DateTime($userData['ustoken_expiration']),
        $userData['ustoken_duration_days'] ?? null
      );
    }

    return null;
  }

  public function update(User $user): bool
  {
    $sql = "UPDATE {$this->table} SET usemail = :email, uspassword = :password, usremember_token = :rememberToken, usrole = :role, ustoken_expiration = :token_expiration, ustoken_duration_days = :ustoken_duration_days WHERE usid = :userId";
    $params = [
      ":email" => $user->getEmail(),
      ":password" => $user->getPassword(),
      ":rememberToken" => $user->getRememberToken(),
      ":role" => $user->getRole(),
      ":userId" => $user->getUserId(),
      ":token_expiration" => $user->getTokenExpiration() instanceof DateTime
        ? $user->getTokenExpiration()->format('Y-m-d H:i:s')
        : null,
      ":ustoken_duration_days" => (int) $user->getTokenDurationDays() ?? 1
    ];

    return $this->executeQuery($sql, $params)->rowCount() > 0;
  }

  public function GetUserByRememberToken(string $token): ?User
  {
    $sql = "SELECT * FROM {$this->table} WHERE usremember_token = :token";
    $params = [
      ":token" => $token
    ];

    $result = $this->executeQuery($sql, $params)->fetch();

    if (!$result) {
      return null;
    }

    return new User(
      $result['usid'],
      $result['usemail'],
      $result['uspassword'],
      $result['usremember_token'],
      $result['usrole'],
      new DateTime($result['uscreatedat']),
      new DateTime($result['ustoken_expiration']),
      $result['ustoken_duration_days']
    );
  }
}
