<?php
declare(strict_types=1);
define('BASE_PATH',dirname(__DIR__));
function envv(string $key,?string $default=null): ?string {
 static $vars=null;
 if($vars===null){$vars=[];$f=BASE_PATH.'/.env';if(is_file($f))foreach(file($f,FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES) as $line){$line=trim($line);if(!$line||str_starts_with($line,'#')||!str_contains($line,'='))continue;[$k,$v]=explode('=',$line,2);$vars[trim($k)]=trim(trim($v),"'\"");}}
 return $vars[$key]??getenv($key)?:$default;
}
date_default_timezone_set('Africa/Nairobi');
if(PHP_SAPI!=='cli'&&session_status()!==PHP_SESSION_ACTIVE){session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']),'samesite'=>'Lax']);session_start();}
require_once BASE_PATH.'/app/Database.php';require_once BASE_PATH.'/app/helpers.php';
require_once BASE_PATH.'/app/AIService.php';require_once BASE_PATH.'/app/Collector.php';require_once BASE_PATH.'/app/Mailer.php';
