<?php

class ResponseService
{

  private array $messages;

  public function __construct()
  {
    $this->messages = [];
  }

  public function sendResponse(int $code, bool $isError, string $redirectUrl = '/'): never
  {
    if (session_status() !== PHP_SESSION_ACTIVE) {
      session_start();
    }

    $_SESSION[$isError ? 'errors' : 'success'] = $this->messages;

    $this->redirect($redirectUrl);
    $this->sendStatus($code, $this->messages);
    exit;
  }
  public static function redirect(string $url = '/'): void
  {
    header('Location: ' . $url, true);
    exit;
  }

  public function setMessage(string $message): void
  {
    $this->messages[] = $message;
  }

  public function setMessageFromArray(array $messages): void
  {
    foreach ($messages as $msg) {
      $this->messages[] = $msg;
    }
  }

  public function getMessage(): array
  {
    return $this->messages;
  }

  public static function sendStatus(int $code, array $message): void
  {
    http_response_code($code);
    echo htmlspecialchars(implode('<br>', $message));
    exit;
  }

  public function hasMessage(bool $isError = false): bool
  {
    return count($this->messages) > 0;
  }
}
