<?php

class File
{
  private string $filename;
  private int $size;
  private string $mimetype;
  private int $error;
  private string $tmpName;
  private string $uploadPath;
  private string $relativePath;

  public function __construct(string $_filename, int $_size, string $_mimetype, int $error, string $tmpName, string $uploadPath, string $relativePath)
  {
    $this->filename = $_filename;
    $this->size = $_size;
    $this->mimetype = $_mimetype;
    $this->error = $error;
    $this->tmpName = $tmpName;
    $this->uploadPath = $uploadPath;
    $this->relativePath = $relativePath;
  }

  public static function buildFromArray(array $files): array
  {
    $res = [];
    foreach ($files as $fileData) {
      if (
        isset($fileData['filename'], $fileData['size'], $fileData['mimetype'], $fileData["error"])
        && is_string($fileData['filename'])
        && is_int($fileData['size'])
        && is_string($fileData['mimetype'])
        && is_int($fileData['error'])
        && is_string($fileData['relativePath'])
      ) {
        $res[] = new File($fileData['filename'], $fileData['size'], $fileData['mimetype'], $fileData["error"], $fileData["tmpName"], $fileData['uploadPath'], $fileData['relativePath']);
      }
    }
    return $res;
  }

  public function getFilename(): string
  {
    return $this->filename;
  }

  public function getSize(): int
  {
    return $this->size;
  }

  public function getMimetype(): string
  {
    return $this->mimetype;
  }

  public function getError(): int
  {
    return $this->error;
  }
  public function getTmpName(): string
  {
    return $this->tmpName;
  }
  public function getUploadPath(): string
  {
    return $this->uploadPath;
  }
  public function getRelativePath(): string
  {
    return $this->relativePath;
  }
}
