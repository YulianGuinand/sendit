<?php
require_once __DIR__ . '/../repository/RaftRepository.php';
require_once __DIR__ . '/../services/ResponseService.php';
class RaftsServices
{
  private ?string $hpassword;
  private ?int $raftId;
  private ResponseService $responseServ;
  private RaftRepository $raftRepository;
  public function __construct()
  {
    $this->hpassword = null;
    $this->raftId = null;
    $this->responseServ = new ResponseService();
    $this->raftRepository = new RaftRepository();
  }
  public function getPassword(): ?string
  {
    return $this->hpassword;
  }
  public function getRaftId(): ?int
  {
    return $this->raftId;
  }
  public function VerifyToken(string $token): ?string
  {
    $link = htmlspecialchars($token);
    if (!preg_match('/^[a-f0-9]{8}-[a-f0-9]{8}-[a-f0-9]{8}-[a-f0-9]{8}$/i', $link)) {
      $this->responseServ->setMessage("Token non valide");
      $this->responseServ->sendResponse(400, true);
    }

    return $link;
  }
  public function HandleDownload(string $token): void
  {
    $link = $this->VerifyToken($token);
    if ($link === null) {
      $this->responseServ->setMessage("Le token est incorrect.");
      $this->responseServ->sendResponse(500, true);
    }

    $raftRepo = new RaftRepository();
    try {
      $raft = $raftRepo->GetRaftByLink($link);
    } catch (\Throwable $th) {
      $this->responseServ->setMessage("Erreur serveur : impossible de récupérer les fichiers.");
      $this->responseServ->sendResponse(500, true);
    }

    if ($raft === null) {
      $this->responseServ->setMessage("Aucun Raft trouvé, vérifiez votre token.");
      $this->responseServ->sendResponse(404, true);
    };

    $pwd = $raft->getHashedPassword();
    $this->hpassword = $pwd;
    $this->raftId = $raftRepo->getRaftId();
  }
  public static function GenerateToken(): string
  {
    $res = "";
    for ($i = 0; $i < 4; $i++) {
      $res .= bin2hex(random_bytes(length: 4)) . ($i < 3 ? "-" : "");
    };
    return $res;
  }
  public static function getRaftsByUserId(int $userId): ?array
  {
    $raftRepo = new RaftRepository();
    $rafts = $raftRepo->GetRaftsByUserId($userId);
    return $rafts;
  }
  public static function getRaftsById(int $raft_id): ?Raft
  {
    $raftRepo = new RaftRepository();
    $raft = $raftRepo->GetRaftById($raft_id);
    return $raft;
  }
  public function getActiveRaftsByUserId(int $user_id): array
  {
    $rafts = $this->raftRepository->GetActiveRaftsByUserId($user_id);
    return $rafts;
  }
  public function getRaftsExpiringSoonByUserId(int $user_id): array
  {
    $rafts = $this->raftRepository->GetRaftsExpiringSoonByUserId($user_id);
    return $rafts;
  }
  public function getDownloadsThisMonth(int $user_id): int
  {
    $nbDownloads = $this->raftRepository->GetDownloadsThisMonthByUserId($user_id);
    return $nbDownloads;
  }
  public function getRaftsFromLastWeekByUserId(int $user_id): array
  {
    $rafts = $this->raftRepository->GetRaftsFromLastWeekByUserId($user_id);
    return $rafts;
  }
  public function getRaftIdsAndLinksWithoutPasswordByUserId(int $user_id): array
  {
    $rafts_id = $this->raftRepository->GetRaftIdsAndLinksWithoutPasswordByUserId($user_id);
    return $rafts_id;
  }
  public static function incrementRaftDownloadCount(string $token): bool
  {
    $raftRep = new RaftRepository();
    return $raftRep->IncrementRaftDownloadCount($token);
  }
  public static function updateExpiration(int $raft_id, int $expirationDays, int $user_id): bool
  {
    $raftRep = new RaftRepository();
    return $raftRep->UpdateExpiration($raft_id, $expirationDays, $user_id);
  }
  public static function updateMaxDownload(int $raft_id, int $maxDownload, int $user_id): bool
  {
    $raftRep = new RaftRepository();
    return $raftRep->UpdateNbDownloadMax($raft_id, $maxDownload, $user_id);
  }
  public static function updatePasswordHash(int $raft_id, string $newPassword, int $user_id): bool
  {
    $raftRep = new RaftRepository();
    return $raftRep->UpdatePasswordHash($newPassword, $raft_id, $user_id);
  }
  public static function updateToken(int $raft_id, string $newToken, int $user_id): bool
  {
    $raftRep = new RaftRepository();
    return $raftRep->UpdateToken($raft_id, $newToken, $user_id);
  }
  public static function deleteRaft(int $raft_id, int $user_id): bool
  {
    $raftRep = new RaftRepository();
    return $raftRep->DeleteRaft($raft_id, $user_id);
  }
}
