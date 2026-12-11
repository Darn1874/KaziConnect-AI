<?php
final class Mailer {
 public static function send(string $to,string $subject,string $html):bool {
  $from=envv('MAIL_FROM','noreply@example.com');$headers="MIME-Version: 1.0\r\nContent-type: text/html; charset=UTF-8\r\nFrom: KaziConnect AI <{$from}>\r\n";
  return @mail($to,'=?UTF-8?B?'.base64_encode($subject).'?=',$html,$headers);
 }
}
