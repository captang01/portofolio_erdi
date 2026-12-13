<?php
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
$host=getenv('ERDI_DB_HOST') ?: "localhost";
$db=getenv('ERDI_DB_NAME') ?: "erdi_portfolio";
$user=getenv('ERDI_DB_USER') ?: "root";
$pass=getenv('ERDI_DB_PASS') ?: "";
try { $pdo=new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); }
catch(PDOException $e){ http_response_code(503); die("Layanan sedang tidak tersedia. Coba lagi beberapa saat lagi."); }

function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function require_admin(){if(empty($_SESSION['admin_id'])){header("Location: login.php");exit;}}
function csrf_token(){
  if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  return $_SESSION['csrf_token'];
}
function csrf_field(){return '<input type="hidden" name="csrf_token" value="'.e(csrf_token()).'">';}
function verify_csrf(){
  if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    http_response_code(419); exit('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
  }
}
function valid_url($value){
  return $value === '' || (filter_var($value, FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($value, PHP_URL_SCHEME)), ['http', 'https'], true));
}
function delete_upload($path){
  if (!$path || strpos($path, 'assets/uploads/') !== 0) return;
  $file = realpath(__DIR__ . '/' . $path);
  $dir = realpath(__DIR__ . '/assets/uploads');
  if ($file && $dir && strpos($file, $dir . DIRECTORY_SEPARATOR) === 0 && is_file($file)) @unlink($file);
}

/**
 * Upload sebuah gambar (foto profil / proyek / sertifikat) dan kembalikan
 * path relatif untuk disimpan di database. Jika tidak ada file baru yang
 * diupload, path lama ($existing) akan dipakai lagi (tidak dihapus).
 */
function handle_upload($field, $prefix, $existing = null) {
  if (empty($_FILES[$field]['name'])) return $existing;
  $file = $_FILES[$field];
  $errors = [UPLOAD_ERR_INI_SIZE => 'Ukuran file melebihi batas server.', UPLOAD_ERR_FORM_SIZE => 'Ukuran file terlalu besar.', UPLOAD_ERR_PARTIAL => 'Upload file tidak selesai.', UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara upload tidak tersedia.', UPLOAD_ERR_CANT_WRITE => 'File upload tidak dapat disimpan.'];
  if ($file['error'] !== UPLOAD_ERR_OK) { $_SESSION['upload_error'] = $errors[$file['error']] ?? 'Upload file gagal.'; return $existing; }
  if ($file['size'] > 5 * 1024 * 1024) { $_SESSION['upload_error'] = 'Ukuran gambar maksimal 5 MB.'; return $existing; }
  $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
  $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
  if (!isset($allowed[$ext]) || $allowed[$ext] !== $mime || !@getimagesize($file['tmp_name'])) { $_SESSION['upload_error'] = 'Format gambar harus JPG, PNG, atau WEBP.'; return $existing; }
  $dir = __DIR__ . '/assets/uploads/';
  if (!is_dir($dir)) { $_SESSION['upload_error'] = 'Folder assets/uploads belum tersedia. Buat folder tersebut secara manual di dalam folder aplikasi.'; return $existing; }
  if (!is_writable($dir)) { $_SESSION['upload_error'] = 'Folder assets/uploads tidak memiliki izin tulis. Atur permission folder tersebut agar dapat ditulis oleh PHP.'; return $existing; }
  $name = $prefix . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
  if (move_uploaded_file($file['tmp_name'], $dir . $name)) return 'assets/uploads/' . $name;
  $_SESSION['upload_error'] = 'File gambar gagal disimpan.';
  return $existing;
}
function upload_feedback($tab){
  if (!empty($_SESSION['upload_error'])) { $message = $_SESSION['upload_error']; unset($_SESSION['upload_error']); flash_and_redirect('err', $message, $tab); }
}
?>
