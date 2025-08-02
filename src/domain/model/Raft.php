<?php

class Raft
{
  private string $token;
  private string $storagePath;
  private DateTime $createdAt;
  private DateTime $expiresAt;
  private ?string $hashedPassword;
  private int $nbDownloads;
  private ?int $usId;
  private int $maxDownloads;
  private ?int $raftId = null;
  public function __construct(
    string $token,
    string $storagePath,
    DateTime $createdAt,
    DateTime $expiresAt,
    int $nbDownloads,
    ?int $usId,
    int $maxDownloads = 0,
    ?string $hashedPassword = null,
    ?int $raftId = null
  ) {
    $this->token = $token;
    $this->storagePath = $storagePath;
    $this->createdAt = $createdAt;
    $this->expiresAt = $expiresAt;
    $this->hashedPassword = $hashedPassword;
    $this->nbDownloads = $nbDownloads;
    $this->usId = $usId;
    $this->maxDownloads = $maxDownloads;
    $this->raftId = $raftId;
  }
  public function getRaftId(): ?int
  {
    return $this->raftId;
  }
  public function getToken(): string
  {
    return $this->token;
  }
  public function getStoragePath(): string
  {
    return $this->storagePath;
  }
  public function getCreatedAt(): DateTime
  {
    return $this->createdAt;
  }
  public function getExpiresAt(): DateTime
  {
    return $this->expiresAt;
  }
  public function getNbDownloads(): int
  {
    return $this->nbDownloads;
  }
  public function getUsId(): ?int
  {
    return $this->usId;
  }
  public function getMaxDownloads(): int
  {
    return $this->maxDownloads;
  }
  public function getHashedPassword(): ?string
  {
    return $this->hashedPassword;
  }
  // Setters
  public function setRaftId(?int $_raftId): void
  {
    $this->raftId = $_raftId;
  }
  public function setToken(string $_token): void
  {
    $this->token = $_token;
  }
  public function setStoragePath(string $_storagePath): void
  {
    $this->storagePath = $_storagePath;
  }
  public function setCreatedAt(DateTime $_createdAt): void
  {
    $this->createdAt = $_createdAt;
  }
  public function setExpiresAt(DateTime $_expiresAt): void
  {
    $this->expiresAt = $_expiresAt;
  }
  public function setNbDownloads(int $_nbDownloads): void
  {
    $this->nbDownloads = $_nbDownloads;
  }
  public function setUsId(int $_usId): void
  {
    $this->usId = $_usId;
  }
  public function setMaxDownloads(int $_maxDownloads): void
  {
    $this->maxDownloads = $_maxDownloads;
  }
  public function setHashedPassword(string $_hashedPassword): void
  {
    $this->hashedPassword = $_hashedPassword;
  }
  public function createPassword(?string $_password): void
  {
    $hpassword = null;
    if ($_password != null) {
      $hpassword = password_hash($_password, PASSWORD_DEFAULT); // Hash password
    }
    $this->hashedPassword = $hpassword;
  }
}
