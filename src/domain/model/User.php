<?php

class User
{
  private string $userId;
  private string $email;
  private string $password;
  private string $role;
  private ?string $rememberToken = null;
  private ?DateTime $tokenExpiration = null;
  private DateTime $createdAt;
  private ?int $tokenDurationDays = null;

  public function __construct(string $userId, string $email, string $password, ?string $rememberToken, string $role, DateTime $createdAt, ?DateTime $tokenExpiration, ?int $tokenDurationDays = null)
  {
    $this->userId = $userId;
    $this->email = $email;
    $this->password = $password;
    $this->rememberToken = $rememberToken;
    $this->role = $role;
    $this->createdAt = $createdAt;
    $this->tokenExpiration = $tokenExpiration;
    $this->tokenDurationDays = $tokenDurationDays;
  }
  public function getTokenDurationDays(): ?int
  {
    return $this->tokenDurationDays;
  }
  public function getUserId(): string
  {
    return $this->userId;
  }
  public function getEmail(): string
  {
    return $this->email;
  }
  public function getPassword(): string
  {
    return $this->password;
  }
  public function getRememberToken(): ?string
  {
    return $this->rememberToken;
  }
  public function getTokenExpiration(): ?DateTime
  {
    return $this->tokenExpiration;
  }
  public function getRole(): string
  {
    return $this->role;
  }
  public function getCreatedAt(): DateTime
  {
    return $this->createdAt;
  }
  public function setTokenDurationDays(?int $days): void
  {
    $this->tokenDurationDays = $days;
  }
  public function setEmail(string $email): void
  {
    $this->email = $email;
  }
  public function setPassword(string $password): void
  {
    $this->password = $password;
  }
  public function setRememberToken(?string $rememberToken): void
  {
    $this->rememberToken = $rememberToken;
  }
  public function setRole(string $role): void
  {
    $this->role = $role;
  }
  public function setCreatedAt(DateTime $createdAt): void
  {
    $this->createdAt = $createdAt;
  }
  public function setTokenExpiration(?DateTime $token_expiration): void
  {
    $this->tokenExpiration = $token_expiration;
  }
}
