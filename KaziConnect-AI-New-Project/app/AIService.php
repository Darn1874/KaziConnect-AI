<?php
final class AIService {
 public static function interpret(string $q):array {
  $key=envv('OPENAI_API_KEY');if(!$key)return ['keywords'=>$q,'location'=>null,'category'=>null,'remote'=>false];
  $body=['model'=>envv('OPENAI_MODEL','gpt-4.1-mini'),'input'=>[
   ['role'=>'system','content'=>'Extract job search filters from a job seeker query. Return only JSON with keywords, location, category, remote boolean. Do not invent facts.'],
   ['role'=>'user','content'=>$q]],'text'=>['format'=>['type'=>'json_object']]];
  $ch=curl_init('https://api.openai.com/v1/responses');curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,CURLOPT_HTTPHEADER=>['Content-Type: application/json','Authorization: Bearer '.$key],CURLOPT_POSTFIELDS=>json_encode($body),CURLOPT_TIMEOUT=>20]);$raw=curl_exec($ch);$code=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);
  if(!$raw||$code>=400)return ['keywords'=>$q,'location'=>null,'category'=>null,'remote'=>false];
  $j=json_decode($raw,true);$txt='';foreach($j['output']??[] as $o)foreach($o['content']??[] as $c)if(isset($c['text']))$txt.=$c['text'];$v=json_decode($txt,true);
  return is_array($v)?array_merge(['keywords'=>$q,'location'=>null,'category'=>null,'remote'=>false],$v):['keywords'=>$q,'location'=>null,'category'=>null,'remote'=>false];
 }
 public static function score(array $profile,array $job):array {
  $skills=strtolower($profile['skills']??'');$hay=strtolower(($job['title']??'').' '.($job['description']??'').' '.($job['requirements']??''));$tokens=array_filter(preg_split('/[^a-z0-9+#.]+/i',$skills));$hits=[];
  foreach($tokens as $t)if(strlen($t)>2&&str_contains($hay,$t))$hits[]=$t;
  $score=35+min(45,count($hits)*10);if(!empty($profile['experience_years'])&&stripos($job['experience_level']??'','experienced')!==false)$score+=5;if(empty($job['education_required']))$score+=10;
  return ['score'=>min(99,$score),'explanation'=>$hits?'Matching skills: '.implode(', ',$hits):'Potential fit based on job description. Check the advert requirements before applying.'];
 }
}
