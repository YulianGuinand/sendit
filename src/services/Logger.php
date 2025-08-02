<?php

class Logger
{
  private string $logFile;

  public function __construct(string $logFile = __DIR__ . '/../../log.txt')
  {
    $this->logFile = $logFile;
  }
  public function info(string $message): void
  {
    $this->writeLog('INFO', $message);
  }
  public function warning(string $message): void
  {
    $this->writeLog('WARNING', $message);
  }
  public function error(string $message): void
  {
    $this->writeLog('ERROR', $message);
  }
  private function writeLog(string $level, string $message): void
  {
    $date = date('Y-m-d H:i:s');
    $formattedMessage = "[$date] [$level] $message" . PHP_EOL;
    file_put_contents($this->logFile, $formattedMessage, FILE_APPEND);
  }
}
