<?php
declare(strict_types=1);
ini_set('display_errors','0');
error_reporting(E_ALL);
$config = require dirname(__DIR__).'/config.php';
$isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
if (PHP_SAPI !== 'cli' && ($config['force_https'] ?? false) && !$isHttps) {header('Location: https://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'],true,301);exit;}
session_name('MISESSID');session_set_cookie_params(['httponly'=>true,'secure'=>$isHttps,'samesite'=>'Lax','path'=>'/']);session_start();
try {$db = new PDO('mysql:host='.$config['db_host'].';dbname='.$config['db_name'].';charset=utf8mb4',$config['db_user'],$config['db_pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);}catch(Throwable $e){http_response_code(503);exit('Database belum siap. Periksa konfigurasi dan impor schema.sql.');}
function e(?string $s):string{return htmlspecialchars($s??'',ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function q(string $sql,array $args=[]):PDOStatement{global $db;$s=$db->prepare($sql);$s->execute($args);return $s;}
function setting(string $key,string $fallback=''):string{$s=q('SELECT value FROM settings WHERE `key`=?',[$key])->fetchColumn();return $s===false?$fallback:(string)$s;}
function csrf():string{return $_SESSION['csrf']??=bin2hex(random_bytes(32));}
function check_csrf():void{if(!hash_equals(csrf(),(string)($_POST['csrf']??''))){http_response_code(419);exit('Sesi formulir tidak valid. Muat ulang halaman.');}}
function current_user():?array{if(empty($_SESSION['uid']))return null;if(time()-($_SESSION['last_activity']??0)>1800){unset($_SESSION['uid']);return null;}$_SESSION['last_activity']=time();$u=q('SELECT id,username,role,active FROM users WHERE id=?',[$_SESSION['uid']])->fetch();return $u&&$u['active']?$u:null;}
function require_user(bool $admin=false):array{$u=current_user();if(!$u){header('Location: ?page=login');exit;}if($admin&&$u['role']!=='Administrator'){http_response_code(403);exit('Akses ditolak');}return $u;}
function go(string $url):never{header('Location: '.$url);exit;}
function upload_image(string $field,?string $old=null):?string{if(empty($_FILES[$field]['name']))return $old;$f=$_FILES[$field];if($f['error']!==UPLOAD_ERR_OK||$f['size']>5*1024*1024)throw new RuntimeException('Gambar maksimal 5 MB.');$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];if(!isset($types[$mime]))throw new RuntimeException('Hanya JPG, PNG, atau WebP.');$name=bin2hex(random_bytes(16)).'.'.$types[$mime];$dest=__DIR__.'/../public/uploads/'.$name;if(!move_uploaded_file($f['tmp_name'],$dest))throw new RuntimeException('Gagal menyimpan gambar.');return $name;}
function items(string $module,int $limit=100):array{$s=q('SELECT * FROM content WHERE module=? AND status=? ORDER BY featured DESC,sort_order,id DESC LIMIT '.max(1,min($limit,200)),[$module,'published']);return $s->fetchAll();}
function image_url(?string $name):string{return $name?'uploads/'.rawurlencode($name):'';}
function meta(array $r,string $key):string{$m=json_decode($r['meta']??'{}',true)?:[];return (string)($m[$key]??'');}
