<?php
require_once __DIR__ . "/../repository/UsersRepository.php";
require_once __DIR__ . "/../domain/model/User.php";

class UsersServices
{
  private UsersRepository $usersRepo;

  public function __construct()
  {
    $this->usersRepo = new UsersRepository();
  }

  public function getUserByEmail(string $email): ?User
  {
    return $this->usersRepo->getUserByEmail($email);
  }
  public function getUserById(int $id): ?User
  {
    return $this->usersRepo->getUserById($id);
  }
  public function getUserByRememberToken(string $token): ?User
  {
    return $this->usersRepo->GetUserByRememberToken($token);
  }

  public function createUser(User $user): int
  {
    return $this->usersRepo->insert($user);
  }

  public function updateUser(User $user): bool
  {
    return $this->usersRepo->update($user);
  }

  public function generateRememberToken(): string
  {
    return bin2hex(random_bytes(32));
  }
}
