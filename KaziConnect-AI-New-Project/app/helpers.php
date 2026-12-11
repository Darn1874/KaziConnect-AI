<?php
function e(?string $v):string{return htmlspecialchars($v??'',ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function url(string $p=''):string{return rtrim(envv('APP_URL','http://localhost/kaziconnect-ai/public'),'/').'/'.ltrim($p,'/');}
function redirect(string $p):never{header('Location: '.url($p));exit;}
function csrf_token():string{if(empty($_SESSION['_csrf']))$_SESSION['_csrf']=bin2hex(random_bytes(32));return $_SESSION['_csrf'];}
function csrf_check():void{if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals($_SESSION['_csrf']??'',$_POST['_csrf']??'')){http_response_code(419);exit('Security token expired. Refresh and try again.');}}
function current_user():?array{return $_SESSION['user']??null;}
function require_login():array{$u=current_user();if(!$u)redirect('login');return $u;}
function require_role(string ...$roles):array{$u=require_login();if(!in_array($u['role'],$roles,true)){http_response_code(403);exit('Access denied');}return $u;}
function flash(string $m,string $t='info'):void{$_SESSION['_flash']=['msg'=>$m,'type'=>$t];}
function render(string $view,array $data=[]):void{extract($data);require BASE_PATH.'/app/views/layout.php';}
function excerpt(string $s,int $n=180):string{$s=trim(strip_tags($s));return mb_strlen($s)>$n?mb_substr($s,0,$n).'…':$s;}
