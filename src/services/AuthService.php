<?php
require_once __DIR__ . '/UsersServices.php';

class AuthService
{
  private UsersServices $userServ;

  public function __construct()
  {
    $this->userServ = new UsersServices();
  }

  public function login(string $email, string $password, bool $rememberme): ?array
  {
    $user = $this->userServ->getUserByEmail($email);
    if (!$user || !password_verify($password, $user->getPassword())) {
      return null;
    }

    // Démarrer session
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $_SESSION['user_id'] = $user->getUserId();
    session_write_close();

    // Générer token "remember me"
    $token = bin2hex(random_bytes(32));
    $expires = time() + (86400 * ($rememberme ? 30 : 1));

    $user->setRememberToken($token);
    $user->setTokenExpiration((new DateTime())->setTimestamp($expires));
    $user->setTokenDurationDays($rememberme ? 30 : 1);

    $this->userServ->updateUser($user);

    setcookie('remember_token', $token, $expires, "/", "", true, true);

    return ['user_id' => $user->getUserId()];
  }

  public function autoLoginFromCookie(): bool
  {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();

    if (!isset($_COOKIE['remember_token'])) return false;

    $token = $_COOKIE['remember_token'];
    $user = $this->userServ->getUserByRememberToken($token);
    if (
      !$user ||
      !$user->getTokenExpiration() ||
      $user->getTokenExpiration()->getTimestamp() < time()
    ) {
      setcookie('remember_token', '', time() - 3600, "/", "", true, true);
      return false;
    }

    // Rétablir session
    $_SESSION['user_id'] = $user->getUserId();
    session_write_close();

    // Rotation du token
    $newToken = bin2hex(random_bytes(32));
    $durationDays = $user->getTokenDurationDays() ?? 1;

    $expires = time() + (86400 * $durationDays);
    $user->setRememberToken($newToken);
    $user->setTokenExpiration((new DateTime())->setTimestamp($expires));

    $this->userServ->updateUser($user);

    setcookie('remember_token', $newToken, $expires, "/", "", true, true);

    return true;
  }

  public function logout(): void
  {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $userId = $_SESSION['user_id'] ?? null;

    if ($userId) {
      $user = $this->userServ->getUserById($userId);
      if ($user) {
        $user->setRememberToken(null);
        $user->setTokenExpiration(null);
        $this->userServ->updateUser($user);
      }
    }

    session_unset();
    session_destroy();

    setcookie('remember_token', '', time() - 3600, "/", "", true, true);
  }

  public function getAuthenticatedUserId(): ?int
  {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    return $_SESSION['user_id'] ?? null;
  }
}
