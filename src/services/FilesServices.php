<?php
require_once __DIR__ . "/../domain/model/File.php";
require_once __DIR__ . "/../repository/FilesRepository.php";

class FilesServices
{
  private string $token;
  private array $files = [];
  private string $uploadDir;
  private ?array $relativesPaths;
  public function __construct(array $files, ?array $relativesPaths, string $token)
  {
    $this->token = $token;
    $this->files = $files;
    $this->uploadDir = '../../uploads/' . $this->token  . '/';
    $this->relativesPaths = $relativesPaths;
  }
  public function normalizeFilesArray(): array
  {
    $normalized = [];
    $fileCount = count($this->files['name']);
    for ($i = 0; $i < $fileCount; $i++) {
      // Determine MIME type of the file
      $finfo = finfo_open(FILEINFO_MIME_TYPE);
      $mimeType = finfo_file($finfo, $this->files["tmp_name"][$i]);
      finfo_close($finfo);

      // Add to array
      $normalized[] = [
        'filename' => basename($this->files["name"][$i]),
        'size' => (int)$this->files['size'][$i],
        'mimetype' => $mimeType,
        "tmpName" => $this->files["tmp_name"][$i],
        "uploadPath" => $this->uploadDir . basename($this->files["name"][$i]),
        "relativePath" => $this->relativesPaths[$i],
        "error" => (int)$this->files["error"][$i],
      ];
    }
    return $normalized;
  }
  public function pathFolder(): string
  {
    // Ensure the upload directory exists
    if (!is_dir($this->uploadDir)) {
      mkdir($this->uploadDir, 0777, true);
    }
    return  $this->uploadDir;
  }
  public function paramRafts(): array
  {
    // convert files to an array of File object
    $files = $this->normalizeFilesArray();
    $files = File::buildFromArray($files);

    // create storage path
    $storagePath = "../uploads/" . $this->token  . '/';

    // get password
    $pos = strpos($_POST['password'], " ");
    if ($pos) {
      throw new Exception("Interdiction de mettre un espace", 400);
    }

    $password = $_POST['password'];
    if (strlen($password) < 8 && strlen($password) > 0) {
      throw new Exception("Le mot de passe doit minimum contenir 8 caractères.", 400);
    }

    // get days
    $days = explode(" ", $_POST["nbDaysMax"])[0];

    // set today date
    $today = new DateTime();
    // Set expiration date to number of days from today
    $expiresat = (clone $today)->modify('+' . $days .  ' days');

    return ['files' => $files, 'password' => $password, 'expiresat' => $expiresat, 'createdat' => $today, 'storagePath' => $storagePath];
  }
  public static function searchByFilename(string $value, string $user_id): array
  {
    $filesRepo = new FilesRepository();

    $files = $filesRepo->getFilesByNames($value, $user_id);

    $grouped = [];

    foreach ($files as $row) {
      $raftId = $row['raid'];

      if (!isset($grouped[$raftId])) {
        $grouped[$raftId] = [
          'raid' => $row['raid'],
          'rastoragepath' => $row['rastoragepath'],
          'rauploadedat' => $row['rauploadedat'],
          'ralink' => $row['ralink'],
          'rapassword' => $row['rapassword'],
          'racreatedat' => $row['racreatedat'],
          'raexpiresat' => $row['raexpiresat'],
          'ranbdownloads' => $row['ranbdownloads'],
          'maxdownload' => $row['maxdownload'],
          'files' => []
        ];
      }

      $grouped[$raftId]['files'][] = [
        'fiid' => $row['fiid'],
        'fifilename' => $row['fifilename'],
        'fisize' => $row['fisize'],
        'fimimetype' => $row['fimimetype'],
        'firelativepath' => $row['firelativepath'],
        'usid' => $row['usid'],
      ];
    }

    return $grouped;
  }
}
